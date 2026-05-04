<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
  <title>Info Akun - TransGo</title>
  <link href="{{ asset('assets/vendor/adminkit/css/app.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    body {
      background: #eff5ff;
      font-family: 'Inter', sans-serif;
    }
    .profile-shell {
      min-height: 100vh;
      padding: 3rem 1rem;
    }
    .profile-card {
      border: none;
      border-radius: 1.25rem;
      box-shadow: 0 24px 80px rgba(15, 23, 42, .12);
      overflow: hidden;
    }
    .profile-header {
      background: linear-gradient(135deg, #0c2f7b 0%, #112f72 100%);
      color: #fff;
      padding: 2rem;
    }
    .profile-header .avatar {
      width: 96px;
      height: 96px;
      border-radius: 50%;
      border: 4px solid rgba(255,255,255,.22);
      object-fit: cover;
      margin-bottom: 1rem;
    }
    .profile-header h1 {
      margin-bottom: .35rem;
      font-size: 1.75rem;
      letter-spacing: .01em;
    }
    .profile-header p {
      margin-bottom: 0;
      opacity: .85;
    }
    .profile-stats .card {
      border: 1px solid rgba(13, 110, 253, .1);
      border-radius: 1rem;
    }
    .profile-stats .stat-number {
      font-size: 1.5rem;
      font-weight: 700;
    }
    .form-outline {
      border-radius: .85rem;
      border: 1px solid #dee2e6;
      padding: 1.1rem;
    }
    .form-outline input,
    .form-outline textarea {
      border: none;
      outline: none;
      box-shadow: none;
    }
    .form-outline label {
      font-size: .95rem;
      color: #495057;
      margin-bottom: .35rem;
      display: block;
    }
    .btn-accent {
      background: #ff7f00;
      border-color: #ff7f00;
      color: #fff;
    }
    .btn-accent:hover {
      background: #e26f00;
      border-color: #e26f00;
    }
  </style>
</head>
<body>
  <div class="profile-shell">
    <div class="container">
      <div class="row gy-4">
        <div class="col-lg-4">
          <div class="profile-card">
            <div class="profile-header text-center">
              <img src="{{ $user->avatar_url }}" alt="Avatar" class="avatar">
              <h1>{{ $user->name }}</h1>
              <p>{{ ucfirst($user->role) }} Account</p>
            </div>
            <div class="p-4">
              @if(session('status'))
                <div class="alert alert-success">
                  {{ session('status') }}
                </div>
              @endif

              <dl class="row mb-0">
                <dt class="col-5 text-muted">Email</dt>
                <dd class="col-7">{{ $user->email }}</dd>

                <dt class="col-5 text-muted">Registered</dt>
                <dd class="col-7">{{ $user->created_at->format('d M Y') }}</dd>

                <dt class="col-5 text-muted">Role</dt>
                <dd class="col-7 text-capitalize">{{ $user->role }}</dd>

                <dt class="col-5 text-muted">Last updated</dt>
                <dd class="col-7">{{ $user->updated_at->diffForHumans() }}</dd>
              </dl>

              <hr>

              <div class="row g-3 profile-stats">
                <div class="col-6">
                  <div class="card p-3 text-center">
                    <div class="text-muted">Orders</div>
                    <div class="stat-number">{{ $user->role === 'customer' ? '—' : '—' }}</div>
                  </div>
                </div>
                <div class="col-6">
                  <div class="card p-3 text-center">
                    <div class="text-muted">Status</div>
                    <div class="text-success">Active</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-8">
          <div class="card profile-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
              <div>
                <h2 class="h4 mb-1">Edit Profil</h2>
                <p class="text-muted mb-0">Perbarui informasi akun dan foto profil Anda.</p>
              </div>
              <a href="{{ route('user.home') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>

            <form action="{{ route('account.update') }}" method="POST" enctype="multipart/form-data">
              @csrf

              <div class="mb-4 form-outline">
                <label for="avatar">Foto Profil</label>
                <div class="d-flex align-items-center gap-3">
                  <img src="{{ $user->avatar_url }}" alt="Avatar" class="rounded-circle" width="80" height="80">
                  <input type="file" id="avatar" name="avatar" class="form-control">
                </div>
                @error('avatar') <div class="text-danger mt-2">{{ $message }}</div> @enderror
              </div>

              <div class="row gx-3">
                <div class="col-md-6 mb-3 form-outline">
                  <label for="name">Nama Lengkap</label>
                  <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                  @error('name') <div class="text-danger mt-2">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3 form-outline">
                  <label for="email">Email</label>
                  <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                  @error('email') <div class="text-danger mt-2">{{ $message }}</div> @enderror
                </div>
              </div>

              <div class="row gx-3">
                <div class="col-md-6 mb-3 form-outline">
                  <label for="password">Password Baru</label>
                  <input type="password" id="password" name="password" class="form-control">
                  @error('password') <div class="text-danger mt-2">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3 form-outline">
                  <label for="password_confirmation">Konfirmasi Password</label>
                  <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
                </div>
              </div>

              <button type="submit" class="btn btn-accent btn-lg w-100">Simpan Perubahan</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
