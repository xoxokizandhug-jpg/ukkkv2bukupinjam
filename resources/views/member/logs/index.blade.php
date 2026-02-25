@extends('layouts.member')

@section('title', 'Log Aktivitas')
@section('header_title', 'Log Aktivitas')
@section('header_subtitle', 'Riwayat Aktivitas Saya')

@section('content')
<div class="page-header">
  <div class="row align-items-center">
    <div class="col">
      <h3 class="page-title">Log Aktivitas</h3>
      <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('member.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Log Aktivitas</li>
      </ul>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-body">
        <!-- Filter Form -->
        <form method="GET" action="{{ route('member.logs.search') }}" class="mb-4">
          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label>Aksi</label>
                <input type="text" name="action" class="form-control" placeholder="Cari aksi..." value="{{ request('action') }}">
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label>Dari Tanggal</label>
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
              </div>
            </div>
            <div class="col-md-3">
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
                <a href="{{ route('member.logs') }}" class="btn btn-secondary">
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
                    <span class="badge 
                      @if($log->action === 'login') bg-success
                      @elseif($log->action === 'logout') bg-warning
                      @elseif($log->action === 'borrow') bg-info
                      @elseif($log->action === 'return') bg-success
                      @elseif(in_array($log->action, ['create', 'update', 'delete'])) bg-primary
                      @else bg-secondary @endif">
                      {{ ucfirst($log->action) }}
                    </span>
                  </td>
                  <td>{{ $log->description ?? '-' }}</td>
                  <td><code>{{ $log->ip_address ?? '-' }}</code></td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="text-center text-muted">
                    <i class="fas fa-info-circle me-2"></i>Belum ada data log aktivitas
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
