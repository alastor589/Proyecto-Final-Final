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
}