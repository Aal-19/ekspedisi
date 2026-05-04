<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentController extends Controller
{
   public function checkout(Shipment $shipment)
{
    $shipment->load('order.customer', 'payments');

  // ❌ HAPUS saja, jangan pakai Auth di webhook
    $payment = $shipment->payments()->latest()->first();

    // Kalau sudah bayar
    if ($payment && $payment->payment_status === 'completed') {
        return redirect()->route('orders.show', $shipment->order->id)
            ->with('success', 'Pembayaran sudah selesai.');
    }

    // Setup Midtrans
    Config::$serverKey = config('services.midtrans.server_key');
    Config::$isProduction = false;
    Config::$isSanitized = true;
    Config::$is3ds = true;

    if (!$payment) {
        // ✅ BUAT BARU
        $transactionId = 'TRX-' . strtoupper(uniqid());

        $params = [
            'transaction_details' => [
                'order_id' => $transactionId,
                'gross_amount' => round($shipment->shipping_cost),
            ],
            'customer_details' => [
                'first_name' => $shipment->order->recipient_name,
                'email' => Auth::user()->email,
                'phone' => $shipment->order->recipient_phone,
            ],
            'callbacks' => [
                'finish' => route('orders.show', $shipment->order->id),
            ]
        ];

        $snapToken = Snap::getSnapToken($params);

        $payment = Payment::create([
            'shipment_id' => $shipment->id,
            'amount' => $shipment->shipping_cost,
            'payment_method' => 'midtrans',
            'payment_status' => 'pending',
            'payment_reference' => $transactionId,
            'snap_token' => $snapToken,
        ]);

   } else {

    if (!$payment->snap_token || $payment->payment_status === 'failed') {

        $transactionId = 'TRX-' . strtoupper(uniqid());

        $params = [
            'transaction_details' => [
                'order_id' => $transactionId,
                'gross_amount' => round($shipment->shipping_cost),
            ],
            'customer_details' => [
                'first_name' => $shipment->order->recipient_name,
                'email' => Auth::user()->email,
                'phone' => $shipment->order->recipient_phone,
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        $payment->update([
            'payment_reference' => $transactionId,
            'snap_token' => $snapToken,
            'payment_status' => 'pending'
        ]);

    } else {
        $snapToken = $payment->snap_token;
    }
}

    return view('payments.checkout', [
        'shipment' => $shipment,
        'payment' => $payment,
        'snapToken' => $snapToken,
        'clientKey' => config('services.midtrans.client_key'),
        'errorMessage' => null,
    ]);
}
  public function notification(Request $request)
{
    \Log::info('Midtrans webhook:', $request->all());

    $orderId = $request->input('order_id');
    $status = $request->input('transaction_status');

    $payment = Payment::where('payment_reference', $orderId)->first();

    if (!$payment) {
        return response()->json(['message' => 'Payment not found'], 404);
    }

    if (in_array($status, ['capture', 'settlement'])) {
        $paymentStatus = 'completed';
        $paymentDate = now();
    } elseif ($status === 'pending') {
        $paymentStatus = 'pending';
        $paymentDate = null;
    } else {
        $paymentStatus = 'failed';
        $paymentDate = null;
    }

    $payment->update([
        'payment_status' => $paymentStatus,
        'payment_date' => $paymentDate,
        'notes' => 'Midtrans: ' . $status,
    ]);

    if ($paymentStatus === 'completed') {
        $payment->shipment->order->update([
            'payment_status' => 'paid'
        ]);
    }

    return response()->json(['status' => 'ok']);
}

    public function show(Payment $payment)
    {
        $payment->load('shipment.order');

        if ($payment->shipment->order->customer_id !== Auth::id()) {
            abort(403);
        }

        return view('payments.show', compact('payment'));
    }
}
