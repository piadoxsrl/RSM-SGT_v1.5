@extends('theme.appdash')
    @section('titulo')
            Configurar Empresa Cliente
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
                    <h4 class="font-bold text-info">{{ $empresas->nombre }}</h4>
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
        <div class="container mt-5">

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <a href='javascript:history.back()'><button class="mdi mdi-sync mdi-18px btn-success" style="float: right;"  aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Volver"></button></a>
                        </div>
                        <div class="card-body">
                            @if (session()->has('messagedoc'))
                                <div class="text-center alert alert-success">{{ session('messagedoc') }}</div>
                            @endif
                            @if (session()->has('messageddoc'))
                                <div class="text-center alert alert-danger">{{ session('messageddoc') }}</div>
                            @endif
                            <form class="form-horizontal" method="POST" action="/storeformdoc">
                                <div class="card-body">
                                    <h4 class="card-title">Tipos de documentos de empresa tercerizada</h4>
                                    <p>Seleccione los tipos de documentos que van a verse en el pdf de estado de la empresa.</p>
			                        <br>
                                        @foreach ($errors->all() as $error)
                                            <p class="alert alert-danger">{{ $error }}</p><br>
                                        @endforeach
                                        <div class="form-group row">
                                            <div class="col-1">
                                                <label for="nombre">Período:</label>
                                            </div>
                                            <div class="col-3">
                                                <input type="text" autocomplete="off" class="form-control" name="periododoc" id="periododoc" required>
                                               @error('periododoc')
                                                    <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-6">
                                                <label for="nombre">Último Período de Documentos de Control:</label>
                                                <div class="form-check">
                                                        <label class="form-check-label" for="config">
                                                            {{ $mesdoc }} - {{ $aniodoc }}
                                                        </label>
                                                </div>
                                            </div>
                                        </div>
                                    {!! csrf_field() !!}
                                        <input type="hidden" name="empresa" value="{{ $empresas->id }}">
                                        @foreach($documentos as $documento)
                                            @if ($documento->selec == $documento->id)
                                                <div class="checkbox checkbox-primary">
                                                        <input class="styled" name="documento[]" type="checkbox" value="{{ $documento->id }}" id="documento[]" checked>
                                                        <label class="form-check-label" for="configCheckDom">
                                                            {{ $documento->tipo_documento }}
                                                        </label>
                                                </div>
                                            @else
                                                <div class="checkbox checkbox-primary">
                                                    <input class="styled" name="documento[]" type="checkbox" value="{{ $documento->id }}" id="documento[]">
                                                    <label class="form-check-label" for="configCheckDom">
                                                        {{ $documento->tipo_documento }}
                                                    </label>
                                                </div>
                                            @endif
                                        @endforeach
                                <div class="border-top">
                                    <div class="card-body">
                                        <button type="submit" class="text-white btn btn-success"><i class="fa fa-check"></i>Aceptar</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">

                        </div>
                        <div class="card-body">
                            @if (session()->has('messagecon'))
                                <div class="text-center alert alert-success">{{ session('messagecon') }}</div>
                            @endif
                            @if (session()->has('messagedcon'))
                                <div class="text-center alert alert-danger">{{ session('messagedcon') }}</div>
                            @endif
                            <form class="form-horizontal" method="POST" action="/storeformcon">
                                <div class="card-body">
                                    <h4 class="card-title">Tipos de controles de empleados de empresa tercerizada</h4>
                                    <p>Seleccione los controles de empleados que van a aparecer en el pdf de estado de la empresa.</p>
			                        <br>
                                        @foreach ($errors->all() as $error)
                                            <p class="alert alert-danger">{{ $error }}</p><br>
                                        @endforeach
                                    {!! csrf_field() !!}
                                            <div class="form-group row">
                                                <div class="col-1">
                                                    <label for="nombre">Período:</label>
                                                </div>
                                                <div class="col-3">
                                                    <input type="text" autocomplete="off" class="form-control" name="periodocon" id="periodocon" required>
                                                    @error('periodocon')
                                                        <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-6">
                                                    <label for="nombre">Último Período de Control:</label>
                                                    <div class="form-check">
                                                            <label class="form-check-label" for="config">
                                                                {{ $mescon }} - {{ $aniocon }}
                                                            </label>
                                                    </div>
                                                </div>
                                            </div>
                                        <input type="hidden" name="empresa" value="{{ $empresas->id }}">
                                        @foreach($controles as $control)
                                            @if ($control->selec == $control->id)
                                                <div class="form-check">
                                                        <input class="checkbox checkbox-primary" name="control[]" type="checkbox" value="{{ $control->id }}" id=".control[]" checked>
                                                        <label class="form-check-label" for="configCheckCon">
                                                            {{ $control->tipo_control }}
                                                        </label>
                                                </div>
                                            @else
                                                <div class="form-check">
                                                    <input class="checkbox checkbox-primary" name="control[]" type="checkbox" value="{{ $control->id }}" id=".control[]">
                                                    <label class="form-check-label" for="configCheckCon">
                                                        {{ $control->tipo_control }}
                                                    </label>
                                                </div>
                                            @endif
                                        @endforeach
                                <div class="border-top">
                                    <div class="card-body">
                                        <button type="submit" class="text-white btn btn-success"><i class="fa fa-check"></i>Aceptar</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">

                        </div>
                        <div class="card-body">
                            @if (session()->has('messagecat'))
                                <div class="text-center alert alert-success">{{ session('messagecat') }}</div>
                            @endif
                            @if (session()->has('messagedcat'))
                                <div class="text-center alert alert-danger">{{ session('messagedcat') }}</div>
                            @endif
                            <form class="form-horizontal" method="POST" action="/storeformcat">
                                <div class="card-body">
                                    <h4 class="card-title">Tipos de categorizaciones de empresa tercerizada</h4>
                                    <p>Seleccione las categorías que van a aparecer en el pdf de estado de la empresa.</p>
			                        <br>
                                        @foreach ($errors->all() as $error)
                                            <p class="alert alert-danger">{{ $error }}</p><br>
                                        @endforeach
                                    {!! csrf_field() !!}
                                            <div class="form-group row">
                                                <div class="col-1">
                                                    <label for="nombre">Período:</label>
                                                </div>
                                                <div class="col-3">
                                                    <input type="text" autocomplete="off" class="form-control" name="periodocat" id="periodocat" required>
                                                    @error('periodocat')
                                                        <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-6">
                                                    <label for="nombre">Último Período de Control:</label>
                                                    <div class="form-check">
                                                            <label class="form-check-label" for="config">
                                                                {{ $mescat }} - {{ $aniocat }}
                                                            </label>
                                                    </div>
                                                </div>
                                            </div>
                                        <input type="hidden" name="empresa" value="{{ $empresas->id }}">
                                        @foreach($categorias as $categoria)
                                            @if ($categoria->selec == $categoria->valor)
                                                <div class="form-check">
                                                        <input class="checkbox checkbox-primary" name="categorias[]" type="checkbox" value="{{ $categoria->valor }}" id="categorias[]" checked>
                                                        <label class="form-check-label" for="configestado">
                                                            {{ $categoria->estado }}
                                                        </label>
                                                </div>
                                            @else
                                                <div class="form-check">
                                                    <input class="checkbox checkbox-primary" name="categorias[]" type="checkbox" value="{{ $categoria->valor }}" id="categorias[]">
                                                    <label class="form-check-label" for="configestado">
                                                        {{ $categoria->estado }}
                                                    </label>
                                                </div>
                                            @endif

                                        @endforeach
                                <div class="border-top">
                                    <div class="card-body">
                                        <button type="submit" class="text-white btn btn-success"><i class="fa fa-check"></i>Aceptar</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">

                        </div>
                        <div class="card-body">
                            @if (session()->has('messageper'))
                                <div class="text-center alert alert-success">{{ session('messageper') }}</div>
                            @endif
                            @if (session()->has('messagedper'))
                                <div class="text-center alert alert-danger">{{ session('messagedper') }}</div>
                            @endif
                            <form name="f1" class="form-horizontal" method="POST" action="/storeperempresa">
                                {!! csrf_field() !!}
                                <h4 class="card-title">Período de Empresas Tercerizadas</h4>
                                    <p>Debe seleccionar el período para la información y las empresas a asignar. La opción desasignar se apalicará a todas las empresas tercerizadas en el período seleccionado.</p>
			                        <br>
                                        @foreach ($errors->all() as $error)
                                            <p class="alert alert-danger">{{ $error }}</p><br>
                                        @endforeach
                                        <div class="form-group row">
                                            <div class="col-1">
                                                <label for="nombre">Período:</label>
                                            </div>
                                            <div class="col-3">
                                                <input type="text" autocomplete="off" class="form-control" name="periodo" id="periodo" required>
                                                @error('periodo')
                                                    <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-6">
                                                <label for="nombre">Último Período de Control:</label>
                                                <div class="form-check">
                                                        <label class="form-check-label" for="config">
                                                            {{ $mes }} - {{ $anio }}
                                                        </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <input type="hidden" name="empresa" value="{{ $empresas->id }}">
                                            @if ($empresasper->count() > 0)
                                                @foreach($empresasper as $empresasp)

                                                    <div class="form-check" id="listado">
                                                        <input class="checkbox checkbox-primary" name="empresasp[]" type="checkbox" value="{{ $empresasp->id }}" id=".empresasp[]">
                                                        <label class="form-check-label" for="configCheckPer">
                                                            {{ $empresasp->razon }}
                                                        </label>
                                                    </div>

                                                @endforeach
                                            @endif
                                        </div>
                                        <div class="mb-3">
                                            <input type="checkbox" id="seleccionar-todos"> Seleccionar todos<br>
                                        </div>
                                        <div class="mb-3">
                                            <input type="checkbox" name="desasignar" id="desasignar"> Desasignar Período<br>
                                        </div>
                                        <div class="mb-3">
                                            <button type="submit" class="text-white btn btn-success">ENVIAR</button>
                                        </div>
                            </form>
                        </div>
            </div>
        </div>
@endsection

