<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Detail Pengiriman - TransGo</title>
  <meta name="description" content="Detail dan tracking pengiriman TransGo.">
  <meta name="keywords" content="TransGo, detail, tracking, pengiriman">

  <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
  <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">

  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">

  <style>
    body {
      padding-top: 100px;
    }
    .header {
      background: #ffffff;
      box-shadow: 0 14px 45px rgba(0, 0, 0, 0.08);
      border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }
    .header .logo .sitename,
    .header .navmenu a,
    .header .btn-getstarted,
    .header .guest-button,
    .header .profile-pill {
      color: #0d2f5d !important;
    }
    .header .navmenu .active,
    .header .navmenu li:hover>a {
      color: #ff6200 !important;
    }
    .header .profile-pill {
      min-height: 52px;
      border-radius: 999px;
      border: 1px solid rgba(13, 110, 253, .12);
      background: #ffffff;
      box-shadow: 0 10px 30px rgba(15, 23, 42, .08);
    }
    .header .guest-button {
      min-height: 52px;
      border-radius: 999px;
      padding: 0.75rem 1.4rem;
      border-width: 1.5px;
    }
    .header .profile-avatar {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      background: #0c2f7b;
      color: #ffffff;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      text-transform: uppercase;
    }
    .header .profile-pill small {
      color: #6c757d;
      font-size: .78rem;
    }
    .order-detail-section {
      padding: 7rem 0 3rem;
    }
    .admin-card {
      border-radius: 1rem;
      box-shadow: 0 20px 45px rgba(15, 23, 42, 0.06);
      border: none;
    }
    .detail-label {
      font-weight: 600;
      color: #0d2f5d;
      font-size: 0.9rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .detail-value {
      color: #333;
      font-size: 1rem;
      margin-bottom: 1rem;
    }
    .status-badge {
      display: inline-block;
      padding: 0.5rem 1.5rem;
      border-radius: 2rem;
      font-weight: 600;
      font-size: 0.9rem;
    }
    .timeline {
      position: relative;
      padding: 0;
    }
    .timeline-item {
      position: relative;
      margin-bottom: 2rem;
      padding-left: 50px;
    }
    .timeline-item::before {
      content: "";
      position: absolute;
      left: 10px;
      top: 0;
      width: 20px;
      height: 20px;
      border-radius: 50%;
      background: #ff6200;
      border: 3px solid #fff;
      box-shadow: 0 0 0 2px #ff6200;
    }
    .timeline-item:not(:last-child)::after {
      content: "";
      position: absolute;
      left: 19px;
      top: 20px;
      width: 2px;
      height: 60px;
      background: #e0e6ed;
    }
    .timeline-item.completed::before {
      background: #28a745;
      box-shadow: 0 0 0 2px #28a745;
    }
    .timeline-time {
      font-size: 0.85rem;
      color: #666;
      margin-bottom: 0.25rem;
    }
    .timeline-title {
      font-weight: 600;
      color: #0d2f5d;
      margin-bottom: 0.25rem;
    }
    .timeline-desc {
      font-size: 0.9rem;
      color: #666;
    }
    .btn-action {
      background: #ff6200;
      color: white;
      padding: 0.5rem 1.5rem;
      text-decoration: none;
      border-radius: 0.5rem;
      display: inline-block;
      font-weight: 500;
    }
    .btn-action:hover {
      background: #e55a00;
      color: white;
      text-decoration: none;
    }
  </style>
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="{{ url('/') }}" class="logo d-flex align-items-center me-auto">
        <span class="logo-icon">T</span>
        <h1 class="sitename">TransGo</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="{{ url('/') }}">Home</a></li>
          <li><a href="#about">About</a></li>
          <li><a href="#services">Services</a></li>
          <li><a href="#pricing">Pricing</a></li>
          <li><a href="#faq">FAQ</a></li>
          <li><a href="#contact">Contact</a></li>
          <li><a href="{{ route('orders.index') }}">Riwayat</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      @guest
        <a class="btn btn-outline-primary guest-button ms-3" href="{{ route('login') }}">
          <i class="bi bi-box-arrow-in-right me-2"></i>Login
        </a>
      @else
        <div class="dropdown ms-3">
          <button class="btn profile-pill dropdown-toggle d-flex align-items-center gap-3" type="button" id="accountDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="profile-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
            <span class="text-start">
              <strong class="d-block mb-0">{{ auth()->user()->name }}</strong>
              <small>{{ ucfirst(auth()->user()->role) }}</small>
            </span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="accountDropdown">
            <li><a class="dropdown-item" href="{{ route('account.info') }}">Info Akun</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="dropdown-item text-danger">Logout</button>
              </form>
            </li>
          </ul>
        </div>
      @endguest

    </div>
  </header>

  <main class="main">
    <section class="section order-detail-section">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-10">
            <div class="mb-4">
              <a href="{{ route('orders.index') }}" class="text-decoration-none text-muted">
                <i class="bi bi-arrow-left"></i> Kembali ke Riwayat
              </a>
            </div>

            <!-- Header dengan No Order dan Status -->
            <div class="card admin-card mb-4">
              <div class="card-body p-4">
                <div class="row align-items-center">
                  <div class="col-md-6">
                    <h3 class="mb-0">{{ $order->order_number }}</h3>
                    <p class="text-muted mb-0">Dibuat {{ $order->order_date->format('d M Y, H:i') }}</p>
                  </div>
                  <div class="col-md-6 text-md-end">
                    @php
                      $shipment = $order->shipments->first();
                      $payment = $shipment->payments->sortByDesc('created_at')->first();
                    @endphp
                    <span class="status-badge bg-{{ $shipment->status == 'delivered' ? 'success' : ($shipment->status == 'in_transit' ? 'warning' : 'secondary') }}">
                      {{ ucfirst(str_replace('_', ' ', $shipment->status ?? 'pending')) }}
                    </span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Informasi Pengiriman -->
            <div class="card admin-card mb-4">
              <div class="card-body p-4">
                <h5 class="mb-4">Informasi Pengiriman</h5>
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-4">
                      <p class="detail-label"><i class="bi bi-geo-alt-fill"></i> Kota Asal</p>
                      <p class="detail-value">{{ $order->origin_city }}</p>
                    </div>
                    <div class="mb-4">
                      <p class="detail-label"><i class="bi bi-person-fill"></i> Penerima</p>
                      <p class="detail-value">{{ $order->recipient_name }}<br>
                      <span class="text-muted" style="font-size: 0.9rem;">{{ $order->recipient_phone }}</span></p>
                    </div>
                    <div>
                      <p class="detail-label"><i class="bi bi-box-fill"></i> Deskripsi Barang</p>
                      <p class="detail-value">{{ $order->items_description }}</p>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-4">
                      <p class="detail-label"><i class="bi bi-geo-alt-fill"></i> Kota Tujuan</p>
                      <p class="detail-value">{{ $order->destination_city }}</p>
                    </div>
                    <div class="mb-4">
                      <p class="detail-label"><i class="bi bi-map"></i> Alamat Penerima</p>
                      <p class="detail-value">{{ $order->recipient_address }}</p>
                    </div>
                    <div>
                      <p class="detail-label"><i class="bi bi-cash"></i> Total Biaya</p>
                      <p class="detail-value">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="card admin-card mb-4">
              <div class="card-body p-4">
                <h5 class="mb-4">Detail Pembayaran</h5>
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <p class="detail-label">Status Pembayaran</p>
                    <p class="detail-value">{{ $payment? ucfirst($payment->payment_status) : 'Belum Dibayar' }}</p>
                  </div>
                  <div class="col-md-6 mb-3">
                    <p class="detail-label">Total Tagihan</p>
                    <p class="detail-value">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                  </div>
                </div>
                @if(!$payment || $payment->payment_status !== 'completed')
                  <a href="{{ route('payments.checkout', $shipment->id) }}" class="btn-action">Bayar Sekarang</a>
                @else
                  <div class="alert alert-success mb-0">Pembayaran sudah diterima. Terima kasih.</div>
                @endif
              </div>
            </div>

            <!-- Timeline Tracking -->
            <div class="card admin-card">
              <div class="card-body p-4">
                <h5 class="mb-4">Tracking Pengiriman</h5>
                <div class="timeline">
                  @if($shipment && $shipment->trackings->count() > 0)
                    @foreach($shipment->trackings as $track)
                      <div class="timeline-item {{ in_array($track->status, ['delivered', 'arrived']) ? 'completed' : '' }}">
                        <div class="timeline-time">{{ $track->tracked_at->format('d M Y, H:i') }}</div>
                        <div class="timeline-title">{{ ucfirst(str_replace('_', ' ', $track->status)) }}</div>
                        <div class="timeline-desc">{{ $track->location ?? 'Lokasi tidak tersedia' }}<br>{{ $track->notes }}</div>
                      </div>
                    @endforeach
                  @else
                    <div class="timeline-item">
                      <div class="timeline-time">{{ $order->order_date->format('d M Y, H:i') }}</div>
                      <div class="timeline-title">Pesanan Dibuat</div>
                      <div class="timeline-desc">Pesanan Anda telah berhasil dibuat dan menunggu pickup</div>
                    </div>
                  @endif
                </div>
              </div>
            </div>

            <div class="text-center mt-4">
              <a href="{{ route('orders.index') }}" class="btn-action">Kembali ke Riwayat</a>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer py-4 mt-auto bg-light">
    <div class="container text-center">
      <p class="mb-0">&copy; {{ date('Y') }} TransGo. Designed for customer use.</p>
    </div>
  </footer>

  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
