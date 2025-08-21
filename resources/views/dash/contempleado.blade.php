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
                            CONTROLES
                             <a href='/tercempl/{{ $id_ter }}'><button class="mdi mdi-sync mdi-18px btn-success" style="float: right;"  aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Volver"></button></a>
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
                            <form class="form-horizontal" method="POST" action="/storeformempcont">
                                {!! csrf_field() !!}

                                {{-- Campos ocultos para el contexto (sin cambios) --}}
                                <input type="hidden" id="id_empl" name="id_empl" value="{{ $id_empl }}">
                                <input type="hidden" id="mes" name="mes" value="{{ $mes }}">
                                <input type="hidden" id="anio" name="anio" value="{{ $anio }}">
                                <input type="hidden" id="id_cli" name="id_cli" value="{{ $id_cli }}">
                                <input type="hidden" id="id_ter" name="id_ter" value="{{ $id_ter }}">

                                <div class="card-body">
                                    <h4 class="card-title">Tipos de Controles de Empleado</h4>
                                    <p>Debe introducir los datos para cada Control del Empleado, y accionar el botón Guardar</p>
                                    <br>

                                    {{-- Mostrar errores de validación --}}
                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            <ul>
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                    <table id="zero_configspc" class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th class="ocultar-prioridad">PRIORIDAD</th>
                                                <th class="text-uppercase">ID</th>
                                                <th class="text-uppercase">TIPO CONTROL</th>
                                                <th class="text-uppercase">SUB-CONTROLES (Notas)</th>
                                                <th class="text-uppercase">COMENTARIO GENERAL</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if ($countempleados > 0)
                                                @foreach($contempleados as $contempleado)
                                                    @php $mainControlId = $contempleado->id; @endphp
                                                    <tr>
                                                        <td class="ocultar-prioridad">
                                                            <label class="form-check-label">{{ $contempleado->orden }}</label>
                                                        </td>

                                                        <td>
                                                            <label class="form-check-label">{{ $mainControlId }}</label>
                                                        </td>
                                                        <td>
                                                            <label class="form-check-label">{{ $contempleado->tipo_control }}</label>
                                                        </td>

                                                        <td>
                                                            <table class="table mb-0 table-sm table-borderless">
                                                                <tbody>
                                                                @foreach ($control_subcontroles as $control_subcontrol)
                                                                    @if ($control_subcontrol->id_tipo_control == $mainControlId)
                                                                        @php $subControlId = $control_subcontrol->id_tipo_subcontrol; @endphp
                                                                        <tr>
                                                                            <td style="width: 40%; vertical-align: middle;">
                                                                                <label class="mb-0 form-check-label" for="nota_{{ $mainControlId }}_{{ $subControlId }}">
                                                                                    {{ $control_subcontrol->tipo_subcontrol }}
                                                                                </label>
                                                                            </td>
                                                                            <td style="width: 60%;">
                                                                                <input class="form-control form-control-sm"
                                                                                       name="controles[{{ $mainControlId }}][subcontroles][{{ $subControlId }}][nota]"
                                                                                       id="nota_{{ $mainControlId }}_{{ $subControlId }}"
                                                                                       value="{{ old('controles.'.$mainControlId.'.subcontroles.'.$subControlId.'.nota', $control_subcontrol->nota ?? '') }}"
                                                                                       type="text"
                                                                                       autocomplete="off">
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                @endforeach
                                                                </tbody>
                                                            </table>
                                                        </td>

                                                        @if ($contempleado->id == '224')
                                                            @if ($fecha_didentidad == null || $fecha_didentidad == '' || $fecha_didentidad == '0000-00-00')
                                                                <td>
                                                                    <input class="form-control"
                                                                        name="controles[{{ $mainControlId }}][comentario]"
                                                                        id="comentario_{{ $mainControlId }}"
                                                                        type="text"
                                                                        value="{{ old('controles.'.$mainControlId.'.comentario', 'FALTA' ?? '') }}"
                                                                        readonly
                                                                        autocomplete="off">
                                                                </td>
                                                            @elseif ($fecha_didentidad > $fechacont)
                                                                <td>
                                                                    <input class="form-control"
                                                                        name="controles[{{ $mainControlId }}][comentario]"
                                                                        id="comentario_{{ $mainControlId }}"
                                                                        type="text"
                                                                        value="{{ old('controles.'.$mainControlId.'.comentario', 'OK' ?? '') }}"
                                                                        readonly
                                                                        autocomplete="off">
                                                                </td>
                                                            @elseif ($fecha_didentidad < $fechacont)
                                                                <td>
                                                                    <input class="form-control"
                                                                        name="controles[{{ $mainControlId }}][comentario]"
                                                                        id="comentario_{{ $mainControlId }}"
                                                                        type="text"
                                                                        value="{{ old('controles.'.$mainControlId.'.comentario', 'VENCIDO' ?? '') }}"
                                                                        readonly
                                                                        autocomplete="off">
                                                                </td>
                                                            @endif
                                                        @elseif ($contempleado->id == '225')
                                                            @if ($fecha_csalud == null || $fecha_csalud == '' || $fecha_csalud == '0000-00-00')
                                                                <td>
                                                                    <input class="form-control"
                                                                        name="controles[{{ $mainControlId }}][comentario]"
                                                                        id="comentario_{{ $mainControlId }}"
                                                                        type="text"
                                                                        value="{{ old('controles.'.$mainControlId.'.comentario', 'FALTA' ?? '') }}"
                                                                        readonly
                                                                        autocomplete="off">
                                                                </td>
                                                            @elseif ($fecha_csalud > $fechacont)
                                                                <td>
                                                                    <input class="form-control"
                                                                        name="controles[{{ $mainControlId }}][comentario]"
                                                                        id="comentario_{{ $mainControlId }}"
                                                                        type="text"
                                                                        value="{{ old('controles.'.$mainControlId.'.comentario', 'OK' ?? '') }}"
                                                                        readonly
                                                                        autocomplete="off">
                                                                </td>
                                                            @elseif ($fecha_csalud < $fechacont)
                                                                <td>
                                                                    <input class="form-control"
                                                                        name="controles[{{ $mainControlId }}][comentario]"
                                                                        id="comentario_{{ $mainControlId }}"
                                                                        type="text"
                                                                        value="{{ old('controles.'.$mainControlId.'.comentario', 'VENCIDO' ?? '') }}"
                                                                        readonly
                                                                        autocomplete="off">
                                                                </td>
                                                            @endif
                                                        @else
                                                            <td>
                                                                <input class="form-control"
                                                                    name="controles[{{ $mainControlId }}][comentario]"
                                                                    id="comentario_{{ $mainControlId }}"
                                                                    type="text"
                                                                    value="{{ old('controles.'.$mainControlId.'.comentario', $contempleado->valor ?? '') }}"
                                                                    required
                                                                    autocomplete="off">
                                                            </td>
                                                        @endif

                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="4" style="text-align: center;"><small>Ya se han agregado este mes todos los controles para este empleado o no hay tipos de control disponibles.</small></td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>

                                    @if ($countempleados > 0)
                                        <div class="mt-3 mb-3">
                                            <button type="submit" class="text-white btn btn-success">GUARDAR</button>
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
                                        <table id="zero_configspc2" class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th class="ocultar-prioridad">PRIORIDAD </th>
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
                                                            <td class="ocultar-prioridad">
                                                                {{ $contemplingresado->orden }}
                                                            </td>
                                                            <td>
                                                                <label class="form-check-label" name="id" value="{{ $contemplingresado->id_tipo_control }}" id="id">{{ $contemplingresado->id_tipo_control }}</label>
                                                                <input class="form-control" name="id[]" value="{{ $contemplingresado->id_tipo_control }}" id="id[]" type="hidden">
                                                            </td>
                                                            <td>
                                                                <label class="form-check-label" name="tipo_control" value="{{ $contemplingresado->tipo_control }}" id="tipo_control">{{ $contemplingresado->tipo_control }}</label>
                                                                <table>
                                                                        @foreach ($control_subcontroles as $control_subcontrol)
                                                                            @if ($control_subcontrol->id_tipo_control == $contemplingresado->id_tipo_control)
                                                                                <tr>
                                                                                    <td>
                                                                                        <input class="form-control" name="id_sub[]" value="{{ $control_subcontrol->id }}" id="id_sub[]" type="hidden">
                                                                                    </td>
                                                                                    <td>
                                                                                        <input class="form-control" name="id_tiposubcontrol[]" value="{{ $control_subcontrol->id_tipo_subcontrol }}" id="id_tiposubcontrol[]" type="hidden">
                                                                                    </td>
                                                                                    <td>
                                                                                        <label class="form-check-label" name="tipo_subcontrol" value="{{ $control_subcontrol->tipo_subcontrol }}" id="tipo_subcontrol">{{ $control_subcontrol->tipo_subcontrol }}</label>
                                                                                    </td>
                                                                                    <td>
                                                                                        <input class="form-control" name="nota[]" id="nota[]" value="{{ $control_subcontrol->nota }}" type="text" autocomplete="off">
                                                                                    </td>
                                                                                </tr>

                                                                            @else

                                                                            @endif

                                                                        @endforeach
                                                                </table>
                                                            </td>
                                                            @if ($contemplingresado->id_tipo_control == '224')
                                                                @if ($fecha_didentidad == null || $fecha_didentidad == '' || $fecha_didentidad == '0000-00-00')
                                                                    <td>
                                                                        <input class="form-control" name="comentario[]" id="comentario[]" value="FALTA" type="text" readonly autocomplete="off">
                                                                    </td>
                                                                @elseif ($fecha_didentidad > $fechacont)
                                                                    <td>
                                                                        <input class="form-control" name="comentario[]" id="comentario[]" value="OK" type="text" readonly autocomplete="off">
                                                                    </td>
                                                                @elseif ($fecha_didentidad < $fechacont)
                                                                    <td>
                                                                        <input class="form-control" name="comentario[]" id="comentario[]" value="VENCIDO" type="text" readonly autocomplete="off">
                                                                    </td>
                                                                @endif
                                                            @elseif ($contemplingresado->id_tipo_control == '225')
                                                                @if ($fecha_csalud == null || $fecha_csalud == '' || $fecha_csalud == '0000-00-00')
                                                                    <td>
                                                                        <input class="form-control" name="comentario[]" id="comentario[]" value="FALTA" type="text" readonly autocomplete="off">
                                                                    </td>
                                                                @elseif ($fecha_csalud > $fechacont)
                                                                    <td>
                                                                        <input class="form-control" name="comentario[]" id="comentario[]" value="OK" type="text" readonly autocomplete="off">
                                                                    </td>
                                                                @elseif ($fecha_csalud < $fechacont)
                                                                    <td>
                                                                        <input class="form-control" name="comentario[]" id="comentario[]" value="VENCIDO" type="text" readonly autocomplete="off">
                                                                    </td>
                                                                @endif
                                                            @else
                                                                <td>
                                                                    <input class="form-control" name="comentario[]" id="comentario[]" value="{{ $contemplingresado->valor }}" type="text" required autocomplete="off">
                                                                </td>
                                                            @endif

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

@endsection
<script>
    function guardarcontrol() {
        form = document.getElementById('empconting');
        form.submit();
    }
</script>
