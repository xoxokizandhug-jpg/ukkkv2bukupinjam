@extends('layouts.admin')

@section('title', 'Log User')
@section('header_title', 'Log User')
@section('header_subtitle', 'Riwayat Aktivitas User')

@section('content')
<div class="page-header">
  <div class="row align-items-center">
    <div class="col">
      <h3 class="page-title">Log User</h3>
      <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Log User</li>
      </ul>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-body">
        <!-- Filter Form -->
        <form method="GET" action="{{ route('admin.logs.user.search') }}" class="mb-4">
          <div class="row">
            <div class="col-md-3">
              <div class="form-group">
                <label>Tipe User</label>
                <select name="user_type" class="form-control">
                  <option value="">Semua</option>
                  <option value="admin" {{ request('user_type') == 'admin' ? 'selected' : '' }}>Admin</option>
                  <option value="member" {{ request('user_type') == 'member' ? 'selected' : '' }}>Member</option>
                </select>
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label>Aksi</label>
                <input type="text" name="action" class="form-control" placeholder="Cari aksi..." value="{{ request('action') }}">
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group">
                <label>Dari Tanggal</label>
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group">
                <label>Sampai Tanggal</label>
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary">
                  <i class="fas fa-search me-1"></i>Filter
                </button>
                <a href="{{ route('admin.logs.user') }}" class="btn btn-secondary">
                  <i class="fas fa-times me-1"></i>Reset
                </a>
              </div>
            </div>
        </form>

        <!-- Logs Table -->
        <div class="table-responsive">
          <table class="table table-striped" id="user-logs-table">
            <thead>
              <tr>
                <th>Waktu</th>
                <th>User</th>
                <th>Tipe</th>
                <th>Aksi</th>
                <th>Deskripsi</th>
                <th>IP Address</th>
              </tr>
            </thead>
            <tbody>
              @forelse($userLogs as $log)
                <tr>
                  <td>{{ $log->created_at->format('d M Y H:i') }}</td>
                  <td>
                    @if($log->user)
                      {{ $log->user->nama_lengkap }}
                      <small class="text-muted d-block">({{ $log->user_type }})</small>
                    @else
                      <span class="text-muted">User tidak ditemukan</span>
                    @endif
                  </td>
                  <td>
                    <span class="badge 
                      @if($log->user_type === 'admin') bg-primary
                      @elseif($log->user_type === 'member') bg-success
                      @else bg-secondary @endif">
                      {{ $log->user_type }}
                    </span>
                  </td>
                  <td>
                    <span class="badge 
                      @if($log->action === 'login') bg-success
                      @elseif($log->action === 'logout') bg-warning
                      @elseif(in_array($log->action, ['create', 'update', 'delete'])) bg-info
                      @else bg-secondary @endif">
                      {{ $log->action }}
                    </span>
                  </td>
                  <td>{{ $log->description ?? '-' }}</td>
                  <td><code>{{ $log->ip_address ?? '-' }}</code></td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="text-center text-muted">
                    <i class="fas fa-info-circle me-2"></i>Belum ada data log user
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center mt-3">
          <div class="text-muted">
            Menampilkan {{ $userLogs->firstItem() }} sampai {{ $userLogs->lastItem() }} dari {{ $userLogs->total() }} data
          </div>
          {{ $userLogs->links() }}
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#user-logs-table').DataTable({
        "pageLength": 25,
        "ordering": false,
        "searching": false,
        "info": false,
        "lengthChange": false
    });
});
</script>
@endpush
