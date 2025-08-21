@extends('theme.appdash')
    @section('titulo')
        Nuevo Informe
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
                    @if (session()->has('fechanewinfo'))
                        <h6 class="text-info"> FECHA DE TRABAJO: {{ Session::get('fechanewinfo') }}</h6>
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
        @hasPermission('reports_new.create')
            <div class="container mt-5">
                <!-- Seleccionar Cliente para generar informe -->
                @if ($emp == 1)
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    Debe seleccionar una Empresa Cliente
                                </div>
                                <div class="card-body">
                                    <table id="zero_confige" class="table table-striped table-bordered">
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
                                                            <a href="/infoempresa/{{$empresa->id}}"><button class="mdi mdi-arrange-send-backward text-info" data-toggle="tooltip" data-placement="top" title="Seleccionar Empresa Cliente"></button></a>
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
                @elseif ($emp == 2)
                    <!-- Seleccionar Período para generar informe -->
                    <div class="container mt-5">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        Debe escoger un Período para el Informe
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
                                                @if (!session()->has('fechanewinfo'))
                                                    <div class="form-group row">
                                                        <div class="col-3"></div>
                                                        <div class="col-4">
                                                            <form method="POST" action="/periodonewinfo">
                                                                @csrf
                                                                <div class="mb-3">
                                                                    <label class="form-label" for="datepicker">Escoja un Período </label>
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

                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                @elseif ($emp == 3)

                    <div class="container mt-5">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        Debe escoger las Imágenes para el Informe
                                    </div>
                                    <div class="card-body">
                                        <div class="panel panel-primary">
                                            <div class="panel-heading">

                                            </div>
                                            <div class="panel-body">
                                                @empty ($imagenes)
                                                    <h1 class="" ></h1>
                                                @else
                                                    <div class="alert alert-success row" role="alert">
                                                        <div class="p-2 text-white uppercase card-header bg-info">
                                                            Imágenes subidas
                                                        </div>
                                                    </div>
                                                @endempty

                                                @foreach ($imagenes as $imagen)
                                                    @php
                                                        $nombre = substr($imagen,14)
                                                    @endphp
                                                    <div class="alert alert-info row" role="alert">
                                                        <div class="col-md-1"></div>
                                                        <h5 class="col-md-9">{{$nombre}}</h5>
                                                        <a href="/deleteimg/{{$nombre}}" class="mt-1 mdi mdi-close col-md-1"></a>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="p-2 text-white card-header bg-info">
                                    GENERAR INFORME
                                </div>
                                <div class='form-group row'>
                                    <div class="col-1">
                                    </div>
                                    <div class="col-6 card" style="margin-top: 10px">
                                        <form id="forma" action="/storeimage" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="mb-3">
                                                <div class="p-2 text-white card-header bg-info">
                                                    SUBIR IMAGEN
                                                </div>

                                                <input type="file" name="foto" id="foto" class="form-control @error('foto') is-invalid @enderror">
                                                @error('foto')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </form>
                                        <div class="mx-auto mt-2" style="width: 200px">
                                            <form method="POST" action="/generarinfo">
                                                @csrf
                                                <div class="mb-3">
                                                    <button type="submit" class="btn btn-success"><i class="fa fa-check"></i>Generar informe</button>
                                                </div>

                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endhasPermission
        <script>
            document.getElementById("foto").onchange = function() {
                document.getElementById("forma").submit();
            };
        </script>
@endsection
