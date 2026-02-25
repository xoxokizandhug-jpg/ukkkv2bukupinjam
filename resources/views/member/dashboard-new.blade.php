@extends('layouts.member')

@section('title', 'Dashboard Siswa')
@section('header_title', 'Dashboard Siswa')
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
        <span class="text-muted">Selamat datang, {{ Auth::guard('member')->user()->nama_lengkap }}!</span>
      </div>
    </div>
  </div>
</div>

<!-- Welcome Card -->
<div class="row mb-4">
  <div class="col-12">
    <div class="card welcome-card">
      <div class="card-body text-center">
        <div class="welcome-avatar">
          @if(Auth::guard('member')->user()->photo)
            <img src="{{ asset('storage/photos/' . Auth::guard('member')->user()->photo) }}" alt="Profile" class="rounded-circle">
          @else
            <i class="fas fa-user-circle fa-4x"></i>
          @endif
        </div>
        <h4 class="welcome-title">Selamat Datang, {{ Auth::guard('member')->user()->nama_lengkap }}!</h4>
        <p class="welcome-subtitle">{{ Auth::guard('member')->user()->kelas }} - {{ Auth::guard('member')->user()->jurusan }}</p>
        <div class="welcome-stats">
          <div class="row">
            <div class="col-4">
              <div class="mini-stat">
                <i class="fas fa-book mini-stat-icon text-primary"></i>
                <div>
                  <span class="mini-stat-number">{{ $totalLoans }}</span>
                  <small class="mini-stat-label">Total Pinjam</small>
                </div>
              </div>
            </div>
            <div class="col-4">
              <div class="mini-stat">
                <i class="fas fa-clock mini-stat-icon text-warning"></i>
                <div>
                  <span class="mini-stat-number">{{ $overdueLoans }}</span>
                  <small class="mini-stat-label">Terlambat</small>
                </div>
              </div>
            </div>
            <div class="col-4">
              <div class="mini-stat">
                <i class="fas fa-check-circle mini-stat-icon text-success"></i>
                <div>
                  <span class="mini-stat-number">{{ $totalLoans - $overdueLoans }}</span>
                  <small class="mini-stat-label">Tepat Waktu</small>
                </div>
              </div>
            </div>
          </div>
        </div>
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
            <h3 class="stat-number">{{ $totalLoans }}</h3>
            <p class="stat-label">Total Peminjaman</p>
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
            <i class="fas fa-check-circle"></i>
          </div>
          <div class="stat-info">
            <h3 class="stat-number">{{ $activeLoans->count() }}</h3>
            <p class="stat-label">Sedang Dipinjam</p>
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
            <i class="fas fa-clock"></i>
          </div>
          <div class="stat-info">
            <h3 class="stat-number">{{ $overdueLoans }}</h3>
            <p class="stat-label">Terlambat Kembali</p>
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
            <i class="fas fa-exclamation-triangle"></i>
          </div>
          <div class="stat-info">
            <h3 class="stat-number">Rp {{ number_format($totalFine) }}</h3>
            <p class="stat-label">Total Denda</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Quick Actions -->
<div class="row">
  <div class="col-xl-8 col-lg-7 mb-4">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">
          <i class="fas fa-bolt me-2"></i>Menu Cepat
        </h5>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-4 col-sm-6 mb-3">
            <a href="{{ route('member.borrow') }}" class="quick-action-card bg-primary">
              <div class="quick-action-icon">
                <i class="fas fa-search"></i>
              </div>
              <div class="quick-action-text">
                <h6>Cari Buku</h6>
                <p>Jelajahi koleksi</p>
              </div>
            </a>
          </div>
          
          <div class="col-md-4 col-sm-6 mb-3">
            <a href="{{ route('member.borrow') }}" class="quick-action-card bg-success">
              <div class="quick-action-icon">
                <i class="fas fa-hand-holding"></i>
              </div>
              <div class="quick-action-text">
                <h6>Pinjam Buku</h6>
                <p>Pinjam buku baru</p>
              </div>
            </a>
          </div>
          
          <div class="col-md-4 col-sm-6 mb-3">
            <a href="{{ route('member.return') }}" class="quick-action-card bg-warning">
              <div class="quick-action-icon">
                <i class="fas fa-undo"></i>
              </div>
              <div class="quick-action-text">
                <h6>Kembalikan</h6>
                <p>Kembalikan buku</p>
              </div>
            </a>
          </div>
          
          <div class="col-md-4 col-sm-6 mb-3">
            <a href="{{ route('member.logs') }}" class="quick-action-card bg-info">
              <div class="quick-action-icon">
                <i class="fas fa-history"></i>
              </div>
              <div class="quick-action-text">
                <h6>Riwayat</h6>
                <p>Lihat aktivitas</p>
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
          <i class="fas fa-chart-pie me-2"></i>Statistik Peminjaman
        </h5>
      </div>
      <div class="card-body">
        <canvas id="borrowChart" width="400" height="200"></canvas>
      </div>
    </div>
  </div>
