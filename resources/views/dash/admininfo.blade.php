@extends('theme.appdash')
    @section('titulo')
        Informes - Empresas Clientes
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
            <!--EMPRESAS CLIENTES-->
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <strong>Debe seleccionar una Empresa Cliente.</strong>
                        </div>
                        <div class="card-body">
                            @if (session()->has('message'))
                                <div class="text-center alert alert-success">{{ session('message') }}</div>
                            @endif
                            @if (session()->has('messaged'))
                                <div class="text-center alert alert-danger">{{ session('messaged') }}</div>
                            @endif
                            <table id="zero_config" class="table table-striped table-bordered">
                                <thead>
                                    <tr>

                                        <th class="text-uppercase">Empresa </th>
                                        <th class="text-uppercase">Rut </th>
                                        <th class="text-uppercase">Razón </th>
                                        <th class="text-uppercase">Tipo </th>
                                        <th class="text-uppercase">Acciones </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($empresas->count() > 0)
                                        @foreach($empresas as $empresa)
                                            <tr>

                                                <td>{{$empresa->nombre}}</td>
                                                <td>{{$empresa->rut}}</td>
                                                <td>{{$empresa->razon}}</td>
                                                <td>@if ($empresa->tipo == 0) <span class="label label-success">CLIENTE</span>
                                                    @elseif ($empresa->tipo == 1) <span class="label label-info">TERCERIZADA</span>
                                                    @elseif ($empresa->tipo == 2) <span class="label label-inverse">AMBOS</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="/infoper/{{$empresa->id}}"><button class="mdi mdi-arrange-send-backward text-info" data-toggle="tooltip" data-placement="top" title="Seleccionar Empresa Cliente"></button></a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="7" style="text-align: center;"><small>No hay datos de Empresas Clientes</small></td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!--INFORMES DEL AÑO ACTUAL -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="p-3 mb-2 text-white card-header" style="background-color: #160894;">
                            INFORMES DEL AÑO {{ $afecha }}
                        </div>
                        <div class="card-body">
                            <table id="zero_configc" class="table table-striped table-bordered">
                                <thead>
                                    <tr>

                                        <th class="text-uppercase">Empresa </th>
                                        <th class="text-uppercase">Creación </th>
                                        <th class="text-uppercase">Fecha </th>
                                        <th class="text-uppercase">Nombre </th>
                                        <th class="text-uppercase">Acciones </th>
                                    </tr>
                                </thead>
                                <tbody>

                                        @foreach($informespdf as $informepdf)
                                            <tr>

                                                <td>{{$informepdf->nombre}}</td>
                                                <td>{{$informepdf->creacion}}</td>
                                                <td>{{$informepdf->fecha}}</td>
                                                <td>{{$informepdf->nombre_archivo}}</td>
                                                <td>
                                                    <a href="/storage/pdf/{{$informepdf->nombre_archivo}}.pdf" target="_blank"><button class="mdi mdi-arrange-send-backward text-info" data-toggle="tooltip" data-placement="top" title="Ver Informe PDF"></button></a>
                                                    <a href="/deletepdf/{{$informepdf->nombre_archivo}}"><button class="mdi mdi-delete text-danger" data-toggle="tooltip" data-placement="top" title="Eliminar Informe PDF" onclick="return confirm('¿Está seguro? Usted borrará un informe del Sistema y no será recuperable.')"></button></a>
                                                </td>
                                            </tr>
                                        @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!--INFORMES DEL AÑO ANTERIOR -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="p-3 mb-2 text-white card-header" style="background-color: #160894;">
                            INFORMES DEL AÑO {{ $aafecha }}
                        </div>
                        <div class="card-body">
                            <table id="zero_confige" class="table table-striped table-bordered">
                                <thead>
                                    <tr>

                                        <th class="text-uppercase">Empresa </th>
                                        <th class="text-uppercase">Creación </th>
                                        <th class="text-uppercase">Fecha </th>
                                        <th class="text-uppercase">Nombre </th>
                                        <th class="text-uppercase">Acciones </th>
                                    </tr>
                                </thead>
                                <tbody>

                                        @foreach($informespdfa as $informepdfa)
                                            <tr>

                                                <td>{{$informepdfa->nombre}}</td>
                                                <td>{{$informepdfa->creacion}}</td>
                                                <td>{{$informepdfa->fecha}}</td>
                                                <td>{{$informepdfa->nombre_archivo}}</td>
                                                <td>
                                                    <a href="/storage/pdf/{{$informepdfa->nombre_archivo}}.pdf" target="_blank"><button class="mdi mdi-arrange-send-backward text-info" data-toggle="tooltip" data-placement="top" title="Ver Informe PDF"></button></a>
                                                    <a href="/deletepdf/{{$informepdfa->nombre_archivo}}"><button class="mdi mdi-delete text-danger" data-toggle="tooltip" data-placement="top" title="Eliminar Informe PDF" onclick="return confirm('¿Está seguro? Usted borrará un informe del Sistema y no será recuperable.')"></button></a>
                                                </td>
                                            </tr>
                                        @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
