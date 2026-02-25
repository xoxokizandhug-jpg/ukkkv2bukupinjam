<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
<link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.ico') }}">
<title>Register - Perpustakaan SMA</title>

<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bootstrap.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/fontawesome/css/fontawesome.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
<div class="main-wrapper account-wrapper bg-wrapper">
  <div class="account-page">
    <div class="account-center">
      <div class="account-logo">
        <a href="#">
          @if($logo = \App\Models\Setting::get('app_logo'))
            <img src="{{ asset('storage/logos/' . $logo) }}" alt="Logo" style="max-height: 80px;">
          @else
            <img src="{{ asset('assets/img/logo.png') }}" alt="Logo" style="max-height: 80px;">
          @endif
        </a>
      </div>
      <div class="account-logo-header text-center mb-4">
        <h2 class="text-primary fw-bold mb-2">Peminjaman Buku SMA</h2>
        <p class="text-muted mb-0">Sistem Perpustakaan Digital</p>
      </div>

      <div class="account-box">
        <div class="login-header">
          <h3>Daftar Anggota</h3>
          <p>Isi form untuk mendaftar sebagai anggota perpustakaan</p>
        </div>

        <form method="POST" action="{{ route('register.post') }}" class="form-signin">
          @csrf

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>NISN</label>
                <input type="text"
                       name="nisn"
                       class="form-control @error('nisn') is-invalid @enderror"
                       placeholder="NISN"
                       value="{{ old('nisn') }}"
                       required>
                @error('nisn')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text"
                       name="nama_lengkap"
                       class="form-control @error('nama_lengkap') is-invalid @enderror"
                       placeholder="Nama Lengkap"
                       value="{{ old('nama_lengkap') }}"
                       required>
                @error('nama_lengkap')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Username</label>
                <input type="text"
                       name="username"
                       class="form-control @error('username') is-invalid @enderror"
                       placeholder="Username"
                       value="{{ old('username') }}"
                       required>
                @error('username')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Password</label>
                <input type="password"
                       name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Password"
                       required>
                @error('password')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password"
                       name="password_confirmation"
                       class="form-control @error('password_confirmation') is-invalid @enderror"
                       placeholder="Konfirmasi Password"
                       required>
                @error('password_confirmation')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control @error('jenis_kelamin') is-invalid @enderror" required>
                  <option value="">Pilih Jenis Kelamin</option>
                  <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                  <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('jenis_kelamin')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Kelas</label>
                <input type="text"
                       name="kelas"
                       class="form-control @error('kelas') is-invalid @enderror"
                       placeholder="Contoh: X IPA 1"
                       value="{{ old('kelas') }}"
                       required>
                @error('kelas')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Jurusan</label>
                <input type="text"
                       name="jurusan"
                       class="form-control @error('jurusan') is-invalid @enderror"
                       placeholder="Contoh: IPA/IPS"
                       value="{{ old('jurusan') }}">
                @error('jurusan')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>No. Telepon</label>
                <input type="text"
                       name="no_telepon"
                       class="form-control @error('no_telepon') is-invalid @enderror"
                       placeholder="No. Telepon"
                       value="{{ old('no_telepon') }}">
                @error('no_telepon')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Email</label>
                <input type="email"
                       name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="Email"
                       value="{{ old('email') }}">
                @error('email')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3" placeholder="Alamat">{{ old('alamat') }}</textarea>
            @error('alamat')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group">
            <label>Tanggal Lahir</label>
            <input type="date"
                   name="tanggal_lahir"
                   class="form-control @error('tanggal_lahir') is-invalid @enderror"
                   value="{{ old('tanggal_lahir') }}">
            @error('tanggal_lahir')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group text-center">
            <button type="submit" class="btn btn-primary account-btn">
              Daftar <i class="fas fa-user-plus ms-1"></i>
            </button>
            <br><br>
            <a href="{{ route('login') }}" class="text-muted">
              <i class="fas fa-arrow-left me-1"></i> Kembali ke Login
            </a>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>

<script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('assets/js/popper.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery.slimscroll.js') }}"></script>
<script src="{{ asset('assets/js/app.js') }}"></script>
</body>
</html>
