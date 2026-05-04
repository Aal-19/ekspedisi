<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="Responsive Admin &amp; Dashboard Template based on Bootstrap 5">
	<meta name="author" content="AdminKit">
	<meta name="keywords" content="adminkit, bootstrap, bootstrap 5, admin, dashboard, template, responsive, css, sass, html, theme, front-end, ui kit, web">

	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link rel="shortcut icon" href="{{ asset('assets/img/favicon.png') }}" />

	<link rel="canonical" href="https://demo-basic.adminkit.io/" />

	<title>TransGo Admin - Dashboard</title>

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
		.navbar .profile-pill {
			border-radius: .95rem;
			border: 1px solid rgba(255,255,255,.15);
			background: rgba(255,255,255,.12);
			color: #ffffff;
			padding: .6rem 1rem;
			min-height: 52px;
			box-shadow: 0 18px 40px rgba(0,0,0,.10);
			transition: background .2s ease;
		}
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

					<li class="sidebar-item active">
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

							<li class="sidebar-item">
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
							<a class="nav-icon dropdown-toggle" href="#" id="alertsDropdown" data-bs-toggle="dropdown">
								<div class="position-relative">
									<i class="align-middle" data-feather="bell"></i>
									<span class="indicator">4</span>
								</div>
							</a>
							<div class="dropdown-menu dropdown-menu-lg dropdown-menu-end py-0" aria-labelledby="alertsDropdown">
								<div class="dropdown-menu-header">4 New Notifications</div>
								<div class="list-group">
									<a href="#" class="list-group-item">
										<div class="row g-0 align-items-center">
											<div class="col-2"><i class="text-danger" data-feather="alert-circle"></i></div>
											<div class="col-10"><div class="text-dark">Update completed</div><div class="text-muted small mt-1">Restart server 12 to complete the update.</div><div class="text-muted small mt-1">30m ago</div></div>
										</div>
									</a>
									<a href="#" class="list-group-item">
										<div class="row g-0 align-items-center">
											<div class="col-2"><i class="text-warning" data-feather="bell"></i></div>
											<div class="col-10"><div class="text-dark">Lorem ipsum</div><div class="text-muted small mt-1">Aliquam ex eros, imperdiet vulputate hendrerit et.</div><div class="text-muted small mt-1">2h ago</div></div>
										</div>
									</a>
									<a href="#" class="list-group-item">
										<div class="row g-0 align-items-center">
											<div class="col-2"><i class="text-primary" data-feather="home"></i></div>
											<div class="col-10"><div class="text-dark">Login from 192.186.1.8</div><div class="text-muted small mt-1">5h ago</div></div>
										</div>
									</a>
									<a href="#" class="list-group-item">
										<div class="row g-0 align-items-center">
											<div class="col-2"><i class="text-success" data-feather="user-plus"></i></div>
											<div class="col-10"><div class="text-dark">New connection</div><div class="text-muted small mt-1">Christina accepted your request.</div><div class="text-muted small mt-1">14h ago</div></div>
										</div>
									</a>
								</div>
								<div class="dropdown-menu-footer"><a href="#" class="text-muted">Show all notifications</a></div>
							</div>
						</li>
						<li class="nav-item dropdown">
							<a class="nav-icon dropdown-toggle" href="#" id="messagesDropdown" data-bs-toggle="dropdown">
								<div class="position-relative"><i class="align-middle" data-feather="message-square"></i></div>
							</a>
							<div class="dropdown-menu dropdown-menu-lg dropdown-menu-end py-0" aria-labelledby="messagesDropdown">
								<div class="dropdown-menu-header"><div class="position-relative">4 New Messages</div></div>
								<div class="list-group">
									<a href="#" class="list-group-item">
										<div class="row g-0 align-items-center">
											<div class="col-2"><img src="img/avatars/avatar-5.jpg" class="avatar img-fluid rounded-circle" alt="Vanessa Tucker"></div>
											<div class="col-10 ps-2"><div class="text-dark">Vanessa Tucker</div><div class="text-muted small mt-1">Nam pretium turpis et arcu. Duis arcu tortor.</div><div class="text-muted small mt-1">15m ago</div></div>
										</div>
									</a>
									<a href="#" class="list-group-item">
										<div class="row g-0 align-items-center">
											<div class="col-2"><img src="img/avatars/avatar-2.jpg" class="avatar img-fluid rounded-circle" alt="William Harris"></div>
											<div class="col-10 ps-2"><div class="text-dark">William Harris</div><div class="text-muted small mt-1">Curabitur ligula sapien euismod vitae.</div><div class="text-muted small mt-1">2h ago</div></div>
										</div>
									</a>
									<a href="#" class="list-group-item">
										<div class="row g-0 align-items-center">
											<div class="col-2"><img src="img/avatars/avatar-4.jpg" class="avatar img-fluid rounded-circle" alt="Christina Mason"></div>
											<div class="col-10 ps-2"><div class="text-dark">Christina Mason</div><div class="text-muted small mt-1">Pellentesque auctor neque nec urna.</div><div class="text-muted small mt-1">4h ago</div></div>
										</div>
									</a>
									<a href="#" class="list-group-item">
										<div class="row g-0 align-items-center">
											<div class="col-2"><img src="img/avatars/avatar-3.jpg" class="avatar img-fluid rounded-circle" alt="Sharon Lessman"></div>
											<div class="col-10 ps-2"><div class="text-dark">Sharon Lessman</div><div class="text-muted small mt-1">Aenean tellus metus, bibendum sed, posuere ac, mattis non.</div><div class="text-muted small mt-1">5h ago</div></div>
										</div>
									</a>
								</div>
								<div class="dropdown-menu-footer"><a href="#" class="text-muted">Show all messages</a></div>
							</div>
						</li>
						<li class="nav-item dropdown">
							<a class="nav-icon dropdown-toggle d-inline-block d-sm-none" href="#" data-bs-toggle="dropdown"><i class="align-middle" data-feather="settings"></i></a>

							<a class="nav-link dropdown-toggle d-none d-sm-inline-flex align-items-center gap-2 profile-pill" href="#" data-bs-toggle="dropdown" aria-expanded="false">
								<span class="profile-avatar">{{ strtoupper(substr(Auth::user()->name,0,2)) }}</span>
								<span class="text-white text-start"><strong class="d-block mb-0">{{ Auth::user()->name }}</strong><small>{{ ucfirst(Auth::user()->role) }}</small></span>
							</a>
							<div class="dropdown-menu dropdown-menu-end p-3">
								<div class="dropdown-item-text text-dark mb-2"><div><strong>{{ Auth::user()->name }}</strong></div><div class="small text-muted">{{ Auth::user()->email }}</div><div class="small text-muted">Role: {{ ucfirst(Auth::user()->role) }}</div></div>
								<div class="dropdown-divider"></div>
								<form method="POST" action="{{ route('logout') }}" class="m-0">
									@csrf
									<a class="dropdown-item" href="{{ route('account.info') }}"><i class="align-middle me-1" data-feather="user"></i> Info Akun</a>
									<div class="dropdown-divider"></div>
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
							<h1 class="h3 mb-1"><strong>Analytics</strong> Dashboard</h1>
							<p class="text-muted mb-0">Ringkasan operasional dengan data nyata dari database.</p>
						</div>
						<div>
							<span class="badge bg-info text-white px-3 py-2">Role: {{ ucfirst($userRole) }}</span>
						</div>
					</div>

					<div class="row g-3 mb-4">
						@foreach($statCards as $card)
							<div class="col-sm-6 col-xl-3">
								<div class="card h-100">
									<div class="card-body">
										<div class="d-flex align-items-center justify-content-between mb-3">
											<div>
												<h5 class="card-title mb-0">{{ $card['title'] }}</h5>
												<small class="text-muted">{{ $card['description'] }}</small>
											</div>
											<div class="stat text-primary"><i class="align-middle" data-feather="{{ $card['icon'] }}"></i></div>
										</div>
										@if($card['format'] === 'currency')
											<h2 class="mb-0">Rp {{ number_format($card['value'], 0, ',', '.') }}</h2>
										@else
											<h2 class="mb-0">{{ number_format($card['value']) }}</h2>
										@endif
									</div>
								</div>
							</div>
						@endforeach
					</div>

					<div class="row g-3 mb-4">
						<div class="col-xl-7">
							<div class="card h-100">
								<div class="card-header"><h5 class="card-title mb-0">Monthly Revenue</h5></div>
								<div class="card-body p-0">
									<table class="table mb-0">
										<thead>
											<tr>
												<th>Bulan</th>
												<th class="text-end">Revenue (Ribu Rp)</th>
											</tr>
										</thead>
										<tbody>
											@foreach($charts['monthly_labels'] as $index => $label)
												<tr>
													<td>{{ $label }}</td>
													<td class="text-end"><strong>{{ number_format($charts['monthly_revenue'][$index], 0, ',', '.') }}</strong></td>
												</tr>
											@endforeach
										</tbody>
									</table>
								</div>
							</div>
						</div>
						<div class="col-xl-5">
							<div class="card h-100 mb-3">
								<div class="card-header"><h5 class="card-title mb-0">Vehicle Status</h5></div>
								<div class="card-body d-flex align-items-center justify-content-center"><canvas id="chartjs-dashboard-pie" style="max-width: 220px; max-height: 220px;"></canvas></div>
							</div>
							<div class="card h-100">
								<div class="card-header"><h5 class="card-title mb-0">Payment Summary</h5></div>
								<div class="card-body">
									<ul class="list-group list-group-flush">
										<li class="list-group-item d-flex justify-content-between align-items-center px-0"><span>Pending</span><strong>{{ number_format($stats['pending_payments']) }}</strong></li>
										<li class="list-group-item d-flex justify-content-between align-items-center px-0"><span>Completed</span><strong>{{ number_format($stats['completed_payments']) }}</strong></li>
										<li class="list-group-item d-flex justify-content-between align-items-center px-0"><span>Failed</span><strong>{{ number_format($stats['failed_payments']) }}</strong></li>
									</ul>
								</div>
							</div>
						</div>
					</div>

					<div class="row g-3">
						<div class="col-lg-4">
							<div class="card h-100">
								<div class="card-header"><h5 class="card-title mb-0">Shipment Status Breakdown</h5></div>
								<div class="card-body p-0">
									<table class="table mb-0">
										<thead><tr><th>Status</th><th class="text-end">Count</th></tr></thead>
										<tbody>
											@foreach($charts['shipment_status_labels'] as $index => $label)
												<tr><td>{{ ucfirst(str_replace('_', ' ', $label)) }}</td><td class="text-end">{{ number_format($charts['shipment_status_data'][$index] ?? 0) }}</td></tr>
											@endforeach
										</tbody>
									</table>
								</div>
							</div>
						</div>
						<div class="col-lg-4">
							<div class="card h-100">
								<div class="card-header"><h5 class="card-title mb-0">Vehicle Status Breakdown</h5></div>
								<div class="card-body p-0">
									<table class="table mb-0">
										<thead><tr><th>Status</th><th class="text-end">Count</th></tr></thead>
										<tbody>
											@foreach($charts['vehicle_status_labels'] as $index => $label)
												<tr><td>{{ ucfirst(str_replace('_', ' ', $label)) }}</td><td class="text-end">{{ number_format($charts['vehicle_status_data'][$index] ?? 0) }}</td></tr>
											@endforeach
										</tbody>
									</table>
								</div>
							</div>
						</div>
						<div class="col-lg-4">
							<div class="card h-100">
								<div class="card-header"><h5 class="card-title mb-0">Payment Status Breakdown</h5></div>
								<div class="card-body p-0">
									<table class="table mb-0">
										<thead><tr><th>Status</th><th class="text-end">Count</th></tr></thead>
										<tbody>
											@foreach($charts['payment_status_labels'] as $index => $label)
												<tr><td>{{ ucfirst(str_replace('_', ' ', $label)) }}</td><td class="text-end">{{ number_format($charts['payment_status_data'][$index] ?? 0) }}</td></tr>
											@endforeach
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
			</main>

			<footer class="footer">
				<div class="container-fluid">
					<div class="row text-muted">
						<div class="col-6 text-start">
							<p class="mb-0"><a class="text-muted" href="https://adminkit.io/" target="_blank"><strong>AdminKit</strong></a> - <a class="text-muted" href="https://adminkit.io/" target="_blank"><strong>Bootstrap Admin Template</strong></a> &copy;</p>
						</div>
						<div class="col-6 text-end">
							<ul class="list-inline">
								<li class="list-inline-item"><a class="text-muted" href="https://adminkit.io/" target="_blank">Support</a></li>
								<li class="list-inline-item"><a class="text-muted" href="https://adminkit.io/" target="_blank">Help Center</a></li>
								<li class="list-inline-item"><a class="text-muted" href="https://adminkit.io/" target="_blank">Privacy</a></li>
								<li class="list-inline-item"><a class="text-muted" href="https://adminkit.io/" target="_blank">Terms</a></li>
							</ul>
						</div>
					</div>
				</div>
			</footer>
		</div>
	</div>

	<script src="{{ asset('assets/vendor/adminkit/js/app.js') }}"></script>

	<script>
		document.addEventListener("DOMContentLoaded", function() {
			new Chart(document.getElementById("chartjs-dashboard-pie"), {
				type: "pie",
				data: {
					labels: @json($charts['vehicle_status_labels']),
					datasets: [{
						data: @json($charts['vehicle_status_data']),
						backgroundColor: [window.theme.primary, window.theme.success, window.theme.warning, window.theme.danger],
						borderWidth: 0
					}]
				},
				options: { responsive: true, maintainAspectRatio: false, legend: { display: false }, cutoutPercentage: 60 }
			});
		});
	</script>
</body>
</html>
