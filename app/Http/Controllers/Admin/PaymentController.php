<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Shipment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('shipment.order')->latest()->paginate(15);
        return view('admin.payments.index', compact('payments'));
    }

    public function create(Request $request)
    {
        $shipmentId = $request->query('shipment_id');
        $shipment = null;

        if ($shipmentId) {
            $shipment = Shipment::with('order', 'payment')->findOrFail($shipmentId);
            if ($shipment->payment) {
                return redirect()->route('admin.orders.show', $shipment->order->id)
                    ->with('error', 'Pembayaran untuk shipment ini sudah tercatat.');
            }
        }

        $availableShipments = Shipment::doesntHave('payment')->with('order')->get();
        $methods = [
            'cash' => 'Cash',
            'bank_transfer' => 'Bank Transfer',
            'card' => 'Credit/Debit Card',
            'cod' => 'Cash on Delivery',
            'midtrans' => 'Midtrans Online',
        ];
        $statuses = ['pending' => 'Pending', 'completed' => 'Completed', 'failed' => 'Failed'];

        return view('admin.payments.create', compact('shipment', 'availableShipments', 'methods', 'statuses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'shipment_id' => 'required|exists:shipments,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,bank_transfer,card,cod,midtrans',
            'payment_status' => 'required|in:pending,completed,failed',
            'payment_reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        $shipment = Shipment::with('order', 'payment')->findOrFail($data['shipment_id']);
        if ($shipment->payment) {
            return redirect()->route('admin.payments.show', $shipment->payment->id)
                ->with('error', 'Pembayaran untuk shipment ini sudah tercatat.');
        }

        if ($data['payment_status'] === 'completed') {
            $data['payment_date'] = now();
        }

        $payment = Payment::create($data);

        if ($payment->payment_status === 'completed' && $shipment->order) {
            $shipment->order->update(['payment_status' => 'paid']);
        }

        return redirect()->route('admin.payments.show', $payment->id)
            ->with('success', 'Pembayaran berhasil disimpan.');
    }

    public function show($id)
    {
        $payment = Payment::with('shipment.order')->findOrFail($id);
        return view('admin.payments.show', compact('payment'));
    }
}
