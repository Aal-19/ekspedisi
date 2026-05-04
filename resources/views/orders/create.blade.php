<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Pengiriman Baru - TransGo</title>
  <meta name="description" content="Buat pengiriman baru di TransGo.">
  <meta name="keywords" content="TransGo, pengiriman baru, order, tracking">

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
    .header .btn-getstarted {
      color: #0d2f5d !important;
    }
    .header .navmenu .active,
    .header .navmenu li:hover>a {
      color: #ff6200 !important;
    }
    .order-create-section {
      padding: 7rem 0 3rem;
    }
    .admin-card {
      border-radius: 1rem;
      box-shadow: 0 20px 45px rgba(15, 23, 42, 0.06);
      border: none;
    }
    .form-group label {
      font-weight: 500;
      color: #0d2f5d;
      margin-bottom: 0.5rem;
    }
    .form-control {
      border-color: #e0e6ed;
    }
    .form-control:focus {
      border-color: #ff6200;
      box-shadow: 0 0 0 0.2rem rgba(255, 98, 0, 0.15);
    }
    .btn-submit {
      background: #ff6200;
      color: white;
      padding: 0.75rem 2rem;
      font-weight: 500;
      border: none;
    }
    .btn-submit:hover {
      background: #e55a00;
      color: white;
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
    <section class="section order-create-section">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <h2 class="text-center mb-4">Pengiriman Baru</h2>
            <p class="text-center text-muted mb-5">Isi form di bawah untuk membuat pesanan pengiriman baru.</p>

            <div class="card admin-card">
              <div class="card-body p-4">
                <form action="{{ route('orders.store') }}" method="POST">
                  @csrf

                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group mb-3">
                        <label for="origin_city">Kota Asal</label>
                        <input type="text" class="form-control" id="origin_city" name="origin_city" placeholder="Jakarta" required>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group mb-3">
                        <label for="destination_city">Kota Tujuan</label>
                        <input type="text" class="form-control" id="destination_city" name="destination_city" placeholder="Surabaya" required>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group mb-3">
                        <label for="recipient_name">Nama Penerima</label>
                        <input type="text" class="form-control" id="recipient_name" name="recipient_name" placeholder="Nama Penerima" required>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group mb-3">
                        <label for="recipient_phone">Telepon Penerima</label>
                        <input type="tel" class="form-control" id="recipient_phone" name="recipient_phone" placeholder="08xxxxxxxxxx" required>
                      </div>
                    </div>
                  </div>

                  <div class="form-group mb-3">
                    <label for="recipient_address">Alamat Penerima</label>
                    <textarea class="form-control" id="recipient_address" name="recipient_address" rows="2" placeholder="Masukkan alamat lengkap" required></textarea>
                  </div>

                  <div class="form-group mb-3">
                    <label for="items_description">Deskripsi Barang</label>
                    <textarea class="form-control" id="items_description" name="items_description" rows="3" placeholder="Jelaskan barang yang akan dikirim" required></textarea>
                  </div>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group mb-3">
                        <label for="weight">Berat (kg)</label>
                        <input type="number" class="form-control" id="weight" name="weight" step="0.1" placeholder="0" required>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group mb-3">
                        <label for="service_type">Tipe Layanan</label>
                        <select class="form-control" id="service_type" name="service_type" required>
                          <option value="">Pilih layanan</option>
                          <option value="regular">Regular (3-5 hari)</option>
                          <option value="express">Express (1-2 hari)</option>
                          <option value="same_day">Same Day</option>
                        </select>
                      </div>
                    </div>
                  </div>

                  <div class="d-flex gap-2 justify-content-center mt-4">
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-submit">Buat Pengiriman</button>
                  </div>
                </form>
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
