<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout Pembayaran - TransGo</title>
  <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
  <style>
    body { padding-top: 90px; font-family: 'Roboto', sans-serif; }
    .payment-card { border-radius: 1rem; box-shadow: 0 24px 70px rgba(15, 23, 42, 0.12); }
    .badge-status { padding: .55rem 1rem; border-radius: 999px; font-weight: 600; }
    .btn-primary { background: #ff6200; border: none; }
    .btn-primary:hover { background: #e55a00; }
    .text-muted-small { font-size: .95rem; color: #6c757d; }
  </style>
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="mb-4">
          <a href="{{ route('orders.show', $shipment->order->id) }}" class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left"></i> Kembali ke Detail Order
          </a>
        </div>

        <div class="card payment-card p-4 mb-4">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
              <h2 class="h4 mb-1">Checkout Pembayaran</h2>
              <p class="text-muted-small mb-0">Gunakan Midtrans untuk membayar pengiriman Anda secara online.</p>
            </div>
            <span class="badge badge-status bg-warning text-dark">{{ strtoupper($payment->payment_status) }}</span>
          </div>

          @if($errorMessage)
            <div class="alert alert-info">{{ $errorMessage }}</div>
          @endif

          <dl class="row mb-4">
            <dt class="col-sm-5">No. Order</dt>
            <dd class="col-sm-7">{{ $shipment->order->order_number }}</dd>

            <dt class="col-sm-5">No. Shipment</dt>
            <dd class="col-sm-7">{{ $shipment->shipment_number }}</dd>

            <dt class="col-sm-5">Tujuan</dt>
            <dd class="col-sm-7">{{ $shipment->destination_city }}</dd>

            <dt class="col-sm-5">Total Bayar</dt>
            <dd class="col-sm-7">Rp {{ number_format($shipment->shipping_cost, 0, ',', '.') }}</dd>

            <dt class="col-sm-5">Metode</dt>
            <dd class="col-sm-7">Midtrans Online</dd>
          </dl>

          <div class="alert alert-light mb-4">
            <strong>Catatan:</strong> Anda akan diarahkan ke halaman pembayaran Midtrans. Jika transaksi berhasil, status pembayaran akan otomatis diperbarui.
          </div>

         <div class="d-grid gap-3">
    @if($payment->payment_status !== 'completed' && $snapToken)
    <button id="payButton" class="btn btn-primary btn-lg">
      Bayar Sekarang
    </button>
  @else
    <button class="btn btn-primary btn-lg" disabled>
      Bayar Sekarang
    </button>
  @endif

  <a href="{{ route('payments.show', $payment->id) }}" class="btn btn-outline-secondary">
    Lihat Status Pembayaran
  </a>
</div>
          @if(!$snapToken)
            <div class="alert alert-warning mt-3">Pembayaran ini sedang diproses. Silakan cek status pembayaran.</div>
          @endif
          
        </div>
      </div>
    </div>
  </div>

@if($snapToken)
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ $clientKey }}"></script>

<script>
    document.getElementById('payButton')?.addEventListener('click', function () {
    window.snap.pay('{{ $snapToken }}', {
        onSuccess: function(result){
            alert("Pembayaran berhasil!");
            window.location.href = "/payments/{{ $payment->id }}";
        },
        onPending: function(result){
            alert("Pembayaran pending!");
            window.location.href = "/payments/{{ $payment->id }}";
        },
        onError: function(result){
            alert("Pembayaran gagal!");
        },
        onClose: function(){
            alert("Kamu menutup pembayaran tanpa menyelesaikannya");
        }
    });
});
</script>
@endif
</body>
</html>
