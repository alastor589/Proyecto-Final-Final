<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TrytonService
{
    protected string $url;
    protected string $user;
    protected string $password;

    public function __construct()
    {
        $this->url = rtrim(env('TRYTON_URL', 'http://127.0.0.1:8000/pixu_erp/'), '/') . '/';
        $this->user = env('TRYTON_USER', 'admin');
        $this->password = env('TRYTON_PASSWORD', 'admin');
    }

    protected function ctx(): \stdClass
    {
        return new \stdClass();
    }

    protected function login(): ?array
    {
        try {
            $response = Http::timeout(6)->post($this->url, [
                'id' => 1,
                'method' => 'common.db.login',
                'params' => [$this->user, ['password' => $this->password], 'es']
            ]);

            if (!$response->successful()) {
                Log::warning('Respuesta HTTP inesperada en login Tryton: ' . $response->status());
                return null;
            }

            $result = $response->json('result');
            if (is_array($result) && count($result) >= 2) {
                return [
                    'user_id' => $result[0],
                    'session' => $result[1],
                ];
            }

            Log::warning('Login Tryton rechazado o sin sesión válida.', ['body' => $response->json()]);
            return null;
        } catch (\Throwable $e) {
            Log::warning('Tryton no disponible en este momento: ' . $e->getMessage());
            return null;
        }
    }

    protected function rpc(string $token, int $id, string $method, array $params = []): ?array
    {
        $response = Http::timeout(8)
            ->withHeaders([
                'Authorization' => "Session {$token}",
                'Content-Type' => 'application/json',
            ])
            ->post($this->url, [
                'id' => $id,
                'method' => $method,
                'params' => $params,
            ]);

        $data = $response->json();

        if (!empty($data['error'])) {
            Log::error("Error JSON-RPC en método {$method}: " . json_encode($data['error']));
            return null;
        }

        return $data;
    }

    protected function obtenerOCrearCliente(string $token, $user, $order): ?int
    {
        $nombreCliente = trim($user->name ?? 'Cliente Web');

        $searchData = $this->rpc($token, 2, 'model.party.party.search', [
            [['name', '=', $nombreCliente]],
            0,
            1,
            null,
            $this->ctx()
        ]);

        $existingIds = $searchData['result'] ?? [];
        if (!empty($existingIds)) {
            return (int) $existingIds[0];
        }

        $createData = $this->rpc($token, 3, 'model.party.party.create', [
            [['name' => $nombreCliente]],
            $this->ctx()
        ]);

        $createdIds = $createData['result'] ?? [];
        if (empty($createdIds)) {
            return null;
        }

        $partyId = (int) $createdIds[0];

        $contactos = [];
        if (!empty($order->phone)) {
            $contactos[] = ['type' => 'phone', 'value' => (string) $order->phone];
        }
        if (!empty($user->email)) {
            $contactos[] = ['type' => 'email', 'value' => (string) $user->email];
        }

        foreach ($contactos as $idx => $contacto) {
            $this->rpc($token, 10 + $idx, 'model.party.contact_mechanism.create', [[
                array_merge(['party' => $partyId], $contacto)
            ], $this->ctx()]);
        }

        return $partyId;
    }

    protected function obtenerEmpresaYMoneda(string $token): array
    {
        $companyId = null;
        $currencyId = null;

        $companySearch = $this->rpc($token, 20, 'model.company.company.search', [[], 0, 1, null, $this->ctx()]);
        if (!empty($companySearch['result'][0])) {
            $companyId = (int) $companySearch['result'][0];

            $companyRead = $this->rpc($token, 21, 'model.company.company.read', [
                [$companyId],
                ['currency'],
                $this->ctx()
            ]);
            if (!empty($companyRead['result'][0]['currency'])) {
                $currencyId = (int) $companyRead['result'][0]['currency'];
            }
        }

        if (!$currencyId) {
            $mxnSearch = $this->rpc($token, 22, 'model.currency.currency.search', [
                [['code', 'in', ['MXN', 'USD']]],
                0,
                1,
                null,
                $this->ctx()
            ]);
            if (!empty($mxnSearch['result'][0])) {
                $currencyId = (int) $mxnSearch['result'][0];
            }
        }

        return [$companyId, $currencyId];
    }

    public function registrarVentaEnTryton($user, $order): ?int
    {
        $auth = $this->login();
        if (!$auth) {
            return null;
        }

        $token = base64_encode("{$this->user}:{$auth['user_id']}:{$auth['session']}");

        try {
            $partyId = $this->obtenerOCrearCliente($token, $user, $order);
            if (!$partyId) {
                Log::warning("No se pudo obtener o crear party.party en Tryton para el pedido #{$order->id}");
                return null;
            }

            [$companyId, $currencyId] = $this->obtenerEmpresaYMoneda($token);

            $resumenServicios = '';
            if (is_array($order->items)) {
                $nombres = array_map(fn($item) => $item['name'] ?? 'Servicio', $order->items);
                $resumenServicios = ' | Servicios: ' . implode(', ', $nombres);
            }

            $saleData = [
                'party' => $partyId,
                'description' => "Pedido Web #{$order->id} - Pago: {$order->payment_method}{$resumenServicios}",
            ];

            if ($companyId) {
                $saleData['company'] = $companyId;
            }
            if ($currencyId) {
                $saleData['currency'] = $currencyId;
            }

            $saleRes = $this->rpc($token, 30, 'model.sale.sale.create', [
                [$saleData],
                $this->ctx()
            ]);

            $saleIds = $saleRes['result'] ?? [];
            if (empty($saleIds)) {
                return null;
            }

            return (int) $saleIds[0];
        } catch (\Throwable $e) {
            Log::error('Error enviando venta a Tryton: ' . $e->getMessage());
            return null;
        }
    }
}