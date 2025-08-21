<div>
    {{-- If your happiness depends on money, you will never be happy with yourself. --}}
    @section('titulo')
            Administrar Tipos de Documentos
    @endsection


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
        @hasPermission('type_documents.view')
            <div class="container mt-5">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <strong>Registrar, editar y eliminar Tipos de Documentos del Sistema.</strong>
                                @hasPermission('type_documents.create')
                                    <button class="mdi mdi-file-multiple mdi-18px btn-success" style="float: right;" wire:click="creartipo_documento()" data-toggle="tooltip" data-placement="top" title="Registrar Tipo de Documento" > </button></br>
                                @endhasPermission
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
                                            <th class="text-uppercase">Prioridad </th>
                                            <th class="text-uppercase">ID </th>
                                            <th class="text-uppercase">Tipo Documento </th>
                                            <th class="text-uppercase">Acciones </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($tdocumentos->count() > 0)
                                            @foreach($tdocumentos as $tdocumento)
                                                <tr>
                                                    <td width="5%" >{{$tdocumento->prioridad}}</td>
                                                    <td width="5%">{{$tdocumento->id}}</td>
                                                    <td>{{$tdocumento->tipo_documento}}</td>
                                                    <td>
                                                        @hasPermission('type_documents.edit')
                                                            <button class="mdi mdi-table-edit text-info" wire:click="editTipo_Documento({{ $tdocumento->id }})" data-toggle="tooltip" data-placement="top" title="Editar Tipo Documento"></button>
                                                        @endhasPermission
                                                        @hasPermission('type_documents.delete')
                                                            <button class="mdi mdi-delete text-danger" wire:click="deleteConfirmation({{ $tdocumento->id }})" data-toggle="tooltip" data-placement="top" title="Eliminar Tipo Documento"></button>
                                                        @endhasPermission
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
            </div>
        @endhasPermission
<!-- Modal Registrar -->
<div wire:ignore.self class="modal fade" id="addTipo_DocumentoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar Tipo Documento</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancelcrear()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form wire:submit.prevent="storeTipo_DocumentoData">
                    @csrf
                    <div class="form-group row">
                        <label for="tipo_documento" class="col-3">Tipo de Documento:</label>
                        <div class="col-9">
                            <input type="text" id="tipo_documento" autocomplete="off" class="form-control" wire:model.lazy="tipo_documento">
                            @error('tipo_documento')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="prioridad" class="col-3">Prioridad:</label>
                        <div class="col-9">
                            <input type="text" id="prioridad" autocomplete="off" class="form-control" wire:model.lazy="prioridad">
                            @error('prioridad')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="" class="col-3"></label>
                        <div class="col-9">
                            <button class="btn btn-dark" wire:click="cancel()" data-dismiss="modal" aria-label="Close"><i class="mdi mdi-close"></i>Cancelar</button>
                            <button type="submit" class="btn btn-success"><i class="fa fa-check"></i>Aceptar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Modal Editar -->
<div wire:ignore.self class="modal fade" id="editTipo_DocumentoModal" tabindex="-1" data-backdrop="static" data-keyboard="false" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Tipo de Documento</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="close_edit_tipo_documento">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form wire:submit.prevent="editTipo_DocumentoData">
                    @csrf
                    <div class="form-group row">
                        <label for="tipo_documento" class="col-3">Tipo de Documento:</label>
                        <div class="col-9">
                            <input type="text" autocomplete="off" id="tipo_documento" class="form-control" wire:model.lazy="tipo_documento">

                            @error('tipo_documento')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="prioridad" class="col-3">Prioridad:</label>
                        <div class="col-9">
                            <input type="text" autocomplete="off" id="prioridad" class="form-control" wire:model.lazy="prioridad">

                            @error('prioridad')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="" class="col-3"></label>
                        <div class="col-9">
                            <button class="btn btn-dark" wire:click="cancel()" data-dismiss="modal" aria-label="Close"><i class="mdi mdi-close"></i>Cancelar</button>
                            <button type="submit" class="btn btn-success"><i class="fa fa-check"></i>Aceptar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Modal Borrar -->
<div wire:ignore.self class="modal fade" id="deleteTipo_DocumentoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmación de borrar datos</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancel()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="pt-4 pb-4 modal-body">
                <h6>Está seguro? Usted borrará los datos de Tipo de Documento</h6>
            </div>
            <div class="modal-footer">
                <button class="btn btn-dark" wire:click="cancel()" data-dismiss="modal" aria-label="Close"><i class="mdi mdi-close"></i>Cancelar</button>
                <button class="btn btn-success" wire:click="delete()"><i class="fa fa-check"></i>Aceptar</button>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->
<script>
    $(document).ready(function(){
        $('[data-toggle="tooltip"]').tooltip();
    });
    </script>
</div>

