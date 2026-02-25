@extends('layouts.admin')

@section('title', 'Laporan Transaksi')
@section('header_title', 'Laporan Transaksi')
@section('header_subtitle', 'Export Data Transaksi Peminjaman Buku')

@section('content')
<div class="page-header">
  <div class="row align-items-center">
    <div class="col">
      <h3 class="page-title">Laporan Transaksi</h3>
      <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.reports.index') }}">Laporan</a></li>
        <li class="breadcrumb-item active">Transaksi</li>
      </ul>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-sm-12">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title">Filter Laporan</h5>
      </div>
      <div class="card-body">
        <form id="filter-form">
          <div class="row">
            <div class="col-md-3">
              <div class="form-group">
                <label>Tanggal Mulai</label>
                <input type="date" name="start_date" class="form-control" id="start-date">
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label>Tanggal Selesai</label>
                <input type="date" name="end_date" class="form-control" id="end-date">
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control" id="status">
                  <option value="">Semua Status</option>
                  <option value="dipinjam">Dipinjam</option>
                  <option value="dikembalikan">Dikembalikan</option>
                  <option value="terlambat">Terlambat</option>
                </select>
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label>&nbsp;</label>
                <div>
                  <button type="button" class="btn btn-primary me-2" onclick="exportExcel()">
                    <i class="fas fa-file-excel me-2"></i>Export Excel
                  </button>
                  <button type="button" class="btn btn-danger" onclick="exportPdf()">
                    <i class="fas fa-file-pdf me-2"></i>Export PDF
                  </button>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-sm-12">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title">Preview Data</h5>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover table-center mb-0" id="preview-table">
            <thead>
              <tr>
                <th>Kode Transaksi</th>
                <th>Nama Siswa</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Batas Pengembalian</th>
                <th>Status</th>
                <th>Denda</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td colspan="7" class="text-center text-muted">
                  <i class="fas fa-filter me-2"></i>Silakan pilih filter dan klik export untuk melihat preview data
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
    const startDate = document.getElementById('start-date').value;
    const endDate = document.getElementById('end-date').value;
    const status = document.getElementById('status').value;
    
    const params = new URLSearchParams();
    if (startDate) params.append('start_date', startDate);
    if (endDate) params.append('end_date', endDate);
    if (status) params.append('status', status);
    
    fetch(`/admin/reports/transactions/preview?${params.toString()}`)
        .then(response => response.json())
        .then(data => {
            updatePreviewTable(data);
        })
        .catch(error => {
            console.error('Error loading preview data:', error);
        });
}

function updatePreviewTable(data) {
    const tbody = document.querySelector('#preview-table tbody');
    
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
    
    tbody.innerHTML = data.map((transaction, index) => `
        <tr>
            <td>${transaction.kode_transaksi}</td>
            <td>${transaction.member_nama}</td>
            <td>${transaction.book_judul}</td>
            <td>${transaction.tanggal_pinjam}</td>
            <td>${transaction.batas_pengembalian}</td>
            <td><span class="badge bg-${transaction.status_color}">${transaction.status}</span></td>
            <td>Rp ${formatNumber(transaction.denda)}</td>
        </tr>
    `).join('');
}

function formatNumber(num) {
    return new Intl.NumberFormat('id-ID').format(num);
}

function exportExcel() {
    const form = document.getElementById('filter-form');
    const formData = new FormData(form);
    
    const params = new URLSearchParams();
    for (let [key, value] of formData.entries()) {
        if (value) params.append(key, value);
    }
    
    window.location.href = `/admin/reports/transactions/excel?${params.toString()}`;
}

function exportPdf() {
    const form = document.getElementById('filter-form');
    const formData = new FormData(form);
    
    const params = new URLSearchParams();
    for (let [key, value] of formData.entries()) {
        if (value) params.append(key, value);
    }
    
    window.location.href = `/admin/reports/transactions/pdf?${params.toString()}`;
}

// Auto-load preview when filters change
document.addEventListener('DOMContentLoaded', function() {
    // Set default dates (last 30 days)
    const endDate = new Date();
    const startDate = new Date();
    startDate.setDate(endDate.getDate() - 30);
    
    document.getElementById('end-date').value = endDate.toISOString().split('T')[0];
    document.getElementById('start-date').value = startDate.toISOString().split('T')[0];
    
    // Load initial data
    loadPreviewData();
    
    // Add event listeners for auto-refresh
    ['start-date', 'end-date', 'status'].forEach(id => {
        document.getElementById(id).addEventListener('change', loadPreviewData);
    });
});
</script>
@endpush
