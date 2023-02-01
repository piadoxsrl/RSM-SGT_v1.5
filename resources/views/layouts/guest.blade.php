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

        
        <title>@yield("titulo","Registro") | RSM-UY SGT</title>

        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon.png') }}">
        <!-- This page CSS -->
        <!-- chartist CSS -->
        <link href="{{ asset('assets/dash/assets/node_modules/morrisjs/morris.css') }}" rel="stylesheet">
        <!--Toaster Popup message CSS -->
        <link href="{{ asset('assets/dash/assets/node_modules/toast-master/css/jquery.toast.css') }}" rel="stylesheet">
        <!-- Custom CSS -->
        <link href="{{ asset('assets/dash/dist/css/style.min.css') }}" rel="stylesheet">
        <!-- Dashboard 1 Page CSS -->
        <link href="{{ asset('assets/dash/dist/css/pages/dashboard1.css') }}" rel="stylesheet">
        <!-- page css -->
        <link href="{{ asset('assets/dash/dist/css/pages/icon-page.css') }}" rel="stylesheet">
        <link href="{{ asset('assets/dash/dist/css/pages/error-pages.css') }}" rel="stylesheet">
        <!-- <title>{{ config('app.name', 'Laravel') }}</title>-->

        <!-- Fonts -->
        <link rel="stylesheet" href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap">
        @livewireStyles
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="horizontal-nav skin-megna fixed-layout">
        <!-- ============================================================== -->
        <!-- Preloader - style you can find in spinners.css -->
        <!-- ============================================================== -->
        <div class="preloader">
            <div class="loader">
                <div class="loader__figure"></div>
                <p class="loader__label">RSM-UY SGT SYSTEM</p>
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- Main wrapper - style you can find in pages.scss -->
        <!-- ============================================================== -->
        <div id="main-wrapper">
            <!-- ============================================================== -->
            <!-- Topbar header - style you can find in pages.scss -->
            <!-- ============================================================== -->
            @include("theme.header")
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
         
    
            {{ $slot }}
            @include("theme.asidelat")
            <!-- ============================================================== -->
            <!-- footer -->
            <!-- ============================================================== -->
            @include("theme.footerdash")
    
            @stack('modals')
            @livewireScripts
    
    </body>
    
</html>
