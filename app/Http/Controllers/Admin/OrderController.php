<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderController extends Controller
{
    //ADMIN LIHAT SEMUA ORDER
    public function index()
    {
        $orders = Order::with('customer')
            ->latest()
            ->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    //  ADMIN DETAIL ORDER
    public function show($id)
    {
        $order = Order::with([
        'customer',
        'shipments',
        'shipments.trackings', //  plural
        'shipments.payment'    //  singular (biasanya 1 payment)
        ])->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }
}