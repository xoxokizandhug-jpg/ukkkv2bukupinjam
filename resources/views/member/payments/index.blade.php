@extends('layouts.member')

@section('title', 'Riwayat Pembayaran')
@section('header_title', 'Riwayat Pembayaran')
@section('header_subtitle', 'Daftar Pembayaran Denda')

@section('content')
<div class="page-header">
  <div class="row align-items-center">
    <div class="col">
      <h3 class="page-title">Riwayat Pembayaran</h3>
      <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('member.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Riwayat Pembayaran</li>
      </ul>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-sm-12">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title">Daftar Pembayaran</h5>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover table-center mb-0" id="payments-table">
            <thead>
              <tr>
                <th>Kode Pembayaran</th>
                <th>Transaksi</th>
                <th>Buku</th>
                <th>Jumlah</th>
                <th>Metode</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($payments as $payment)
                <tr>
                  <td>{{ $payment->kode_pembayaran }}</td>
                  <td>{{ $payment->transaction->kode_transaksi }}</td>
                  <td>{{ $payment->transaction->book->judul }}</td>
                  <td>Rp {{ number_format($payment->jumlah, 0, ',', '.') }}</td>
                  <td>
                    <span class="badge bg-info">{{ ucfirst($payment->metode_pembayaran) }}</span>
                  </td>
                  <td>
                    @if($payment->status == 'pending')
                      <span class="badge bg-warning">Menunggu Persetujuan</span>
                    @elseif($payment->status == 'approved')
                      <span class="badge bg-success">Disetujui</span>
                    @else
                      <span class="badge bg-danger">Ditolak</span>
                    @endif
                  </td>
                  <td>{{ $payment->tanggal_pembayaran->format('d/m/Y') }}</td>
                  <td>
                    <div class="btn-group">
                      <a href="{{ route('member.payments.show', $payment->id) }}" class="btn btn-sm btn-info">
                        <i class="fas fa-eye"></i>
                      </a>
                      @if($payment->status == 'rejected')
                        <a href="{{ route('member.payments.create', $payment->transaction_id) }}" class="btn btn-sm btn-warning">
                          <i class="fas fa-redo"></i>
                        </a>
                      @endif
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="8" class="text-center">Tidak ada data pembayaran</td>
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