</div>

<!-- Current Loans -->
<div class="row">
  <div class="col-12 mb-4">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">
          <i class="fas fa-book-open me-2"></i>Peminjaman Aktif
        </h5>
      </div>
      <div class="card-body">
        @forelse($activeLoans)
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>Cover</th>
                  <th>Judul Buku</th>
                  <th>Tanggal Pinjam</th>
                  <th>Batas Kembali</th>
                  <th>Status</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @foreach($activeLoans as $loan)
                  <tr>
                    <td>
                      <img src="{{ $loan->book->cover_image_url }}" alt="Cover" class="img-thumbnail" 
                           style="max-width: 50px; max-height: 70px; cursor: pointer;" 
                           onclick="showBookDetail({{ $loan->book->id }})">
                    </td>
                    <td>
                      <strong>{{ $loan->book->judul }}</strong>
                      <br>
                      <small class="text-muted">{{ $loan->book->pengarang }}</small>
                    </td>
                    <td>{{ $loan->tanggal_pinjam->format('d M Y') }}</td>
                    <td>{{ $loan->batas_pengembalian->format('d M Y') }}</td>
                    <td>
                      @if($loan->isOverdue())
                        <span class="badge bg-danger">Terlambat</span>
                      @else
                        <span class="badge bg-success">Aktif</span>
                      @endif
                    </td>
                    <td>
                      <button type="button" class="btn btn-info btn-sm" onclick="showBookDetail({{ $loan->book->id }})">
                        <i class="fas fa-eye me-1"></i>Detail
                      </button>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @empty
          <div class="text-center py-4">
            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
            <h5 class="text-muted">Tidak Ada Peminjaman Aktif</h5>
            <p class="text-muted">Anda tidak memiliki buku yang sedang dipinjam saat ini.</p>
            <a href="{{ route('member.borrow') }}" class="btn btn-primary">
              <i class="fas fa-search me-2"></i>Cari Buku
            </a>
          </div>
        @endforelse
      </div>
    </div>
  </div>
</div>
@endsection

@include('member.partials.book-detail-modal')

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Simple bar chart for borrowing statistics
    const ctx = document.getElementById('borrowChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Sedang Dipinjam', 'Terlambat', 'Tepat Waktu'],
            datasets: [{
                data: [{{ $activeLoans->count() }}, {{ $overdueLoans }}, {{ $totalLoans - $overdueLoans - $activeLoans->count() }}],
                backgroundColor: [
                    'rgba(54, 162, 235, 0.8)',
                    'rgba(255, 193, 7, 0.8)',
                    'rgba(75, 192, 192, 0.8)'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});
</script>

@push('styles')
<style>
.welcome-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
}

.welcome-avatar {
    margin-bottom: 20px;
}

.welcome-avatar img {
    width: 80px;
    height: 80px;
    border: 3px solid rgba(255,255,255,0.3);
}

.welcome-avatar i {
    font-size: 80px;
    opacity: 0.8;
}

.welcome-title {
    font-size: 1.8rem;
    font-weight: 600;
    margin-bottom: 10px;
}

.welcome-subtitle {
    font-size: 1.1rem;
    opacity: 0.9;
    margin-bottom: 20px;
}

.welcome-stats {
    margin-top: 20px;
}

.mini-stat {
    text-align: center;
}

.mini-stat-icon {
    font-size: 24px;
    margin-bottom: 10px;
    display: block;
}

.mini-stat-number {
    font-size: 1.5rem;
    font-weight: 700;
    display: block;
}

.mini-stat-label {
    font-size: 0.8rem;
    opacity: 0.8;
}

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
