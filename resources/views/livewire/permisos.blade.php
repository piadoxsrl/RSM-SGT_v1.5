<div>
    {{-- If your happiness depends on money, you will never be happy with yourself. --}}
    @section('titulo')
            Administrar Permisos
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
        <div class="container mt-5">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <strong>Registrar, editar y eliminar Permisos del Sistema.</strong>
                            @hasPermission('permissions.create')
                                <button class="mdi mdi-account-settings mdi-18px btn-success" style="float: right;" wire:click="crearpermiso()" data-toggle="tooltip" data-placement="top" title="Registrar Permiso" > </button></br>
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
                                        <th class="text-uppercase">Permiso </th>
                                        <th class="text-uppercase">Descripción </th>
                                        <th class="text-uppercase">Acciones </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($permisos->count() > 0)
                                        @foreach($permisos as $permiso)
                                            <tr>
                                                <td>{{$permiso->id}}</td>
                                                <td>{{$permiso->name}}</td>
                                                <td>{{$permiso->label}}</td>
                                                <td>
                                                    <button class="mdi mdi-table-edit text-info" wire:click="editPermiso({{ $permiso->id }})" data-toggle="tooltip" data-placement="top" title="Editar Permiso"></button>
                                                    <button class="mdi mdi-delete text-danger" wire:click="deleteConfirmation({{ $permiso->id }})" data-toggle="tooltip" data-placement="top" title="Eliminar Permiso"></button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="7" style="text-align: center;"><small>No hay datos de Permisos</small></td>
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
<div wire:ignore.self class="modal fade" id="addPermisoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar Permiso</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancelcrear()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form wire:submit.prevent="storePermisoData">
                    @csrf
                    <div class="form-group row">
                        <label for="permiso" class="col-3">Permiso:</label>
                        <div class="col-9">
                            <input type="text" id="permiso" autocomplete="off" class="form-control" wire:model.lazy="permiso">

                           @error('permiso')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="descrip" class="col-3">Descripción:</label>
                        <div class="col-9">
                            <input type="text" id="descrip" autocomplete="off" class="form-control" wire:model.lazy="descrip">
                            @error('descrip')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="" class="col-3"></label>
                        <div class="col-9">
                            <button class="btn btn-dark"  wire:click="cancel()" data-dismiss="modal" aria-label="Close"><i class="mdi mdi-close"></i>Cancelar</button>
                            <button type="submit" class="btn btn-success"><i class="fa fa-check"></i>Aceptar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Modal Editar -->
<div wire:ignore.self class="modal fade" id="editPermisoModal" tabindex="-1" data-backdrop="static" data-keyboard="false" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Permiso</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="close_edit_permiso">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form wire:submit.prevent="editPermisoData">
                    @csrf

                    <div class="form-group row">
                        <label for="permiso" class="col-3">Permiso:</label>
                        <div class="col-9">
                            @if (Auth::user()->id == 476 )
                                <input type="text" autocomplete="off" id="permiso" class="form-control" wire:model.lazy="permiso">
                            @else
                                <input type="text" autocomplete="off" id="permiso" readonly class="form-control" wire:model.lazy="permiso">
                            @endif


                            @error('permiso')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="descrip" class="col-3">Descripción:</label>
                        <div class="col-9">
                            <input type="text" autocomplete="off" id="descrip" class="form-control" wire:model.lazy="descrip">
                            @error('descrip')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="" class="col-3"></label>
                        <div class="col-9">
                            <button class="btn btn-dark"  wire:click="cancel()" data-dismiss="modal" aria-label="Close"><i class="mdi mdi-close"></i>Cancelar</button>
                            <button type="submit" class="btn btn-success"><i class="fa fa-check"></i>Aceptar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Modal Borrar -->
<div wire:ignore.self class="modal fade" id="deletePermisoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmación de borrar datos</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancel()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="pt-4 pb-4 modal-body">
                <h6>Está seguro? Usted borrará los datos del Permiso</h6>
            </div>
            <div class="modal-footer">
                <button class="btn btn-dark" wire:click="cancel()" data-dismiss="modal" aria-label="Close"><i class="mdi mdi-close"></i>Cancelar</button>
                <button class="btn btn-success" wire:click="delete()"><i class="fa fa-check"></i>Aceptar</button>
            </div>
        </div>
    </div>
</div>
<!-- Modal Restaurar -->
<div wire:ignore.self class="modal fade" id="restaurarRolModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmación de restuarar datos</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancel()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="pt-4 pb-4 modal-body">
                <h6>Está seguro? Usted restaurará los datos del Permiso</h6>
            </div>
            <div class="modal-footer">
                <button class="btn btn-dark" wire:click="canceli()" data-dismiss="modal" aria-label="Close"><i class="mdi mdi-close"></i>Cancelar</button>
                <button class="btn btn-success" wire:click="restaurar()"><i class="fa fa-check"></i>Aceptar</button>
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
