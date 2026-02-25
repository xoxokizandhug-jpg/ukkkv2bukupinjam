@extends('layouts.member')

@section('title', 'Bayar Denda')
@section('header_title', 'Bayar Denda')
@section('header_subtitle', 'Upload Bukti Pembayaran Denda')

@section('content')
<div class="page-header">
  <div class="row align-items-center">
    <div class="col">
      <h3 class="page-title">Bayar Denda</h3>
      <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('member.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('member.return') }}">Kembalikan Buku</a></li>
        <li class="breadcrumb-item active">Bayar Denda</li>
      </ul>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-sm-12">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title">Detail Transaksi</h5>
      </div>
      <div class="card-body">
        <div class="row mb-4">
          <div class="col-md-6">
            <p><strong>Kode Transaksi:</strong> {{ $transaction->kode_transaksi }}</p>
            <p><strong>Judul Buku:</strong> {{ $transaction->book->judul }}</p>
            <p><strong>Tanggal Pinjam:</strong> {{ $transaction->tanggal_pinjam->format('d/m/Y') }}</p>
            <p><strong>Batas Pengembalian:</strong> {{ $transaction->batas_pengembalian->format('d/m/Y') }}</p>
          </div>
          <div class="col-md-6">
            <p><strong>Jumlah Denda:</strong> Rp {{ number_format($transaction->calculateDenda(), 0, ',', '.') }}</p>
            <p><strong>Keterlambatan:</strong> {{ $transaction->days_remaining_text }}</p>
            <div class="alert alert-warning">
              <i class="fas fa-exclamation-triangle me-2"></i>
              Buku tidak dapat dikembalikan sebelum denda dibayar dan disetujui admin.
            </div>
          </div>
        </div>

        <form action="{{ route('member.payments.store', $transaction->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Metode Pembayaran <span class="text-danger">*</span></label>
                <select name="metode_pembayaran" class="form-control" required>
                  <option value="">Pilih Metode Pembayaran</option>
                  <option value="transfer">Transfer Bank</option>
                  <option value="tunai">Tunai</option>
                  <option value="e-wallet">E-Wallet</option>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Jumlah Pembayaran</label>
                <input type="text" class="form-control" value="Rp {{ number_format($transaction->calculateDenda(), 0, ',', '.') }}" readonly>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>Bukti Pembayaran <span class="text-danger">*</span></label>
            <input type="file" name="bukti_pembayaran" class="form-control" accept="image/*" required>
            <small class="text-muted">Format: JPEG, PNG, JPG. Maksimal: 2MB</small>
          </div>

          <div class="form-group">
            <label>Keterangan (Opsional)</label>
            <textarea name="keterangan" class="form-control" rows="3" placeholder="Tambahkan keterangan jika diperlukan"></textarea>
          </div>

          <div class="form-group">
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-upload me-2"></i>Upload Bukti Pembayaran
            </button>
            <a href="{{ route('member.return') }}" class="btn btn-secondary">
              <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
