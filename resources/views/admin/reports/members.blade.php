@extends('layouts.admin')

@section('title', 'Laporan Anggota')
@section('header_title', 'Laporan Anggota')
@section('header_subtitle', 'Export Data Anggota Perpustakaan')

@section('content')
<div class="page-header">
  <div class="row align-items-center">
    <div class="col">
      <h3 class="page-title">Laporan Anggota</h3>
      <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.reports.index') }}">Laporan</a></li>
        <li class="breadcrumb-item active">Anggota</li>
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
            <div class="col-md-4">
              <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control" id="status">
                  <option value="">Semua Status</option>
                  <option value="aktif">Aktif</option>
                  <option value="tidak aktif">Tidak Aktif</option>
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label>Kelas</label>
                <select name="kelas" class="form-control" id="kelas">
                  <option value="">Semua Kelas</option>
                  <option value="X">Kelas X</option>
                  <option value="XI">Kelas XI</option>
                  <option value="XII">Kelas XII</option>
                </select>
              </div>
            </div>
            <div class="col-md-4">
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
                <th>NISN</th>
                <th>Nama Lengkap</th>
                <th>Kelas</th>
                <th>Jurusan</th>
                <th>No Telepon</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td colspan="6" class="text-center text-muted">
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
    const status = document.getElementById('status').value;
    const kelas = document.getElementById('kelas').value;
    
    const params = new URLSearchParams();
    if (status) params.append('status', status);
    if (kelas) params.append('kelas', kelas);
    
    fetch(`/admin/reports/members/preview?${params.toString()}`)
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
                <td colspan="6" class="text-center text-muted">
                    <i class="fas fa-info-circle me-2"></i>Tidak ada data yang sesuai dengan filter
                </td>
            </tr>
        `;
        return;
    }
    
    tbody.innerHTML = data.map((member, index) => `
        <tr>
            <td>${member.nisn}</td>
            <td>${member.nama_lengkap}</td>
            <td class="text-center">${member.kelas}</td>
            <td>${member.jurusan}</td>
            <td>${member.no_telepon}</td>
            <td><span class="badge bg-${member.status_color}">${member.status}</span></td>
        </tr>
    `).join('');
}

function exportExcel() {
    const form = document.getElementById('filter-form');
    const formData = new FormData(form);
    
    const params = new URLSearchParams();
    for (let [key, value] of formData.entries()) {
        if (value) params.append(key, value);
    }
    
    window.location.href = `/admin/reports/members/excel?${params.toString()}`;
}

function exportPdf() {
    const form = document.getElementById('filter-form');
    const formData = new FormData(form);
    
    const params = new URLSearchParams();
    for (let [key, value] of formData.entries()) {
        if (value) params.append(key, value);
    }
    
    window.location.href = `/admin/reports/members/pdf?${params.toString()}`;
}

// Auto-load preview when filters change
document.addEventListener('DOMContentLoaded', function() {
    // Load initial data
    loadPreviewData();
    
    // Add event listeners for auto-refresh
    ['status', 'kelas'].forEach(id => {
        document.getElementById(id).addEventListener('change', loadPreviewData);
    });
});
</script>
@endpush
