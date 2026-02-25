@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('header_title', 'Dashboard Admin')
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
            <h3>{{ $totalBooks }}</h3>
            <span>Total Buku</span>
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
            <i class="fas fa-users"></i>
          </span>
          <div class="dash-widget-info">
            <h3>{{ $totalMembers }}</h3>
            <span>Total Anggota</span>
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
            <i class="fas fa-exchange-alt"></i>
          </span>
          <div class="dash-widget-info">
            <h3>{{ $activeTransactions }}</h3>
            <span>Peminjaman Aktif</span>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-sm-6 col-12">
    <div class="card">
      <div class="card-body">
        <div class="dash-widget-header">
          <span class="dash-widget-icon bg-danger">
            <i class="fas fa-clock"></i>
          </span>
          <div class="dash-widget-info">
            <h3>{{ $overdueTransactions }}</h3>
            <span>Terlambat Kembali</span>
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
        <h5 class="card-title">Menu Cepat</h5>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-3">
            <a href="{{ route('admin.books.create') }}" class="btn btn-primary btn-block mb-2">
              <i class="fas fa-plus me-2"></i>Tambah Buku
            </a>
          </div>
          <div class="col-md-3">
            <a href="{{ route('admin.members.create') }}" class="btn btn-success btn-block mb-2">
              <i class="fas fa-user-plus me-2"></i>Tambah Anggota
            </a>
          </div>
          <div class="col-md-3">
            <a href="{{ route('admin.transactions.create') }}" class="btn btn-warning btn-block mb-2">
              <i class="fas fa-hand-holding me-2"></i>Pinjam Buku
            </a>
          </div>
          <div class="col-md-3">
            <a href="{{ route('admin.transactions') }}" class="btn btn-info btn-block mb-2">
              <i class="fas fa-list me-2"></i>Lihat Transaksi
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
