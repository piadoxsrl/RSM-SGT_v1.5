<div>
    {{-- If your happiness depends on money, you will never be happy with yourself. --}}
    @section('titulo')
            Administrar Roles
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
                            <strong>Registrar, editar, eliminar y restaurar Roles del Sistema.</strong>
                            @if (Auth::user()->id == 476 )
                                <button class="mdi mdi-account-multiple-plus mdi-18px btn-success" style="float: right;" wire:click="crearrol()" data-toggle="tooltip" data-placement="top" title="Registrar Rol" > </button></br>
                            @endif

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

                                        <th class="text-uppercase">Nombre </th>
                                        <th class="text-uppercase">Slug </th>
                                        <th class="text-uppercase">Acciones </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($roles->count() > 0)
                                        @foreach($roles as $rol)
                                            <tr>

                                                <td>{{$rol->nombre}}</td>
                                                <td>{{$rol->slug}}</td>

                                                <td>
                                                    @if (Auth::user()->id == 476 )
                                                        @if ($rol->deleted_at != null)
                                                            <button class="mdi mdi-restore text-success" wire:click="restaurarConfirmation({{ $rol->id }})" data-toggle="tooltip" data-placement="top" title="Restaurar Rol"></button>
                                                        @else

                                                                <button class="mdi mdi-table-edit text-info" wire:click="editRol({{ $rol->id }})" data-toggle="tooltip" data-placement="top" title="Editar Rol"></button>
                                                                <button class="mdi mdi-delete text-danger" wire:click="deleteConfirmation({{ $rol->id }})" data-toggle="tooltip" data-placement="top" title="Eliminar Rol"></button>

                                                        @endif
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="7" style="text-align: center;"><small>No hay datos de Roles</small></td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<!-- Modal Adicionar -->
<div wire:ignore.self class="modal fade" id="addRolModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar Rol</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancelcrear()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form wire:submit.prevent="storeRolData">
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
                        <label for="slug" class="col-3">Slug:</label>
                        <div class="col-9">
                            <input type="text" id="slug" autocomplete="off" class="form-control" wire:model.lazy="slug">
                            @error('slug')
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
<div wire:ignore.self class="modal fade" id="editRolModal" tabindex="-1" data-backdrop="static" data-keyboard="false" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Rol</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="close_edit_rol">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form wire:submit.prevent="editRolData">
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
                        <label for="slug" class="col-3">Slug:</label>
                        <div class="col-9">
                            <input type="slug" autocomplete="off" id="slug" class="form-control" wire:model.lazy="slug">
                            @error('slug')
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
<div wire:ignore.self class="modal fade" id="deleteRolModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmación de borrar datos</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancel()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="pt-4 pb-4 modal-body">
                <h6>Está seguro? Usted borrará los datos del Rol</h6>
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
                <h6>Está seguro? Usted restaurará los datos del Rol</h6>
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
