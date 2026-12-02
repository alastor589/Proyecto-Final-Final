<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $services = Service::all();
        $orders = Order::with('user')->latest()->get();
        return view('admin.dashboard', compact('services', 'orders'));
    }

    public function storeService(Request $request)
    {
        $data = $request->validate([
            'category' => 'required|string',
            'name' => 'required|string',
            'price' => 'required|numeric',
            'description' => 'required|string',
            'image' => 'nullable|string'
        ]);

        $data['image'] = $data['image'] ?: 'imagenes/web.jpg';
        Service::create($data);

        return back()->with('status', 'Servicio agregado correctamente.');
    }

    public function updateService(Request $request, Service $service)
    {
        $data = $request->validate([
            'category' => 'required|string',
            'name' => 'required|string',
            'price' => 'required|numeric',
            'description' => 'required|string',
        ]);

        $service->update($data);
        return back()->with('status', 'Servicio actualizado.');
    }

    public function destroyService(Service $service)
    {
        $service->delete();
        return back()->with('status', 'Servicio eliminado.');
    }
}