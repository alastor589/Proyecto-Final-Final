<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Order;
use App\Services\TrytonService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StoreController extends Controller
{
    public function index()
    {
        $servicesGrouped = Service::all()->groupBy('category');
        return view('welcome', compact('servicesGrouped'));
    }

    public function storeOrder(Request $request, TrytonService $tryton)
    {
        $request->validate([
            'phone' => 'required|string',
            'address' => 'required|string',
            'payment_method' => 'required|string',
            'items' => 'required|array|min:1',
            'total' => 'required|numeric'
        ]);

        $order = Order::create([
            'user_id' => Auth::id(),
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'preferred_date' => $request->preferred_date,
            'preferred_time' => $request->preferred_time,
            'payment_method' => $request->payment_method,
            'total' => $request->total,
            'items' => $request->items,
        ]);

        $trytonSaleId = $tryton->registrarVentaEnTryton(Auth::user(), $order);
        if ($trytonSaleId) {
            $order->update(['tryton_sale_id' => $trytonSaleId]);
        }

        return response()->json([
            'success' => true,
            'order_id' => $order->id,
            'tryton_synced' => !is_null($trytonSaleId)
        ]);
    }

    public function syncOrderFromTryton(Order $order, TrytonService $tryton)
    {
        if (!$order->tryton_sale_id) {
            return response()->json([
                'success' => false,
                'message' => 'El pedido no tiene un ID de venta vinculado en Tryton.',
                'order' => $order
            ], 404);
        }

        $datosTryton = $tryton->obtenerEstadoVenta((int) $order->tryton_sale_id);

        if (!is_array($datosTryton) || empty($datosTryton)) {
            return response()->json([
                'success' => false,
                'message' => 'No se pudieron obtener datos actualizados desde Tryton.',
                'order' => $order
            ], 502);
        }

        $actualizaciones = [];

        if (!empty($datosTryton['state'])) {
            $actualizaciones['status'] = (string) $datosTryton['state'];
        }

        if (isset($datosTryton['total_amount']) && is_numeric($datosTryton['total_amount'])) {
            $actualizaciones['total'] = (float) $datosTryton['total_amount'];
        }

        if (!empty($actualizaciones)) {
            $order->update($actualizaciones);
            $order->refresh();
        }

        return response()->json([
            'success' => true,
            'tryton_data' => $datosTryton,
            'order' => $order
        ]);
    }
}