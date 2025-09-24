@extends('theme.appdash')
@section('titulo')
    Empresas Tercerizadas - Período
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
                <h6 class="font-bold text-info">{{ $nom_ter }} - {{ $nom_cliente }} </h6>
                @if (session()->has('fecha'))
                    <h6 class="text-info"> FECHA DE TRABAJO: {{ Session::get('fecha') }}</h6>
                @else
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
    @hasPermission('controls.view')
        <div class="container mt-5">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            ESTADO Y COMENTARIOS PARA EL INFORME DEL MES CORRIENTE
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
                                    <form action="/storecomentestad" name="EstadComentForm" method="POST" class="card-body">
                                        @csrf
                                        <div class='form-group row'>
                                            <table style="text-align:center; width:100%;">
                                                <tr>
                                                    <td>Estado de la documentación:</td>
                                                    <td>
                                                        @foreach ($tercerempleados as $tercerempleado)
                                                            <input type="color" value="{{ $tercerempleado->color }}" disabled>
                                                    </td>
                                                    <td>
                                                        @hasPermission('controls.supervise')
                                                            <select name="estado" id="lbx_estado" class="form-control"
                                                                style='float:left'>
                                                                <option value= "{{ $tercerempleado->estado }}">
                                                                    {{ $tercerempleado->categ }}</option>
                                                                @foreach ($estados as $estado)
                                                                    <option value="{{ $estado->valor }}">
                                                                        <p>{{ $estado->estado }}</p>
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        @endhasPermission
                                                        @endforeach
                                                    </td>
                                                    <td>Comentarios:</td>
                                                    @hasPermission('controls.supervise')
                                                        @foreach ($tercerempleados as $tercerempleado)
                                                            <td>
                                                                <textarea class="form-control" rows="10" cols="100" name="comentarios_estado" id="editor">{{ $tercerempleado->coment_emp }}</textarea>
                                                            </td>
                                                        @endforeach
                                                    @endhasPermission
                                                </tr>
                                            </table>
                                        </div>
                                        @hasPermission('controls.supervise')
                                            <div class="mb-3">
                                                <button type="submit" class="btn btn-success">GUARDAR</button>
                                            </div>
                                        @endhasPermission
                                    </form>
                                </div>
                                <div class="panel-body">
                                    @if ($message = Session::get('success'))
                                        <div class="alert alert-success alert-block">
                                            <strong>{{ $message }}</strong>
                                        </div>
                                    @endif
                                    <div class='form-group row'>
                                        <table class="table color-table inverse-table">
                                            <thead>
                                                <tr>
                                                    <th class="text-uppercase">Alta BPS</th>
                                                    <th class="text-uppercase">Baja BPS</th>
                                                    <th class="text-uppercase">C. Salud</th>
                                                    <th class="text-uppercase">D. Identidad</th>
                                                    <th class="text-uppercase">C. Conducta</th>
                                                    <th class="text-uppercase">L. Conducir</th>
                                                    <th class="text-uppercase">D. Parentesco</th>
                                                    <th class="text-uppercase">F. Ingreso</th>
                                                    <th class="text-uppercase">C. Manipulación</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td><span class="text-success fw-bold">Vigentes:
                                                            {{ $datavigente229 }}</span></td>
                                                    <td><span class="text-success fw-bold">Vigentes:
                                                            {{ $datavigente230 }}</span></td>
                                                    <td><span class="text-success fw-bold">Vigentes:
                                                            {{ $datavigente232 }}</span></td>
                                                    <td><span class="text-success fw-bold">Vigentes:
                                                            {{ $datavigente233 }}</span></td>
                                                    <td><span class="text-success fw-bold">Vigentes:
                                                            {{ $datavigente236 }}</span></td>
                                                    <td><span class="text-success fw-bold">Vigentes:
                                                            {{ $datavigente245 }}</span></td>
                                                    <td><span class="text-success fw-bold">Vigentes:
                                                            {{ $datavigente246 }}</span></td>
                                                    <td><span class="text-success fw-bold">Vigentes:
                                                            {{ $datavigente247 }}</span></td>
                                                    <td><span class="text-success fw-bold">Vigentes:
                                                            {{ $datavigente248 }}</span></td>
                                                </tr>
                                                <tr>
                                                    <td><span class="text-danger fw-bold">Vencidos:
                                                            {{ $datavencido229 }}</span></td>
                                                    <td><span class="text-danger fw-bold">Vencidos:
                                                            {{ $datavencido230 }}</span></td>
                                                    <td><span class="text-danger fw-bold">Vencidos:
                                                            {{ $datavencido232 }}</span></td>
                                                    <td><span class="text-danger fw-bold">Vencidos:
                                                            {{ $datavencido233 }}</span></td>
                                                    <td><span class="text-danger fw-bold">Vencidos:
                                                            {{ $datavencido236 }}</span></td>
                                                    <td><span class="text-danger fw-bold">Vencidos:
                                                            {{ $datavencido245 }}</span></td>
                                                    <td><span class="text-danger fw-bold">Vencidos:
                                                            {{ $datavencido246 }}</span></td>
                                                    <td><span class="text-danger fw-bold">Vencidos:
                                                            {{ $datavencido247 }}</span></td>
                                                    <td><span class="text-danger fw-bold">Vencidos:
                                                            {{ $datavencido248 }}</span></td>
                                                </tr>
                                                <tr>
                                                    <td><span class="fw-bold">Faltan: {{ $datafalta229 }}</span></td>
                                                    <td><span class="fw-bold">Faltan: {{ $datafalta230 }}</span></td>
                                                    <td><span class="fw-bold">Faltan: {{ $datafalta232 }}</span></td>
                                                    <td><span class="fw-bold">Faltan: {{ $datafalta233 }}</span></td>
                                                    <td><span class="fw-bold">Faltan: {{ $datafalta236 }}</span></td>
                                                    <td><span class="fw-bold">Faltan: {{ $datafalta245 }}</span></td>
                                                    <td><span class="fw-bold">Faltan: {{ $datafalta246 }}</span></td>
                                                    <td><span class="fw-bold">Faltan: {{ $datafalta247 }}</span></td>
                                                    <td><span class="fw-bold">Faltan: {{ $datafalta248 }}</span></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        CONTROL DE DOCUMENTOS
                        <a href='/tercdoc/{{ $id_ter }}' target="_blank"><button class="mdi mdi-animation mdi-18px"
                                style="float: right;" aria-hidden="true" data-toggle="tooltip" data-placement="top"
                                title="Control de Documentos"></button></a>
                    </div>
                    <div class="card-body">
                        <table id="zero_configterempl" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="ocultar-prioridad">Prioridad </th>
                                    <th class="text-uppercase">Tipo de documentos </th>
                                    <th class="text-uppercase">Estado </th>
                                    <th class="text-uppercase">Observaciones </th>
                                    <th class="text-uppercase">Acciones </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($documentosmes as $documentomes)
                                    @foreach ($documentosper as $documentoper)
                                        @if ($documentoper->id_tipo_doc === $documentomes->id)
                                            <tr>
                                                <td class="ocultar-prioridad">{{ $documentomes->prioridad }}</td>
                                                <td>{{ $documentomes->tipo_documento }}</td>
                                                <td align="center">
                                                    @if ($documentomes->estado == 'OK')
                                                        <i class="fas fa-check-circle text-success"></i>
                                                    @elseif($documentomes->estado == 'FALTANTE')
                                                        <i class="far fa-times-circle text-danger"></i>
                                                    @else
                                                        {{ $documentomes->estado }}
                                                    @endif
                                                </td>
                                                <td align="center">
                                                    {{ $documentomes->valor }}
                                                </td>
                                                <td align="center">
                                                    @hasPermission('controls.supervise')
                                                        @if ($documentomes->estado != 'OK' or $documentomes->estado == '-')
                                                            @if ($documentomes->ARCHIVO == '')
                                                            @else
                                                                <a href="/infodocumento/{{ $documentomes->id_ter }}/{{ $documentomes->id }}"
                                                                    target="_blanck"><button
                                                                        class="mdi mdi-book-open-variant text-info"
                                                                        data-toggle="tooltip" data-placement="top"
                                                                        title="Ver"></button></a>
                                                            @endif
                                                        @else
                                                            <a href="/infodocumento/{{ $documentomes->id_ter }}/{{ $documentomes->id }}"
                                                                target="_blanck"><button
                                                                    class="mdi mdi-book-open-variant text-info"
                                                                    data-toggle="tooltip" data-placement="top"
                                                                    title="Ver"></button></a>
                                                        @endif
                                                    @endhasPermission
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        Listado de Empleados que trabajan en la Empresa. Debe seleccionar un Empleado para aplicar Controles
                    </div>
                    <div class="card-body">
                        <table id="zero_configsp" class="table table-striped table-bordered">
                            <thead>
                                <tr>

                                    <th class="text-uppercase">CI </th>
                                    <th class="text-uppercase">Nombre </th>
                                    <th class="text-uppercase">Ingreso </th>
                                    <th class="text-uppercase">Identidad </th>
                                    <th class="text-uppercase">Salud </th>
                                    <th class="text-uppercase">HAB </th>
                                    <th class="text-uppercase">Acciones </th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($empleados as $empleado)
                                    <tr>
                                        <td>{{ $empleado->ci }}</td>
                                        <td>{{ $empleado->nombre }}</td>
                                        <td>{{ $empleado->ingreso }}</td>
                                        <td>{{ $empleado->fecha_didentidad }}</td>
                                        <td>{{ $empleado->fecha_csalud }}</td>
                                        <td>
                                            <form class="form-horizontal" name="hab" id="hab" method="POST"
                                                action="/storeformhab">
                                                {!! csrf_field() !!}
                                                <input type="hidden" id="id" name="id"
                                                    value="{{ $empleado->id }}">
                                                <input type="hidden" id="ci" name="ci"
                                                    value="{{ $empleado->ci }}">
                                                <input type="hidden" id="fecha" name="fecha"
                                                    value="{{ $empleado->fecha }}">
                                                <input type="hidden" id="ingreso" name="ingreso"
                                                    value="{{ $empleado->ingreso }}">
                                                @hasPermission('controls.supervise')
                                                    @if ($empleado->accion == 1)
                                                        <input type="checkbox" value="0"
                                                            onChange="javascript:this.form.submit()" name="accion"
                                                            id="accion" checked />
                                                    @else
                                                        <input type="checkbox" value="1"
                                                            onChange="javascript:this.form.submit()" name="accion"
                                                            id="accion" />
                                                    @endif
                                                @endhasPermission
                                            </form>
                                        </td>
                                        <td>
                                            @hasPermission('controls.supervise')
                                                <a href="/empleadocont/{{ $empleado->id }}"><button
                                                        class="mdi mdi-account-card-details text-success" data-toggle="tooltip"
                                                        data-placement="top" title="Establecer Controles"></button></a>
                                            @endhasPermission
                                        </td>
                                    </tr>
                                @endforeach
                                <div class="mb-3">
                                    @hasPermission('controls.supervise')
                                        <a href="/storeformhaball"><button type="button" class="btn btn-success"
                                                data-toggle="tooltip" data-placement="top"
                                                title="Habilitar todos los empleados">ACTIVAR</button></a>
                                    @endhasPermission
                                </div>
                                <div class="mb-3">
                                    @hasPermission('controls.supervise')
                                        <a href="/storeformhabnot"><button type="button" class="btn btn-danger"
                                                data-toggle="tooltip" data-placement="top"
                                                title="Deshabilitar todos los empleados">DESACTIVAR</button></a>
                                    @endhasPermission
                                </div>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        Listado de Empleados que trabajaron en la Empresa.
                    </div>
                    <div class="card-body">
                        <table id="zero_configspc" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-uppercase">CI </th>
                                    <th class="text-uppercase">Nombre </th>
                                    <th class="text-uppercase">Ingreso </th>
                                    <th class="text-uppercase">Egreso </th>
                                    <th class="text-uppercase">Fecha </th>
                                    <th class="text-uppercase">HAB </th>
                                    <th class="text-uppercase">Acciones </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($empleadosegre as $empleadoe)
                                    <tr>
                                        <td>{{ $empleadoe->ci }}</td>
                                        <td>{{ $empleadoe->nombre }}</td>
                                        <td>{{ $empleadoe->ingreso }}</td>
                                        <td>{{ $empleadoe->egreso }}</td>
                                        <td>{{ $empleadoe->fecha }}</td>
                                        <td>
                                            <form class="form-horizontal" name="habe" id="habe" method="POST"
                                                action="/storeformhabe">
                                                {!! csrf_field() !!}
                                                <input type="hidden" id="id" name="id"
                                                    value="{{ $empleadoe->id }}">
                                                <input type="hidden" id="fecha" name="fecha"
                                                    value="{{ $empleadoe->fecha }}">
                                                <input type="hidden" id="ci" name="ci"
                                                    value="{{ $empleadoe->ci }}">
                                                <input type="hidden" id="ingreso" name="ingreso"
                                                    value="{{ $empleadoe->ingreso }}">
                                                <input type="hidden" id="egreso" name="egreso"
                                                    value="{{ $empleadoe->egreso }}">
                                                @hasPermission('controls.supervise')
                                                    @if ($empleadoe->accion == 1)
                                                        <input type="checkbox" value="0"
                                                            onChange="javascript:this.form.submit()" name="accion"
                                                            id="accion" checked />
                                                    @else
                                                        <input type="checkbox" value="1"
                                                            onChange="javascript:this.form.submit()" name="accion"
                                                            id="accion" />
                                                    @endif
                                                @endhasPermission
                                            </form>
                                        </td>
                                        <td>
                                            @hasPermission('controls.supervise')
                                                <a href="/empleadocont/{{ $empleadoe->id }}"><button
                                                        class="mdi mdi-account-card-details text-success" data-toggle="tooltip"
                                                        data-placement="top" title="Establecer Controles"></button></a>
                                            @endhasPermission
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
    @endhasPermission
