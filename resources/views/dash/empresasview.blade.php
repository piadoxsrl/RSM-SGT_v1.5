@extends('theme.appdash')
    @section('titulo')
        Empresas Clientes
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
                        <a href='javascript:history.back()'>
                            <button type="button" class="text-white btn btn-info d-none d-lg-block m-l-15" data-toggle="tooltip" data-placement="top" title="Volver atrás"><i
                                    class="mdi mdi-sync mdi-12px"></i>
                            </button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- Start Page Content -->
        <!-- ============================================================== -->
        @hasPermission('clients.view')
            <div class="container mt-5">

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header"></div>
                            <div class="card-body">
                                <table id="zero_confige" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>

                                            <th class="text-uppercase">Empresa </th>
                                            <th class="text-uppercase">Rut </th>
                                            <th class="text-uppercase">Razón </th>
                                            <th class="text-uppercase">Nro Póliza </th>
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
                                                    <td>{{$empresa->nro_poliza}}</td>
                                                    <td>@if ($empresa->tipo == 0) <span class="label label-success">CLIENTE</span>
                                                        @elseif ($empresa->tipo == 1) <span class="label label-info">TERCERIZADA</span>
                                                        @elseif ($empresa->tipo == 2) <span class="label label-inverse">AMBOS</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @hasPermission('employees.view')
                                                            <a href="/empleadoscliu/{{$empresa->id}}"><button class="mdi mdi-nature-people text-info" data-toggle="tooltip" data-placement="top" title="Ver Empleados Empresa Cliente"></button></a>
                                                        @endhasPermission
                                                    </td>

                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="7" style="text-align: center;"><small>No hay datos de Empresas</small></td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endhasPermission
@endsection
