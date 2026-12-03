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

    protected function buildToken(array $auth): string
    {
        return base64_encode("{$this->user}:{$auth['user_id']}:{$auth['session']}");
    }

    protected function login(): ?array
    {
        try {
            $response = Http::timeout(6)->post($this->url, [
                'id' => 1,
                'method' => 'common.db.login',
                'params' => [$this->user, ['password' => $this->password], 'es'],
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
        try {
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

            if (!$response->successful()) {
                Log::warning("Respuesta HTTP {$response->status()} en método JSON-RPC {$method}");
                return null;
            }

            $data = $response->json();

            if (!empty($data['error'])) {
                Log::error("Error JSON-RPC en método {$method}: " . json_encode($data['error']));
                return null;
            }

            return $data;
        } catch (\Throwable $e) {
            Log::error("Excepción JSON-RPC en método {$method}: " . $e->getMessage());
            return null;
        }
    }

    protected function obtenerOCrearCliente(string $token, $user, $order): ?int
    {
        $nombreCliente = trim($user->name ?? 'Cliente Web');

        $searchData = $this->rpc($token, 2, 'model.party.party.search', [
            [['name', '=', $nombreCliente]],
            0,
            1,
            null,
            $this->ctx(),
        ]);

        $existingIds = $searchData['result'] ?? [];
        if (!empty($existingIds)) {
            return (int) $existingIds[0];
        }

        $createData = $this->rpc($token, 3, 'model.party.party.create', [
            [['name' => $nombreCliente]],
            $this->ctx(),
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
                array_merge(['party' => $partyId], $contacto),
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
                $this->ctx(),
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
                $this->ctx(),
            ]);
            if (!empty($mxnSearch['result'][0])) {
                $currencyId = (int) $mxnSearch['result'][0];
            }
        }

        return [$companyId, $currencyId];
    }

    protected function obtenerUnidadMedidaDefecto(string $token): ?int
    {
        // Busca primero una unidad tipo "Unit" / "Unidad" si existe, o toma cualquiera disponible
        $uomSearch = $this->rpc($token, 25, 'model.product.uom.search', [
            [],
            0,
            1,
            null,
            $this->ctx(),
        ]);

        $ids = $uomSearch['result'] ?? [];
        if (!empty($ids) && is_numeric($ids[0])) {
            return (int) $ids[0];
        }

        return null;
    }

    public function obtenerOCrearServicio(string $token, string $nombreServicio, float $precio = 0.0, int $rpcIdBase = 40): ?int
    {
        $nombreLimpio = trim($nombreServicio);
        if ($nombreLimpio === '') {
            return null;
        }

        $searchData = $this->rpc($token, $rpcIdBase, 'model.product.template.search', [
            [['name', '=', $nombreLimpio]],
            0,
            1,
            null,
            $this->ctx(),
        ]);

        $existingIds = $searchData['result'] ?? [];
        if (!empty($existingIds)) {
            return (int) $existingIds[0];
        }

        $uomId = $this->obtenerUnidadMedidaDefecto($token);
        if ($uomId === null) {
            Log::warning("No se encontró ninguna unidad de medida (UoM) en Tryton para crear el servicio '{$nombreLimpio}'.");
            return null;
        }

        $templateData = [
            'name' => $nombreLimpio,
            'list_price' => (float) $precio,
            'type' => 'service',
            'default_uom' => $uomId,
            'active' => true,
        ];

        // En Tryton JSON-RPC, model.product.template.create espera [[{...}], context]
        $createData = $this->rpc($token, $rpcIdBase + 1, 'model.product.template.create', [
            [[$templateData]],
            $this->ctx(),
        ]);

        $createdIds = $createData['result'] ?? [];
        return !empty($createdIds) ? (int) $createdIds[0] : null;
    }

    public function sincronizarServiciosDesdePedido(string $token, $order): array
    {
        $idsServicios = [];
        if (!is_array($order->items)) {
            return $idsServicios;
        }

        foreach ($order->items as $index => $item) {
            $nombre = $item['name'] ?? null;
            if (!$nombre) {
                continue;
            }

            $precio = isset($item['price']) && is_numeric($item['price']) ? (float) $item['price'] : 0.0;
            $templateId = $this->obtenerOCrearServicio($token, (string) $nombre, $precio, 40 + ($index * 2));
            if ($templateId) {
                $idsServicios[] = $templateId;
            }
        }

        return $idsServicios;
    }

    public function registrarVentaEnTryton($user, $order): ?int
    {
        $auth = $this->login();
        if (!$auth) {
            return null;
        }

        $token = $this->buildToken($auth);

        try {
            $partyId = $this->obtenerOCrearCliente($token, $user, $order);
            if (!$partyId) {
                Log::warning("No se pudo obtener o crear party.party en Tryton para el pedido #{$order->id}");
                return null;
            }

            [$companyId, $currencyId] = $this->obtenerEmpresaYMoneda($token);

            $this->sincronizarServiciosDesdePedido($token, $order);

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
                $this->ctx(),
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

    public function obtenerEstadoVenta(int $trytonSaleId): ?array
    {
        $auth = $this->login();
        if (!$auth) {
            return null;
        }

        $token = $this->buildToken($auth);
        $res = $this->rpc($token, 80, 'model.sale.sale.read', [
            [$trytonSaleId],
            ['number', 'state', 'description', 'total_amount'],
            $this->ctx(),
        ]);

        return $res['result'][0] ?? null;
    }

    public function listarServiciosTryton(): array
    {
        $auth = $this->login();
        if (!$auth) {
            return [];
        }

        $token = $this->buildToken($auth);
        $idsRes = $this->rpc($token, 90, 'model.product.template.search', [
            [['type', '=', 'service'], ['active', '=', true]],
            0,
            100,
            null,
            $this->ctx(),
        ]);

        $ids = $idsRes['result'] ?? [];
        if (empty($ids)) {
            return [];
        }

        $readRes = $this->rpc($token, 91, 'model.product.template.read', [
            [$ids],
            ['name', 'list_price', 'active'],
            $this->ctx(),
        ]);

        return $readRes['result'] ?? [];
    }
}