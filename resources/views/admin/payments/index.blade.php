@extends('layouts.admin')

@section('title', 'Kelola Pembayaran')
@section('header_title', 'Kelola Pembayaran')
@section('header_subtitle', 'Verifikasi Pembayaran Denda')

@section('content')
<div class="page-header">
  <div class="row align-items-center">
    <div class="col">
      <h3 class="page-title">Kelola Pembayaran</h3>
      <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Kelola Pembayaran</li>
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
            <h5 class="card-title">Daftar Pembayaran</h5>
          </div>
          <div class="col-auto">
            <div class="btn-group" role="group">
              <a href="{{ route('admin.payments.pending') }}" class="btn btn-warning">
                <i class="fas fa-clock me-2"></i>Menunggu ({{ \App\Models\Payment::where('status', 'pending')->count() }})
              </a>
              <a href="{{ route('admin.payments.approved') }}" class="btn btn-success">
                <i class="fas fa-check me-2"></i>Disetujui
              </a>
              <a href="{{ route('admin.payments.rejected') }}" class="btn btn-danger">
                <i class="fas fa-times me-2"></i>Ditolak
              </a>
            </div>
          </div>
        </div>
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
                <th>Bukti Pembayaran</th>
                <th>Status</th>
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
                  <td>
                    @if($payment->bukti_pembayaran)
                      <a href="javascript:void(0)" onclick="viewPaymentProof('{{ $payment->bukti_pembayaran_url }}', '{{ $payment->kode_pembayaran }}')" class="text-primary">
                        <i class="fas fa-image me-1"></i>Lihat Bukti
                      </a>
                    @else
                      <span class="text-muted">Tidak ada</span>
                    @endif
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
                  <td>{{ $payment->tanggal_pembayaran->format('d/m/Y H:i') }}</td>
                  <td>
                    <div class="btn-group">
                      <a href="{{ route('admin.payments.show', $payment->id) }}" class="btn btn-sm btn-info">
                        <i class="fas fa-eye"></i>
                      </a>
                      @if($payment->status == 'pending')
                        <button type="button" class="btn btn-sm btn-success" onclick="approvePayment({{ $payment->id }})">
                          <i class="fas fa-check"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-danger" onclick="rejectPayment({{ $payment->id }})">
                          <i class="fas fa-times"></i>
                        </button>
                      @endif
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="9" class="text-center">Tidak ada data pembayaran</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Approve -->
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
          <p>Apakah Anda yakin ingin menyetujui pembayaran ini?</p>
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

<!-- Modal Reject -->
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
          <p>Alasan penolakan pembayaran:</p>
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

<!-- Modal View Payment Proof -->
<div class="modal fade" id="proofModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Bukti Pembayaran - <span id="proofPaymentCode"></span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <img id="proofImage" src="" alt="Bukti Pembayaran" class="img-fluid" style="max-height: 500px;">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <a id="proofImageLink" href="" target="_blank" class="btn btn-primary">
          <i class="fas fa-external-link-alt me-2"></i>Buka di Tab Baru
        </a>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
let paymentId = null;

function approvePayment(id) {
    paymentId = id;
    document.getElementById('approveForm').action = '/admin/payments/' + id + '/approve';
    new bootstrap.Modal(document.getElementById('approveModal')).show();
}

function rejectPayment(id) {
    paymentId = id;
    document.getElementById('rejectForm').action = '/admin/payments/' + id + '/reject';
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}

function viewPaymentProof(imageUrl, paymentCode) {
    document.getElementById('proofPaymentCode').textContent = paymentCode;
    document.getElementById('proofImage').src = imageUrl;
    document.getElementById('proofImageLink').href = imageUrl;
    new bootstrap.Modal(document.getElementById('proofModal')).show();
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
