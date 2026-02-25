@extends('layouts.admin')

@section('title', 'Detail Pembayaran')
@section('header_title', 'Detail Pembayaran')
@section('header_subtitle', 'Verifikasi Pembayaran Denda')

@section('content')
<div class="page-header">
  <div class="row align-items-center">
    <div class="col">
      <h3 class="page-title">Detail Pembayaran</h3>
      <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.payments.index') }}">Pembayaran</a></li>
        <li class="breadcrumb-item active">Detail</li>
      </ul>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-sm-12">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title">Informasi Pembayaran</h5>
      </div>
      <div class="card-body">
        <div class="row mb-4">
          <div class="col-md-6">
            <p><strong>Kode Pembayaran:</strong> {{ $payment->kode_pembayaran }}</p>
            <p><strong>Nama Siswa:</strong> {{ $payment->transaction->member->nama_lengkap }}</p>
            <p><strong>NISN:</strong> {{ $payment->transaction->member->nisn }}</p>
            <p><strong>Judul Buku:</strong> {{ $payment->transaction->book->judul }}</p>
            <p><strong>Kode Transaksi:</strong> {{ $payment->transaction->kode_transaksi }}</p>
          </div>
          <div class="col-md-6">
            <p><strong>Jumlah:</strong> Rp {{ number_format($payment->jumlah, 0, ',', '.') }}</p>
            <p><strong>Metode Pembayaran:</strong> {{ ucfirst($payment->metode_pembayaran) }}</p>
            <p><strong>Tanggal Pembayaran:</strong> {{ $payment->tanggal_pembayaran->format('d/m/Y H:i') }}</p>
            <p><strong>Status:</strong> 
              <span class="badge 
                @if($payment->status == 'pending') bg-warning
                @elseif($payment->status == 'approved') bg-success
                @else bg-danger
                @endif">
                @if($payment->status == 'pending') Menunggu Persetujuan
                @elseif($payment->status == 'approved') Disetujui
                @else Ditolak
                @endif
              </span>
            </p>
            @if($payment->approvedBy)
              <p><strong>Disetujui Oleh:</strong> {{ $payment->approvedBy->nama_lengkap }}</p>
            @endif
          </div>
        </div>

        @if($payment->keterangan)
          <div class="mb-4">
            <p><strong>Keterangan Siswa:</strong></p>
            <p>{{ $payment->keterangan }}</p>
          </div>
        @endif

        @if($payment->bukti_pembayaran)
          <div class="mb-4">
            <p><strong>Bukti Pembayaran:</strong></p>
            <img src="{{ $payment->bukti_pembayaran_url }}" alt="Bukti Pembayaran" class="img-fluid" style="max-width: 400px; border: 1px solid #ddd; border-radius: 5px;">
          </div>
        @endif

        @if($payment->catatan_admin)
          <div class="mb-4">
            <p><strong>Catatan Admin:</strong></p>
            <div class="alert alert-info">
              {{ $payment->catatan_admin }}
            </div>
          </div>
        @endif

        @if($payment->status == 'pending')
          <div class="row">
            <div class="col-md-6">
              <form action="{{ route('admin.payments.approve', $payment->id) }}" method="POST">
                @csrf
                <div class="form-group">
                  <label>Catatan (Opsional)</label>
                  <textarea name="catatan_admin" class="form-control" rows="3" placeholder="Tambahkan catatan jika diperlukan"></textarea>
                </div>
                <button type="submit" class="btn btn-success">
                  <i class="fas fa-check me-2"></i>Setujui Pembayaran
                </button>
              </form>
            </div>
            <div class="col-md-6">
              <form action="{{ route('admin.payments.reject', $payment->id) }}" method="POST">
                @csrf
                <div class="form-group">
                  <label>Catatan Penolakan <span class="text-danger">*</span></label>
                  <textarea name="catatan_admin" class="form-control" rows="3" required placeholder="Masukkan alasan penolakan"></textarea>
                </div>
                <button type="submit" class="btn btn-danger">
                  <i class="fas fa-times me-2"></i>Tolak Pembayaran
                </button>
              </form>
            </div>
          </div>
        @endif
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-sm-12">
    <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary">
      <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Pembayaran
    </a>
  </div>
</div>
@endsection
