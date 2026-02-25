@extends('layouts.member')

@section('title', 'Edit Profile')
@section('header_title', 'Edit Profile')
@section('header_subtitle', 'Ubah Informasi Pribadi')

@section('content')
<div class="page-header">
  <div class="row align-items-center">
    <div class="col">
      <h3 class="page-title">Edit Profile</h3>
      <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('member.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Edit Profile</li>
      </ul>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-4">
    <div class="card">
      <div class="card-body text-center">
        <div class="profile-img mb-3">
          <img src="{{ $user->photo_url }}" alt="Profile" class="rounded-circle" width="100" height="100">
        </div>
        <h5>{{ $user->nama_lengkap }}</h5>
        <p class="text-muted">{{ $user->kelas }}</p>
        <p class="text-muted">{{ $user->nisn }}</p>
      </div>
    </div>
  </div>
  <div class="col-md-8">
    <div class="card">
      <div class="card-body">
        <form action="{{ route('member.profile.update') }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="nama_lengkap" class="form-control @error('nama_lengkap') is-invalid @enderror" 
                       value="{{ old('nama_lengkap', $user->nama_lengkap) }}" required>
                @error('nama_lengkap')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>NISN <span class="text-danger">*</span></label>
                <input type="text" name="nisn" class="form-control @error('nisn') is-invalid @enderror" 
                       value="{{ old('nisn', $user->nisn) }}" required>
                @error('nisn')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Jenis Kelamin <span class="text-danger">*</span></label>
                <select name="jenis_kelamin" class="form-control @error('jenis_kelamin') is-invalid @enderror" required>
                  <option value="">Pilih Jenis Kelamin</option>
                  <option value="L" {{ old('jenis_kelamin', $user->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                  <option value="P" {{ old('jenis_kelamin', $user->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('jenis_kelamin')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Kelas <span class="text-danger">*</span></label>
                <input type="text" name="kelas" class="form-control @error('kelas') is-invalid @enderror" 
                       value="{{ old('kelas', $user->kelas) }}" required>
                @error('kelas')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Jurusan</label>
                <input type="text" name="jurusan" class="form-control @error('jurusan') is-invalid @enderror" 
                       value="{{ old('jurusan', $user->jurusan) }}" placeholder="Contoh: IPA/IPS">
                @error('jurusan')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror" 
                       value="{{ old('tanggal_lahir', $user->tanggal_lahir) }}">
                @error('tanggal_lahir')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>No. Telepon</label>
                <input type="text" name="no_telepon" class="form-control @error('no_telepon') is-invalid @enderror" 
                       value="{{ old('no_telepon', $user->no_telepon) }}">
                @error('no_telepon')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                       value="{{ old('email', $user->email) }}">
                @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" 
                      rows="3">{{ old('alamat', $user->alamat) }}</textarea>
            @error('alamat')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group">
            <label>Foto Profile</label>
            <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror" 
                   accept="image/*">
            @error('photo')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="form-text text-muted">Format: JPEG, PNG, JPG. Maksimal: 2MB</small>
          </div>

          <div class="form-group">
            <label>Password Baru <small class="text-muted">(Kosongkan jika tidak ingin diubah)</small></label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
            @error('password')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group mb-0">
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-save me-2"></i>Update Profile
            </button>
            <a href="{{ route('member.dashboard') }}" class="btn btn-secondary">
              <i class="fas fa-times me-2"></i>Batal
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
