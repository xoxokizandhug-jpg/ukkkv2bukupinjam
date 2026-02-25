@extends('layouts.admin')

@section('title', 'Tambah Transaksi')
@section('header_title', 'Tambah Transaksi')
@section('header_subtitle', 'Tambah Transaksi Peminjaman')

@section('content')
<div class="page-header">
  <div class="row align-items-center">
    <div class="col">
      <h3 class="page-title">Tambah Transaksi</h3>
      <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.transactions') }}">Kelola Transaksi</a></li>
        <li class="breadcrumb-item active">Tambah Transaksi</li>
      </ul>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-sm-12">
    <div class="card">
      <div class="card-body">
        <form action="{{ route('admin.transactions.store') }}" method="POST">
          @csrf
          
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Anggota <span class="text-danger">*</span></label>
                <select name="member_id" class="form-control @error('member_id') is-invalid @enderror" required>
                  <option value="">Pilih Anggota</option>
                  @foreach($members as $member)
                    <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                      {{ $member->nama_lengkap }} ({{ $member->kelas }})
                    </option>
                  @endforeach
                </select>
                @error('member_id')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Buku <span class="text-danger">*</span></label>
                <select name="book_id" class="form-control @error('book_id') is-invalid @enderror" required>
                  <option value="">Pilih Buku</option>
                  @foreach($books as $book)
                    <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                      {{ $book->judul }} - {{ $book->pengarang }} (Stok: {{ $book->stok }})
                    </option>
                  @endforeach
                </select>
                @error('book_id')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>Batas Pengembalian <span class="text-danger">*</span></label>
            <input type="date" name="batas_pengembalian" class="form-control @error('batas_pengembalian') is-invalid @enderror" 
                   value="{{ old('batas_pengembalian') }}" min="{{ now()->addDays(1)->format('Y-m-d') }}" required>
            @error('batas_pengembalian')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="form-text text-muted">Minimal 1 hari dari hari ini</small>
          </div>

          <div class="form-group mb-0">
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-save me-2"></i>Simpan Transaksi
            </button>
            <a href="{{ route('admin.transactions') }}" class="btn btn-secondary">
              <i class="fas fa-times me-2"></i>Batal
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
