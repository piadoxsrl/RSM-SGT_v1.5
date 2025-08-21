@extends('theme.appdash')
    @section('titulo')
        Documentos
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
        <div class="container mt-5">

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                        </div>
                        <div class="card-body">
                            <h4 class="card-title">Empresas Tercerizadas</h4>
                                <p>Seleccione la Empresa para revisar sus Documentos.</p>
                            <br>

                            <table id="zero_config" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th class="text-uppercase">Id </th>
                                        <th class="text-uppercase">Empresa </th>
                                        <th class="text-uppercase">Cliente </th>
                                        <th class="text-uppercase">Rut </th>
                                        <th class="text-uppercase">Razón </th>
                                        <th class="text-uppercase">Nro Póliza </th>
                                        <th class="text-uppercase">Tipo </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($empresast->count() > 0)
                                        @foreach($empresast as $empresat)
                                            <tr>
                                                <td>{{$empresat->id}}</td>
                                                <td><a href="/bandejent/{{$empresat->id}}" style='color: black' data-toggle="tooltip" data-placement="top" title="Ver Documentos">{{$empresat->nombre}}</a></td>
                                                <td>{{$empresat->nombreclie}}</td>
                                                <td>{{$empresat->rut}}</td>
                                                <td>{{$empresat->razon}}</td>
                                                <td>{{$empresat->nro_poliza}}</td>
                                                <td>@if ($empresat->tipo == 0) <span class="label label-success">CLIENTE</span>
                                                    @elseif ($empresat->tipo == 1) <span class="label label-info">TERCERIZADA</span>
                                                    @elseif ($empresat->tipo == 2) <span class="label label-inverse">AMBOS</span>
                                                    @endif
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
@endsection
