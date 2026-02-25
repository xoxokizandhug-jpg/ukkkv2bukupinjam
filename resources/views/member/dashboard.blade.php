@extends('layouts.member')

@section('title', 'Dashboard Siswa')
@section('header_title', 'Dashboard Siswa')
@section('header_subtitle', 'Perpustakaan SMA')

@section('content')
<div class="page-header">
  <div class="row">
    <div class="col">
      <h3 class="page-title">Dashboard</h3>
      <ul class="breadcrumb">
        <li class="breadcrumb-item active">Dashboard</li>
      </ul>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-xl-3 col-sm-6 col-12">
    <div class="card">
      <div class="card-body">
        <div class="dash-widget-header">
          <span class="dash-widget-icon bg-primary">
            <i class="fas fa-book"></i>
          </span>
          <div class="dash-widget-info">
            <h3>{{ $totalLoans }}</h3>
            <span>Total Peminjaman</span>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-sm-6 col-12">
    <div class="card">
      <div class="card-body">
        <div class="dash-widget-header">
          <span class="dash-widget-icon bg-success">
            <i class="fas fa-exchange-alt"></i>
          </span>
          <div class="dash-widget-info">
            <h3>{{ $activeLoans->count() }}</h3>
            <span>Sedang Dipinjam</span>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-sm-6 col-12">
    <div class="card">
      <div class="card-body">
        <div class="dash-widget-header">
          <span class="dash-widget-icon bg-warning">
            <i class="fas fa-clock"></i>
          </span>
          <div class="dash-widget-info">
            <h3>{{ $overdueLoans }}</h3>
            <span>Terlambat Kembali</span>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-sm-6 col-12">
    <div class="card">
      <div class="card-body">
        <div class="dash-widget-header">
          <span class="dash-widget-icon bg-info">
            <i class="fas fa-user"></i>
          </span>
          <div class="dash-widget-info">
            <h3>{{ $member->nisn }}</h3>
            <span>NISN</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title">Buku Yang Sedang Dipinjam</h5>
      </div>
      <div class="card-body">
        @forelse($activeLoans as $loan)
          <div class="loan-item border-bottom pb-3 mb-3">
            <div class="row align-items-center">
              <div class="col-md-6">
                <h6 class="mb-1">{{ $loan->book->judul }}</h6>
                <p class="text-muted mb-1">Pengarang: {{ $loan->book->pengarang }}</p>
                <small class="text-muted">
                  <i class="fas fa-calendar me-1"></i>
                  Pinjam: {{ $loan->tanggal_pinjam->format('d M Y') }} | 
                  Batas: {{ $loan->batas_pengembalian->format('d M Y') }}
                </small>
              </div>
              <div class="col-md-3">
                @if($loan->isOverdue())
                  <span class="badge bg-danger">Terlambat {{ $loan->days_remaining_text }}</span>
                @else
                  <span class="badge bg-success">Aktif ({{ $loan->days_remaining_text }})</span>
                @endif
              </div>
              <div class="col-md-3 text-end">
                <a href="{{ route('member.return') }}" class="btn btn-sm btn-primary">
                  <i class="fas fa-undo me-1"></i>Kembalikan
                </a>
              </div>
            </div>
          </div>
        @empty
          <div class="text-center py-4">
            <i class="fas fa-book fa-3x text-muted mb-3"></i>
            <p class="text-muted">Anda tidak memiliki buku yang sedang dipinjam</p>
            <a href="{{ route('member.borrow') }}" class="btn btn-primary">
              <i class="fas fa-plus me-2"></i>Pinjam Buku
            </a>
          </div>
        @endforelse
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title">Menu Cepat</h5>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6">
            <a href="{{ route('member.borrow') }}" class="btn btn-primary btn-block mb-2">
              <i class="fas fa-book me-2"></i>Pinjam Buku Baru
            </a>
          </div>
          <div class="col-md-6">
            <a href="{{ route('member.return') }}" class="btn btn-success btn-block mb-2">
              <i class="fas fa-undo me-2"></i>Kembalikan Buku
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
