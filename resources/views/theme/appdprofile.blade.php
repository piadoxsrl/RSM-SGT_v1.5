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
    <title>@yield("titulo","Inicio") | RSM-UY SGT</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon.png') }}">
    <!-- This page CSS -->
    <!-- chartist CSS -->
    <link href="{{ asset('assets/dash/assets/node_modules/morrisjs/morris.css') }}" rel="stylesheet">
    <!--Toaster Popup message CSS
    <link href="{{ asset('assets/dash/assets/node_modules/toast-master/css/jquery.toast.css') }}" rel="stylesheet">
    -->
    <!-- Custom CSS -->
    <link href="{{ asset('assets/dash/dist/css/style.min.css') }}" rel="stylesheet">
    <!-- Dashboard 1 Page CSS -->
    <link href="{{ asset('assets/dash/dist/css/pages/dashboard1.css') }}" rel="stylesheet">
    <!-- page css -->
    <link href="{{ asset('assets/dash/dist/css/pages/icon-page.css') }}" rel="stylesheet">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
    <link href="{{ asset('assets/dash/dist/css/style.min.css') }}" rel="stylesheet">
    <!-- Dashboard 1 Page CSS -->
    <link href="{{ asset('assets/dash/dist/css/pages/dashboard1.css') }}" rel="stylesheet">
    <!-- page css -->
    <link href="{{ asset('assets/dash/dist/css/pages/icon-page.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/dash/dist/css/pages/icon-page.css') }}" rel="stylesheet">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets/dash/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets/dash/assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css') }}">
    <!-- Footable CSS -->
    <link href="{{ asset('assets/dash/assets/node_modules/footable/css/footable.bootstrap.min.css') }}" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('assets/dash/dist/css/style.min.css') }}" rel="stylesheet">
    <!-- page css -->
    <link href="{{ asset('assets/dash/dist/css/pages/footable-page.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/dash/assets/icons/font-awesome/6.2.1/css/all.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/dash/assets/icons/material-design-iconic-font/css/materialdesignicons.min.css') }}" media="all" rel="stylesheet" type="text/css" />


    <!-- Scripts alpinejs -->
    <script defer src="https://unpkg.com/alpinejs@3.10.4/dist/cdn.min.js"></script>

    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- JQuery -->
    <script src="{{ asset('assets/js/jquery-3.6.1.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-3.6.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-3.6.1.min.map') }}"></script>

    <script src="{{ asset('assets/dash/assets/icons/font-awesome/6.2.1/js/all.js') }}"></script>
    <style>
        .platform-version {
            font-size: 0.9em;
            color: #666;
            font-weight: bold;
        }
    </style>

</head>

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- ============================================================== -->
    <!-- Preloader - style you can find in spinners.css -->
    <!-- ============================================================== <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">RSM-UY SGT SYSTEM</p>
        </div>
    </div>-->

    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
        @include("theme.headerl")
        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        @include("theme.aside")

        <!-- ============================================================== -->
        <!-- End Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Page wrapper  -->
        <!-- ============================================================== -->

        <!-- ============================================================== -->
        <!-- End Page wrapper  -->
        <!-- ============================================================== -->


        @yield("contenido")
        @include("theme.asidelat")
        <!-- ============================================================== -->
        <!-- footer -->
        <!-- ============================================================== -->
        @include("theme.footerdash")

        @stack('modals')
        @livewireScripts
        <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.10.4/dist/cdn.min.js" defer></script>
</body>

</html>
