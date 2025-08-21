@extends('theme.appdash')
    @section('titulo')
        Bandeja Secundaria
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
        @if($mostrar == 2)
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <strong>Bandeja Secundaria de Documentos.</strong>
                        </div>
                        <div class="card-body">

                            <table id="zero_config" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th class="text-uppercase">FECHA CONTROL</th>
                                        <th class="text-uppercase">FECHA CARGA </th>
                                        <th class="text-uppercase">EMPRESA </th>
                                        <th class="text-uppercase">NOMBRE </th>
                                        <th class="text-uppercase">TIPO DOCUMENTO </th>
                                        <th class="text-uppercase">ESTADO </th>
                                        <th class="text-uppercase">ACCIONES </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Bandeja Secundaria -->
                                    @if (count($documentos) > 0)
                                        @foreach($documentos as $documento)
                                            <tr>
                                                <td>{{$documento->mes}}/{{$documento->anio}}</td>
                                                <td>{{$documento->fecha}}</td>
                                                <td>{{$documento->razon_empresa}}</td>
                                                <td>{{$documento->nombre_original}}</td>
                                                <td>{{$documento->tipo_documento}}</td>
                                                <td>
                                                    @if ($documento->revisado == 1) <span class="label label-success">VERIFICADO</span>
                                                    @elseif ($documento->revisado == 2) <span class="label label-warning">NO VERIFICADO</span>
                                                    @elseif ($documento->revisado == 3) <span class="label label-danger">ELIMINADO</span>
                                                    @else <span class="label label-info">REVISAR</span>
                                                    @endif
                                                </td>
                                                <td style="white-space: nowrap; display: table-cell;">
                                                    @if ($documento->revisado == 0)
                                                        @foreach ($permisos as $permiso)
                                                            @if ($permiso->permiso == 'DOC')
                                                                <a href="/storage/{{$documento->id}}.{{$documento->extension}}" target="_blank"><button class="mdi mdi-book-open-variant text-info" data-toggle="tooltip" data-placement="top" title="Ver"></button></a>
                                                            @endif
                                                        @endforeach
                                                            <button onclick="confirmarbp({{ $empresa }} )" class="mdi mdi-bookmark-check text-success" data-toggle="tooltip" data-placement="top" title="Verificar"></button>
                                                            <button onclick="noconfirmar({{ $documento->id }})" class="mdi mdi-bookmark-remove text-warning" data-toggle="tooltip" data-placement="top" title="No Verificar"></button>
                                                        @endif
                                                    @if ($documento->revisado == 1)
                                                        @foreach ($permisos as $permiso)
                                                            @if ($permiso->permiso == 'DOC')
                                                                <a href="/storage/{{$documento->id}}.{{$documento->extension}}" target="_blank"><button class="mdi mdi-book-open-variant text-info" data-toggle="tooltip" data-placement="top" title="Ver"></button></a>
                                                            @endif
                                                        @endforeach
                                                        <button onclick="noconfirmar({{ $documento->id }})" class="mdi mdi-bookmark-remove text-warning" data-toggle="tooltip" data-placement="top" title="No Verificar"></button>
                                                    @endif
                                                    @if ($documento->revisado == 2)
                                                        @foreach ($permisos as $permiso)
                                                            @if ($permiso->permiso == 'DOC')
                                                                <a href="/storage/{{$documento->id}}.{{$documento->extension}}" target="_blank"><button class="mdi mdi-book-open-variant text-info" data-toggle="tooltip" data-placement="top" title="Ver"></button></a>
                                                            @endif
                                                        @endforeach
                                                        <button onclick="confirmarbp('{{ $empresa }}', '{{ $empresat }}', '{{ $periodo }}', '{{ $documento->id }}')" class="mdi mdi-bookmark-check text-success" data-toggle="tooltip" data-placement="top" title="Verificar"></button>
                                                        <button onclick="deleteClick({{ $documento->id }})" class="mdi mdi-delete text-danger" data-toggle="tooltip" data-placement="top" title="Eliminar"></button>
                                                        @endif
                                                    @if ($documento->revisado == 3)

                                                    @endif
                                                        <button class="mdi mdi-archive text-dark"  onclick="addClick({{ $documento->id }})"  data-toggle="tooltip" data-placement="top" title="Pasar a Bandeja Secundaria"></button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="7" style="text-align: center;"><small>No hay datos de Documentos</small></td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        @endif

    </div>
    @push('js')
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            function confirmarbp(empresa, empresat, periodo, fileId){

                Swal.fire({
                    title: "Guardar los cambios?",
                    allowOutsideClick: false,
                    confirmButtonText: "Aceptar "+empresa+" "+empresat+" "+periodo+" "+fileId,
                    icon: "info",

                    }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire("Se ha verificado el Documento!"+empresa+" "+empresat+" "+periodo+" "+fileId, "", "success");

                    }
                });
            }
            Livewire.on('noexistFile', (fileName) => {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    allowOutsideClick: false,
                    text: fileName+" no existe!",

                });
            })
        </script>
        <Script>
            $(document).ready(function() {
                $('[data-toggle="tooltip"]').tooltip();
                if (typeof window.Livewire !== 'undefined') {
                    window.Livewire.hook('message.processed', (message, component) => {
                        $('[data-toggle="tooltip"]').tooltip('dispose').tooltip();
                    });
                }

            });
        </Script>
    @endpush
@endsection
