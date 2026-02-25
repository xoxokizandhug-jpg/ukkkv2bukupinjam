@extends('layouts.member')

@section('title', 'Pinjam Buku')
@section('header_title', 'Pinjam Buku')
@section('header_subtitle', 'Pilih Buku Yang Ingin Dipinjam')

@section('content')
<div class="page-header">
  <div class="row align-items-center">
    <div class="col">
      <h3 class="page-title">Pinjam Buku</h3>
      <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('member.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Pinjam Buku</li>
      </ul>
    </div>
    <div class="col-auto">
      <form action="{{ route('member.search.books') }}" method="GET" class="d-flex">
        <input type="text" name="q" class="form-control me-2" placeholder="Cari buku..." value="{{ $query ?? '' }}">
        <button type="submit" class="btn btn-primary">
          <i class="fas fa-search"></i>
        </button>
      </form>
    </div>
  </div>
</div>

@if(isset($query))
  <div class="alert alert-info">
    <i class="fas fa-info-circle me-2"></i>
    Hasil pencarian untuk: <strong>{{ $query }}</strong>
    <a href="{{ route('member.borrow') }}" class="float-end">Reset</a>
  </div>
@endif

<div class="row">
  @forelse($books as $book)
    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
      <div class="card book-card">
        <div class="card-body">
          <div class="row">
            <div class="col-md-3">
              <img src="{{ $book->cover_image_url }}" alt="Cover" class="card-img-top" 
                   style="width: 100%; height: 200px; object-fit: cover; cursor: pointer;" 
                   onclick="showBookDetail({{ $book->id }})">
            </div>
            <div class="col-md-9">
              <h5 class="card-title">{{ $book->judul }}</h5>
              <p class="text-muted mb-2">
                <i class="fas fa-user me-1"></i>{{ $book->pengarang }}
              </p>
              <p class="text-muted mb-2">
                <i class="fas fa-building me-1"></i>{{ $book->penerbit }}
              </p>
              <p class="text-muted mb-2">
                <i class="fas fa-calendar me-1"></i>{{ $book->tahun_terbit }}
              </p>
              @if($book->kategori)
                <p class="text-muted mb-2">
                  <i class="fas fa-tag me-1"></i>{{ $book->kategori }}
                </p>
              @endif
              
              <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                  <span class="badge {{ $book->stok > 0 ? 'bg-success' : 'bg-danger' }}">
                    Stok: {{ $book->stok }}
                  </span>
                </div>
                <div>
                  <button type="button" class="btn btn-info btn-sm me-2" onclick="showBookDetail({{ $book->id }})">
                    <i class="fas fa-eye me-1"></i>Detail
                  </button>
                  <form action="{{ route('member.borrow.book', $book) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin meminjam buku ini?')">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm" {{ $book->stok <= 0 ? 'disabled' : '' }}>
                      <i class="fas fa-hand-holding me-1"></i>Pinjam
                    </button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  @empty
    <div class="col-12">
      <div class="text-center py-5">
        <i class="fas fa-book fa-4x text-muted mb-3"></i>
        <h4 class="text-muted">Tidak ada buku tersedia</h4>
        <p class="text-muted">
          @if(isset($query))
            Tidak ada buku yang cocok dengan pencarian "{{ $query }}"
          @else
            Saat ini tidak ada buku yang tersedia untuk dipinjam
          @endif
        </p>
        <a href="{{ route('member.borrow') }}" class="btn btn-primary">
          <i class="fas fa-sync me-2"></i>Lihat Semua Buku
        </a>
      </div>
    </div>
  @endforelse
</div>

@if($books->hasPages())
  <div class="row">
    <div class="col-12">
      <div class="d-flex justify-content-center">
        {{ $books->links() }}
      </div>
    </div>
  </div>
@endif

@include('member.partials.book-detail-modal')

@push('scripts')
<style>
.book-card {
  height: 100%;
  transition: transform 0.2s;
}

.book-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.card-title {
  font-size: 1.1rem;
  font-weight: 600;
  line-height: 1.4;
  min-height: 2.8rem;
}
</style>
@endpush
@endsection
