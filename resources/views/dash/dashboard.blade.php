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
                <a href="/admempleados" style='color: black'>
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
         <!--<div class="row g-0">
            <div class="col-lg-12 col-md-6">
                <div class="border card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row m-t-40">
                                    <div class="col-12">
                                        <h4 class="card-title">% Empleados Activos al Servicio</h4>
                                        <h6 class="card-subtitle">Just add in span<code> class="donut"</code></h6>
                                    </div>
                                    <div class="col-lg-2 col-md-6 m-b-30"><span class="donut" data-peity='{ "fill": ["#009efb", "#f2f2f2"]}'>2/5</span>
                                        <div>Data : 2/5</div>
                                    </div>
                                    <div class="col-lg-2 col-md-6 m-b-30"><span class="donut" data-peity='{ "fill": ["#7460ee", "#f2f2f2"]}'>226/360</span>
                                        <div>Data : 226/360</div>
                                    </div>
                                    <div class="col-lg-2 col-md-6 m-b-30"><span class="donut" data-peity='{ "fill": ["#f96262", "#f2f2f2"], "innerRadius": 16, "radius": 32 }'>0.52/1.561</span>
                                        <div>Data : 0.52/1.561</div>
                                    </div>
                                    <div class="col-lg-2 col-md-6 m-b-30"><span class="donut" data-peity='{ "fill": ["#26c6da", "#f2f2f2"], "innerRadius": 20, "radius": 32 }'>1,4</span>
                                        <div>Data : 1,4</div>
                                    </div>
                                    <div class="col-lg-2 col-md-6 m-b-30"><span class="donut" data-peity='{ "fill": ["#ffbc34", "#f2f2f2"], "innerRadius": 23, "radius": 32 }'>226,134</span>
                                        <div>Data : 226,134</div>
                                    </div>
                                    <div class="col-lg-2 col-md-6"><span class="donut" data-peity='{ "fill": ["#4c5667", "#f2f2f2"], "innerRadius": 8, "radius": 32 }'>0.52,1.041</span>
                                        <div>Data : 0.52, 1.041</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>-->

        <!-- DASH ADMIN-->

        <!-- FIN DASH -->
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
    </div>
    <!-- DASH ADMIN-->

    <!-- FIN DASH -->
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
    </div>
    <!-- DASH ADMIN-->

    <!-- FIN DASH -->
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

        <!-- PERFIL -->

        <!-- FIN PERFIL -->
    </div>
    <!-- DASH ADMIN-->

    <!-- FIN DASH -->
</div>
<!-- ============================================================== -->
<!-- End Container fluid TERCERIZADA -->
<!-- ============================================================== -->
@endif

</div>

@endsection
