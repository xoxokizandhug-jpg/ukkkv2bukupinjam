@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('header_title', 'Dashboard Admin')
@section('header_subtitle', 'Perpustakaan SMA')

@section('content')
<div class="page-header">
  <div class="row align-items-center">
    <div class="col">
      <h3 class="page-title">Dashboard</h3>
      <ul class="breadcrumb">
        <li class="breadcrumb-item active">Dashboard</li>
      </ul>
    </div>
    <div class="col-auto">
      <div class="text-end">
        <span class="text-muted">Selamat datang, {{ Auth::guard('admin')->user()->nama_lengkap }}!</span>
      </div>
    </div>
  </div>
</div>

<!-- Statistics Cards -->
<div class="row">
  <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
    <div class="card stat-card">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="stat-icon bg-primary">
            <i class="fas fa-book"></i>
          </div>
          <div class="stat-info">
            <h3 class="stat-number">{{ $totalBooks ?? 0 }}</h3>
            <p class="stat-label">Total Buku</p>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
    <div class="card stat-card">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="stat-icon bg-success">
            <i class="fas fa-users"></i>
          </div>
          <div class="stat-info">
            <h3 class="stat-number">{{ $totalMembers ?? 0 }}</h3>
            <p class="stat-label">Total Anggota</p>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
    <div class="card stat-card">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="stat-icon bg-warning">
            <i class="fas fa-exchange-alt"></i>
          </div>
          <div class="stat-info">
            <h3 class="stat-number">{{ $activeTransactions ?? 0 }}</h3>
            <p class="stat-label">Peminjaman Aktif</p>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
    <div class="card stat-card">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="stat-icon bg-danger">
            <i class="fas fa-clock"></i>
          </div>
          <div class="stat-info">
            <h3 class="stat-number">{{ $overdueTransactions ?? 0 }}</h3>
            <p class="stat-label">Terlambat Kembali</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Quick Actions & Charts -->
<div class="row">
  <div class="col-xl-8 col-lg-7 mb-4">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">
          <i class="fas fa-tachometer-alt me-2"></i>Menu Cepat
        </h5>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-3 col-sm-6 mb-3">
            <a href="{{ route('admin.books.create') }}" class="quick-action-card bg-primary">
              <div class="quick-action-icon">
                <i class="fas fa-plus"></i>
              </div>
              <div class="quick-action-text">
                <h6>Tambah Buku</h6>
                <p>Tambah buku baru</p>
              </div>
            </a>
          </div>
          
          <div class="col-md-3 col-sm-6 mb-3">
            <a href="{{ route('admin.members.create') }}" class="quick-action-card bg-success">
              <div class="quick-action-icon">
                <i class="fas fa-user-plus"></i>
              </div>
              <div class="quick-action-text">
                <h6>Tambah Anggota</h6>
                <p>Daftar anggota baru</p>
              </div>
            </a>
          </div>
          
          <div class="col-md-3 col-sm-6 mb-3">
            <a href="{{ route('admin.transactions.create') }}" class="quick-action-card bg-warning">
              <div class="quick-action-icon">
                <i class="fas fa-hand-holding"></i>
              </div>
              <div class="quick-action-text">
                <h6>Pinjam Buku</h6>
                <p>Proses peminjaman</p>
              </div>
            </a>
          </div>
          
          <div class="col-md-3 col-sm-6 mb-3">
            <a href="{{ route('admin.transactions') }}" class="quick-action-card bg-info">
              <div class="quick-action-icon">
                <i class="fas fa-list"></i>
              </div>
              <div class="quick-action-text">
                <h6>Lihat Transaksi</h6>
                <p>Kelola transaksi</p>
              </div>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-xl-4 col-lg-5 mb-4">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">
          <i class="fas fa-chart-line me-2"></i>Statistik Peminjaman
        </h5>
      </div>
      <div class="card-body">
        <canvas id="borrowChart" width="400" height="200"></canvas>
      </div>
    </div>
  </div>
</div>

<!-- Recent Activities -->
<div class="row">
  <div class="col-12 mb-4">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">
          <i class="fas fa-history me-2"></i>Aktivitas Terkini
        </h5>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Waktu</th>
                <th>User</th>
                <th>Aktivitas</th>
                <th>Deskripsi</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>25 Feb 2026 10:30</td>
                <td>Admin</td>
                <td><span class="badge bg-primary">Create</span></td>
                <td>Menambah buku baru</td>
              </tr>
              <tr>
                <td>25 Feb 2026 09:15</td>
                <td>Chloe</td>
                <td><span class="badge bg-info">Borrow</span></td>
                <td>Meminjam buku</td>
              </tr>
              <tr>
                <td>24 Feb 2026 14:20</td>
                <td>Ahmad</td>
                <td><span class="badge bg-success">Return</span></td>
                <td>Mengembalikan buku</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Simple bar chart for borrowing statistics
    const ctx = document.getElementById('borrowChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
            datasets: [{
                label: 'Peminjaman',
                data: [12, 19, 8, 15, 22, 18, 25],
                backgroundColor: 'rgba(54, 162, 235, 0.8)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
});
</script>

@push('styles')
<style>
.stat-card {
    border: none;
    box-shadow: 0 0 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 40px rgba(0,0,0,0.15);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
    margin-right: 20px;
}

.stat-info {
    flex: 1;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 5px;
    color: #2c3e50;
}

.stat-label {
    color: #6c757d;
    font-size: 0.9rem;
    margin: 0;
}

.quick-action-card {
    display: block;
    padding: 20px;
    border-radius: 10px;
    color: white;
    text-decoration: none;
    transition: all 0.3s ease;
    height: 100%;
}

.quick-action-card:hover {
    transform: translateY(-3px);
    text-decoration: none;
    color: white;
}

.quick-action-icon {
    font-size: 24px;
    margin-bottom: 10px;
}

.quick-action-text h6 {
    margin-bottom: 5px;
    font-weight: 600;
}

.quick-action-text p {
    margin: 0;
    font-size: 0.85rem;
    opacity: 0.9;
}
</style>
@endpush