@endsection
@section('scripts')
    <script>
        function checkhab() {
            //obtengo mi formulario por ID
            form = document.getElementById('hab');
            //MUESTRO CONFIRMACION PARA HACER EL SUBMIT
            confirm = confirm('Desea cambiar habilitación?');
            if (confirm == true) {
                //hago el submit
                form.submit();
            } else {
                //no se realiza el submit
                alert('Los datos no han sido actualizados');
                return false;
            }

        }
    </script>
    <script>
        function checkhabe() {
            //obtengo mi formulario por ID
            form = document.getElementById('habe');
            //MUESTRO CONFIRMACION PARA HACER EL SUBMIT
            confirm = confirm('Desea cambiar habilitación?');
            if (confirm == true) {
                //hago el submit
                form.submit();
            } else {
                //no se realiza el submit
                alert('Los datos no han sido actualizados');
                return false;
            }
        }
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            tinymce.init({
                selector: '#editor',
                menubar: false,
                plugins: 'lists advlist align',
                toolbar: 'fontfamily fontsize | bold italic underline | forecolor backcolor | bullist numlist styles | alignleft aligncenter alignright alignjustify',

                // Fuentes y tamaños
                font_size_formats: '8pt 10pt 12pt 14pt 18pt 24pt 36pt',
                font_family_formats: 'Arial=arial,helvetica,sans-serif; Courier New=courier new,courier,monospace; Georgia=georgia,palatino,serif; Times New Roman=times new roman,times,serif; Tahoma=tahoma,arial,helvetica,sans-serif; Verdana=verdana,geneva,sans-serif',

                statusbar: false,
                forced_root_block: 'p',

                // Evita que TinyMCE meta spans extra con fuentes diferentes
                formats: {
                    fontfamily: {
                        inline: 'span',
                        styles: {
                            'font-family': '%value'
                        },
                        remove: 'all'
                    },
                    fontsize: {
                        inline: 'span',
                        styles: {
                            'font-size': '%value'
                        },
                        remove: 'all'
                    }
                },

                valid_styles: {
                    '*': 'font-family,font-size,color,background-color,text-decoration,text-align'
                },

                // Estilos de listas personalizadas
                style_formats: [{
                        title: 'Viñetas: Disco ●',
                        selector: 'ul',
                        classes: 'list-disc'
                    },
                    {
                        title: 'Viñetas: Círculo ○',
                        selector: 'ul',
                        classes: 'list-circle'
                    },
                    {
                        title: 'Viñetas: Cuadrado ■',
                        selector: 'ul',
                        classes: 'list-square'
                    },
                    {
                        title: 'Números romanos',
                        selector: 'ol',
                        classes: 'list-roman'
                    },
                    {
                        title: 'Letras mayúsculas',
                        selector: 'ol',
                        classes: 'list-upper-alpha'
                    }
                ],

                content_style: `
                    body { font-family: Arial, sans-serif; font-size: 14px; }
                    p { margin-top: 0; margin-bottom: 12px; line-height: 1.6; }
                    ul, ol, li { font-family: inherit !important; font-size: inherit !important; }

                    /* Estilos de listas personalizadas */
                    ul.list-disc { list-style-type: disc; }
                    ul.list-circle { list-style-type: circle; }
                    ul.list-square { list-style-type: square; }
                    ol.list-roman { list-style-type: upper-roman; }
                    ol.list-upper-alpha { list-style-type: upper-alpha; }
                `
            });
        });
    </script>
@endsection
