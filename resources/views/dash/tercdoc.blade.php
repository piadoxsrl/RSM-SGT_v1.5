@extends('theme.appdash')
@section('titulo')
    Notificar Documentación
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
                <h2 class="font-bold text-info">@yield('titulo')</h2>
                <h6 class="font-bold text-info">{{ $nom_ter }} - {{ $nom_cliente }}</h6>
                @if (session()->has('fechadocum'))
                    <h6 class="text-info"> FECHA DE TRABAJO: {{ Session::get('fechadocum') }}</h6>
                @endif
            </div>
            <div class="col-md-7 align-self-center text-end">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/dashboard">{{ __('Home') }}</a></li>
                        <li class="breadcrumb-item active">@yield('titulo')</li>
                    </ol>
                    <a href='javascript:history.back()'>
                        <button type="button" class="text-white btn btn-info d-none d-lg-block m-l-15"
                            data-toggle="tooltip" data-placement="top" title="Volver atrás"><i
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
                            <strong>Listado de Tipos de Documentos establecidos para el Control de Documentos.</strong>
                        </div>
                        <div class="card-body">
                            @if (session()->has('messagecont'))
                                <div class="text-center alert alert-success">{{ session('messagecont') }}</div>
                            @endif
                            @if (session()->has('messagedcont'))
                                <div class="text-center alert alert-danger">{{ session('messagedcont') }}</div>
                            @endif
                            @hasPermission('documents.supervise')
                                <form class="form-horizontal" method="POST" action="/storeformdocument">
                                    @foreach ($errors->all() as $error)
                                        <p class="alert alert-danger">{{ $error }}</p><br>
                                    @endforeach
                                    {!! csrf_field() !!}
                                    <input type="hidden" id="mes" name="mes" value="{{ $mes }}">
                                    <input type="hidden" id="anio" name="anio" value="{{ $anio }}">
                                    <input type="hidden" id="id_cli" name="id_cli" value="{{ $id_cli }}">
                                    <input type="hidden" id="id_ter" name="id_ter" value="{{ $id_ter }}">
                                    <div class="card-body">
                                        <table id="zero_configterdoc" class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th class="ocultar-prioridad">Prioridad</th>
                                                    <th class="text-uppercase">ID </th>
                                                    <th class="text-uppercase">Tipo </th>
                                                    <th class="text-uppercase">ESTADO </th>
                                                    <th class="text-uppercase">OBSERVACIONES</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($documentos as $documento)
                                                    <tr>
                                                        <input type="hidden" id="id_documento[]" name="id_documento[]"
                                                            value="{{ $documento->id_documento }}">
                                                        <input type="hidden" id="id_tipo_doc[]" name="id_tipo_doc[]"
                                                            value="{{ $documento->id_tipo_doc }}">
                                                        <input type="hidden" id="idtipo[]" name="idtipo[]"
                                                            value="{{ $documento->idtipo }}">
                                                        <td class="ocultar-prioridad">{{ $documento->prioridad }}</td>
                                                        <td>{{ $documento->idtipo }}</td>
                                                        <td>{{ $documento->tipo_documento }}</td>
                                                        @if ($documento->idtipo == 226)
                                                            @if ($fecha_bps == null)
                                                                <td>
                                                                    <input class="form-control" name="estado[]" type="text"
                                                                        value="-" readonly>
                                                                </td>
                                                                <td>
                                                                    <input class="form-control" name="comentario[]"
                                                                        id="comentario[]" type="text"
                                                                        value="{{ $documento->valor }}" required
                                                                        autocomplete="off">
                                                                </td>
                                                            @elseif ($fecha_bps > $fechadocum)
                                                                <td>
                                                                    <input class="form-control" name="estado[]" type="text"
                                                                        value="OK" readonly>
                                                                </td>
                                                                <td>
                                                                    <input class="form-control" name="comentario[]"
                                                                        id="comentario[]" type="text"
                                                                        value="{{ $documento->valor }}" required
                                                                        autocomplete="off">
                                                                </td>
                                                            @else
                                                                <td>
                                                                    <input class="form-control" name="estado[]" type="text"
                                                                        value="VENCIDO" readonly>
                                                                </td>
                                                                <td>
                                                                    <input class="form-control" name="comentario[]"
                                                                        id="comentario[]" type="text"
                                                                        value="{{ $documento->valor }}" required
                                                                        autocomplete="off">
                                                                </td>
                                                            @endif
                                                        @elseif($documento->idtipo == 228)
                                                            @if ($fecha_dgi == null)
                                                                <td>
                                                                    <input class="form-control" name="estado[]" type="text"
                                                                        value="-" readonly>
                                                                </td>
                                                                <td>
                                                                    <input class="form-control" name="comentario[]"
                                                                        id="comentario[]" type="text"
                                                                        value="{{ $documento->valor }}" required
                                                                        autocomplete="off">
                                                                </td>
                                                            @elseif ($fecha_dgi > $fechadocum)
                                                                <td>
                                                                    <input class="form-control" name="estado[]" type="text"
                                                                        value="OK" readonly>
                                                                </td>
                                                                <td>
                                                                    <input class="form-control" name="comentario[]"
                                                                        id="comentario[]" type="text"
                                                                        value="{{ $documento->valor }}" required
                                                                        autocomplete="off">
                                                                </td>
                                                            @else
                                                                <td>
                                                                    <input class="form-control" name="estado[]" type="text"
                                                                        value="VENCIDO" readonly>
                                                                </td>
                                                                <td>
                                                                    <input class="form-control" name="comentario[]"
                                                                        id="comentario[]" type="text"
                                                                        value="{{ $documento->valor }}" required
                                                                        autocomplete="off">
                                                                </td>
                                                            @endif
                                                        @else
                                                            <td>
                                                                <select name="estado[]" id="lbx_estado" class="form-control"
                                                                    style='float:left'>
                                                                    <option value= "{{ $documento->estado }}">
                                                                        {{ $documento->estado }}</option>
                                                                    <option value="OK"> OK </option>
                                                                    <option value="FALTANTE"> FALTANTE </option>
                                                                    <option value="-"> - </option>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" name="comentario[]" id="comentario[]"
                                                                    type="text" value="{{ $documento->valor }}" required
                                                                    autocomplete="off">
                                                            </td>
                                                        @endif
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        <div class="mb-3">
                                            <button onclick="guardardoc()" class="text-white btn btn-success">GUARDAR</button>
                                        </div>
                                    </div>
                                </form>
                            @endhasPermission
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
                            <strong>Archivos por Tipos de Documentos.</strong></br>
                            <strong style='color: rgb(245, 8, 8)'>* Si no aparecen datos en este listado la Empresa Tercerizada
                                no ha subido documentos en el período o no se ha verificado su entrada al Sistema.</strong>
                        </div>
                        <div class="card-body">
                            <div class="card-body">
                                @hasPermission('documents.supervise')
                                    <table id="zero_configterdocar" class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th class="ocultar-prioridad">Prioridad </th>
                                                <th class="text-uppercase">Tipo </th>
                                                <th class="text-uppercase">Fecha vencimiento </th>
                                                <th class="text-uppercase">Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($archivos as $archivo)
                                                <tr>
                                                    <td class="ocultar-prioridad">{{ $documento->prioridad }}</td>
                                                    <td>
                                                        @if ($archivo->id_tipo_doc == 229)
                                                            {{ $archivo->tipo_documento }}
                                                        @elseif ($archivo->id_tipo_doc == 232)
                                                            <a href="/empleadosvencim/{{ $id_cli }}/{{ $id_ter }}/{{ $archivo->id_tipo_doc }}"
                                                                style='color: black' data-toggle="tooltip" data-placement="top"
                                                                title="Ver Vencimiento Carné de Salud de Empleados"
                                                                target="_blank">{{ $archivo->tipo_documento }}</a>
                                                        @elseif ($archivo->id_tipo_doc == 233)
                                                            <a href="/empleadosvencim/{{ $id_cli }}/{{ $id_ter }}/{{ $archivo->id_tipo_doc }}"
                                                                style='color: black' data-toggle="tooltip" data-placement="top"
                                                                title="Ver Vencimiento Documento de Identidad de Empleados"
                                                                target="_blank">{{ $archivo->tipo_documento }}</a>
                                                        @elseif ($archivo->id_tipo_doc == 236)
                                                            <a href="/empleadosvencim/{{ $id_cli }}/{{ $id_ter }}/{{ $archivo->id_tipo_doc }}"
                                                                style='color: black' data-toggle="tooltip" data-placement="top"
                                                                title="Ver Vencimiento Certificado Buena Conducta de Empleados"
                                                                target="_blank">{{ $archivo->tipo_documento }}</a>
                                                        @elseif ($archivo->id_tipo_doc == 245)
                                                            <a href="/empleadosvencim/{{ $id_cli }}/{{ $id_ter }}/{{ $archivo->id_tipo_doc }}"
                                                                style='color: black' data-toggle="tooltip" data-placement="top"
                                                                title="Ver Vencimiento Libreta de Conducir de Empleados"
                                                                target="_blank">{{ $archivo->tipo_documento }}</a>
                                                        @elseif ($archivo->id_tipo_doc == 246)
                                                            <a href="/empleadosvencim/{{ $id_cli }}/{{ $id_ter }}/{{ $archivo->id_tipo_doc }}"
                                                                style='color: black' data-toggle="tooltip" data-placement="top"
                                                                title="Ver Vencimiento Declaración de Parentesco"
                                                                target="_blank">{{ $archivo->tipo_documento }}</a>
                                                        @elseif ($archivo->id_tipo_doc == 247)
                                                            <a href="/empleadosvencim/{{ $id_cli }}/{{ $id_ter }}/{{ $archivo->id_tipo_doc }}"
                                                                style='color: black' data-toggle="tooltip" data-placement="top"
                                                                title="Ver Vencimiento Formulario de Ingreso"
                                                                target="_blank">{{ $archivo->tipo_documento }}</a>
                                                        @elseif ($archivo->id_tipo_doc == 248)
                                                            <a href="/empleadosvencim/{{ $id_cli }}/{{ $id_ter }}/{{ $archivo->id_tipo_doc }}"
                                                                style='color: black' data-toggle="tooltip" data-placement="top"
                                                                title="Ver Vencimiento Carné de Manipulación de Alimentos"
                                                                target="_blank">{{ $archivo->tipo_documento }}</a>
                                                        @else
                                                            {{ $archivo->tipo_documento }}
                                                        @endif

                                                    </td>
                                                    <td>
                                                        @if ($archivo->id_tipo_doc == 226)
                                                            @if ($archivo->fecha_bps == null)
                                                                <button class="mdi mdi-calendar text-info" data-bs-toggle="modal"
                                                                    data-bs-target="#BPSModal" data-whatever="@fat"></button>
                                                                <span class="label label-warning">FALTANTE</span>
                                                            @elseif ($archivo->fecha_bps > $fechadocum)
                                                                <button class="mdi mdi-calendar text-info" data-bs-toggle="modal"
                                                                    data-bs-target="#BPSModal" data-whatever="@fat"></button>
                                                                <span class="label label-success">VIGENTE</span>
                                                                {{ \Carbon\Carbon::parse($archivo->fecha_bps)->format('d-m-Y') }}
                                                            @else
                                                                <button class="mdi mdi-calendar text-info" data-bs-toggle="modal"
                                                                    data-bs-target="#BPSModal" data-whatever="@fat"></button>
                                                                <span class="label label-danger">VENCIDO</span>
                                                                {{ \Carbon\Carbon::parse($archivo->fecha_bps)->format('d-m-Y') }}
                                                            @endif
                                                        @elseif ($archivo->id_tipo_doc == 228)
                                                            @if ($archivo->fecha_dgi == null)
                                                                <button class="mdi mdi-calendar text-info" data-bs-toggle="modal"
                                                                    data-bs-target="#DGIModal" data-whatever="@fat"></button>
                                                                <span class="label label-warning">FALTANTE</span>
                                                            @elseif ($archivo->fecha_dgi > $fechadocum)
                                                                <button class="mdi mdi-calendar text-info" data-bs-toggle="modal"
                                                                    data-bs-target="#DGIModal" data-whatever="@fat"></button>
                                                                <span class="label label-success">VIGENTE</span>
                                                                {{ \Carbon\Carbon::parse($archivo->fecha_dgi)->format('d-m-Y') }}
                                                            @else
                                                                <button class="mdi mdi-calendar text-info" data-bs-toggle="modal"
                                                                    data-bs-target="#DGIModal" data-whatever="@fat"></button>
                                                                <span class="label label-danger">VENCIDO</span>
                                                                {{ \Carbon\Carbon::parse($archivo->fecha_dgi)->format('d-m-Y') }}
                                                            @endif
                                                        @endif
                                                    </td>
                                                    <td><a href="/archivoview/{{ $archivo->id_tipo_doc }}"
                                                            target="_blank"><button class="mdi mdi-book-open-variant text-info"
                                                                data-toggle="tooltip" data-placement="top"
                                                                title="Ver Archivos"></button></a></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @endhasPermission
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endhasPermission
    <!-- modal BPS-->
    <div class="modal" id="BPSModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="exampleModalLabel1">Fecha Vencimiento BPS</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true"></span></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="/bpsvencimiento">
                        @csrf
                        <input type="hidden" id="id_cli" name="id_cli" value="{{ $id_cli }}">
                        <input type="hidden" id="id_ter" name="id_ter" value="{{ $id_ter }}">
                        <div class="mb-3">
                            <input autocomplete="off" type="date" class="form-control" name="fecha"
                                id="singledate">
                        </div>
                        <div>
                            <label for="estado">Eliminar Fecha:</label>
                            <input type="checkbox" name="estado" id="estado" />
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-dark" data-bs-dismiss="modal" aria-label="Close">
                                <i class="mdi mdi-close"></i>Cancelar</button>
                            <button type="submit" class="btn btn-success"><i class="fa fa-check"></i>Aceptar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /.modal -->
    <!-- modal DGI -->
    <div class="modal" id="DGIModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="exampleModalLabel1">Fecha Vencimiento DGI</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true"></span></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="/dgivencimiento">
                        @csrf
                        <input type="hidden" id="id_cli" name="id_cli" value="{{ $id_cli }}">
                        <input type="hidden" id="id_ter" name="id_ter" value="{{ $id_ter }}">
                        <div class="mb-3">
                            <input autocomplete="off" type="date" class="form-control" name="fecha"
                                id="singledate">
                        </div>
                        <div>
                            <label for="estado">Eliminar Fecha:</label>
                            <input type="checkbox" name="estado" id="estado" />
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-dark" data-bs-dismiss="modal" aria-label="Close">
                                <i class="mdi mdi-close"></i>Cancelar</button>
                            <button type="submit" class="btn btn-success"><i class="fa fa-check"></i>Aceptar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /.modal -->
@endsection
<script>
    function guardardoc() {

        //obtengo mi formulario por ID
        form = document.getElementById('empconting');
        form.submit();
    }
</script>
