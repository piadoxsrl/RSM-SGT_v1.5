<div>
    @section('titulo')
            Administrar Grupos - Convenios
    @endsection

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
                        <div class="card-header">
                            <strong>Registrar, editar y eliminar Grupos de Convenios del Sistema.</strong>
                                @hasPermission('groups.create')
                                    <button class="mdi mdi-file-multiple mdi-18px btn-success" style="float: right;" wire:click="creargrupo_convenio()" data-toggle="tooltip" data-placement="top" title="Registrar Grupo_Convenio" > </button></br>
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
                                        <th class="text-uppercase">ID </th>
                                        <th class="text-uppercase">Nombre </th>
                                        <th class="text-uppercase">Descripción </th>
                                        <th class="text-uppercase">Facha Actualización </th>
                                        <th class="text-uppercase">% Aumento </th>
                                        <th class="text-uppercase">Acciones </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($grupos->count() > 0)
                                        @foreach($grupos as $grupo)
                                            <tr>
                                                <td>{{$grupo->id}}</td>
                                                <td>{{$grupo->nombre}}</td>
                                                <td>{{$grupo->descrip}}</td>
                                                <td>{{$grupo->fecha_act}}</td>
                                                <td>{{$grupo->por_aumento}}</td>
                                                <td>
                                                    @hasPermission('groups.edit')
                                                        <button class="mdi mdi-table-edit text-info" wire:click="editGrupo_Convenio({{ $grupo->id }})" data-toggle="tooltip" data-placement="top" title="Editar Grupo - Convenio"></button>
                                                    @endhasPermission
                                                    @hasPermission('groups.delete')
                                                        <button class="mdi mdi-delete text-danger" wire:click="deleteConfirmation({{ $grupo->id }})" data-toggle="tooltip" data-placement="top" title="Eliminar Grupo - Convenio"></button>
                                                    @endhasPermission
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="7" style="text-align: center;"><small>No hay datos de Grupos - Convenios</small></td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<!-- Modal Registrar -->
<div wire:ignore.self class="modal fade" id="addGrupo_ConvenioModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar Grupo - Convenio</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancelcrear()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form wire:submit.prevent="storeGrupo_ConvenioData">
                    @csrf
                    <div class="form-group row">
                        <label for="nombre_grupo" class="col-3">Nombre:</label>
                        <div class="col-9">
                            <input type="text" id="nombre_grupo" autocomplete="off" class="form-control" wire:model.lazy="nombre_grupo">
                           @error('nombre_grupo')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="descrip_grupo" id="descrip_grupo" class="col-3">Descripción:</label>
                        <div class="col-9">
                            <input type="text" id="descrip_grupo" autocomplete="off" class="form-control" wire:model.lazy="descrip_grupo">
                            @error('descrip_grupo')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="" class="col-3"></label>
                        <div class="col-9">
                            <button class="btn btn-dark" wire:click="cancelcrear()" data-dismiss="modal" aria-label="Close"><i class="mdi mdi-close"></i>Cancelar</button>
                            <button type="submit" class="btn btn-success"><i class="fa fa-check"></i>Aceptar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Modal Editar -->
<div wire:ignore.self class="modal fade" id="editGrupo_ConvenioModal" tabindex="-1" data-backdrop="static" data-keyboard="false" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Grupo - Convenio</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="close_edit_grupo_convenios">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form wire:submit.prevent="editGrupo_ConvenioData">
                    @csrf

                    <div class="form-group row">
                        <label for="nombre_grupo" class="col-3">Nombre:</label>
                        <div class="col-9">
                            <input type="text" autocomplete="off" id="nombre_grupo" class="form-control" wire:model.lazy="nombre_grupo">
                            @error('nombre_grupo')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="descrip_grupo" class="col-3">Descripción:</label>
                        <div class="col-9">
                            <input type="text" autocomplete="off" id="descrip_grupo" class="form-control" wire:model.lazy="descrip_grupo">
                            @error('descrip_grupo')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="descrip_grupo" class="col-3">Período:</label>
                        <div class="col-9">
                            <input type="text" autocomplete="off" id="periodo_grupo" class="form-control" wire:model.lazy="periodo_grupo">
                            @error('periodo_grupo')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="fecha_grupo" id="fecha_grupo" class="col-3">Fecha Actualización:</label>
                        <div class="col-9">
                            <input type="date" class="form-control" wire:model.lazy="fecha_grupo" name="fecha_grupo" id="singledate"/>
                            @error('fecha_grupo')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="aumento_grupo" id="aumento_grupo" class="col-3">Aumento:</label>
                        <div class="col-9">
                            <input type="text" id="aumento_grupo" autocomplete="off" class="form-control" wire:model.lazy="aumento_grupo">
                            @error('aumento_grupo')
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
<div wire:ignore.self class="modal fade" id="deleteGrupo_ConvenioModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmación de borrar datos</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancel()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="pt-4 pb-4 modal-body">
                <h6>Está seguro? Usted borrará los datos de Grupo - Convenio</h6>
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

</div>
