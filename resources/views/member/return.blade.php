@extends('layouts.member')

@section('title', 'Kembalikan Buku')
@section('header_title', 'Kembalikan Buku')
@section('header_subtitle', 'Daftar Buku Yang Dipinjam')

@section('content')
<div class="page-header">
  <div class="row align-items-center">
    <div class="col">
      <h3 class="page-title">Kembalikan Buku</h3>
      <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('member.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Kembalikan Buku</li>
      </ul>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-sm-12">
    <div class="card">
      <div class="card-body">
        @forelse($activeLoans as $loan)
          <div class="loan-item border rounded p-3 mb-3">
            <div class="row align-items-center">
              <div class="col-md-1">
                <div class="text-center">
                  <i class="fas fa-book fa-2x text-primary"></i>
                </div>
              </div>
              <div class="col-md-5">
                <h6 class="mb-2">{{ $loan->book->judul }}</h6>
                <p class="text-muted mb-1">
                  <i class="fas fa-user me-1"></i>{{ $loan->book->pengarang }}
                </p>
                <p class="text-muted mb-1">
                  <i class="fas fa-calendar me-1"></i>
                  Pinjam: {{ $loan->tanggal_pinjam->format('d M Y') }}
                </p>
              </div>
              <div class="col-md-3">
                <div class="mb-2">
                  <small class="text-muted">Batas Pengembalian</small>
                  <div class="fw-bold">{{ $loan->batas_pengembalian->format('d M Y') }}</div>
                </div>
                @if($loan->isOverdue())
                  <div>
                    <small class="text-danger fw-bold">{{ $loan->days_remaining_text }}</small>
                    <div class="text-danger fw-bold">Denda: Rp {{ number_format($loan->calculateFine()) }}</div>
                  </div>
                @else
                  <div>
                    <small class="text-success fw-bold">
                      <i class="fas fa-clock me-1"></i>{{ $loan->days_remaining_text }}
                    </small>
                  </div>
                @endif
              </div>
              <div class="col-md-3 text-end">
                <div class="mb-2">
                  <span class="badge 
                    @if($loan->isOverdue()) bg-danger
                    @else bg-success
                    @endif">
                    @if($loan->isOverdue()) Terlambat
                    @else Aktif
                    @endif
                  </span>
                </div>
                <div class="mb-2">
                  <button type="button" class="btn btn-info btn-sm me-2" onclick="showBookDetail({{ $loan->book->id }})">
                    <i class="fas fa-eye me-1"></i>Detail Buku
                  </button>
                  
                  @if($loan->isOverdue())
                    @if($loan->canBeReturned())
                      <form action="{{ route('member.return.book', $loan) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengembalikan buku ini?')">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">
                          <i class="fas fa-undo me-1"></i>Kembalikan
                        </button>
                      </form>
                    @else
                      @if($loan->hasPendingPayment())
                        <button type="button" class="btn btn-warning btn-sm" disabled>
                          <i class="fas fa-clock me-1"></i>Menunggu Persetujuan
                        </button>
                      @else
                        <a href="{{ route('member.payments.create', $loan->id) }}" class="btn btn-warning btn-sm">
                          <i class="fas fa-money-bill me-1"></i>Bayar Denda
                        </a>
                      @endif
                    @endif
                  @else
                    <form action="{{ route('member.return.book', $loan) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengembalikan buku ini?')">
                      @csrf
                      <button type="submit" class="btn btn-success btn-sm">
                        <i class="fas fa-undo me-1"></i>Kembalikan
                      </button>
                    </form>
                  @endif
                </div>
                
                @if($loan->isOverdue() && !$loan->canBeReturned())
                  <div class="alert alert-warning py-2 px-2 mb-2">
                    <small>
                      <i class="fas fa-exclamation-triangle me-1"></i>
                      @if($loan->hasPendingPayment())
                        Pembayaran sedang diproses
                      @else
                        Bayar denda terlebih dahulu
                      @endif
                    </small>
                  </div>
                @endif
              </div>
            </div>
          </div>
        @empty
          <div class="text-center py-5">
            <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
            <h4 class="text-muted">Tidak Ada Buku Yang Dipinjam</h4>
            <p class="text-muted">Anda tidak memiliki buku yang sedang dipinjam saat ini.</p>
            <a href="{{ route('member.borrow') }}" class="btn btn-primary">
              <i class="fas fa-plus me-2"></i>Pinjam Buku
            </a>
          </div>
        @endforelse
      </div>
    </div>
  </div>
</div>

@if($activeLoans->count() > 0)
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title">Ringkasan Peminjaman</h5>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-3">
              <div class="text-center">
                <h4 class="text-primary">{{ $activeLoans->count() }}</h4>
                <p class="text-muted mb-0">Total Buku Dipinjam</p>
              </div>
            </div>
            <div class="col-md-3">
              <div class="text-center">
                <h4 class="text-warning">{{ $activeLoans->filter(function($loan) { return $loan->isOverdue(); })->count() }}</h4>
                <p class="text-muted mb-0">Buku Terlambat</p>
              </div>
            </div>
            <div class="col-md-3">
              <div class="text-center">
                <h4 class="text-danger">Rp {{ number_format($activeLoans->sum(function($loan) { return $loan->calculateFine(); })) }}</h4>
                <p class="text-muted mb-0">Total Denda</p>
              </div>
            </div>
            <div class="col-md-3">
              <div class="text-center">
                <h4 class="text-success">{{ $activeLoans->filter(function($loan) { return !$loan->isOverdue(); })->count() }}</h4>
                <p class="text-muted mb-0">Buku Tepat Waktu</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endif

@include('member.partials.book-detail-modal')

@push('scripts')
<style>
.loan-item {
  background: #f8f9fa;
  transition: all 0.2s ease;
}

.loan-item:hover {
  background: #e9ecef;
  transform: translateY(-1px);
}

.loan-item .badge {
  font-size: 0.8rem;
  padding: 0.4rem 0.8rem;
}
</style>
@endpush
@endsection
