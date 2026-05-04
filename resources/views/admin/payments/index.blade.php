<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="TransGo Admin Payments">
    <meta name="author" content="TransGo">

    <title>TransGo Admin - Payments</title>

    <link href="{{ asset('assets/vendor/adminkit/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { background: #eff5ff; color: #0a1f4d; }
        .sidebar, .navbar-bg { background: #0c2f7b !important; }
        .sidebar .sidebar-link, .sidebar .sidebar-header, .navbar .nav-link, .navbar .nav-icon { color: #fff !important; }
        .sidebar .sidebar-link.active, .sidebar .sidebar-link:hover, .navbar .nav-link:hover, .navbar .nav-icon:hover { color: #ff7f00 !important; }
        .sidebar-brand { font-family: var(--heading-font); font-size: 1.25rem; color: #fff; }
        .sidebar-brand .logo-icon { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 50%; background: #ff7f00; color: #fff; font-weight: 700; margin-right: .5rem; }
        .footer, .footer a { color: #fff !important; }
        .footer { background: #0c2f7b; }
        .card, .card-header { border-radius: 1rem; }
        .card-header { background: #f7f9fc; color: #0c2f7b; font-weight: 700; }
        .btn-primary { background: #ff7f00; border-color: #ff7f00; }
        .btn-primary:hover { background: #e26f00; border-color: #e26f00; }
        .dropdown-menu { min-width: 220px; }
        .dropdown-item-text { white-space: normal; }
        .navbar .avatar { background: #ff7f00; color: #fff; }
        .navbar .profile-pill { border-radius: .95rem; border: 1px solid rgba(255,255,255,.15); background: rgba(255,255,255,.12); color: #ffffff; padding: .6rem 1rem; min-height: 52px; box-shadow: 0 18px 40px rgba(0,0,0,.10); transition: background .2s ease; }
        .navbar .profile-pill:hover { background: rgba(255,255,255,.18); }
        .navbar .profile-avatar { width: 42px; height: 42px; border-radius: 50%; background: #ff7f00; color: #ffffff; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; text-transform: uppercase; }
        .navbar .profile-pill small { display: block; color: rgba(255,255,255,.75); font-size: .78rem; }
    </style>
</head>

<body>
    <div class="wrapper">
        <nav id="sidebar" class="sidebar js-sidebar">
            <div class="sidebar-content js-simplebar">
                <a class="sidebar-brand d-flex align-items-center" href="{{ route('admin.dashboard') }}">
                    <span class="logo-icon">T</span>
                    <span class="align-middle">TransGo</span>
                </a>

	            <ul class="sidebar-nav">
					<li class="sidebar-header">Pages</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="{{ route('admin.dashboard') }}">
							<i class="align-middle" data-feather="sliders"></i> <span class="align-middle">Dashboard</span>
						</a>
					</li>

					@if(Auth::user()->hasRole('admin,manager,kasir'))
						<li class="sidebar-item">
							<a class="sidebar-link" href="{{ route('admin.orders.index') }}">
								<i class="align-middle" data-feather="shopping-cart"></i>
								<span class="align-middle">Orders</span>
							</a>
						</li>

							<li class="sidebar-item active">
                        <a class="sidebar-link" href="{{ route('admin.payments.index') }}">
                            <i class="align-middle" data-feather="credit-card"></i> <span class="align-middle">Payments</span>
                        </a>
                    </li>
					@endif

					@if(Auth::user()->hasRole('admin,manager,kurir'))
						<li class="sidebar-item">
							<a class="sidebar-link" href="{{ route('admin.shipments.index') }}">
								<i class="align-middle" data-feather="truck"></i>
								<span class="align-middle">Shipments</span>
							</a>
						</li>
						<li class="sidebar-item">
							<a class="sidebar-link" href="{{ route('admin.vehicles.index') }}">
								<i class="align-middle" data-feather="truck"></i>
								<span class="align-middle">Vehicles</span>
							</a>
						</li>
					@endif
				</ul>
			</div>
		</nav>

        <div class="main">
            <nav class="navbar navbar-expand navbar-light navbar-bg">
                <a class="sidebar-toggle js-sidebar-toggle"><i class="hamburger align-self-center"></i></a>
                <div class="navbar-collapse collapse">
                    <ul class="navbar-nav navbar-align">
                        <li class="nav-item dropdown">
                            <a class="nav-icon dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <div class="position-relative">
                                    <i class="align-middle" data-feather="bell"></i>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-none d-sm-inline-flex align-items-center gap-2 profile-pill" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="profile-avatar">{{ strtoupper(substr(Auth::user()->name,0,2)) }}</span>
                                <span class="text-white text-start"><strong class="d-block mb-0">{{ Auth::user()->name }}</strong><small>{{ ucfirst(Auth::user()->role) }}</small></span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end p-3">
                                <div class="dropdown-item-text text-dark mb-2"><div><strong>{{ Auth::user()->name }}</strong></div><div class="small text-muted">{{ Auth::user()->email }}</div><div class="small text-muted">Role: {{ ucfirst(Auth::user()->role) }}</div></div>
                                <div class="dropdown-divider"></div>
                                <form method="POST" action="{{ route('logout') }}" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger"><i class="align-middle me-1" data-feather="log-out"></i> Logout</button>
                                </form>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>

            <main class="content">
                <div class="container-fluid p-0">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                        <div>
                            <h1 class="h3 mb-1"><strong>Payments</strong> Management</h1>
                            <p class="text-muted mb-0">Pantau dan kelola transaksi pembayaran pelanggan.</p>
                        </div>
                        <a href="{{ route('admin.payments.create') }}" class="btn btn-primary">Create Payment</a>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <div class="card">
                        <div class="card-header"><h5 class="card-title mb-0">Payment Records</h5></div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Shipment</th>
                                            <th>Order</th>
                                            <th>Amount</th>
                                            <th>Method</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($payments as $payment)
                                            <tr>
                                                <td>{{ $payment->id }}</td>
                                                <td>#{{ $payment->shipment->shipment_number ?? '-' }}</td>
                                                <td>#{{ $payment->shipment->order->id ?? '-' }}</td>
                                                <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                                <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                                                <td>{{ ucfirst($payment->payment_status) }}</td>
                                                <td>{{ $payment->payment_date ? $payment->payment_date->format('Y-m-d H:i') : '-' }}</td>
                                                <td><a href="{{ route('admin.payments.show', $payment->id) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="8" class="text-center">No payments found.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-3">{{ $payments->links() }}</div>
                        </div>
                    </div>
                </div>
            </main>

            <footer class="footer">
                <div class="container-fluid">
                    <div class="row text-muted">
                        <div class="col-6 text-start"><p class="mb-0">&copy; TransGo</p></div>
                        <div class="col-6 text-end"><ul class="list-inline mb-0"><li class="list-inline-item"><a class="text-muted" href="#">Support</a></li></ul></div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="{{ asset('assets/vendor/adminkit/js/app.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>

</html>
