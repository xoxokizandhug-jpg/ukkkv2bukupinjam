<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.ico') }}">
  <title>@yield('title', 'UKK - To Do List')</title>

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
      <a href="{{ route('calculator.form') }}" class="logo">
        <img src="{{ asset('assets/img/logo-icon.png') }}" width="40" height="40" alt="">
        <span>UKK</span>
      </a>
    </div>

    <div class="left-right-menu">
      <a id="toggle_btn" class="left-chev" href="javascript:void(0);"><i class="fas fa-chevron-left"></i></a>
    </div>

    <a id="mobile_btn" class="mobile_btn float-left" href="#sidebar"><i class="fas fa-bars"></i></a>

    <div class="header-nav-blk">
      <h4>@yield('header_title', 'To-Do List')</h4>
      <span>@yield('header_subtitle', 'UKK')</span>
    </div>
  </div>

  <div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
      <div id="sidebar-menu" class="sidebar-menu">
        <ul>
          <li class="active">
            <a href="{{ route('calculator.form') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-01.svg') }}" alt="img">
              <span>Kalkulator</span>
            </a>
          </li>
        </ul>

        <div class="logout-btn">
          <a href="#" class="btn btn-primary">
            <img src="{{ asset('assets/img/icon/lock-out.svg') }}" class="me-2" alt="">Logout
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="page-wrapper bg-wrapper">
    <div class="content">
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
</body>
</html>
