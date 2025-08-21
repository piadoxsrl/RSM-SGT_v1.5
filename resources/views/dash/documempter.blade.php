@extends('theme.appdash')
    @section('titulo')
           Documentación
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
                    <h6 class="font-bold text-info">{{ $nom_cliente }}</h6>
                    @if (session()->has('fechadocum'))
                        <h6 class="text-info"> FECHA DE TRABAJO: {{ Session::get('fechadocum') }}</h6>
                    @else

                    @endif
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
        @hasPermission('documents.view')
            <div class="container mt-5">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                @if (!session()->has('fechadocum'))
                                <strong> Debe escoger un Período para Control de Empleados</strong>
                                @else
                                <strong>Debe escoger Empresa Tercerizada del Período</strong>
                                @endif

                            </div>
                            <div class="card-body">
                                <div class="panel panel-primary">
                                    <div class="panel-heading">

                                    </div>
                                    <div class="panel-body">
                                    @if ($message = Session::get('success'))
                                        <div class="alert alert-success alert-block">
                                            <strong>{{ $message }}</strong>
                                        </div>
                                    @endif

                                    @if (!session()->has('fechadocum'))
                                        <div class="form-group row">
                                            <div class="col-3"></div>
                                            <div class="col-4">
                                                <form method="POST" action="/periododoc">
                                                    @csrf
                                                    <div class="mb-3">
                                                        <label class="form-label" for="datepicker">Escoja un Período</label>
                                                        <input autocomplete="off" type="text" class="form-control" name="periodo" id="periodo" required>
                                                    </div>
                                                        <button type="submit" class="btn btn-success"><i class="fa fa-check"></i>Aceptar</button>
                                                </form>
                                            </div>
                                        </div>
                                            @if ($message = Session::get('error'))
                                                <div class="alert alert-danger alert-block">
                                                <strong>{{ $message }}</strong>
                                                </div>
                                            @endif
                                    @else
                                        <div class='form-group row'>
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
                                                                <a href="/tercdoc/{{$empresa->id}}"><button class="mdi mdi-book-open-page-variant text-info" data-toggle="tooltip" data-placement="top" title="Seleccionar Empresa Tercerizada"></button></a>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif


                                    </div>

                                </div>

                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endhasPermission
@endsection
