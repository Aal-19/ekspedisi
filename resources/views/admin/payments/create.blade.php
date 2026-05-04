<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="TransGo Admin - Create Payment">
    <meta name="author" content="TransGo">

    <title>TransGo Admin - Create Payment</title>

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

            <main class="content">
                <div class="container-fluid p-0">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                        <div>
                            <h1 class="h3 mb-1"><strong>Create</strong> Payment</h1>
                            <p class="text-muted mb-0">Catat pembayaran customer secara manual di sini.</p>
                        </div>
                        <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary">Back to Payments</a>
                    </div>
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('admin.payments.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="card mb-3">
                                    <div class="card-header"><h5 class="card-title mb-0">Payment Details</h5></div>
                                    <div class="card-body">
                                        @if($shipment)
                                            <div class="alert alert-info">Payment akan dicatat untuk shipment <strong>#{{ $shipment->shipment_number }}</strong> dari order <strong>#{{ $shipment->order->id }}</strong>.</div>
                                            <input type="hidden" name="shipment_id" value="{{ $shipment->id }}">
                                            <div class="mb-3"><label class="form-label">Shipment</label><input type="text" class="form-control" value="#{{ $shipment->shipment_number }} - {{ $shipment->origin_city }} to {{ $shipment->destination_city }}" disabled></div>
                                            <div class="mb-3"><label class="form-label">Amount</label><input type="number" step="0.01" name="amount" class="form-control" value="{{ old('amount', $shipment->shipping_cost ?? '') }}"></div>
                                        @else
                                            <div class="mb-3">
                                                <label class="form-label">Shipment</label>
                                                <select name="shipment_id" class="form-select">
                                                    <option value="">Choose shipment</option>
                                                    @foreach($availableShipments as $item)
                                                        <option value="{{ $item->id }}" @selected(old('shipment_id') == $item->id)>
                                                            #{{ $item->shipment_number }} - Order #{{ $item->order->id }} ({{ $item->origin_city }} → {{ $item->destination_city }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-3"><label class="form-label">Amount</label><input type="number" step="0.01" name="amount" class="form-control" value="{{ old('amount') }}"></div>
                                        @endif
                                        <div class="mb-3">
                                            <label class="form-label">Payment Method</label>
                                            <select name="payment_method" class="form-select">
                                                @foreach($methods as $key => $label)
                                                    <option value="{{ $key }}" @selected(old('payment_method') == $key)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Status</label>
                                            <select name="payment_status" class="form-select">
                                                @foreach($statuses as $key => $label)
                                                    <option value="{{ $key }}" @selected(old('payment_status') == $key)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3"><label class="form-label">Payment Reference</label><input type="text" name="payment_reference" class="form-control" value="{{ old('payment_reference') }}"></div>
                                        <div class="mb-3"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="4">{{ old('notes') }}</textarea></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Save Payment</button>
                    </form>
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
