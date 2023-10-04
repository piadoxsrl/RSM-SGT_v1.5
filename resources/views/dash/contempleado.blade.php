@extends('theme.appdash')
    @section('titulo')
        Controles Empleados - Período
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
                    <h6 class="font-bold text-info">{{ $nom_ter }} - {{ $nom_cliente }}</h6>
                    <h6 class="font-bold text-info">{{ $nombre_empleado }} {{ $apellido_empleado }}</h6>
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

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            CONTROLES
                             <a href='/tercempl/{{ $id_ter }}'><button class="mdi mdi-sync mdi-18px" style="float: right;"  aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Volver"></button></a>
                        </div>
                        <div class="card-header">
                            Debe introducuir los datos para cada Control del Empleado, y accionar el botón Guardar.
                        </div>
                        <div class="card-body">
                            @if (session()->has('messagecont'))
                                <div class="text-center alert alert-success">{{ session('messagecont') }}</div>
                            @endif
                            @if (session()->has('messagedcont'))
                                <div class="text-center alert alert-danger">{{ session('messagedcont') }}</div>
                            @endif
                            <form class="form-horizontal"  method="POST" action="/storeformempcont">
                                <div class="card-body">
                                    <h4 class="card-title">Tipos de Controles de Empleado</h4>
                                    <p>Debe introducuir los datos para cada Control del Empleado, y accionar el botón Guardar</p>
			                        <br>
                                        @foreach ($errors->all() as $error)
                                            <p class="alert alert-danger">{{ $error }}</p><br>
                                        @endforeach
                                    {!! csrf_field() !!}

                                        <input type="hidden" id="id_empl" name="id_empl" value="{{ $id_empl }}">
                                        <input type="hidden" id="mes" name="mes" value="{{ $mes }}">
                                        <input type="hidden" id="anio" name="anio" value="{{ $anio }}">
                                        <input type="hidden" id="id_cli" name="id_cli" value="{{ $id_cli }}">
                                        <input type="hidden" id="id_ter" name="id_ter" value="{{ $id_ter }}">
                                        <table id="zero_configspc" >
                                            <thead>
                                                <tr>
                                                    <th class="text-uppercase">ID </th>
                                                    <th class="text-uppercase">TIPO CONTROL </th>
                                                    <th class="text-uppercase">COMENTARIO </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if ( $countempleados > 0)
                                                    @foreach($contempleados as $contempleado)
                                                    <tr>
                                                        <td>
                                                            <label class="form-check-label" name="id" value="{{ $contempleado->id }}" id="id">{{ $contempleado->id }}</label>
                                                            <input class="form-control" name="id[]" value="{{ $contempleado->id }}" id="id[]" type="hidden">
                                                        </td>
                                                        <td>
                                                            <label class="form-check-label" name="tipo_control" value="{{ $contempleado->tipo_control }}" id="tipo_control">{{ $contempleado->tipo_control }}</label>
                                                        </td>
                                                        <td>
                                                            <input class="form-control" name="comentario[]" id="comentario[]" type="text" required autocomplete="off">
                                                        </td>
                                                    </tr>

                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="7" style="text-align: center;"><small>Ya se han agregado este mes todos los controles para este empleado</small></td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                        @if ( $countempleados > 0)
                                            <div class="mb-3">
                                                <button type="submit"  class="text-white btn btn-success">GUARDAR</button>
                                            </div>
                                        @endif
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
                            LISTA DE LOS DOCUMENTOS INGRESADOS EN ESTE MES
                        </div>
                        <div class="card-header">
                            Puede cambiar los datos por cada Control del Empleado, cambiando la Nota y accionando el botón (Reingresar) de Acciones.
                        </div>
                        <div class="card-body">
                            @if (session()->has('messageconti'))
                                <div class="text-center alert alert-success">{{ session('messageconti') }}</div>
                            @endif
                            @if (session()->has('messagedconti'))
                                <div class="text-center alert alert-danger">{{ session('messagedconti') }}</div>
                            @endif
                            <form class="form-horizontal" name="empconting" method="POST" action="/storeformempconting">
                                <div class="card-body">
                                    <h4 class="card-title">Tipos de Controles de Empleado</h4>
                                    <p>Debe introducuir los datos para cada Control del Empleado, y accionar el botón Guardar</p>
			                        <br>
                                        @foreach ($errors->all() as $error)
                                            <p class="alert alert-danger">{{ $error }}</p><br>
                                        @endforeach
                                    {!! csrf_field() !!}

                                        <input type="hidden" id="id_empl" name="id_empl" value="{{ $id_empl }}">
                                        <input type="hidden" id="mes" name="mes" value="{{ $mes }}">
                                        <input type="hidden" id="anio" name="anio" value="{{ $anio }}">
                                        <input type="hidden" id="id_cli" name="id_cli" value="{{ $id_cli }}">
                                        <input type="hidden" id="id_ter" name="id_ter" value="{{ $id_ter }}">
                                        <table id="zero_configspc2">
                                            <thead>
                                                <tr>
                                                    <th class="text-uppercase">ID </th>
                                                    <th class="text-uppercase">TIPO </th>
                                                    <th class="text-uppercase">NOTAS </th>
                                                    <th class="text-uppercase">ACCIONES </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if ( $countemplingresados  > 0)
                                                    @foreach($contemplingresados as $contemplingresado)
                                                        <tr>
                                                            <td>
                                                                <label class="form-check-label" name="id" value="{{ $contemplingresado->id_tipo_control }}" id="id">{{ $contemplingresado->id_tipo_control }}</label>
                                                                <input class="form-control" name="id[]" value="{{ $contemplingresado->id_tipo_control }}" id="id[]" type="hidden">
                                                            </td>
                                                            <td>
                                                                <label class="form-check-label" name="tipo_control" value="{{ $contemplingresado->tipo_control }}" id="tipo_control">{{ $contemplingresado->tipo_control }}</label>
                                                            </td>

                                                            <td>
                                                                <input class="form-control" name="comentario[]" id="comentario[]" value="{{ $contemplingresado->valor }}" type="text" required autocomplete="off">
                                                            </td>
                                                            <td><button class="mdi mdi-sync text-success" onclick="guardarcontrol()" data-toggle="tooltip" data-placement="top" title="Reingresar"></button></td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="7" style="text-align: center;"><small>No hay controles ingresados para este mes</small></td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="container mt-5">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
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
                                        <th class="text-uppercase">NOMBRE </th>
                                        <th class="text-uppercase">TIPO DOCUMENTO </th>
                                        <th class="text-uppercase">ESTADO </th>
                                        <th class="text-uppercase">ACCIONES </th>
                                    </tr>
                                </thead>
                                <tbody>

                                        @foreach($documentosmes as $documentomes)
                                            <tr>
                                                <td>{{$documentomes->mes}}/{{$documentomes->anio}}</td>
                                                <td>{{$documentomes->nombre_original}}</td>
                                                <td>{{$documentomes->tipo_documento}}</td>
                                                <td>@if ($documentomes->revisado == 1) <span class="label label-success">VERIFICADO</span>
                                                    @elseif ($documentomes->revisado == 2) <span class="label label-warning">NO VERIFICADO</span>
                                                    @elseif ($documentomes->revisado == 3) <span class="label label-danger">ELIMINADO</span>
                                                    @else <span class="label label-info">REVISAR</span>
                                                    @endif</td>
                                                <td>

                                                    @if ($documentomes->revisado == 1)
                                                        <a href="/storage/{{$documentomes->id}}.{{$documentomes->extension}}" target="_blank"><button class="mdi mdi-book-open-variant text-info" data-toggle="tooltip" data-placement="top" title="Ver"></button></a>
                                                    @endif

                                                </td>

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
<script>
    function guardarcontrol() {

        //obtengo mi formulario por ID
        form = document.getElementById('empconting');
        form.submit();
    }
</script>
