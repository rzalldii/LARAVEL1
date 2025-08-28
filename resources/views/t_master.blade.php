<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Belikan.id_</title>
        <link rel="icon" type="image/x-icon" href="template/assets/img/favicon.ico" />
        <script src="https://use.fontawesome.com/releases/v5.15.1/js/all.js" crossorigin="anonymous"></script>
        <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,200" rel="stylesheet" />
        <link href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet">
        <link href="{{ asset('template/dashboard/css/bootstrap.min.css') }}" rel="stylesheet" />
        <link href="{{ asset('template/dashboard/css/paper-dashboard.css?v=2.0.1') }}" rel="stylesheet" />
        <link href="{{ asset('template/dashboard/demo/demo.css') }}" rel="stylesheet" />
</head>
<body>
<div class="wrapper">
  <div class="sidebar" data-color="white" data-active-color="danger">
    <div class="logo">
      <a class="simple-text logo-mini">
      <div class="logo-image-small">
        <img src="template/dashboard/img/logo-small.png">
      </div>
      </a>
      <a class="simple-text logo-normal"> Admin </a>
    </div>
    <div class="sidebar-wrapper">
      <ul class="nav">
        <li>
          <a href="/dashboard">
            <i class="nc-icon nc-sound-wave"></i>
            <p>Dashboard</p>
          </a>
        </li>
        <li>
          <a href="/view">
            <i class="nc-icon nc-box-2"></i>
            <p>Barang</p>
          </a>
        </li>
        <li>
          <a href="/viewcustomer">
            <i class="nc-icon nc-satisfied"></i>
            <p>Customer</p>
          </a>
        </li>
        <li>
          <a href="/viewsupplier">
            <i class="nc-icon nc-single-02"></i>
            <p>Supplier</p>
          </a>
        </li>
        <li>
          <a href="/transaction">
            <i class="nc-icon nc-chart-bar-32"></i>
            <p>Transaksi</p>
          </a>
        </li>
        <li class="active-pro">
          <a href="/login">
            <i class="nc-icon nc-button-power"></i>
            <p>Logout</p>
          </a>
        </li>
      </ul>
    </div>
  </div>
  <div class="main-panel">
    <nav class="navbar navbar-expand-lg navbar-absolute fixed-top navbar-transparent">
      <div class="container-fluid">
        <div class="navbar-wrapper">
          <a class="navbar-brand">Belikan.id_</a>
        </div>
      </div>
    </nav>
    @yield('content')
    <footer class="footer footer-black  footer-white ">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-4 text-lg-left">Copyright © Maulana Rizaldi Bagaskara 2021</div>
        </div>
      </div>
    </footer>
  </div>
</div>
  <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY_HERE"></script>
  <script src="{{ asset('template/dashboard/js/core/jquery.min.js') }}"></script>
  <script src="{{ asset('template/dashboard/js/core/popper.min.js') }}"></script>
  <script src="{{ asset('template/dashboard/js/core/bootstrap.min.js') }}"></script>
  <script src="{{ asset('template/dashboard/js/plugins/perfect-scrollbar.jquery.min.js') }}"></script>
  <script src="{{ asset('template/dashboard/js/plugins/chartjs.min.js') }}"></script>
  <script src="{{ asset('template/dashboard/js/plugins/bootstrap-notify.js') }}"></script>
  <script src="{{ asset('template/dashboard/js/paper-dashboard.min.js?v=2.0.1') }}" type="text/javascript"></script>
</body>
</html>