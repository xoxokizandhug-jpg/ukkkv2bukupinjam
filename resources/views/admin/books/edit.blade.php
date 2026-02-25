@extends('layouts.admin')

@section('title', 'Edit Buku')
@section('header_title', 'Edit Buku')
@section('header_subtitle', 'Edit Data Buku')

@section('content')
<div class="page-header">
  <div class="row align-items-center">
    <div class="col">
      <h3 class="page-title">Edit Buku</h3>
      <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.books') }}">Kelola Buku</a></li>
        <li class="breadcrumb-item active">Edit Buku</li>
      </ul>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-sm-12">
    <div class="card">
      <div class="card-body">
        <form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Kode Buku <span class="text-danger">*</span></label>
                <input type="text" name="kode_buku" class="form-control @error('kode_buku') is-invalid @enderror" 
                       value="{{ old('kode_buku', $book->kode_buku) }}" required>
                @error('kode_buku')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>ISBN</label>
                <input type="text" name="isbn" class="form-control @error('isbn') is-invalid @enderror" 
                       value="{{ old('isbn', $book->isbn) }}">
                @error('isbn')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>Judul Buku <span class="text-danger">*</span></label>
            <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" 
                   value="{{ old('judul', $book->judul) }}" required>
            @error('judul')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Pengarang <span class="text-danger">*</span></label>
                <input type="text" name="pengarang" class="form-control @error('pengarang') is-invalid @enderror" 
                       value="{{ old('pengarang', $book->pengarang) }}" required>
                @error('pengarang')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Penerbit <span class="text-danger">*</span></label>
                <input type="text" name="penerbit" class="form-control @error('penerbit') is-invalid @enderror" 
                       value="{{ old('penerbit', $book->penerbit) }}" required>
                @error('penerbit')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label>Tahun Terbit <span class="text-danger">*</span></label>
                <input type="number" name="tahun_terbit" class="form-control @error('tahun_terbit') is-invalid @enderror" 
                       value="{{ old('tahun_terbit', $book->tahun_terbit) }}" min="1900" max="{{ date('Y') }}" required>
                @error('tahun_terbit')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label>Stok <span class="text-danger">*</span></label>
                <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror" 
                       value="{{ old('stok', $book->stok) }}" min="0" required>
                @error('stok')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label>Kategori <span class="text-danger">*</span></label>
                <select name="kategori" class="form-control @error('kategori') is-invalid @enderror" required>
                  <option value="">-- Pilih Kategori --</option>
                  <option value="fiksi" {{ (old('kategori', $book->kategori) == 'fiksi') ? 'selected' : '' }}>Fiksi</option>
                  <option value="nonfiksi" {{ (old('kategori', $book->kategori) == 'nonfiksi') ? 'selected' : '' }}>Non-Fiksi</option>
                  <option value="pelajaran" {{ (old('kategori', $book->kategori) == 'pelajaran') ? 'selected' : '' }}>Pelajaran</option>
                  <option value="referensi" {{ (old('kategori', $book->kategori) == 'referensi') ? 'selected' : '' }}>Referensi</option>
                  <option value="lainnya" {{ (old('kategori', $book->kategori) == 'lainnya') ? 'selected' : '' }}>Lainnya</option>
                </select>
                @error('kategori')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>Lokasi Rak</label>
            <input type="text" name="lokasi_rak" class="form-control @error('lokasi_rak') is-invalid @enderror" 
                   value="{{ old('lokasi_rak', $book->lokasi_rak) }}" placeholder="Contoh: A1, B2, dll">
            @error('lokasi_rak')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Status <span class="text-danger">*</span></label>
                <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                  <option value="">-- Pilih Status --</option>
                  <option value="tersedia" {{ (old('status', $book->status) == 'tersedia') ? 'selected' : '' }}>Tersedia</option>
                  <option value="tidak_tersedia" {{ (old('status', $book->status) == 'tidak_tersedia') ? 'selected' : '' }}>Tidak Tersedia</option>
                </select>
                @error('status')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Cover Buku</label>
                <input type="file" name="cover_image" class="form-control @error('cover_image') is-invalid @enderror" 
                       accept="image/*">
                @error('cover_image')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">Format: JPEG, PNG, JPG. Maksimal: 2MB</small>
                @if($book->cover_image)
                  <div class="mt-2">
                    <img src="{{ $book->cover_image_url }}" alt="Current Cover" 
                         class="img-thumbnail" style="max-width: 200px; max-height: 300px;">
                    <br>
                    <small class="text-muted">Cover saat ini: {{ $book->cover_image }}</small>
                  </div>
                @endif
                @if(old('cover_image'))
                  <div class="mt-2">
                    <img src="{{ asset('storage/covers/' . old('cover_image')) }}" alt="Cover Preview" 
                         class="img-thumbnail" style="max-width: 200px; max-height: 300px;">
                    <br>
                    <small class="text-muted">Cover baru: {{ old('cover_image') }}</small>
                  </div>
                @endif
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" 
                      rows="4" placeholder="Deskripsi buku (opsional)">{{ old('deskripsi', $book->deskripsi) }}</textarea>
            @error('deskripsi')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group mb-0">
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-save me-2"></i>Update
            </button>
            <a href="{{ route('admin.books') }}" class="btn btn-secondary">
              <i class="fas fa-times me-2"></i>Batal
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
