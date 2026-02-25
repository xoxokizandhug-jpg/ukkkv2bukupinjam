@extends('layouts.member')

@section('title', 'Detail Pembayaran')
@section('header_title', 'Detail Pembayaran')
@section('header_subtitle', 'Status Pembayaran Denda')

@section('content')
<div class="page-header">
  <div class="row align-items-center">
    <div class="col">
      <h3 class="page-title">Detail Pembayaran</h3>
      <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('member.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('member.payments.index') }}">Riwayat Pembayaran</a></li>
        <li class="breadcrumb-item active">Detail</li>
      </ul>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-sm-12">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title">Informasi Pembayaran</h5>
      </div>
      <div class="card-body">
        <div class="row mb-4">
          <div class="col-md-6">
            <p><strong>Kode Pembayaran:</strong> {{ $payment->kode_pembayaran }}</p>
            <p><strong>Judul Buku:</strong> {{ $payment->transaction->book->judul }}</p>
            <p><strong>Kode Transaksi:</strong> {{ $payment->transaction->kode_transaksi }}</p>
            <p><strong>Tanggal Pinjam:</strong> {{ $payment->transaction->tanggal_pinjam->format('d/m/Y') }}</p>
            <p><strong>Batas Pengembalian:</strong> {{ $payment->transaction->batas_pengembalian->format('d/m/Y') }}</p>
          </div>
          <div class="col-md-6">
            <p><strong>Jumlah:</strong> Rp {{ number_format($payment->jumlah, 0, ',', '.') }}</p>
            <p><strong>Metode Pembayaran:</strong> {{ ucfirst($payment->metode_pembayaran) }}</p>
            <p><strong>Tanggal Pembayaran:</strong> {{ $payment->tanggal_pembayaran->format('d/m/Y H:i') }}</p>
            <p><strong>Status:</strong> 
              <span class="badge 
                @if($payment->status == 'pending') bg-warning
                @elseif($payment->status == 'approved') bg-success
                @else bg-danger
                @endif">
                @if($payment->status == 'pending') Menunggu Persetujuan
                @elseif($payment->status == 'approved') Disetujui
                @else Ditolak
                @endif
              </span>
            </p>
            @if($payment->approvedBy)
              <p><strong>Diproses Oleh:</strong> {{ $payment->approvedBy->nama_lengkap }}</p>
            @endif
          </div>
        </div>

        @if($payment->keterangan)
          <div class="mb-4">
            <p><strong>Keterangan:</strong></p>
            <div class="alert alert-info">
              {{ $payment->keterangan }}
            </div>
          </div>
        @endif

        @if($payment->bukti_pembayaran)
          <div class="mb-4">
            <p><strong>Bukti Pembayaran:</strong></p>
            <a href="javascript:void(0)" onclick="viewPaymentProof('{{ $payment->bukti_pembayaran_url }}', '{{ $payment->kode_pembayaran }}')" class="text-primary">
              <img src="{{ $payment->bukti_pembayaran_url }}" alt="Bukti Pembayaran" class="img-thumbnail" style="max-width: 400px; border: 1px solid #ddd; border-radius: 5px; cursor: pointer;">
            </a>
            <br>
            <small class="text-muted">Klik gambar untuk melihat ukuran penuh</small>
          </div>
        @endif

        @if($payment->catatan_admin)
          <div class="mb-4">
            <p><strong>Catatan Admin:</strong></p>
            <div class="alert 
              @if($payment->status == 'approved') alert-success
              @else alert-danger
              @endif">
              {{ $payment->catatan_admin }}
            </div>
          </div>
        @endif

        <div class="row">
          <div class="col-md-6">
            @if($payment->status == 'pending')
              <div class="alert alert-warning">
                <i class="fas fa-clock me-2"></i>
                Pembayaran Anda sedang dalam proses verifikasi oleh admin.
                <br>
                <small>Estimasi waktu: 1x24 jam</small>
              </div>
            @elseif($payment->status == 'approved')
              <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>
                Pembayaran Anda telah disetujui. Buku telah dikembalikan otomatis.
                <br>
                <small>Terima kasih telah mengembalikan buku tepat waktu.</small>
              </div>
            @else
              <div class="alert alert-danger">
                <i class="fas fa-times-circle me-2"></i>
                Pembayaran Anda ditolak. Silakan upload ulang bukti pembayaran.
                <br>
                <a href="{{ route('member.payments.create', $payment->transaction_id) }}" class="btn btn-sm btn-warning mt-2">
                  <i class="fas fa-upload me-1"></i>Upload Ulang
                </a>
              </div>
            @endif
          </div>
          <div class="col-md-6">
            <div class="card bg-light">
              <div class="card-body">
                <h6 class="card-title">Informasi Penting</h6>
                <ul class="mb-0">
                  <li>Pastikan bukti pembayaran jelas dan terbaca</li>
                  <li>Proses verifikasi membutuhkan waktu 1x24 jam</li>
                  <li>Jika ditolak, periksa catatan admin</li>
                  <li>Buku akan dikembalikan otomatis setelah disetujui</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-sm-12">
    <a href="{{ route('member.payments.index') }}" class="btn btn-secondary">
      <i class="fas fa-arrow-left me-2"></i>Kembali ke Riwayat Pembayaran
    </a>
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
function viewPaymentProof(imageUrl, paymentCode) {
    document.getElementById('proofPaymentCode').textContent = paymentCode;
    document.getElementById('proofImage').src = imageUrl;
    document.getElementById('proofImageLink').href = imageUrl;
    new bootstrap.Modal(document.getElementById('proofModal')).show();
}
</script>
@endpush
