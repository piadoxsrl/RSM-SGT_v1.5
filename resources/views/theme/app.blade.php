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
    <link href="{{ asset('assets/images/favicon.png') }}" rel="icon" />

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Poppins:wght@600;700&display=swap"
      rel="stylesheet"
    />

    <!-- Icon Font Stylesheet   https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css-->
    <link
      href="{{ asset('assets/dash/dist/css/pages/all.min.css') }}"
      rel="stylesheet"
    />
    <link
      href="{{ asset('assets/css/bootstrap-icons.css') }}"
      rel="stylesheet"
    />

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('assets/lib/animate/animate.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" />

    <!-- Template Stylesheet -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet" />
    <!-- Scripts alpinejs-->
    <script defer src="https://unpkg.com/alpinejs@3.10.4/dist/cdn.min.js"></script>
    <!-- JQuery -->
    <script src="{{ asset('assets/js/jquery-3.6.1.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-3.6.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-3.6.1.min.map') }}"></script>
    @livewireStyles


</head>

<body>

    @yield("contenido")

    @include("theme.footer")

    @stack('modals')
    @livewireScripts

</body>

</html>
