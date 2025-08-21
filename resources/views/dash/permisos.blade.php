@extends('theme.appdash')
    @section('titulo')
            Permisos de Usuario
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
                    <h2 class="font-bold text-info">@yield("titulo") </h4>
                    <br>
                    <h4 class="font-bold text-info">{{ $usuario->name }}</h4>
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

                        </div>
                        <div class="card-body">
                            @if (session()->has('message'))
                                <div class="text-center alert alert-success">{{ session('message') }}</div>
                            @endif
                            @if (session()->has('messaged'))
                                <div class="text-center alert alert-danger">{{ session('messaged') }}</div>
                            @endif
                            <form class="form-horizontal" method="POST" action="/storeformper">
                                <div class="card-body">
                                    <h4 class="card-title">Tipos de Permisos</h4>
                                    <p>Seleccione los tipos de permisos que posee el Usuario.</p>
			                        <br>
                                        @foreach ($errors->all() as $error)
                                            <p class="alert alert-danger">{{ $error }}</p><br>
                                        @endforeach
                                    {!! csrf_field() !!}
                                        <input type="hidden" name="usuario" value="{{ $usuario->id }}">
                                        @foreach($permisos as $permiso)
                                            @if ($permiso->selec == $permiso->per)
                                                @if ($permiso->id == 5)
                                                    @if ($usuario->role_id == 0)
                                                        <div class="checkbox checkbox-primary">
                                                            <input class="styled" name="permiso[]" type="checkbox" value="{{ $permiso->id }}" id="permiso[]" style="color:  blue" checked>
                                                            <label class="form-check-label" for="configCheckDom">
                                                                {{ $permiso->per }} - {{ $permiso->descrip }}
                                                            </label>
                                                        </div>
                                                    @else

                                                    @endif

                                                @else
                                                    <div class="checkbox checkbox-primary">
                                                        <input class="styled" name="permiso[]" type="checkbox" value="{{ $permiso->id }}" id="permiso[]" style="color:  blue" checked>
                                                        <label class="form-check-label" for="configCheckDom">
                                                            {{ $permiso->per }} - {{ $permiso->descrip }}
                                                        </label>
                                                    </div>
                                                @endif

                                            @else
                                                @if ($permiso->id == 5)
                                                    @if ($usuario->role_id == 0)
                                                        <div class="checkbox checkbox-primary">
                                                            <input class="styled" name="permiso[]" type="checkbox" value="{{ $permiso->id }}" id="permiso[]">
                                                            <label class="form-check-label" for="configCheckDom">
                                                                {{ $permiso->per }} - {{ $permiso->descrip }}
                                                            </label>
                                                        </div>
                                                    @else

                                                    @endif

                                                @else
                                                    <div class="checkbox checkbox-primary">
                                                        <input class="styled" name="permiso[]" type="checkbox" value="{{ $permiso->id }}" id="permiso[]">
                                                        <label class="form-check-label" for="configCheckDom">
                                                            {{ $permiso->per }} - {{ $permiso->descrip }}
                                                        </label>
                                                    </div>
                                                @endif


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
