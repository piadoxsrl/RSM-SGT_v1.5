@extends('theme.appdash')
    @section('titulo')
            Administrar Documentos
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
                            <li class="breadcrumb-item active">@yield("titulo") </li>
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
        @hasPermission('documents.admin.view')
            <div class="container mt-5">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <a href='javascript:history.back()'><button class="mdi mdi-sync mdi-18px btn-success" style="float: right;"  aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Volver"></button></a>
                            </div>
                            <div class="card-header">
                                <strong>Revisar, verificar, eliminar o no verificar los Documentos subidos por las Empresas Tercerizadas al Sistema.</strong>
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
                                            <th class="text-uppercase">FECHA</th>
                                            <th class="text-uppercase">EMPRESA | SUBSECCION </th>
                                            <th class="text-uppercase">NOMBRE </th>
                                            <th class="text-uppercase">TIPO DOCUMENTO </th>
                                            <th class="text-uppercase">ESTADO </th>
                                            <th class="text-uppercase">ACCIONES </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($documentos) > 0)
                                            @foreach($documentos as $documento)
                                                <tr>
                                                    <td>{{$documento->mes}}/{{$documento->anio}}</td>
                                                    <td>{{$documento->nombre_empresa}}</td>
                                                    <td>{{$documento->nombre_original}}</td>
                                                    <td>{{$documento->tipo_documento}}</td>
                                                    <td>@if ($documento->revisado == 1) <span class="label label-success">VERIFICADO</span>
                                                        @elseif ($documento->revisado == 2) <span class="label label-warning">NO VERIFICADO</span>
                                                        @elseif ($documento->revisado == 3) <span class="label label-danger">ELIMINADO</span>
                                                        @else <span class="label label-info">REVISAR</span>
                                                        @endif</td>
                                                    <td>
                                                        @if ($documento->revisado == 0)
                                                            @hasPermission('documents.admin.view')
                                                                <a href="/storage/{{$documento->id}}.{{$documento->extension}}" target="_blank"><button class="mdi mdi-book-open-variant text-info" data-toggle="tooltip" data-placement="top" title="Ver"></button></a>
                                                            @endhasPermission
                                                            @hasPermission('documents.admin.verify')
                                                                <a href="/confirmarad/{{$documento->id}}"><button class="mdi mdi-bookmark-check text-success" data-toggle="tooltip" data-placement="top" title="Verificar"></button></a>
                                                                <a href="/noconfirmarad/{{$documento->id}}"><button class="mdi mdi-bookmark-remove text-warning" data-toggle="tooltip" data-placement="top" title="No Verificar"></button></a>
                                                            @endhasPermission
                                                        @endif
                                                        @if ($documento->revisado == 1)
                                                            @hasPermission('documents.admin.view')
                                                                <a href="/storage/{{$documento->id}}.{{$documento->extension}}" target="_blank"><button class="mdi mdi-book-open-variant text-info" data-toggle="tooltip" data-placement="top" title="Ver"></button></a>
                                                            @endhasPermission
                                                            @hasPermission('documents.admin.verify')
                                                                <a href="/noconfirmarad/{{$documento->id}}"><button class="mdi mdi-bookmark-remove text-warning" data-toggle="tooltip" data-placement="top" title="No Verificar"></button></a>
                                                            @endhasPermission
                                                        @endif
                                                        @if ($documento->revisado == 2)
                                                            @hasPermission('documents.admin.view')
                                                                <a href="/storage/{{$documento->id}}.{{$documento->extension}}" target="_blank"><button class="mdi mdi-book-open-variant text-info" data-toggle="tooltip" data-placement="top" title="Ver"></button></a>
                                                            @endhasPermission
                                                            @hasPermission('documents.admin.verify')
                                                                <a href="/confirmarad/{{$documento->id}}"><button class="mdi mdi-bookmark-remove text-success" data-toggle="tooltip" data-placement="top" title="Verificar"></button></a>
                                                            @endhasPermission
                                                            @hasPermission('documents.admin.delete')
                                                                <a href="/eliminar/{{$documento->id}}" onclick="
                                                                return confirm('¿Está seguro de eliminar el fichero?  Si lo elimina no podrá recuperarlo.Esta seguro de eliminar el fichero')"><button class="mdi mdi-delete text-danger" data-toggle="tooltip" data-placement="top" title="Eliminar"></button></a>
                                                            @endhasPermission
                                                        @endif
                                                        @if ($documento->revisado == 3)

                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="7" style="text-align: center;"><small>No hay datos de Documentos</small></td>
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
