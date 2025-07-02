<div>
    {{-- Stop trying to control. --}}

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
                            <strong>Registrar, editar, eliminar Subcontroles.</strong>
                            @hasPermission('type_subcontrols.create')
                                <button class="mdi mdi-cloud-check mdi-18px btn-success" style="float: right;" wire:click="creartipo_subcontrol()" data-toggle="tooltip" data-placement="top" title="Registrar Subcontrol" > </button></br>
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
                                        <th class="text-uppercase">Tipo Subcontrol </th>
                                        <th class="text-uppercase">Acciones </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($subcontroles->count() > 0)
                                        @foreach($subcontroles as $subcontrol)
                                            <tr>

                                                <td>{{$subcontrol->id}}</td>
                                                <td>{{$subcontrol->tipo_subcontrol}}</td>
                                                <td>
                                                    @hasPermission('type_subcontrols.edit')
                                                        <button class="mdi mdi-table-edit text-info" wire:click="editTipo_SubControl({{ $subcontrol->id }})" data-toggle="tooltip" data-placement="top" title="Editar Tipo Subcontrol"></button>
                                                    @endhasPermission
                                                    @hasPermission('type_subcontrols.delete')
                                                        <button class="mdi mdi-delete text-danger" wire:click="deleteConfirmation({{ $subcontrol->id }})" data-toggle="tooltip" data-placement="top" title="Eliminar Tipo Subcontrol"></button>
                                                    @endhasPermission
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="7" style="text-align: center;"><small>No hay datos de Tipo Subcontrol</small></td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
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
                            <strong>Restaurar Subcontroles.</strong>
                        </div>
                        <div class="card-body">

                            <table id="zero_confige" class="table table-striped table-bordered">
                                <thead>
                                    <tr>

                                        <th class="text-uppercase">ID </th>
                                        <th class="text-uppercase">Tipo Subcontrol </th>
                                        <th class="text-uppercase">Acciones </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($esubcontroles->count() > 0)
                                        @foreach($esubcontroles as $esubcontrole)
                                            <tr>
                                                <td>
                                                    {{$esubcontrole->id}}
                                                </td>
                                                <td>
                                                    {{$esubcontrole->tipo_subcontrol}}
                                                </td>
                                                <td>
                                                    @hasPermission('type_subcontrols.restore')
                                                        <button class="mdi mdi-restore text-success" wire:click="restaurarConfirmation({{ $esubcontrole->id }})" data-toggle="tooltip" data-placement="top" title="Restaurar Tipo Subcontrol"></button>
                                                    @endhasPermission
                                                </td>

                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="7" style="text-align: center;"><small>No hay datos de Tipo Subcontrol</small></td>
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
    <div wire:ignore.self class="modal fade" id="addTipo_SubControlModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Registrar Tipo Subcontrol</h5>
                    <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancelcrear()">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="storeTipo_SubControlData">
                        @csrf
                        <div class="form-group row">
                            <label for="nombre" class="col-3">Nombre:</label>
                            <div class="col-9">
                                <input type="text" id="nombre" autocomplete="off" class="form-control" wire:model.lazy="nombre">
                                @error('nombre')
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
    <div wire:ignore.self class="modal fade" id="editTipo_SubControlModal" tabindex="-1" data-backdrop="static" data-keyboard="false" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Tipo de Subcontrol</h5>
                    <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="close_edit_tipo_subcontrol">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">

                    <form wire:submit.prevent="editTipo_SubControlData">
                        @csrf

                        <div class="form-group row">
                            <label for="nombre" class="col-3">Nombre:</label>
                            <div class="col-9">
                                <input type="text" autocomplete="off" id="nombre" class="form-control" wire:model.lazy="nombre">

                                @error('nombre')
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
    <!-- FIN Modal Editar -->
    <!-- Modal Borrar -->
    <div wire:ignore.self class="modal fade" id="deleteTipo_SubControlModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmación de borrar datos</h5>
                    <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancel()">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="pt-4 pb-4 modal-body">
                    <h6>Está seguro? Usted borrará los datos de Tipo Subcontrol</h6>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-dark" wire:click="cancel()" data-dismiss="modal" aria-label="Close"><i class="mdi mdi-close"></i>Cancelar</button>
                    <button class="btn btn-success" wire:click="delete()"><i class="fa fa-check"></i>Aceptar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Restaurar -->
    <div wire:ignore.self class="modal fade" id="restaurarTipo_SubControlModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmación de restaurar datos</h5>
                    <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancel()">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="pt-4 pb-4 modal-body">
                    <h6>Está seguro? Usted restaurará los datos de Tipo Subcontrol</h6>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-dark" wire:click="cancel()" data-dismiss="modal" aria-label="Close"><i class="mdi mdi-close"></i>Cancelar</button>
                    <button class="btn btn-success" wire:click="restaurar()"><i class="fa fa-check"></i>Aceptar</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function(){
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
</div>
