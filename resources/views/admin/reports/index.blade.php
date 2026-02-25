@extends('layouts.admin')

@section('title', 'Laporan')
@section('header_title', 'Laporan')
@section('header_subtitle', 'Export Data Laporan Perpustakaan')

@section('content')
<div class="page-header">
  <div class="row align-items-center">
    <div class="col">
      <h3 class="page-title">Laporan</h3>
      <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Laporan</li>
      </ul>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-sm-12">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title">Pilih Jenis Laporan</h5>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-4">
            <div class="card border-primary">
              <div class="card-body text-center">
                <i class="fas fa-exchange-alt fa-3x text-primary mb-3"></i>
                <h5 class="card-title">Laporan Transaksi</h5>
                <p class="card-text">Export data peminjaman dan pengembalian buku</p>
                <a href="{{ route('admin.reports.transactions') }}" class="btn btn-primary">
                  <i class="fas fa-arrow-right me-2"></i>Buka Laporan
                </a>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card border-success">
              <div class="card-body text-center">
                <i class="fas fa-book fa-3x text-success mb-3"></i>
                <h5 class="card-title">Laporan Buku</h5>
                <p class="card-text">Export data katalog buku perpustakaan</p>
                <a href="{{ route('admin.reports.books') }}" class="btn btn-success">
                  <i class="fas fa-arrow-right me-2"></i>Buka Laporan
                </a>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card border-info">
              <div class="card-body text-center">
                <i class="fas fa-users fa-3x text-info mb-3"></i>
                <h5 class="card-title">Laporan Anggota</h5>
                <p class="card-text">Export data anggota perpustakaan</p>
                <a href="{{ route('admin.reports.members') }}" class="btn btn-info">
                  <i class="fas fa-arrow-right me-2"></i>Buka Laporan
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-sm-12">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title">Statistik Perpustakaan</h5>
      </div>
      <div class="card-body">
        <div class="row" id="statistics-container">
          <div class="col-md-3">
            <div class="text-center">
              <h4 class="text-primary" id="total-books">-</h4>
              <p class="text-muted mb-0">Total Buku</p>
            </div>
          </div>
          <div class="col-md-3">
            <div class="text-center">
              <h4 class="text-success" id="total-members">-</h4>
              <p class="text-muted mb-0">Total Anggota</p>
            </div>
          </div>
          <div class="col-md-3">
            <div class="text-center">
              <h4 class="text-warning" id="active-transactions">-</h4>
              <p class="text-muted mb-0">Transaksi Aktif</p>
            </div>
          </div>
          <div class="col-md-3">
            <div class="text-center">
              <h4 class="text-danger" id="overdue-transactions">-</h4>
              <p class="text-muted mb-0">Transaksi Terlambat</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Load statistics
    $.get('/admin/reports/statistics')
        .done(function(data) {
            $('#total-books').text(data.total_books);
            $('#total-members').text(data.total_members);
            $('#active-transactions').text(data.active_transactions);
            $('#overdue-transactions').text(data.overdue_transactions);
        })
        .fail(function() {
            console.error('Failed to load statistics');
        });
});
</script>
@endpush
