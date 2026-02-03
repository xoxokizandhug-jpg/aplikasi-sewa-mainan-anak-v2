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
      <a href="{{ url('/') }}" class="logo">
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
          <!-- Menu untuk User -->
          @if(Auth::check() && Auth::user()->role == 'user')
          <li class="{{ Request::routeIs('user.dashboard') ? 'active' : '' }}">
            <a href="{{ route('user.dashboard') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-01.svg') }}" alt="img">
              <span>Dashboard</span>
            </a>
          </li>
          <li class="{{ Request::routeIs('user.catalog') ? 'active' : '' }}">
            <a href="{{ route('user.catalog') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-08.svg') }}" alt="img">
              <span>Katalog Mainan</span>
            </a>
          </li>
          <li class="{{ Request::routeIs('user.packages.catalog') ? 'active' : '' }}">
            <a href="{{ route('user.packages.catalog') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-15.svg') }}" alt="img">
              <span>Paket Sewa</span>
            </a>
          </li>
          <li class="{{ Request::routeIs('user.cart') ? 'active' : '' }}">
            <a href="{{ route('user.cart') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-07.svg') }}" alt="img">
              <span>Keranjang</span>
            </a>
          </li>
          <li class="{{ Request::routeIs('user.history') ? 'active' : '' }}">
            <a href="{{ route('user.history') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-08.svg') }}" alt="img">
              <span>Riwayat Sewa</span>
            </a>
          </li>
          <li class="{{ Request::routeIs('user.orders') ? 'active' : '' }}">
            <a href="{{ route('user.orders') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-13.svg') }}" alt="img">
              <span>Orders</span>
            </a>
          </li>
          <li class="{{ Request::routeIs('user.logs') ? 'active' : '' }}">
            <a href="{{ route('user.logs') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-13.svg') }}" alt="img">
              <span>Aktivitas</span>
            </a>
          </li>
          <li class="{{ Request::routeIs('user.notifications') ? 'active' : '' }}">
            <a href="{{ route('user.notifications') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-13.svg') }}" alt="img">
              <span>Notifikasi</span>
            </a>
          </li>
          @endif

          <!-- Menu untuk Admin -->
          @if(Auth::check() && Auth::user()->role == 'admin')
          <li class="{{ Request::routeIs('admin.dashboard') ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-01.svg') }}" alt="img">
              <span>Dashboard</span>
            </a>
          </li>
          <li class="{{ Request::routeIs('admin.categories*') ? 'active' : '' }}">
            <a href="{{ route('admin.categories') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-04.svg') }}" alt="img">
              <span>Kelola Kategori</span>
            </a>
          </li>
          <li class="{{ Request::routeIs('admin.toys*') ? 'active' : '' }}">
            <a href="{{ route('admin.toys') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-04.svg') }}" alt="img">
              <span>Kelola Mainan</span>
            </a>
          </li>
          <li class="{{ Request::routeIs('admin.packages*') ? 'active' : '' }}">
            <a href="{{ route('admin.packages') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-15.svg') }}" alt="img">
              <span>Kelola Paket</span>
            </a>
          </li>
          <li class="{{ Request::routeIs('admin.transactions*') ? 'active' : '' }}">
            <a href="{{ route('admin.transactions') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-13.svg') }}" alt="img">
              <span>Transaksi</span>
            </a>
          </li>
          <li class="{{ Request::routeIs('admin.payments*') ? 'active' : '' }}">
            <a href="{{ route('admin.payments') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-13.svg') }}" alt="img">
              <span>Pembayaran</span>
            </a>
          </li>
          <li class="{{ Request::routeIs('admin.shippings*') ? 'active' : '' }}">
            <a href="{{ route('admin.shippings') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-06.svg') }}" alt="img">
              <span>Pengiriman</span>
            </a>
          </li>
          <li class="{{ Request::routeIs('admin.orders*') ? 'active' : '' }}">
            <a href="{{ route('admin.orders') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-13.svg') }}" alt="img">
              <span>Orders</span>
            </a>
          </li>
          <li class="{{ Request::routeIs('admin.logs') ? 'active' : '' }}">
            <a href="{{ route('admin.logs') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-13.svg') }}" alt="img">
              <span>Log Aktivitas</span>
            </a>
          </li>
          <li class="{{ Request::routeIs('admin.notifications') ? 'active' : '' }}">
            <a href="{{ route('admin.notifications') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-13.svg') }}" alt="img">
              <span>Notifikasi</span>
            </a>
          </li>
          <li class="{{ Request::routeIs('admin.reports*') ? 'active' : '' }}">
            <a href="{{ route('admin.reports.finance') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-13.svg') }}" alt="img">
              <span>Laporan</span>
            </a>
          </li>
          @endif

          <!-- Menu untuk Super Admin -->
          @if(Auth::check() && Auth::user()->role == 'super_admin')
          <li class="{{ Request::routeIs('super_admin.dashboard') ? 'active' : '' }}">
            <a href="{{ route('super_admin.dashboard') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-01.svg') }}" alt="img">
              <span>Dashboard</span>
            </a>
          </li>
          <li class="{{ Request::routeIs('super_admin.users') ? 'active' : '' }}">
            <a href="{{ route('super_admin.users') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-05.svg') }}" alt="img">
              <span>Kelola User</span>
            </a>
          </li>
          <li class="submenu">
            <a href="#"><img src="{{ asset('assets/img/icon/menu-icon-09.svg') }}" alt="img"> <span> Menu Admin </span> <span class="menu-arrow"></span></a>
            <ul style="display: none;">
              <li><a href="{{ route('admin.categories') }}">Kelola Kategori</a></li>
              <li><a href="{{ route('admin.toys') }}">Kelola Mainan</a></li>
              <li><a href="{{ route('admin.packages') }}">Kelola Paket</a></li>
              <li><a href="{{ route('admin.transactions') }}">Transaksi</a></li>
              <li><a href="{{ route('admin.orders') }}">Orders</a></li>
              <li><a href="{{ route('admin.logs') }}">Log Aktivitas</a></li>
              <li><a href="{{ route('admin.notifications') }}">Notifikasi</a></li>
            </ul>
          </li>
          <li class="{{ Request::routeIs('super_admin.logs') ? 'active' : '' }}">
            <a href="{{ route('super_admin.logs') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-13.svg') }}" alt="img">
              <span>Log Aktivitas</span>
            </a>
          </li>
          <li class="{{ Request::routeIs('super_admin.notifications') ? 'active' : '' }}">
            <a href="{{ route('super_admin.notifications') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-13.svg') }}" alt="img">
              <span>Notifikasi</span>
            </a>
          </li>
          <li class="{{ Request::routeIs('super_admin.reports*') ? 'active' : '' }}">
            <a href="{{ route('super_admin.reports.finance') }}">
              <img src="{{ asset('assets/img/icon/menu-icon-13.svg') }}" alt="img">
              <span>Laporan</span>
            </a>
          </li>
          @endif
        </ul>

        <div class="logout-btn">
          <form action="{{ route('logout') }}" method="POST" id="logout-form">
            @csrf
            <a href="#" onclick="document.getElementById('logout-form').submit();" class="btn btn-primary">
              <img src="{{ asset('assets/img/icon/lock-out.svg') }}" class="me-2" alt="">Logout
            </a>
          </form>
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
