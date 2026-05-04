<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Riwayat Order - TransGo</title>
  <meta name="description" content="Riwayat pesanan dan pengiriman TransGo.">
  <meta name="keywords" content="TransGo, riwayat, order, pengiriman, tracking">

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
    .order-history-section {
      padding: 7rem 0 3rem;
    }
    .admin-card {
      border-radius: 1rem;
      box-shadow: 0 20px 45px rgba(15, 23, 42, 0.06);
      border: none;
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
          <li><a href="{{ route('orders.index') }}" class="active">Riwayat</a></li>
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
    <section class="section order-history-section">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
              <div>
                <h2 class="mb-0">Riwayat Order</h2>
                <p class="text-muted mb-0">Lihat semua pesanan dan status pengiriman Anda.</p>
              </div>
              <a href="{{ route('orders.create') }}" class="btn btn-primary" style="background: #ff6200; border: none;">
                <i class="bi bi-plus-circle"></i> Pengiriman Baru
              </a>
            </div>

            <div class="card admin-card">
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-hover">
                    <thead>
                      <tr>
                        <th>No. Order</th>
                        <th>Tanggal</th>
                        <th>Asal</th>
                        <th>Tujuan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($orders ?? [] as $order)
                        @php
                          $shipment = $order->shipments->first();
                        @endphp
                        <tr>
                          <td>{{ $order->order_number }}</td>
                          <td>{{ $order->order_date->format('d/m/Y') }}</td>
                          <td>{{ $order->origin_city }}</td>
                          <td>{{ $order->destination_city }}</td>
                          <td>
                            <span class="badge bg-{{ $shipment->status == 'delivered' ? 'success' : ($shipment->status == 'in_transit' ? 'warning' : 'secondary') }}">
                              {{ ucfirst(str_replace('_', ' ', $shipment->status ?? 'pending')) }}
                            </span>
                          </td>
                          <td>
                            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                          </td>
                        </tr>
                      @empty
                        <tr>
                          <td colspan="6" class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-2x mb-3"></i><br>
                            Belum ada order.
                          </td>
                        </tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>
              </div>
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