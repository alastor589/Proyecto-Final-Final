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
        $this->url = env('TRYTON_URL', 'http://localhost:8000/pixu_erp/');
        $this->user = env('TRYTON_USER', 'admin');
        $this->password = env('TRYTON_PASSWORD', 'admin');
    }

    protected function login()
    {
        try {
            $response = Http::timeout(5)->post($this->url, [
                'id' => 1,
                'method' => 'common.db.login',
                'params' => [$this->user, ['password' => $this->password], 'es']
            ]);

            $result = $response->json('result');
            return $result ? ['user_id' => $result[0], 'session' => $result[1]] : null;
        } catch (\Exception $e) {
            Log::warning('Tryton no disponible en este momento: ' . $e->getMessage());
            return null;
        }
    }

    public function registrarVentaEnTryton($user, $order)
    {
        $auth = $this->login();
        if (!$auth) return null;

        $token = base64_encode("{$this->user}:{$auth['user_id']}:{$auth['session']}");

        try {
            // 1. Registrar o crear cliente (party.party) en Tryton
            $partyRes = Http::withHeaders(['Authorization' => "Session $token"])->post($this->url, [
                'id' => 2,
                'method' => 'model.party.party.create',
                'params' => [[['name' => $user->name]], []]
            ]);
            $partyId = $partyRes->json('result.0');

            // 2. Crear orden de venta (sale.sale) en Tryton
            $saleRes = Http::withHeaders(['Authorization' => "Session $token"])->post($this->url, [
                'id' => 3,
                'method' => 'model.sale.sale.create',
                'params' => [[['party' => $partyId, 'description' => "Pedido Web #{$order->id} - Pago: {$order->payment_method}"]], []]
            ]);

            return $saleRes->json('result.0');
        } catch (\Exception $e) {
            Log::error('Error enviando venta a Tryton: ' . $e->getMessage());
            return null;
        }
    }
}