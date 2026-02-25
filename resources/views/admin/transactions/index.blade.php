@extends('layouts.admin')

@section('title', 'Kelola Transaksi')
@section('header_title', 'Kelola Transaksi')
@section('header_subtitle', 'Data Transaksi Peminjaman')

@section('content')
<div class="page-header">
  <div class="row align-items-center">
    <div class="col">
      <h3 class="page-title">Kelola Transaksi</h3>
      <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Kelola Transaksi</li>
      </ul>
    </div>
    <div class="col-auto">
      <a href="{{ route('admin.transactions.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Tambah Transaksi
      </a>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-sm-12">
    <div class="card card-table">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover table-center mb-0" id="transactions-table">
            <thead>
              <tr>
                <th>Kode Transaksi</th>
                <th>Anggota</th>
                <th>Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Batas Kembali</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th>Denda</th>
                <th class="text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($transactions as $transaction)
                <tr>
                  <td>{{ $transaction->kode_transaksi }}</td>
                  <td>{{ $transaction->member->nama_lengkap }}</td>
                  <td>{{ $transaction->book->judul }}</td>
                  <td>{{ $transaction->tanggal_pinjam->format('d M Y') }}</td>
                  <td>{{ $transaction->batas_pengembalian->format('d M Y') }}</td>
                  <td>{{ $transaction->tanggal_kembali ? $transaction->tanggal_kembali->format('d M Y') : '-' }}</td>
                  <td>
                    <span class="badge 
                      @if($transaction->status == 'dipinjam') bg-warning
                      @elseif($transaction->status == 'dikembalikan') bg-success
                      @else bg-danger
                      @endif">
                      {{ ucfirst($transaction->status) }}
                    </span>
                  </td>
                  <td>Rp {{ number_format($transaction->denda) }}</td>
                  <td class="text-end">
                    @if($transaction->status == 'dipinjam' && $transaction->book->exists)
                      <form action="{{ route('admin.transactions.return', $transaction) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin buku ini dikembalikan?')">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">
                          <i class="fas fa-undo me-1"></i>Kembalikan
                        </button>
                      </form>
                    @else
                      <button type="button" class="btn btn-secondary btn-sm" disabled>
                        <i class="fas fa-check me-1"></i>Selesai
                      </button>
                    @endif
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="9" class="text-center">Tidak ada data transaksi</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
  $('#transactions-table').DataTable({
    pageLength: 10,
    ordering: true,
    searching: true
  });
});
</script>
@endpush
@endsection
