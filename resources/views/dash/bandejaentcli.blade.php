@extends('theme.appdash')
    @section('titulo')
            Bandeja de Entrada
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
        @hasPermission('inbox.view')
            <div class="container mt-5">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">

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
                                            <th class="text-uppercase">USUARIO </th>
                                            <th class="text-uppercase">EMPRESA </th>
                                            <th class="text-uppercase">ACCIONES </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($documentos) > 0)
                                            @foreach($documentos as $documento)
                                                <tr>
                                                    <td>{{$documento->fecha}}</td>
                                                    <td>{{$documento->name}}</td>
                                                    <td>{{$documento->razon_empresa}}</td>
                                                    <td>
                                                        @hasPermission('documents.view')
                                                            <a href="/documentoter/{{$documento->id_transaccion}}"><button class="mdi mdi-book-open-page-variant text-info" data-toggle="tooltip" data-placement="top" title="Ver Documentos"></button></a>
                                                        @endhasPermission
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="7" style="text-align: center;"><small>No hay datos de Transacciones de entrada de documentos</small></td>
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
