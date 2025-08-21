<div>
    {{-- If your happiness depends on money, you will never be happy with yourself. --}}
    @section('titulo')
            Administrar Tipos de Controles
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
        @hasPermission('type_controls.view')
            <div class="container mt-5">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <strong>Registrar, editar y eliminar Tipos de Control del Sistema.</strong>
                                @hasPermission('type_documents.create')
                                    <button class="mdi mdi-file-multiple mdi-18px btn-success" style="float: right;" wire:click="creartipo_control()" data-toggle="tooltip" data-placement="top" title="Registrar Tipo de Control" > </button></br>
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
                                            <th class="text-uppercase">PRIORIDAD </th>
                                            <th class="text-uppercase">ID </th>
                                            <th class="text-uppercase">Tipo Control </th>
                                            <th class="text-uppercase">Acciones </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($tcontroles->count() > 0)
                                            @foreach($tcontroles as $tcontrol)
                                                <tr>
                                                    <td width="5%" >{{$tcontrol->orden}}</td>
                                                    <td>{{$tcontrol->id}}</td>
                                                    <td>{{$tcontrol->tipo_control}}</td>
                                                    <td>
                                                        @hasPermission('type_controls.edit')
                                                            <button class="mdi mdi-table-edit text-info" wire:click="editTipo_Control({{ $tcontrol->id }})" data-toggle="tooltip" data-placement="top" title="Editar Tipo Control"></button>
                                                        @endhasPermission
                                                        @hasPermission('type_controls.delete')
                                                            <button class="mdi mdi-delete text-danger" wire:click="deleteConfirmation({{ $tcontrol->id }})" data-toggle="tooltip" data-placement="top" title="Eliminar Tipo Control"></button>
                                                        @endhasPermission
                                                        @hasPermission('type_controls.config')
                                                            <a href="/configcontrol/{{ $tcontrol->id}}" style='color: black'><button class="mdi mdi-cloud-upload text-dark" data-toggle="tooltip" data-placement="top" title="Configurar Tipo de Subcontroles"></button></a>
                                                        @endhasPermission
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="7" style="text-align: center;"><small>No hay datos de Tipo Control</small></td>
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
<div wire:ignore.self class="modal fade" id="addTipo_ControlModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar Tipo Control</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancelcrear()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form wire:submit.prevent="storeTipo_ControlData">
                    @csrf
                    <div class="form-group row">
                        <label for="tipo_control" class="col-3">Tipo de Control:</label>
                        <div class="col-9">
                            <input type="text" id="tipo_control" autocomplete="off" class="form-control" wire:model.lazy="tipo_control">
                            @error('tipo_control')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="orden" class="col-3">Prioridad:</label>
                        <div class="col-9">
                            <input type="text" id="orden" autocomplete="off" class="form-control" wire:model.lazy="orden">
                            @error('orden')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="visual" id="visual" class="col-3">Visual:</label>
                        <div class="col-9">
                            <select name="visual" id="visual" class="form-select" wire:model.lazy="visual" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm col-9 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                <option value="">Seleccionar Visual</option>
                                <option value='empleados'>Empleados trabajando</option>
                                <option value='egresados'>Empleados egresados</option>
                            </select>
                            @error('visual')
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
<div wire:ignore.self class="modal fade" id="editTipo_ControlModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Tipo de Control</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="close_edit_tipo_control">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form wire:submit.prevent="editTipo_ControlData">
                    @csrf
                    <div class="form-group row">
                        <label for="tipo_control" class="col-3">Tipo de Control:</label>
                        <div class="col-9">
                            <input type="text" autocomplete="off" id="tipo_control" class="form-control" wire:model.lazy="tipo_control">

                            @error('tipo_control')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="orden" class="col-3">Prioridad:</label>
                        <div class="col-9">
                            <input type="text" autocomplete="off" id="orden" class="form-control" wire:model.lazy="orden">
                            @error('orden')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="visual" id="visual" class="col-3">Visual:</label>
                        <div class="col-9">
                            <select name="visual" id="visual" class="form-select"wire:model.lazy="visual" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm col-9 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                <option value="">Seleccionar Visual</option>
                                <option value='empleados'>Empleados trabajando</option>
                                <option value='egresados'>Empleados egresados</option>
                            </select>
                            @error('visual')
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
<div wire:ignore.self class="modal fade" id="deleteTipo_ControlModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmación de borrar datos</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancel()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="pt-4 pb-4 modal-body">
                <h6>Está seguro? Usted borrará los datos de Tipo de Control</h6>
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
