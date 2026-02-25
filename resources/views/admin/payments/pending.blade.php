@extends('layouts.admin')

@section('title', 'Pembayaran Pending')
@section('header_title', 'Pembayaran Pending')
@section('header_subtitle', 'Daftar Pembayaran Menunggu Persetujuan')

@section('content')
<div class="page-header">
  <div class="row align-items-center">
    <div class="col">
      <h3 class="page-title">Pembayaran Pending</h3>
      <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.payments.index') }}">Pembayaran</a></li>
        <li class="breadcrumb-item active">Pending</li>
      </ul>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-sm-12">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title">Daftar Pembayaran Menunggu Persetujuan</h5>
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
                  <td>
                    <div class="btn-group">
                      <a href="{{ route('admin.payments.show', $payment->id) }}" class="btn btn-sm btn-info">
                        <i class="fas fa-eye"></i>
                      </a>
                      <button type="button" class="btn btn-sm btn-success" onclick="quickApprove({{ $payment->id }}, '{{ $payment->kode_pembayaran }}')">
                        <i class="fas fa-check"></i>
                      </button>
                      <button type="button" class="btn btn-sm btn-danger" onclick="quickReject({{ $payment->id }}, '{{ $payment->kode_pembayaran }}')">
                        <i class="fas fa-times"></i>
                      </button>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="7" class="text-center">Tidak ada pembayaran pending</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Quick Approve Modal -->
<div class="modal fade" id="approveModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Setujui Pembayaran</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="approveForm" method="POST">
        @csrf
        <div class="modal-body">
          <p>Apakah Anda yakin ingin menyetujui pembayaran <strong id="approvePaymentCode"></strong>?</p>
          <div class="form-group">
            <label>Catatan (Opsional)</label>
            <textarea name="catatan_admin" class="form-control" rows="3" placeholder="Tambahkan catatan jika diperlukan"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success">Setujui</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Quick Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tolak Pembayaran</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="rejectForm" method="POST">
        @csrf
        <div class="modal-body">
          <p>Alasan penolakan pembayaran <strong id="rejectPaymentCode"></strong>:</p>
          <div class="form-group">
            <label>Catatan <span class="text-danger">*</span></label>
            <textarea name="catatan_admin" class="form-control" rows="3" required placeholder="Masukkan alasan penolakan"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger">Tolak</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
let currentPaymentId = null;

function quickApprove(id, code) {
    currentPaymentId = id;
    document.getElementById('approvePaymentCode').textContent = code;
    document.getElementById('approveForm').action = '/admin/payments/' + id + '/approve';
    new bootstrap.Modal(document.getElementById('approveModal')).show();
}

function quickReject(id, code) {
    currentPaymentId = id;
    document.getElementById('rejectPaymentCode').textContent = code;
    document.getElementById('rejectForm').action = '/admin/payments/' + id + '/reject';
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}

$(document).ready(function() {
    $('#payments-table').DataTable({
        "pageLength": 10,
        "ordering": true,
        "searching": true
    });
});
</script>
@endpush
