@extends('theme.appdash')
    @section('titulo')
        Empleados
    @endsection

@section('contenido')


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
        </div>
        <!-- ============================================================== -->
        <!-- Start Page Content -->
        <!-- ============================================================== -->
        <div class="container mt-5">

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                        </div>
                        <div class="card-body">

                            <table id="zero_config" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th class="text-uppercase">ID</th>
                                        <th class="text-uppercase">Nombre </th>
                                        <th class="text-uppercase">Apellidos </th>
                                        <th class="text-uppercase">CI </th>
                                        <th class="text-uppercase">ID EMPRESA </th>
                                        <th class="text-uppercase">EMPRESA </th>
                                        <th class="text-uppercase">INGRESO </th>
                                        <th class="text-uppercase">EGRESO </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($empleados->count() > 0)
                                        @foreach($empleados as $empleado)
                                            <tr>
                                                <td>{{$empleado->ID_EMPLEADO}}</td>
                                                <td>{{$empleado->NOMBRE}}</td>
                                                <td>{{$empleado->APELLIDO}}</td>
                                                <td>{{$empleado->CI}}</td>
                                                <td>{{$empleado->ID_EMPRESA}}</td>
                                                <td>{{$empleado->NOMBRE_EMPRESA}}</td>
                                                <td>{{$empleado->INGRESO}}</td>
                                                <td>{{$empleado->EGRESO}}</td>

                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="7" style="text-align: center;"><small>No hay datos de Roles</small></td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
