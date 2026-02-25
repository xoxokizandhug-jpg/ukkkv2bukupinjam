@extends('layouts.admin')

@section('title', 'Pengaturan')
@section('header_title', 'Pengaturan')
@section('header_subtitle', 'Pengaturan Aplikasi')

@section('content')
<div class="page-header">
  <div class="row align-items-center">
    <div class="col">
      <h3 class="page-title">Pengaturan</h3>
      <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Pengaturan</li>
      </ul>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-8">
    <div class="card">
      <div class="card-body">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
          @csrf
          
          <div class="form-group">
            <label>Nama Aplikasi <span class="text-danger">*</span></label>
            <input type="text" name="app_name" class="form-control @error('app_name') is-invalid @enderror" 
                   value="{{ old('app_name', \App\Models\Setting::get('app_name', 'Perpustakaan SMA')) }}" required>
            @error('app_name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group">
            <label>Deskripsi Aplikasi</label>
            <textarea name="app_description" class="form-control @error('app_description') is-invalid @enderror" 
                      rows="3">{{ old('app_description', \App\Models\Setting::get('app_description')) }}</textarea>
            @error('app_description')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label>Maksimal Hari Peminjaman <span class="text-danger">*</span></label>
                <input type="number" name="max_loan_days" class="form-control @error('max_loan_days') is-invalid @enderror" 
                       value="{{ old('max_loan_days', \App\Models\Setting::get('max_loan_days', 7)) }}" min="1" max="30" required>
                @error('max_loan_days')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label>Denda Per Hari <span class="text-danger">*</span></label>
                <input type="number" name="fine_per_day" class="form-control @error('fine_per_day') is-invalid @enderror" 
                       value="{{ old('fine_per_day', \App\Models\Setting::get('fine_per_day', 1000)) }}" min="0" max="100000" required>
                @error('fine_per_day')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label>Maksimal Buku Per Siswa <span class="text-danger">*</span></label>
                <input type="number" name="max_books" class="form-control @error('max_books') is-invalid @enderror" 
                       value="{{ old('max_books', \App\Models\Setting::get('max_books', 3)) }}" min="1" max="10" required>
                @error('max_books')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>Logo Aplikasi</label>
            <input type="file" name="app_logo" class="form-control @error('app_logo') is-invalid @enderror" 
                   accept="image/*">
            @error('app_logo')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="form-text text-muted">Format: JPEG, PNG, JPG. Maksimal: 2MB</small>
          </div>

          <div class="form-group mb-0">
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-save me-2"></i>Simpan Pengaturan
            </button>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
              <i class="fas fa-times me-2"></i>Batal
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title">Preview Logo</h5>
      </div>
      <div class="card-body text-center">
        @if($logo = \App\Models\Setting::get('app_logo'))
          <img src="{{ asset('storage/logos/' . $logo) }}" alt="Logo" class="img-fluid" style="max-height: 150px;">
        @else
          <img src="{{ asset('assets/img/logo.png') }}" alt="Logo" class="img-fluid" style="max-height: 150px;">
        @endif
        <hr>
        <small class="text-muted">Logo akan muncul di halaman login dan navbar</small>
      </div>
    </div>
  </div>
</div>
@endsection
