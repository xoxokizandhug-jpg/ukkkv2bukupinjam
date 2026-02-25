<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/logopinjambuku.png') }}">
  <title>@yield('title', 'Perpustakaan SMA')</title>

  <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/fontawesome/css/fontawesome.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/plugins/datatables/datatables.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/select2.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bootstrap-datetimepicker.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">
</head>

<body>
<div class="main-wrapper">

  <div class="header">
    <div class="header-left">
      <a href="{{ route('admin.dashboard') }}" class="logo">
        @if($logo = \App\Models\Setting::get('app_logo'))
          <img src="{{ asset('storage/logos/' . $logo) }}" width="40" height="40" alt="">
        @else
          <img src="{{ asset('assets/img/logopinjambuku.png') }}" width="40" height="40" alt="">
        @endif
        <span>{{ \App\Models\Setting::get('app_name', 'Perpustakaan') }}</span>
      </a>
    </div>

    <div class="left-right-menu">
      <a id="toggle_btn" class="left-chev" href="javascript:void(0);"><i class="fas fa-chevron-left"></i></a>
    </div>

    <a id="mobile_btn" class="mobile_btn float-left" href="#sidebar"><i class="fas fa-bars"></i></a>

    <div class="header-nav-blk">
      <h4>@yield('header_title', 'Dashboard Admin')</h4>
      <span>@yield('header_subtitle', 'Perpustakaan SMA')</span>
    </div>

    <div class="header-nav-right">
      <div class="dropdown">
        <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
          <img src="{{ Auth::guard('admin')->user()->photo_url }}" alt="User" class="rounded-circle" width="32" height="32" style="object-fit: cover;">
          <span class="ms-2">{{ Auth::guard('admin')->user()->nama_lengkap }}</span>
        </a>
        <div class="dropdown-menu dropdown-menu-right">
          <div class="dropdown-item-text">
            <div class="d-flex align-items-center">
              <img src="{{ Auth::guard('admin')->user()->photo_url }}" alt="User" class="rounded-circle me-2" width="40" height="40" style="object-fit: cover;">
              <div>
                <div class="fw-bold">{{ Auth::guard('admin')->user()->nama_lengkap }}</div>
                <div class="text-muted small">{{ ucfirst(Auth::guard('admin')->user()->role) }}</div>
              </div>
            </div>
          </div>
          <div class="dropdown-divider"></div>
          <a href="{{ route('admin.settings.index') }}" class="dropdown-item">
            <i class="fas fa-cog me-2"></i>Pengaturan
          </a>
          <a href="{{ route('admin.dashboard') }}" class="dropdown-item">
            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
          </a>
          <div class="dropdown-divider"></div>
          <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="dropdown-item text-danger">
              <i class="fas fa-sign-out-alt me-2"></i>Logout
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
      <div id="sidebar-menu" class="sidebar-menu">
        <ul>
          <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-01.svg') }}" alt="img">
              <span>Dashboard</span>
            </a>
          </li>
          <li class="{{ request()->routeIs('admin.books*') ? 'active' : '' }}">
            <a href="{{ route('admin.books') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-02.svg') }}" alt="img">
              <span>Kelola Buku</span>
            </a>
          </li>
          <li class="{{ request()->routeIs('admin.members*') ? 'active' : '' }}">
            <a href="{{ route('admin.members') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-03.svg') }}" alt="img">
              <span>Kelola Anggota</span>
            </a>
          </li>
          <li class="{{ request()->routeIs('admin.transactions*') ? 'active' : '' }}">
            <a href="{{ route('admin.transactions') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-04.svg') }}" alt="img">
              <span>Transaksi</span>
            </a>
          </li>
          <li class="{{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
            <a href="{{ route('admin.settings.index') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-05.svg') }}" alt="img">
              <span>Pengaturan</span>
            </a>
          </li>
          <li class="{{ request()->routeIs('admin.logs*') ? 'active' : '' }}">
            <a href="{{ route('admin.logs.user') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-06.svg') }}" alt="img">
              <span>Log Aktivitas</span>
            </a>
          </li>
          <li class="{{ request()->routeIs('admin.payments*') ? 'active' : '' }}">
            <a href="{{ route('admin.payments.index') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-07.svg') }}" alt="img">
              <span>Pembayaran Denda</span>
            </a>
          </li>
          <li class="{{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
            <a href="{{ route('admin.reports.index') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-08.svg') }}" alt="img">
              <span>Laporan</span>
            </a>
          </li>
        </ul>
      </div>
    </div>
  </div>

  <div class="page-wrapper bg-wrapper">
    <div class="content">
      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          {{ session('success') }}
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
      @endif

      @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          {{ session('error') }}
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
      @endif

      @yield('content')
    </div>
  </div>

</div>

<div class="sidebar-overlay" data-reff=""></div>

<script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('assets/js/popper.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

<script src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables/datatables.min.js') }}"></script>

<script src="{{ asset('assets/js/jquery.slimscroll.js') }}"></script>
<script src="{{ asset('assets/js/select2.min.js') }}"></script>
<script src="{{ asset('assets/js/moment.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap-datetimepicker.min.js') }}"></script>

<script src="{{ asset('assets/js/app.js') }}"></script>

@stack('scripts')
<style>
.header-nav-right {
  display: flex;
  align-items: center;
  margin-left: auto;
}

.header-nav-right .dropdown-toggle {
  display: flex;
  align-items: center;
  color: #333;
  text-decoration: none;
  padding: 8px 12px;
  border-radius: 6px;
  transition: background-color 0.2s;
}

.header-nav-right .dropdown-toggle:hover {
  background-color: #f8f9fa;
  color: #333;
}

.header-nav-right .dropdown-toggle img {
  border: 2px solid #fff;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.dropdown-item-text {
  padding: 8px 16px;
}

.dropdown-item-text img {
  border: 2px solid #fff;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.dropdown-menu {
  min-width: 250px;
}

.dropdown-item {
  display: flex;
  align-items: center;
}

.dropdown-item i {
  width: 20px;
}

/* Header layout adjustment */
.header {
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.header-nav-blk {
  flex: 1;
}
</style>
@endstack
</body>
</html>
