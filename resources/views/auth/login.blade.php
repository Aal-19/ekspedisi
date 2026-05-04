<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
  <title>Login - TransGo</title>
  <link href="{{ asset('assets/vendor/adminkit/css/app.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    body {
      min-height: 100vh;
      font-family: 'Inter', sans-serif;
      background: radial-gradient(circle at top left, rgba(255,127,0,.22), transparent 28%), linear-gradient(180deg, #08162f 0%, #0c2f7b 100%);
      color: #0a1f4d;
    }
    .auth-shell {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem 1rem;
    }
    .auth-card {
      width: 100%;
      max-width: 480px;
      border: none;
      border-radius: 1.25rem;
      overflow: hidden;
      box-shadow: 0 25px 70px rgba(0, 0, 0, .18);
      background: #fff;
    }
    .auth-brand {
      background: #0c2f7b;
      padding: 2rem 1.75rem 1.5rem;
      text-align: center;
      color: #fff;
    }
    .auth-brand .logo-icon {
      width: 52px;
      height: 52px;
      border-radius: 50%;
      background: #ff7f00;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.3rem;
      font-weight: 700;
      margin-bottom: .85rem;
      color: #ffffff;
    }
    .auth-brand h1,
    .auth-brand p {
      color: #fff !important;
    }
    .auth-brand h1 {
      font-size: 1.75rem;
      margin-bottom: .35rem;
      letter-spacing: .02em;
    }
    .auth-brand p {
      margin-bottom: 0;
      color: rgba(255,255,255,.8);
      font-size: .95rem;
    }
    .auth-body {
      padding: 2rem;
    }
    .auth-body h3 {
      font-weight: 700;
      margin-bottom: .75rem;
    }
    .auth-body p.lead {
      color: #6c757d;
      margin-bottom: 1.75rem;
    }
    .btn-brand {
      background: #ff7f00;
      border-color: #ff7f00;
      color: #fff;
    }
    .btn-brand:hover {
      background: #e26f00;
      border-color: #e26f00;
    }
    .auth-footer {
      margin-top: 1.75rem;
      text-align: center;
      color: #6c757d;
    }
    .auth-footer a {
      color: #0c2f7b;
      font-weight: 600;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="auth-shell">
    <div class="auth-card">
      <div class="auth-brand">
        <div class="logo-icon">T</div>
        <h1>TransGo</h1>
        <p>Logistics performance portal for customers and staff</p>
      </div>
      <div class="auth-body">
        <h3>Welcome back</h3>
        <p class="lead">Sign in to continue to the TransGo dashboard.</p>

        @if($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
          @csrf

          <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control form-control-lg" required autofocus>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" name="password" class="form-control form-control-lg" required>
          </div>

          <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
              <label class="form-check-label" for="remember">Remember me</label>
            </div>
          </div>

          <button type="submit" class="btn btn-brand btn-lg w-100">Login</button>
        </form>

        <div class="auth-footer">
          <span>Don&rsquo;t have an account? </span><a href="{{ route('register') }}">Create one now</a>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
