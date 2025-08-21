@extends('theme.appdash')
    @section('titulo')
            Configurar Tipo de Control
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
                    <h4 class="font-bold text-info">{{ $control->tipo_control }}</h4>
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
                            @if (session()->has('message'))
                                <div class="text-center alert alert-success">{{ session('message') }}</div>
                            @endif
                            @if (session()->has('messaged'))
                                <div class="text-center alert alert-danger">{{ session('messaged') }}</div>
                            @endif
                            <form class="form-horizontal" method="POST" action="/storeformcontrol">
                                <div class="card-body">
                                    <h4 class="card-title">Tipos de Subcontroles</h4>
                                    <p>Seleccione los tipos de subcontroles que se asignarán al Tipo de Control.</p>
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
                                                <label for="nombre">Último Período de Asignación de Control:</label>
                                                <div class="form-check">
                                                        <label class="form-check-label" for="config">
                                                            {{ $mes }} - {{ $anio }}
                                                        </label>
                                                </div>
                                            </div>
                                        </div>
                                    {!! csrf_field() !!}
                                        <input type="hidden" name="control" value="{{ $control->id }}">
                                        @foreach($subcontroles as $subcontrol)
                                            @if ($subcontrol->selec == $control->id)
                                                <div class="checkbox checkbox-primary">
                                                        <input class="styled" name="subcontrol[]" type="checkbox" value="{{ $subcontrol->id }}" id="subcontrol[]" checked>
                                                        <label class="form-check-label" for="configCheckDom">
                                                            {{ $subcontrol->tipo_subcontrol }}
                                                        </label>
                                                </div>
                                            @else
                                                <div class="checkbox checkbox-primary">
                                                    <input class="styled" name="subcontrol[]" type="checkbox" value="{{ $subcontrol->id }}" id="subcontrol[]">
                                                    <label class="form-check-label" for="configCheckDom">
                                                        {{ $subcontrol->tipo_subcontrol }}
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
        </div>
@endsection

