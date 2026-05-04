<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Status Pembayaran - TransGo</title>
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
          <a href="{{ route('orders.show', $payment->shipment->order->id) }}" class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left"></i> Kembali ke Detail Order
          </a>
        </div>

        <div class="card payment-card p-4 mb-4">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
              <h2 class="h4 mb-1">Status Pembayaran</h2>
              <p class="text-muted-small mb-0">Detail pembayaran untuk pengiriman Anda.</p>
            </div>
            <span class="badge badge-status bg-{{ $payment->payment_status === 'completed' ? 'success' : ($payment->payment_status === 'pending' ? 'warning text-dark' : 'danger') }}">
              {{ ucfirst($payment->payment_status) }}
            </span>
          </div>

          <dl class="row mb-4">
            <dt class="col-sm-5">Order</dt>
            <dd class="col-sm-7">{{ $payment->shipment->order->order_number }}</dd>

            <dt class="col-sm-5">Shipment</dt>
            <dd class="col-sm-7">{{ $payment->shipment->shipment_number }}</dd>

            <dt class="col-sm-5">Metode Pembayaran</dt>
            <dd class="col-sm-7">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</dd>

            <dt class="col-sm-5">Jumlah</dt>
            <dd class="col-sm-7">Rp {{ number_format($payment->amount, 0, ',', '.') }}</dd>

            <dt class="col-sm-5">Referensi</dt>
            <dd class="col-sm-7">{{ $payment->payment_reference ?? '-' }}</dd>

            <dt class="col-sm-5">Tanggal Pembayaran</dt>
            <dd class="col-sm-7">{{ $payment->payment_date ? $payment->payment_date->format('d M Y, H:i') : 'Belum tersedia' }}</dd>
          </dl>

          @if($payment->payment_status !== 'completed')
            <div class="alert alert-secondary">Jika pembayaran belum selesai, silakan kembali ke halaman checkout untuk menyelesaikan transaksi.</div>
          @else
            <div class="alert alert-success">Pembayaran Anda telah berhasil diproses. Terima kasih.</div>
          @endif

          <div class="d-grid gap-2">
            <a class="btn btn-primary" href="{{ route('orders.show', $payment->shipment->order->id) }}">Kembali ke Order</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
