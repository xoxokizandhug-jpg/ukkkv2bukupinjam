@extends('layouts.admin')

@section('title', 'Pembayaran Ditolak')
@section('header_title', 'Pembayaran Ditolak')
@section('header_subtitle', 'Daftar Pembayaran yang Ditolak')

@section('content')
<div class="page-header">
  <div class="row align-items-center">
    <div class="col">
      <h3 class="page-title">Pembayaran Ditolak</h3>
      <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.payments.index') }}">Pembayaran</a></li>
        <li class="breadcrumb-item active">Ditolak</li>
      </ul>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-sm-12">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title">Daftar Pembayaran Ditolak</h5>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover table-center mb-0" id="payments-table">
            <thead>
              <tr>
                <th>Kode Pembayaran</th>
                <th>Siswa</th>
                <th>Buku</th>
                <th>Jumlah</th>
                <th>Metode</th>
                <th>Tanggal Upload</th>
                <th>Tanggal Reject</th>
                <th>Ditolak Oleh</th>
                <th>Catatan</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($payments as $payment)
                <tr>
                  <td>{{ $payment->kode_pembayaran }}</td>
                  <td>{{ $payment->transaction->member->nama_lengkap }}</td>
                  <td>{{ $payment->transaction->book->judul }}</td>
                  <td>Rp {{ number_format($payment->jumlah, 0, ',', '.') }}</td>
                  <td>
                    <span class="badge bg-info">{{ ucfirst($payment->metode_pembayaran) }}</span>
                  </td>
                  <td>{{ $payment->tanggal_pembayaran->format('d/m/Y H:i') }}</td>
                  <td>{{ $payment->tanggal_approve ? $payment->tanggal_approve->format('d/m/Y H:i') : '-' }}</td>
                  <td>{{ $payment->approvedBy ? $payment->approvedBy->nama_lengkap : '-' }}</td>
                  <td>
                    <span class="text-muted" title="{{ $payment->catatan_admin }}">
                      {{ Str::limit($payment->catatan_admin, 30) }}
                    </span>
                  </td>
                  <td>
                    <a href="{{ route('admin.payments.show', $payment->id) }}" class="btn btn-sm btn-info">
                      <i class="fas fa-eye"></i>
                    </a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="10" class="text-center">Tidak ada pembayaran ditolak</td>
                </tr>
              @endforelse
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
$(document).ready(function() {
    $('#payments-table').DataTable({
        "pageLength": 10,
        "ordering": true,
        "searching": true
    });
});
</script>
@endpush
