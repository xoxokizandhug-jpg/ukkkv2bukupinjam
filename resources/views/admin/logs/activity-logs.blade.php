@extends('layouts.admin')

@section('title', 'Log Aktivitas')
@section('header_title', 'Log Aktivitas')
@section('header_subtitle', 'Riwayat Aktivitas Sistem')

@section('content')
<div class="page-header">
  <div class="row align-items-center">
    <div class="col">
      <h3 class="page-title">Log Aktivitas</h3>
      <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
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
        <form id="filter-form" class="mb-4">
          <div class="row">
            <div class="col-md-2">
              <div class="form-group">
                <label>Tipe Log</label>
                <select name="log_type" id="log_type" class="form-control">
                  <option value="">Semua</option>
                  <option value="system">System</option>
                  <option value="security">Security</option>
                  <option value="transaction">Transaction</option>
                  <option value="user_management">User Management</option>
                </select>
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group">
                <label>Module</label>
                <select name="module" id="module" class="form-control">
                  <option value="">Semua</option>
                  <option value="books">Books</option>
                  <option value="members">Members</option>
                  <option value="transactions">Transactions</option>
                  <option value="settings">Settings</option>
                </select>
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label>Aktivitas</label>
                <input type="text" name="activity" id="activity" class="form-control" placeholder="Cari aktivitas...">
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group">
                <label>Dari Tanggal</label>
                <input type="date" name="date_from" id="date_from" class="form-control">
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group">
                <label>Sampai Tanggal</label>
                <input type="date" name="date_to" id="date_to" class="form-control">
              </div>
            </div>
            <div class="col-md-1">
              <div class="form-group">
                <label>&nbsp;</label>
                <button type="button" class="btn btn-primary" onclick="resetFilters()">
                  <i class="fas fa-redo me-1"></i>Reset
                </button>
              </div>
            </div>
          </div>
        </form>

        <!-- Activity Logs Table -->
        <div class="table-responsive">
          <table class="table table-striped" id="activity-logs-table">
            <thead>
              <tr>
                <th>Waktu</th>
                <th>Tipe</th>
                <th>Aktivitas</th>
                <th>Deskripsi</th>
                <th>Module</th>
                <th>Dilakukan Oleh</th>
                <th>Target</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td colspan="7" class="text-center text-muted">
                  <i class="fas fa-filter me-2"></i>Silakan pilih filter atau tunggu data dimuat
                </td>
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
<script>
function loadPreviewData() {
    const logType = document.getElementById('log_type').value;
    const module = document.getElementById('module').value;
    const activity = document.getElementById('activity').value;
    const dateFrom = document.getElementById('date_from').value;
    const dateTo = document.getElementById('date_to').value;
    
    const params = new URLSearchParams();
    if (logType) params.append('log_type', logType);
    if (module) params.append('module', module);
    if (activity) params.append('activity', activity);
    if (dateFrom) params.append('date_from', dateFrom);
    if (dateTo) params.append('date_to', dateTo);
    
    fetch(`/admin/logs/activity/preview?${params.toString()}`)
        .then(response => response.json())
        .then(data => {
            updatePreviewTable(data);
        })
        .catch(error => {
            console.error('Error loading preview data:', error);
        });
}

function updatePreviewTable(data) {
    const tbody = document.querySelector('#activity-logs-table tbody');
    
    if (data.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center text-muted">
                    <i class="fas fa-info-circle me-2"></i>Tidak ada data yang sesuai dengan filter
                </td>
            </tr>
        `;
        return;
    }
    
    tbody.innerHTML = data.map((log, index) => `
        <tr>
            <td>${log.created_at}</td>
            <td>
                <span class="badge bg-${log.log_type_color}">${log.log_type}</span>
            </td>
            <td>
                <span class="badge bg-light text-dark">${log.activity}</span>
            </td>
            <td>${log.description}</td>
            <td>
                <span class="badge bg-outline-primary">${log.module}</span>
            </td>
            <td>
                ${log.performed_by}
                <small class="text-muted d-block">(${log.performed_by_type})</small>
            </td>
            <td>
                ${log.target}
                <small class="text-muted d-block">(${log.target_type})</small>
            </td>
        </tr>
    `).join('');
}

function resetFilters() {
    document.getElementById('log_type').value = '';
    document.getElementById('module').value = '';
    document.getElementById('activity').value = '';
    document.getElementById('date_from').value = '';
    document.getElementById('date_to').value = '';
    loadPreviewData();
}

// Auto-load preview when filters change
document.addEventListener('DOMContentLoaded', function() {
    // Load initial data
    loadPreviewData();
    
    // Add event listeners for auto-refresh
    ['log_type', 'module', 'activity', 'date_from', 'date_to'].forEach(id => {
        document.getElementById(id).addEventListener('change', loadPreviewData);
    });
    
    // Add event listener for activity search with debounce
    let searchTimeout;
    document.getElementById('activity').addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(loadPreviewData, 500);
    });
});
</script>
@endpush
