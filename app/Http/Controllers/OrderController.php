<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Shipment;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        // Ambil orders milik user yang sedang login dengan shipments
        $orders = Order::where('customer_id', Auth::id())
                      ->with('shipments')
                      ->orderBy('created_at', 'desc')
                      ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        return view('orders.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'origin_city' => 'required|string',
            'destination_city' => 'required|string',
            'recipient_name' => 'required|string',
            'recipient_address' => 'required|string',
            'recipient_phone' => 'required|string',
            'items_description' => 'required|string',
            'weight' => 'required|numeric',
            'service_type' => 'required|in:regular,express,same_day',
        ]);

        // Calculate total cost based on weight and service type
        $baseCost = $validated['weight'] * 5000; // Base cost per kg
        $serviceMultiplier = match($validated['service_type']) {
            'express' => 1.5,
            'same_day' => 2.0,
            default => 1.0, // regular
        };
        $totalCost = $baseCost * $serviceMultiplier;

        // Create Order
        $order = Order::create([
            'customer_id' => Auth::id(),
            'order_number' => 'ORD-' . strtoupper(uniqid()),
            'order_date' => now(),
            'origin_city' => $validated['origin_city'],
            'destination_city' => $validated['destination_city'],
            'recipient_name' => $validated['recipient_name'],
            'recipient_address' => $validated['recipient_address'],
            'recipient_phone' => $validated['recipient_phone'],
            'items_description' => $validated['items_description'],
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'total_amount' => $totalCost,
        ]);

        // Create associated Shipment
        $shipment = Shipment::create([
            'order_id' => $order->id,
            'shipment_number' => 'SHP-' . strtoupper(uniqid()),
            'shipment_date' => now(),
            'origin_city' => $validated['origin_city'],
            'destination_city' => $validated['destination_city'],
            'status' => 'pending',
            'total_weight' => $validated['weight'],
            'shipping_cost' => $totalCost,
            'estimated_delivery' => now()->addDays($validated['service_type'] === 'same_day' ? 1 : ($validated['service_type'] === 'express' ? 2 : 3)),
        ]);

        return redirect()->route('orders.show', $order->id)
                       ->with('success', 'Pesanan berhasil dibuat!');
    }

    public function show($id)
    {
        $order = Order::where('customer_id', Auth::id())
                     ->with(['shipments.trackings', 'shipments.payments'])
                     ->findOrFail($id);

        return view('orders.show', compact('order'));
    }
}
