<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords"
        content="RSM SGT, admin dashboard, Sistema de Gestión de Tercerización">
    <meta name="description"
        content="RSM SGT, admin dashboard, Sistema de Gestión de Tercerización">
    <meta name="robots" content="noindex,nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Error 403! | RSM-UY SGT</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon.png') }}">
   
    <link href="{{ asset('assets/dash/dist/css/style.min.css') }}" rel="stylesheet">
    
    <link href="{{ asset('assets/dash/dist/css/pages/error-pages.css') }}" rel="stylesheet">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <!-- Scripts -->
    
    @livewireStyles
   

</head>

<body class="horizontal-nav skin-megna fixed-layout">
   <!-- ============================================================== -->
        <!-- Main wrapper - style you can find in pages.scss -->
        <!-- ============================================================== -->
        <section id="wrapper" class="error-page">
            <div class="error-box">
                <div class="text-center error-body">
                    <h1>403</h1>
                    <h3 class="text-uppercase">{{ __('Forbiddon Error!') }}</h3>
                    <p class="text-muted m-t-30 m-b-30">{{ __('YOU DO NOT HAVE PERMISSION TO ACCESS ON THIS SERVER.') }}</p>
                    <a onclick="location.href='javascript:history.back()'" class="text-black btn btn-info btn-rounded waves-effect waves-light m-b-40">{{ __('Back to home') }}</a> </div>
                    
            </div>
        </section>
 <!-- ============================================================== -->
        <!-- footer -->
        <!-- ============================================================== -->
        <footer class="footer">
            © 2022 Todos los derechos reservados. Diseñado y desarrollado por 
            <a href="https://www.rsm.global/uruguay/es" target="_blank">RSM UY</a>.
      </footer>
      <!-- ============================================================== -->
      <!-- End footer -->
      <!-- ============================================================== -->
  </div>
  <!-- ============================================================== -->
  <!-- End Wrapper -->
  <!-- ============================================================== -->
  <!-- ============================================================== -->
  <!-- All Jquery -->
  <!-- ============================================================== -->
  <script src="{{ asset('assets/dash/assets/node_modules/jquery/dist/jquery.min.js') }}"></script>
  <!-- Bootstrap tether Core JavaScript -->
  <script src="{{ asset('assets/dash/assets/node_modules/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
  <!-- slimscrollbar scrollbar JavaScript -->
  <script src="{{ asset('assets/dash/dist/js/perfect-scrollbar.jquery.min.js') }}"></script>
  <!--Wave Effects -->
  <script src="{{ asset('assets/dash/dist/js/waves.js') }}"></script>
  <!--Menu sidebar -->
  <script src="{{ asset('assets/dash/dist/js/sidebarmenu.js') }}"></script>
  <!--Custom JavaScript -->
  <script src="{{ asset('assets/dash/dist/js/custom.min.js') }}"></script>
  <!-- ============================================================== -->
  <!-- This page plugins -->
  <!-- ============================================================== -->
  <!--morris JavaScript -->
  <script src="{{ asset('assets/dash/assets/node_modules/jquery/dist/jquery.min.js') }}"></script>
  <script src="{{ asset('assets/dash/assets/node_modules/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
   <!--Wave Effects -->
   <script src="{{ asset('assets/dash/dist/js/waves.js') }}"></script>
</body>

</html>