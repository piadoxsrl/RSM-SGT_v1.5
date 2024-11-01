@extends('theme.appdash')
    @if (Auth::user()->role_id == 0)
        @section('titulo')
            SGT Administrador
        @endsection
    @elseif (Auth::user()->role_id == 1)
        @section('titulo')
            SGT Usuario
        @endsection
    @elseif (Auth::user()->role_id == 2)
        @section('titulo')
            SGT Cliente
        @endsection
    @elseif (Auth::user()->role_id == 3)
        @section('titulo')
            SGT Tercerizado
        @endsection
    @endif
@section('contenido')
    @if (Auth::user()->role_id == 0)
        <div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            <div class="container-fluid">
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h2 class="font-bold text-info">@yield("titulo")</h2>
                </div>
                <div class="col-md-7 align-self-center text-end">
                    <div class="d-flex justify-content-end align-items-center">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/dashboard">{{ __('Home') }}</a></li>
                            <li class="breadcrumb-item active">@yield("titulo")</li>
                        </ol>
                    </div>
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- End Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Info box -->
            <!-- ============================================================== -->
                @if (session()->has('message'))
                    <div class="text-center alert alert-success">{{ session('message') }}</div>
                @endif
                @if (session()->has('messaged'))
                    <div class="text-center alert alert-danger">{{ session('messaged') }}</div>
                @endif
            <div class="row g-0">
                <div class="col-lg-3 col-md-6">
                    <a href="/admempresas" style='color: black'>
                        <div class="border card">
                            <div class="card-body">
                                <div class="row">
                                        <div class="col-md-12">
                                            <div class="d-flex no-block align-items-center">
                                                <div>
                                                    <h3><i class="icon-screen-desktop"></i></h3>
                                                    <p class="text-muted">EMPRESAS CLIENTES</p>
                                                </div>
                                                <div class="ms-auto">
                                                    <h2 class="counter text-primary">{{ $empclientes }}</h2>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="progress">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $empclientes }}%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <a href="/admempresast" style='color: black'>
                        <div class="border card">
                            <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                <div class="d-flex no-block align-items-center">
                                    <div>
                                    <h3><i class="icon-note"></i></h3>
                                    <p class="text-muted">EMPRESAS TERCERIZADAS</p>
                                    </div>
                                    <div class="ms-auto">
                                    <h2 class="counter text-cyan">{{ $empterceras }}</h2>
                                    </div>
                                </div>
                                </div>
                                <div class="col-12">
                                <div class="progress">
                                    <div class="progress-bar bg-cyan" role="progressbar" style="width: {{ $empterceras }}%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                </div>
                            </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <a href="/adminusers" style='color: black'>
                        <div class="border card">
                            <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                <div class="d-flex no-block align-items-center">
                                    <div>
                                    <h3><i class="icon-user-following"></i></h3>
                                    <p class="text-muted">USUARIOS</p>
                                    </div>
                                    <div class="ms-auto">
                                    <h2 class="counter text-purple">{{ $users }}</h2>
                                    </div>
                                </div>
                                </div>
                                <div class="col-12">
                                    <div class="progress">
                                        <div class="progress-bar bg-purple" role="progressbar" style="width: {{ $users }}%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <a href="/empleados" style='color: black'>
                        <div class="border card">
                            <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                <div class="d-flex no-block align-items-center">
                                    <div>
                                    <h3><i class="icon-people"></i></h3>
                                    <p class="text-muted">EMPLEADOS</p>
                                    </div>
                                    <div class="ms-auto">
                                    <h2 class="counter text-success">{{ $empleados }}</h2>
                                    </div>
                                </div>
                                </div>
                                <div class="col-12">
                                <div class="progress">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $empleados }}%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                </div>
                            </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="row g-0">
                <div>

                    <div class="border card">
                        <div class="card-body">
                        <div class="row">
                            <figure class="highcharts-figure">
                                <div id="container"></div>
                                <p class="highcharts-description">
                                    Cantidad de Empleados Controlados en el {{ session('anio') }}.
                                </p>
                            </figure>
                        </div>
                        </div>
                    </div>

                </div>
                <div>

                    <div class="border card">
                        <div class="card-body">
                        <div class="row">
                            <figure class="highcharts-figure">
                                <div id="containera"></div>
                                <p class="highcharts-description">
                                    Cantidad de Empleados Controlados en el {{ session('anioa') }}.
                                </p>
                            </figure>
                        </div>
                        </div>
                    </div>

                </div>
            </div>
            <!-- DASH ADMIN-->
        </div>

        <!-- ============================================================== -->
        <!-- End Container fluid ADMIN -->
        <!-- ============================================================== -->
    @elseif (Auth::user()->role_id == 1)
        <div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            <div class="container-fluid">
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h2 class="font-bold text-info">@yield("titulo")</h4>
                </div>
                <div class="col-md-7 align-self-center text-end">
                    <div class="d-flex justify-content-end align-items-center">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/dashboard">{{ __('Home') }}</a></li>
                            <li class="breadcrumb-item active">@yield("titulo")</li>
                        </ol>
                    </div>
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- End Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Info box -->
            <!-- ============================================================== -->
                @if (session()->has('message'))
                    <div class="text-center alert alert-success">{{ session('message') }}</div>
                @endif
                @if (session()->has('messaged'))
                    <div class="text-center alert alert-danger">{{ session('messaged') }}</div>
                @endif
            <div class="row g-0">

                <div class="col-lg-3 col-md-6">
                    <div class="border card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="d-flex no-block align-items-center">
                                        <div>
                                            <h3><i class="icon-screen-desktop"></i></h3>
                                            <p class="text-muted">EMPRESAS CLIENTES</p>
                                        </div>
                                        <div class="ms-auto">
                                            <h2 class="counter text-primary">{{ $empclientes }}</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="progress">
                                        <div class="progress-bar bg-primary" role="progressbar" style="width: 85%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="border card">
                        <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                            <div class="d-flex no-block align-items-center">
                                <div>
                                <h3><i class="icon-note"></i></h3>
                                <p class="text-muted">EMPRESAS TERCERIZADAS</p>
                                </div>
                                <div class="ms-auto">
                                <h2 class="counter text-cyan">{{ $empterceras }}</h2>
                                </div>
                            </div>
                            </div>
                            <div class="col-12">
                            <div class="progress">
                                <div class="progress-bar bg-cyan" role="progressbar" style="width: 85%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="border card">
                        <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                            <div class="d-flex no-block align-items-center">
                                <div>
                                <h3><i class="icon-people"></i></h3>
                                <p class="text-muted">USUARIOS</p>
                                </div>
                                <div class="ms-auto">
                                <h2 class="counter text-purple">{{ $users }}</h2>
                                </div>
                            </div>
                            </div>
                            <div class="col-12">
                                <div class="progress">
                                    <div class="progress-bar bg-purple" role="progressbar" style="width: 85%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="border card">
                        <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                            <div class="d-flex no-block align-items-center">
                                <div>
                                <h3><i class="icon-bag"></i></h3>
                                <p class="text-muted">EMPLEADOS</p>
                                </div>
                                <div class="ms-auto">
                                <h2 class="counter text-success">{{ $empleados }}</h2>
                                </div>
                            </div>
                            </div>
                            <div class="col-12">
                            <div class="progress">
                                <div class="progress-bar bg-success" role="progressbar" style="width: 85%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>

                <div class="row g-0">
                    <div>

                        <div class="border card">
                            <div class="card-body">
                            <div class="row">
                                <figure class="highcharts-figure">
                                    <div id="container"></div>
                                    <p class="highcharts-description">
                                        Cantidad de Empleados Controlados en el {{ session('anio') }}.
                                    </p>
                                </figure>
                            </div>
                            </div>
                        </div>

                    </div>
                    <div>

                        <div class="border card">
                            <div class="card-body">
                            <div class="row">
                                <figure class="highcharts-figure">
                                    <div id="containera"></div>
                                    <p class="highcharts-description">
                                        Cantidad de Empleados Controlados en el {{ session('anioa') }}.
                                    </p>
                                </figure>
                            </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <!-- DASH USUARIO-->

        </div>
        <!-- ============================================================== -->
        <!-- End Container fluid USUARIO -->
        <!-- ============================================================== -->
    @elseif (Auth::user()->role_id == 2)
        <div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            <div class="container-fluid">
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h2 class="font-bold text-info">@yield("titulo")</h4>
                </div>
                <div class="col-md-7 align-self-center text-end">
                    <div class="d-flex justify-content-end align-items-center">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/dashboard">{{ __('Home') }}</a></li>
                            <li class="breadcrumb-item active">@yield("titulo")</li>
                        </ol>
                    </div>
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- End Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Info box -->
            <!-- ============================================================== -->
                @if (session()->has('message'))
                    <div class="text-center alert alert-success">{{ session('message') }}</div>
                @endif
                @if (session()->has('messaged'))
                    <div class="text-center alert alert-danger">{{ session('messaged') }}</div>
                @endif
            <div class="row g-0">
                <div class="col-lg-3 col-md-6">
                        <div class="border card">
                            <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                <div class="d-flex no-block align-items-center">
                                    <div>
                                    <h3><i class="icon-badge"></i></h3>
                                    <p class="text-muted">EMPRESAS TERCERIZADAS</p>
                                    </div>
                                    <div class="ms-auto">
                                    <h2 class="counter text-cyan">{{ $clitercerizadas }}</h2>
                                    </div>
                                </div>
                                </div>
                                <div class="col-12">
                                <div class="progress">
                                    <div class="progress-bar bg-cyan" role="progressbar" style="width: {{ $clitercerizadas }}%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                </div>
                            </div>
                            </div>
                        </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="border card">
                        <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                            <div class="d-flex no-block align-items-center">
                                <div>
                                <h3><i class="icon-user-following"></i></h3>
                                <p class="text-muted">EMPLEADOS</p>
                                </div>
                                <div class="ms-auto">
                                <h2 class="counter text-success">{{ $empleadoter }}</h2>
                                </div>
                            </div>
                            </div>
                            <div class="col-12">
                            <div class="progress">
                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $empleadoter }}%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="border card">
                        <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                            <div class="d-flex no-block align-items-center">
                                <div>
                                <h3><i class="icon-user-unfollow"></i></h3>
                                <p class="text-muted">EGRESADOS</p>
                                </div>
                                <div class="ms-auto">
                                <h2 class="counter text-purple">{{ $egresadoter }}</h2>
                                </div>
                            </div>
                            </div>
                            <div class="col-12">
                                <div class="progress">
                                    <div class="progress-bar bg-purple" role="progressbar" style="width: 85%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- DASH CLIENTE-->

        </div>
        <!-- ============================================================== -->
        <!-- End Container fluid CLIENTE -->
        <!-- ============================================================== -->
    @elseif (Auth::user()->role_id == 3)
        <div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            <div class="container-fluid">
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
                <div class="row page-titles">
                    <div class="col-md-5 align-self-center">
                        <h2 class="font-bold text-info">@yield("titulo")</h4>
                            <h6 class="font-bold text-info">{{ $nombre_empresater }}</h6>
                    </div>
                    <div class="col-md-7 align-self-center text-end">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/dashboard">{{ __('Home') }}</a></li>
                                <li class="breadcrumb-item active">@yield("titulo")</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- End Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Info box -->
            <!-- ============================================================== -->
                @if (session()->has('message'))
                    <div class="text-center alert alert-success">{{ session('message') }}</div>
                @endif
                @if (session()->has('messaged'))
                    <div class="text-center alert alert-danger">{{ session('messaged') }}</div>
                @endif
            <div class="row g-0">
                <div class="col-lg-3 col-md-6">
                    <div class="border card">

                        <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                            <div class="d-flex no-block align-items-center">

                                <div>
                                <h3><i class="icon-people"></i></h3>
                                <p class="text-muted">EMPLEADOS</p>
                                </div>
                                <div class="ms-auto">
                                <h2 class="counter text-success">{{ $empleados }}</h2>
                                </div>
                            </div>
                            </div>
                            <div class="col-12">
                            <div class="progress">
                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $empleados }}%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- DASH TERCERIZADA-->
            <!-- FIN DASH -->
        </div>
        <!-- ============================================================== -->
        <!-- End Container fluid TERCERIZADA -->
        <!-- ============================================================== -->
    @endif
@endsection
