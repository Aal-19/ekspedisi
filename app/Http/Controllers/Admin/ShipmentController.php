<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\Order;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    public function index()
    {
        $shipments = Shipment::with('order')
            ->latest()
            ->paginate(10);

        return view('admin.shipments.index', compact('shipments'));
    }

    public function create()
    {
        $orders = Order::all(); // pilih dari order
        $vehicles = Vehicle::all(); // pilih vehicle
        return view('admin.shipments.create', compact('orders', 'vehicles'));
    }

    public function store(Request $request)
{
    $request->validate([
        'order_id' => 'required|exists:orders,id',
        'vehicle_id' => 'nullable|exists:vehicles,id',
        'status' => 'required|in:pending,in_transit,arrived,delivered,returned',
    ]);

    $order = Order::findOrFail($request->order_id);

    // CEGAH DUPLIKAT
    if (Shipment::where('order_id', $order->id)->exists()) {
        return back()->withErrors('Shipment untuk order ini sudah ada!');
    }

    Shipment::create([
        'order_id' => $order->id,
        'vehicle_id' => $request->vehicle_id,
        'shipment_number' => 'SHP-' . strtoupper(uniqid()),
        'origin_city' => $order->origin_city,
        'destination_city' => $order->destination_city,
        'status' => $request->status,
        'total_weight' => $order->total_weight,
        'shipping_cost' => $order->total_weight * 5000,
        'shipment_date' => now(),
    ]);

    return redirect()->route('admin.shipments.index')
        ->with('success', 'Shipment berhasil dibuat');
}

    public function show($id)
    {
        $shipment = Shipment::with([
            'order.customer',
            'trackings',
            'payments',
            'vehicle',
        ])->findOrFail($id);

        return view('admin.shipments.show', compact('shipment'));
    }

}
