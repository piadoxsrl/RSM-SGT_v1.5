<div>
    {{-- If your happiness depends on money, you will never be happy with yourself. --}}
    @section('titulo')
            Administrar Empresas Tercerizadas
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
        @hasPermission('tercer.view')
            <div class="container mt-5">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <strong>Registrar, editar, eliminar Empresas Tercerizadas del Sistema.</strong>
                                <button class="mdi mdi-cloud-check mdi-18px btn-success" style="float: right;" wire:click="crearempresa()" data-toggle="tooltip" data-placement="top" title="Registrar Empresa Tercerizada" > </button></br>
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

                                            <th class="text-uppercase">Empresa </th>
                                            <th class="text-uppercase">Cliente </th>
                                            <th class="text-uppercase">Rut </th>
                                            <th class="text-uppercase">Razón </th>
                                            <th class="text-uppercase">Nro Pedido </th>
                                            <th class="text-uppercase">Nro Licitación </th>
                                            <th class="text-uppercase">Tipo </th>
                                            <th class="text-uppercase">Acciones </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($empresast->count() > 0)
                                            @foreach($empresast as $empresat)
                                                <tr>
                                                    @if ($empresat->deleted_at != null)
                                                        <td>{{$empresat->nombre}}</td>
                                                    @else
                                                        <td><a href="/empleadosadmter/{{$empresat->id}}" style='color: black' data-toggle="tooltip" data-placement="top" title="Ver Empleados Empresa Tercerizada">{{$empresat->nombre}}</a></td>
                                                    @endif
                                                    <td>{{$empresat->nombreclie}}</td>
                                                    <td>{{$empresat->rut}}</td>
                                                    <td>{{$empresat->razon}}</td>
                                                    <td>{{$empresat->nro_pedido}}</td>
                                                    <td>{{$empresat->nro_licit}}</td>
                                                    <td>@if ($empresat->tipo == 0) <span class="label label-success">CLIENTE</span>
                                                        @elseif ($empresat->tipo == 1) <span class="label label-info">TERCERIZADA</span>
                                                        @elseif ($empresat->tipo == 2) <span class="label label-inverse">AMBOS</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($empresat->deleted_at != null)
                                                            @hasPermission('tercer.restore')
                                                                <button class="mdi mdi-restore text-success" wire:click="restaurarConfirmation({{ $empresat->id }})" data-toggle="tooltip" data-placement="top" title="Restaurar Empresa Tercerizada"></button>
                                                            @endhasPermission
                                                        @else
                                                            @hasPermission('tercer.edit')
                                                                <button class="mdi mdi-table-edit text-info" wire:click="editEmpresat({{ $empresat->id }})" data-toggle="tooltip" data-placement="top" title="Editar Empresa Tercerizada"></button>
                                                            @endhasPermission
                                                            @hasPermission('tercer.delete')
                                                                <button class="mdi mdi-delete text-danger" wire:click="deleteConfirmation({{ $empresat->id }})" data-toggle="tooltip" data-placement="top" title="Eliminar Empresa Tercerizada"></button>
                                                            @endhasPermission
                                                        @endif

                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="7" style="text-align: center;"><small>No hay datos de Empresas Tercerizadas</small></td>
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
                                <strong>Restaurar Empresas Tercerizadas del Sistema.</strong>
                            </div>
                            <div class="card-body">
                                <table id="zero_confige" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="text-uppercase">Empresa </th>
                                            <th class="text-uppercase">Cliente </th>
                                            <th class="text-uppercase">Rut </th>
                                            <th class="text-uppercase">Razón </th>
                                            <th class="text-uppercase">Nro Pedido </th>
                                            <th class="text-uppercase">Nro Licitación </th>
                                            <th class="text-uppercase">Tipo </th>
                                            <th class="text-uppercase">Acciones </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($empresasr->count() > 0)
                                            @foreach($empresasr as $empresar)
                                                <tr>
                                                    @if ($empresar->deleted_at != null)
                                                        <td>{{$empresar->nombre}}</td>
                                                    @else
                                                        <td><a href="/empleadosadmter/{{$empresar->id}}" style='color: black' data-toggle="tooltip" data-placement="top" title="Ver Empleados Empresa Tercerizada">{{$empresar->nombre}}</a></td>
                                                    @endif
                                                    <td>{{$empresar->nombreclie}}</td>
                                                    <td>{{$empresar->rut}}</td>
                                                    <td>{{$empresar->razon}}</td>
                                                    <td>{{$empresar->nro_pedido}}</td>
                                                    <td>{{$empresar->nro_licit}}</td>
                                                    <td>@if ($empresar->tipo == 0) <span class="label label-success">CLIENTE</span>
                                                        @elseif ($empresar->tipo == 1) <span class="label label-info">TERCERIZADA</span>
                                                        @elseif ($empresar->tipo == 2) <span class="label label-inverse">AMBOS</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($empresar->deleted_at != null)
                                                            @hasPermission('tercer.restore')
                                                                <button class="mdi mdi-restore text-success" wire:click="restaurarConfirmation({{ $empresar->id }})" data-toggle="tooltip" data-placement="top" title="Restaurar Empresa Tercerizada"></button>
                                                            @endhasPermission
                                                        @else
                                                            @hasPermission('tercer.edit')
                                                                <button class="mdi mdi-table-edit text-info" wire:click="editEmpresat({{ $empresar->id }})" data-toggle="tooltip" data-placement="top" title="Editar Empresa Tercerizada"></button>
                                                            @endhasPermission
                                                            @hasPermission('tercer.delete')
                                                                <button class="mdi mdi-delete text-danger" wire:click="deleteConfirmation({{ $empresar->id }})" data-toggle="tooltip" data-placement="top" title="Eliminar Empresa Tercerizada"></button>
                                                            @endhasPermission
                                                        @endif

                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="7" style="text-align: center;"><small>No hay datos de Empresas Tercerizadas</small></td>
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
<div wire:ignore.self class="modal fade" id="addEmpresatModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar Empresa Tercerizada</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancelcrear()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form wire:submit.prevent="storeEmpresatData">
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
                        <label for="rut" class="col-3">Rut:</label>
                        <div class="col-9">
                            <input type="text" id="rut" autocomplete="off" class="form-control" wire:model.lazy="rut">
                            @error('rut')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="razon" class="col-3">Razón:</label>
                        <div class="col-9">
                            <input type="text" id="razon" autocomplete="off" class="form-control" wire:model.lazy="razon">
                            @error('razon')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="tipo" id="tipo" class="col-3">Tipo:</label>
                        <div class="col-9">
                            <select name="tipo" id="tipo" class="form-select" wire:model.lazy="tipo" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm col-9 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                <option value="">Seleccionar Tipo</option>
                                <option value="1">Tercerizada</option>
                            </select>
                            @error('tipo')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="idlabel_empresa" id="idlabel_empresa" class="col-3">Empresa Cliente:</label>
                        <div class="col-9">
                            <select wire:model.lazy="id_empresa" class="form-select" name="id_empresa" id="id_empresa" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm col-9 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                <option selected value="">Seleccione Empresa</option>
                                    @foreach( $empresas as $empresa )
                                        <option value= "{{ $empresa->id }}" data-tipo="{{ $empresa->tipo }}"> {{$empresa->nombre}}</option>
                                    @endforeach
                            </select>
                                @error('id_empresa')
                                    <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                                @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="nro_poliza" class="col-3">Nro Póliza:</label>
                        <div class="col-9">
                            <input type="text" id="nro_poliza" autocomplete="off" class="form-control" wire:model.lazy="nro_poliza">
                            @error('nro_poliza')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="nro_pedido" class="col-3">Nro Pedido:</label>
                        <div class="col-9">
                            <input type="text" id="nro_pedido" autocomplete="off" class="form-control" wire:model.lazy="nro_pedido">
                            @error('nro_pedido')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="nro_licit" class="col-3">Nro Licitación:</label>
                        <div class="col-9">
                            <input type="text" id="nro_licit" autocomplete="off" class="form-control" wire:model.lazy="nro_licit">
                            @error('nro_licit')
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
<div wire:ignore.self class="modal fade" id="editEmpresatModal" data-backdrop="static" data-keyboard="false" tabindex="-1"role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Empresa Tercerizada</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="close_edit_empresa">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form wire:submit.prevent="editEmpresatData">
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
                        <label for="rut" class="col-3">Rut:</label>
                        <div class="col-9">
                            <input type="text" autocomplete="off" id="rut" class="form-control" wire:model.lazy="rut">
                            @error('rut')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="razon" class="col-3">Razón:</label>
                        <div class="col-9">
                            <input type="text" autocomplete="off" id="razon" class="form-control" wire:model.lazy="razon">
                            @error('razon')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="tipo" id="tipo" class="col-3">Tipo:</label>
                        <div class="col-9">
                             <select name="tipo" id="tipo" class="form-select" wire:model.lazy="tipo" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm col-9 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                <option value="">Seleccionar Tipo</option>
                                <option value="1">Tercerizada</option>
                            </select>
                                @error('tipo')
                                    <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                                @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="idlabel_empresa" id="idlabel_empresa" class="col-3">Empresa Cliente:</label>
                        <div class="col-9">
                            <select wire:model.lazy="id_empresa" class="form-select" name="id_empresa" id="id_empresa" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm col-9 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                <option selected value="">Seleccione Empresa Cliente</option>
                                    @foreach( $empresas as $empresa )
                                         <option value= "{{ $empresa->id }}" data-tipo="{{ $empresa->tipo }}"> {{$empresa->nombre}}</option>
                                    @endforeach
                            </select>
                                @error('id_empresa')
                                    <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                                @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="nro_poliza" class="col-3">Nro Póliza:</label>
                        <div class="col-9">
                            <input type="text" autocomplete="off" id="nro_poliza" class="form-control" wire:model.lazy="nro_poliza">
                            @error('nro_poliza')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="nro_pedido" class="col-3">Nro Pedido:</label>
                        <div class="col-9">
                            <input type="text" id="nro_pedido" autocomplete="off" class="form-control" wire:model.lazy="nro_pedido">
                            @error('nro_pedido')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="nro_licit" class="col-3">Nro Licitación:</label>
                        <div class="col-9">
                            <input type="text" id="nro_licit" autocomplete="off" class="form-control" wire:model.lazy="nro_licit">
                            @error('nro_licit')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div >
                         <div>
                             <label for="estado">Estado:</label>
                             <input type="checkbox"  wire:model.lazy="estado" name="estado" id="estado" />
                         </div>
                         @error('estado')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                         @enderror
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
<div wire:ignore.self class="modal fade" id="deleteEmpresatModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmación de borrar datos</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancel()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="pt-4 pb-4 modal-body">
                <h6>Está seguro? Usted borrará los datos de la Empresa</h6>
            </div>
            <div class="modal-footer">
                <button class="btn btn-dark" wire:click="cancel()" data-dismiss="modal" aria-label="Close"><i class="mdi mdi-close"></i>Cancelar</button>
                <button class="btn btn-success" wire:click="delete()"><i class="fa fa-check"></i>Aceptar</button>
            </div>
        </div>
    </div>
</div>
<!-- Modal Restaurar -->
<div wire:ignore.self class="modal fade" id="restaurarEmpresatModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmación de restaurar datos</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancel()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="pt-4 pb-4 modal-body">
                <h6>Está seguro? Usted restaurará los datos de la Empresa</h6>
            </div>
            <div class="modal-footer">
                <button class="btn btn-dark" wire:click="canceli()" data-dismiss="modal" aria-label="Close"><i class="mdi mdi-close"></i>Cancelar</button>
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

