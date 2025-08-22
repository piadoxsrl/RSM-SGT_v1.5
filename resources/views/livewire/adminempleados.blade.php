<div>
    {{-- If your happiness depends on money, you will never be happy with yourself. --}}
    @section('titulo')
        Administrar Empleados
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
                    <h6 class="font-bold text-info">
                        @if ($tipo == 1)
                            {{ $raz_empresa }}
                        @else
                            {{ $nombre_empresac }} - {{ $raz_empresa }}
                        @endif
                    </h6>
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
        @hasPermission('employees.view')
        <div class="container mt-5">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <strong>Registrar, editar, eliminar y restaurar Empleado del Sistema.</strong>
                            <button class="mdi mdi-account-multiple-plus mdi-18px btn-success" style="float: right;" wire:click="crearempleado()" data-toggle="tooltip" data-placement="top" title="Registrar Empleado" > </button></br>
                        </div>
                        <div class="card-body">
                            @if (session()->has('message'))
                                <div class="text-center alert alert-success">{{ session('message') }}</div>
                            @endif
                            @if (session()->has('messaged'))
                                <div class="text-center alert alert-danger">{{ session('messaged') }}</div>
                            @endif
                            <div class="table-responsive m-t-40">
                                <table id="zero_confige" class="table border display nowrap table-hover table-striped" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th class="text-uppercase">Nombre </th>
                                            <th class="text-uppercase">Apellidos </th>
                                            <th class="text-uppercase">CI </th>
                                            <th class="text-uppercase">EMPRESA </th>
                                            <th class="text-uppercase">INGRESO </th>
                                            <th class="text-uppercase">EGRESO </th>
                                            <th class="text-uppercase">Acciones </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($empleados as $empleado)
                                                <tr>
                                                    <td>{{$empleado->NOMBRE}}</td>
                                                    <td>{{$empleado->APELLIDO}}</td>
                                                    <td>{{$empleado->CI}}</td>
                                                    <td>{{$empleado->RAZON_EMPRESA}}</td>
                                                    <td>{{$empleado->INGRESO}}</td>
                                                    @if ($empleado->EGRESO != '0000-00-00')
                                                        <td>{{$empleado->EGRESO}}</td>
                                                    @else
                                                        <td></td>
                                                    @endif
                                                    <td>
                                                        @if ($empleado->deleted_at != null)
                                                            @hasPermission('employees.restore')
                                                                <button class="mdi mdi-account-check text-success" wire:click="restaurarConfirmation({{ $empleado->ID_EMPLEADO }})" data-toggle="tooltip" data-placement="top" title="Restaurar Empleado"></button>
                                                            @endhasPermission
                                                        @else
                                                            @hasPermission('employees.edit')
                                                                <button class="mdi mdi-account-key text-info" wire:click="editEmpleado({{ $empleado->ID_EMPLEADO }}, {{ $empleado->ID_EMPRESA }}, {{ $empleado->ID_CLI }})"  data-toggle="tooltip" data-placement="top" title="Editar Empleado"></button>
                                                            @endhasPermission
                                                            @hasPermission('employees.delete')
                                                                <button class="mdi mdi-account-off text-danger" wire:click="deleteConfirmation({{ $empleado->ID_EMPLEADO }})" data-toggle="tooltip" data-placement="top" title="Eliminar Empleado"></button>
                                                            @endhasPermission
                                                        @endif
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
        </div>
        @endhasPermission


