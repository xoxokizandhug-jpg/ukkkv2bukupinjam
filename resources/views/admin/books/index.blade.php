@extends('layouts.admin')

@section('title', 'Kelola Buku')
@section('header_title', 'Kelola Buku')
@section('header_subtitle', 'Data Buku Perpustakaan')

@section('content')
<div class="page-header">
  <div class="row align-items-center">
    <div class="col">
      <h3 class="page-title">Kelola Buku</h3>
      <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Kelola Buku</li>
      </ul>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-sm-12">
    <div class="card">
      <div class="card-header">
        <div class="row align-items-center">
          <div class="col">
            <h5 class="card-title">Daftar Buku</h5>
          </div>
          <div class="col-auto">
            <div class="btn-group" role="group">
              <a href="{{ route('admin.books.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Tambah Buku
              </a>
              <div class="btn-group" role="group">
                <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                  <i class="fas fa-filter me-2"></i>Filter
                </button>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="{{ route('admin.books') }}">Semua Buku</a></li>
                  <li><a class="dropdown-item" href="{{ route('admin.books') }}?filter=active">Buku Aktif</a></li>
                  <li><a class="dropdown-item" href="{{ route('admin.books') }}?filter=trashed">Buku Dihapus</a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover table-center mb-0" id="books-table">
            <thead>
              <tr>
                <th>Cover</th>
                <th>Kode Buku</th>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th>Stok</th>
                <th>Status</th>
                <th class="text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($books as $book)
                <tr class="{{ $book->trashed() ? 'table-warning' : '' }}">
                  <td>
                    <img src="{{ $book->cover_image_url }}" alt="Cover" class="img-thumbnail" style="max-width: 60px; max-height: 80px;">
                    @if($book->trashed())
                      <span class="badge bg-danger ms-2">Dihapus</span>
                    @endif
                  </td>
                  <td>{{ $book->kode_buku }}</td>
                  <td>
                    <strong>{{ $book->judul }}</strong>
                    @if($book->trashed())
                      <br><small class="text-muted">Dihapus: {{ $book->deleted_at->format('d M Y H:i') }}</small>
                    @endif
                  </td>
                  <td>{{ $book->pengarang }}</td>
                  <td>{{ $book->penerbit }}</td>
                  <td>{{ $book->tahun_terbit }}</td>
                  <td>
                    <span class="badge {{ $book->stok > 0 ? 'bg-success' : 'bg-danger' }}">
                      {{ $book->stok }}
                    </span>
                  </td>
                  <td>
                    <span class="badge 
                      @if($book->status == 'tersedia') bg-success
                      @elseif($book->status == 'dipinjam') bg-warning
                      @elseif($book->status == 'rusak') bg-danger
                      @else bg-secondary
                      @endif">
                      {{ ucfirst($book->status) }}
                    </span>
                  </td>
                  <td class="text-end">
                    <div class="dropdown dropdown-action">
                      <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-ellipsis-v"></i>
                      </a>
                      <div class="dropdown-menu dropdown-menu-right">
                        @if($book->trashed())
                          <a href="#" class="dropdown-item text-success" onclick="confirmRestore('{{ route('admin.books.restore', $book) }}', '{{ $book->judul }}')">
                            <i class="fas fa-undo me-2"></i>Restore
                          </a>
                          <a href="#" class="dropdown-item text-danger" onclick="confirmForceDelete('{{ route('admin.books.force-delete', $book) }}', '{{ $book->judul }}')">
                            <i class="fas fa-trash-alt me-2"></i>Hapus Permanen
                          </a>
                        @else
                          <a href="{{ route('admin.books.edit', $book) }}" class="dropdown-item">
                            <i class="fas fa-edit me-2"></i>Edit
                          </a>
                          <a href="#" class="dropdown-item text-danger" onclick="confirmDelete('{{ route('admin.books.delete', $book) }}', '{{ $book->judul }}')">
                            <i class="fas fa-trash-alt me-2"></i>Hapus
                          </a>
                        @endif
                      </div>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="9" class="text-center text-muted py-4">
                    <i class="fas fa-inbox fa-3x mb-3"></i>
                    <h5>Tidak ada data buku</h5>
                    <p>Belum ada buku yang tersedia.</p>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        
        <!-- Pagination -->
        @if($books->hasPages())
          <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted">
              Menampilkan {{ $books->firstItem() }} - {{ $books->lastItem() }} dari {{ $books->total() }} data
            </div>
            <div>
              {{ $books->links() }}
            </div>
          </div>
        @endif
      </div>
    </div>
  </div>
</div>

<!-- Forms for actions -->
<form id="deleteForm" method="POST" style="display: none;">
  @csrf
  @method('DELETE')
</form>

<form id="restoreForm" method="POST" style="display: none;">
  @csrf
</form>

<form id="forceDeleteForm" method="POST" style="display: none;">
  @csrf
  @method('DELETE')
</form>
@endsection

@push('scripts')
<script>
function confirmDelete(url, bookTitle) {
  if (confirm('Apakah Anda yakin ingin menghapus buku "' + bookTitle + '"? Buku akan dihapus sementara dan dapat dikembalikan.')) {
    var form = document.getElementById('deleteForm');
    form.action = url;
    form.submit();
  }
}

function confirmRestore(url, bookTitle) {
  if (confirm('Apakah Anda yakin ingin mengembalikan buku "' + bookTitle + '"?')) {
    var form = document.getElementById('restoreForm');
    form.action = url;
    form.submit();
  }
}

function confirmForceDelete(url, bookTitle) {
  if (confirm('Apakah Anda yakin ingin menghapus permanen buku "' + bookTitle + '"? Tindakan ini tidak dapat dibatalkan!')) {
    var form = document.getElementById('forceDeleteForm');
    form.action = url;
    form.submit();
  }
}

$(document).ready(function() {
  $('#books-table').DataTable({
    pageLength: 10,
    ordering: true,
    searching: true,
    responsive: true,
    language: {
      search: "Cari:",
      lengthMenu: "Tampilkan _MENU_ data per halaman",
      zeroRecords: "Tidak ada data yang ditemukan",
      info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
      infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
      infoFiltered: "(difilter dari _MAX_ total data)",
      paginate: {
        first: "Pertama",
        last: "Terakhir",
        next: "Selanjutnya",
        previous: "Sebelumnya"
      }
    }
  });
});
</script>
@endpush

@push('styles')
<style>
.table td {
  vertical-align: middle;
}

.img-thumbnail {
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.dropdown-action .action-icon {
  color: #6c757d;
  font-size: 18px;
  padding: 8px;
  border-radius: 4px;
  transition: all 0.3s ease;
}

.dropdown-action .action-icon:hover {
  color: #495057;
  background-color: #f8f9fa;
}

.table-warning {
  background-color: rgba(255, 193, 7, 0.1) !important;
}

.badge {
  font-size: 0.75rem;
  padding: 0.375rem 0.75rem;
}

.text-muted {
  color: #6c757d !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white !important;
  border: none;
}

.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white !important;
  border: none;
}
</style>
@endpush
