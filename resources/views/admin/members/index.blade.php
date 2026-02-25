@extends('layouts.admin')

@section('title', 'Kelola Anggota')
@section('header_title', 'Kelola Anggota')
@section('header_subtitle', 'Data Anggota Perpustakaan')

@section('content')
<div class="page-header">
  <div class="row align-items-center">
    <div class="col">
      <h3 class="page-title">Kelola Anggota</h3>
      <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Kelola Anggota</li>
      </ul>
    </div>
    <div class="col-auto">
      <a href="{{ route('admin.members.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Tambah Anggota
      </a>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-sm-12">
    <div class="card card-table">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover table-center mb-0" id="members-table">
            <thead>
              <tr>
                <th>NISN</th>
                <th>Nama Lengkap</th>
                <th>Username</th>
                <th>Kelas</th>
                <th>Jurusan</th>
                <th>Jenis Kelamin</th>
                <th>Status</th>
                <th class="text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($members as $member)
                <tr>
                  <td>{{ $member->nisn }}</td>
                  <td>{{ $member->nama_lengkap }}</td>
                  <td>{{ $member->username }}</td>
                  <td>{{ $member->kelas }}</td>
                  <td>{{ $member->jurusan ?? '-' }}</td>
                  <td>{{ $member->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                  <td>
                    <span class="badge {{ $member->status == 'aktif' ? 'bg-success' : 'bg-danger' }}">
                      {{ ucfirst($member->status) }}
                    </span>
                  </td>
                  <td class="text-end">
                    <div class="dropdown dropdown-action">
                      <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-ellipsis-v"></i></a>
                      <div class="dropdown-menu dropdown-menu-right">
                        <a href="{{ route('admin.members.edit', $member) }}" class="dropdown-item"><i class="fas fa-edit me-2"></i>Edit</a>
                        <a href="#" class="dropdown-item text-danger" onclick="confirmDelete('{{ route('admin.members.destroy', $member) }}', '{{ $member->nama_lengkap }}')"><i class="fas fa-trash-alt me-2"></i>Hapus</a>
                      </div>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="8" class="text-center">Tidak ada data anggota</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<form id="deleteForm" method="POST" style="display: none;">
  @csrf
  @method('DELETE')
</form>

@push('scripts')
<script>
function confirmDelete(url, itemName) {
  if(confirm('Apakah Anda yakin ingin menghapus anggota "' + itemName + '"?')) {
    const form = document.getElementById('deleteForm');
    form.action = url;
    form.submit();
  }
}

$(document).ready(function() {
  $('#members-table').DataTable({
    pageLength: 10,
    ordering: true,
    searching: true
  });
});
</script>
@endpush
@endsection