<!-- Modal Registrar -->
<div wire:ignore.self class="modal fade" id="addEmpleadoModal"  data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar Empleado</h5>

                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancelcrear()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-header">
                <div class="form-control-feedback"><small>Los campos marcados con <code>*</code> son obligatorios.</small></div>
            </div>

            <div class="modal-body">

                <form wire:submit.prevent="storeEmpleadoData">
                    @csrf
                    <div class="form-group row">
                        <label for="ci" class="col-3"><span class="text-danger">*</span> Cédula Identidad:</label>
                        <div class="col-9">
                            <input type="text" id="ci" autocomplete="off" class="form-control" wire:model.lazy="ci">
                            @error('ci')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="nombre" class="col-3"><span class="text-danger">*</span> Nombre:</label>
                        <div class="col-9">
                            <input type="text" id="nombre" autocomplete="off" class="form-control" wire:model.lazy="nombre">
                            @error('nombre')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="apellido" class="col-3"><span class="text-danger">*</span> Apellidos:</label>
                        <div class="col-9">
                            <input type="text" id="apellido" autocomplete="off" class="form-control" wire:model.lazy="apellido">
                            @error('apellido')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="cargo" class="col-3">Cargo:</label>
                        <div class="col-9">
                            <input type="text" id="apellido" autocomplete="off" class="form-control" wire:model.lazy="cargo">
                            @error('cargo')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="sug_laudo" class="col-3">Laudo:</label>
                        <div class="col-9">
                            <input type="text" id="sug_laudo" autocomplete="off" class="form-control" wire:model.lazy="sug_laudo">
                            @error('sug_laudo')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="sug_carne_salud" class="col-3">Carné Salud:</label>
                        <div class="col-9">
                            <input type="text" id="sug_carne_salud" autocomplete="off" class="form-control" wire:model.lazy="sug_carne_salud">
                            @error('sug_carne_salud')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="sug_lic_conducir" class="col-3">Licencia Conducir:</label>
                        <div class="col-9">
                            <input type="text" id="sug_lic_conducir" autocomplete="off" class="form-control" wire:model.lazy="sug_lic_conducir">
                            @error('sug_lic_conducir')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="idlabel_empresa" id="idlabel_empresa" class="col-3"><span class="text-danger">*</span> Empresa:</label>
                        <div class="col-9">
                            <select wire:model.lazy="id_empresa" class="form-select" name="id_empresa" id="id_empresa" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm col-9 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                <option selected value="0">Seleccione Empresa</option>
                                    @foreach( $empresas as $empresa )
                                         <option value= "{{ $empresa->id }}" data-tipo="{{ $empresa->tipo }}">{{$empresa->razon}}</option>
                                    @endforeach
                            </select>
                                @error('id_empresa')
                                    <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                                @enderror
                        </div>

                    </div>
                    <div class='form-group row'>
                        <label for="fecha_ingreso" class="col-3"><span class="text-danger">*</span> Fecha Ingreso:</label>
                        <div class="col-9">
                            <input type="date" class="form-control" wire:model.lazy="fecha_ingreso" name="fecha_ingreso" id="singledate"/>

                        </div>
                        @error('fecha_ingreso')
                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class='form-group row'>
                        <label for="fecha_didentidad" class="col-3">Documento Identidad:</label>
                        <div class="col-9">
                            <input type="date" class="form-control" wire:model.lazy="fecha_didentidad" name="fecha_didentidad" id="singledate"/>

                        </div>
                        @error('fecha_didentidad')
                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class='form-group row'>
                        <label for="fecha_csalud" class="col-3">Carné Salud:</label>
                        <div class="col-9">
                            <input type="date" class="form-control" wire:model.lazy="fecha_csalud" name="fecha_csalud" id="singledate"/>

                        </div>
                        @error('fecha_csalud')
                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class='form-group row'>
                        <label for="fecha_lconducir" class="col-3">Carné Conducir:</label>
                        <div class="col-9">
                            <input type="date" class="form-control" wire:model.lazy="fecha_lconducir" name="fecha_lconducir" id="singledate"/>

                        </div>
                        @error('fecha_lconducir')
                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class='form-group row'>
                        <label for="fecha_dparentesco" class="col-3">Declaración Parentesco:</label>
                        <div class="col-9">
                            <input type="date" class="form-control" wire:model.lazy="fecha_dparentesco" name="fecha_dparentesco" id="singledate"/>

                        </div>
                        @error('fecha_dparentesco')
                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class='form-group row'>
                        <label for="fecha_cmanipulacion" class="col-3">Carné Manipulación:</label>
                        <div class="col-9">
                            <input type="date" class="form-control" wire:model.lazy="fecha_cmanipulacion" name="fecha_cmanipulacion" id="singledate"/>

                        </div>
                        @error('fecha_cmanipulacion')
                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class='form-group row'>
                        <label for="fecha_fingreso" class="col-3">Formulario Ingreso:</label>
                        <div class="col-9">
                            <input type="date" class="form-control" wire:model.lazy="fecha_fingreso" name="fecha_fingreso" id="singledate"/>

                        </div>
                        @error('fecha_fingreso')
                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class='form-group row'>
                        <label for="fecha_altabps" class="col-3">Alta BPS:</label>
                        <div class="col-9">
                            <input type="date" class="form-control" wire:model.lazy="fecha_altabps" name="fecha_altabps" id="singledate"/>

                        </div>
                        @error('fecha_altabps')
                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class='form-group row'>
                        <label for="fecha_bajabps" class="col-3">Baja BPS:</label>
                        <div class="col-9">
                            <input type="date" class="form-control" wire:model.lazy="fecha_bajabps" name="fecha_bajabps" id="singledate"/>

                        </div>
                        @error('fecha_bajabps')
                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                        @enderror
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
<div wire:ignore.self class="modal fade" id="editEmpleadoModal" tabindex="-1" data-backdrop="static" data-keyboard="false" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Empleado</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="close_edit_empleado">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form wire:submit.prevent="editEmpleadoData">
                    @csrf
                    <div class="form-group row">
                        <label for="ci" class="col-3">Cédula Identidad:</label>
                        <div class="col-9">
                            <input type="text" autocomplete="off" id="ci" class="form-control" wire:model.lazy="ci">
                            @error('ci')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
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
                        <label for="apellido" class="col-3">Apellidos:</label>
                        <div class="col-9">
                            <input type="apellido" autocomplete="off" id="apellido" class="form-control" wire:model.lazy="apellido">
                            @error('slug')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="cargo" class="col-3">Cargo:</label>
                        <div class="col-9">
                            <input type="text" id="cargo" autocomplete="off" class="form-control" wire:model.lazy="cargo">
                            @error('cargo')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="sug_laudo" class="col-3">Laudo:</label>
                        <div class="col-9">
                            <input type="text" id="sug_laudo" autocomplete="off" class="form-control" wire:model.lazy="sug_laudo">
                            @error('sug_laudo')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="sug_carne_salud" class="col-3">Carné Salud:</label>
                        <div class="col-9">
                            <input type="text" id="sug_carne_salud" autocomplete="off" class="form-control" wire:model.lazy="sug_carne_salud">
                            @error('sug_carne_salud')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="sug_lic_conducir" class="col-3">Licencia Conducir:</label>
                        <div class="col-9">
                            <input type="text" id="sug_lic_conducir" autocomplete="off" class="form-control" wire:model.lazy="sug_lic_conducir">
                            @error('sug_lic_conducir')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="idlabel_empresa" id="idlabel_empresa" class="col-3">Empresa:</label>
                        <div class="col-9">
                            <select wire:model.lazy="id_empresa" class="form-select" name="id_empresa" id="id_empresa" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm col-9 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                <option selected value="">Seleccione Empresa</option>
                                    @foreach( $empresas as $empresa )
                                         <option value= "{{ $empresa->id }}" data-tipo="{{ $empresa->tipo }}"> {{$empresa->razon}}</option>
                                    @endforeach
                            </select>
                                @error('id_empresa')
                                    <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                                @enderror
                        </div>
                    </div>
                    <div class='form-group row'>
                        <label for="fecha_ingreso" class="col-3">Fecha Ingreso:</label>
                        <div class="col-9">
                            <input type="date" class="form-control" wire:model.lazy="fecha_ingreso" name="fecha_ingreso" id="singledate"/>

                        </div>
                        @error('fecha_ingreso')
                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class='form-group row'>
                        <label for="fecha_didentidad" class="col-3">Documento Identidad:</label>
                        <div class="col-9">
                            <input type="date" class="form-control" wire:model.lazy="fecha_didentidad" name="fecha_didentidad" id="singledate"/>

                        </div>
                        @error('fecha_didentidad')
                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class='form-group row'>
                        <label for="fecha_csalud" class="col-3">Carné Salud:</label>
                        <div class="col-9">
                            <input type="date" class="form-control" wire:model.lazy="fecha_csalud" name="fecha_csalud" id="singledate"/>

                        </div>
                        @error('fecha_csalud')
                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class='form-group row'>
                        <label for="fecha_lconducir" class="col-3">Carné Conducir:</label>
                        <div class="col-9">
                            <input type="date" class="form-control" wire:model.lazy="fecha_lconducir" name="fecha_lconducir" id="singledate"/>

                        </div>
                        @error('fecha_lconducir')
                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class='form-group row'>
                        <label for="fecha_dparentesco" class="col-3">Declaración Parentesco:</label>
                        <div class="col-9">
                            <input type="date" class="form-control" wire:model.lazy="fecha_dparentesco" name="fecha_dparentesco" id="singledate"/>

                        </div>
                        @error('fecha_dparentesco')
                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class='form-group row'>
                        <label for="fecha_cmanipulacion" class="col-3">Carné Manipulación:</label>
                        <div class="col-9">
                            <input type="date" class="form-control" wire:model.lazy="fecha_cmanipulacion" name="fecha_cmanipulacion" id="singledate"/>

                        </div>
                        @error('fecha_cmanipulacion')
                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class='form-group row'>
                        <label for="fecha_fingreso" class="col-3">Formulario Ingreso:</label>
                        <div class="col-9">
                            <input type="date" class="form-control" wire:model.lazy="fecha_fingreso" name="fecha_fingreso" id="singledate"/>

                        </div>
                        @error('fecha_fingreso')
                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class='form-group row'>
                        <label for="fecha_altabps" class="col-3">Alta BPS:</label>
                        <div class="col-9">
                            <input type="date" class="form-control" wire:model.lazy="fecha_altabps" name="fecha_altabps" id="singledate"/>

                        </div>
                        @error('fecha_altabps')
                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class='form-group row'>
                        <label for="fecha_bajabps" class="col-3">Baja BPS:</label>
                        <div class="col-9">
                            <input type="date" class="form-control" wire:model.lazy="fecha_bajabps" name="fecha_bajabps" id="singledate"/>

                        </div>
                        @error('fecha_bajabps')
                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class='form-group row'>
                        <label for="fecha_egreso" class="col-3">Fecha Egreso:</label>
                        <div class="col-9">
                            <input type="date" class="form-control" wire:model.lazy="fecha_egreso" name="fecha_ingreso" id="singledate"/>

                        </div>
                        @error('fecha_egreso')
                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group row">
                        <label for="" class="col-3"></label>
                        <div class="col-9">
                            <button type="button" class="btn btn-dark" data-dismiss="modal" aria-label="Close" wire:click="close_edit_empleado">
                                <i class="mdi mdi-close"></i>Cancelar</button>
                            <button type="submit" class="btn btn-success"><i class="fa fa-check"></i>Aceptar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Modal Borrar -->
<div wire:ignore.self class="modal fade" id="deleteEmpleadoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmación de borrar datos</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancel()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="pt-4 pb-4 modal-body">
                <h6>Está seguro? Usted borrará los datos del Empleado</h6>
            </div>
            <div class="modal-footer">
                <button class="btn btn-dark" wire:click="close_edit_empleado()" data-dismiss="modal" aria-label="Close"><i class="mdi mdi-close"></i>Cancelar</button>
                <button class="btn btn-success" wire:click="delete()"><i class="fa fa-check"></i>Aceptar</button>
            </div>
        </div>
    </div>
</div>
<!-- Modal Restaurar -->
<div wire:ignore.self class="modal fade" id="restaurarEmpleadoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmación de restuarar datos</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancel()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="pt-4 pb-4 modal-body">
                <h6>Está seguro? Usted restaurará los datos del Empleado</h6>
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
