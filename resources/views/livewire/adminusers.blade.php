<div>
    {{-- If your happiness depends on money, you will never be happy with yourself. --}}
    @section('titulo')
            Administrar Usuarios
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
                            <strong>Registrar, editar, eliminar y establecer permisos a la información del Usuario del Sistema.</strong>
                            {{-- <button class="mdi mdi-account-plus mdi-18px btn-success" style="float: right;" onclick="location.href='/register'" data-toggle="tooltip" data-placement="top" title="Registrar Usuario" > </button></br> --}}
                            <button class="mdi mdi-account-plus mdi-18px btn-success" style="float: right;" wire:click="crearusuario()" data-toggle="tooltip" data-placement="top" title="Registrar Usuario" > </button></br>
                        </div>
                        <div class="card-body">
                            @if (session()->has('message'))
                                <div class="text-center alert alert-success">{{ session('message') }}</div>
                            @endif
                            @if (session()->has('messaged'))
                                <div class="text-center alert alert-danger">{{ session('messaged') }}</div>
                            @endif
                            <div class="table-responsive m-t-40">
                                <table id="zero_config" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>

                                            <th class="text-uppercase">Nombre </th>
                                            <th class="text-uppercase">Email </th>
                                            <th class="text-uppercase">Role </th>
                                            <th class="text-uppercase">Empresa </th>
                                            <th class="text-uppercase">Estado </th>
                                            <th class="text-uppercase">Acciones </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($usuarios->count() > 0)
                                            @foreach($usuarios as $user)
                                                <tr>

                                                    <td>{{$user->name}}</td>
                                                    <td>{{$user->email}}</td>
                                                    <td>@if ($user->idrol == 0) <span class="label label-success">{{$user->nombre}}</span>
                                                        @elseif ($user->idrol == 1) <span class="label label-info">{{$user->nombre}}</span>
                                                        @elseif ($user->idrol == 2) <span class="label label-inverse">{{$user->nombre}}</span>
                                                        @elseif ($user->idrol == 3) <span class="label label-danger">{{$user->nombre}}</span>
                                                        @endif
                                                    </td>
                                                    <td>{{$user->razonemp}}</td>

                                                    <td>@if ($user->estado == 1) ACTIVO
                                                        @else INACTIVO
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($user->deleted_at != null)
                                                            <button class="mdi mdi-account-check text-success" wire:click="restaurarConfirmation({{ $user->id }})" data-toggle="tooltip" data-placement="top" title="Restaurar Usuario"></button>
                                                        @else
                                                            @if ($user->id == 476)
                                                                @if (Auth::user()->id == 476)
                                                                    <button class="mdi mdi-account-edit text-info" wire:click="editUsuario({{ $user->id }})" data-toggle="tooltip" data-placement="top" title="Editar Usuario"></button>
                                                                    <button class="mdi mdi-account-remove text-danger" wire:click="deleteConfirmation({{ $user->id }})" data-toggle="tooltip" data-placement="top" title="Eliminar Usuario"></button>
                                                                    @if ($user->idrol == 0 || $user->idrol == 1 || $user->idrol == 2 || $user->idrol == 3)
                                                                        @if ($perm != 'EDT')
                                                                            <a href="/permiso/{{ $user->id}}" style='color: black'><button class="mdi mdi-account-key text-dark" data-toggle="tooltip" data-placement="top" title="Permisos Usuario"></button></a>
                                                                        @endif
                                                                    @endif
                                                                @else

                                                                @endif
                                                            @else
                                                                <button class="mdi mdi-account-edit text-info" wire:click="editUsuario({{ $user->id }})" data-toggle="tooltip" data-placement="top" title="Editar Usuario"></button>
                                                                <button class="mdi mdi-account-remove text-danger" wire:click="deleteConfirmation({{ $user->id }})" data-toggle="tooltip" data-placement="top" title="Eliminar Usuario"></button>
                                                                @if ($user->idrol == 0 || $user->idrol == 1 || $user->idrol == 2 || $user->idrol == 3)
                                                                    @if ($perm != 'EDT')
                                                                        <a href="/permiso/{{ $user->id}}" style='color: black'><button class="mdi mdi-account-key text-dark" data-toggle="tooltip" data-placement="top" title="Permisos Usuario"></button></a>
                                                                    @endif
                                                                @endif
                                                            @endif

                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="7" style="text-align: center;"><small>No hay datos de Usuarios</small></td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>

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
                            <strong>Restaurar Usuario del Sistema.</strong>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive m-t-40">
                                <table id="zero_confige" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>

                                            <th class="text-uppercase">Nombre </th>
                                            <th class="text-uppercase">Email </th>
                                            <th class="text-uppercase">Role </th>
                                            <th class="text-uppercase">Empresa </th>
                                            <th class="text-uppercase">Estado </th>
                                            <th class="text-uppercase">Acciones </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($usuariosr->count() > 0)
                                            @foreach($usuariosr as $user)
                                                <tr>

                                                    <td>{{$user->name}}</td>
                                                    <td>{{$user->email}}</td>
                                                    <td>@if ($user->idrol == 0) <span class="label label-success">{{$user->nombre}}</span>
                                                        @elseif ($user->idrol == 1) <span class="label label-info">{{$user->nombre}}</span>
                                                        @elseif ($user->idrol == 2) <span class="label label-inverse">{{$user->nombre}}</span>
                                                        @elseif ($user->idrol == 3) <span class="label label-danger">{{$user->nombre}}</span>
                                                        @endif
                                                    </td>
                                                    <td>{{$user->razonemp}}</td>

                                                    <td>@if ($user->estado == 1) ACTIVO
                                                        @else INACTIVO
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($user->deleted_at != null)
                                                            <button class="mdi mdi-account-check text-success" wire:click="restaurarConfirmation({{ $user->id }})" data-toggle="tooltip" data-placement="top" title="Restaurar Usuario"></button>
                                                        @else
                                                            {{-- <button class="mdi mdi-account-edit text-info" wire:click="editUsuario({{ $user->id }})" data-toggle="tooltip" data-placement="top" title="Editar Usuario"></button>
                                                            <button class="mdi mdi-account-remove text-danger" wire:click="deleteConfirmation({{ $user->id }})" data-toggle="tooltip" data-placement="top" title="Eliminar Usuario"></button>
                                                            @if ($user->idrol == 0 || $user->idrol == 1 || $user->idrol == 2 || $user->idrol == 3)
                                                                <a href="/permiso/{{ $user->id}}" style='color: black'><button class="mdi mdi-account-key text-dark" data-toggle="tooltip" data-placement="top" title="Permisos Usuario"></button></a>
                                                            @endif --}}
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="7" style="text-align: center;"><small>No hay datos de Usuarios</small></td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<!-- Modal Registrar -->
<div wire:ignore.self class="modal fade" id="addUsuarioModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar Usuario</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancelcrear()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form wire:submit.prevent="storeUsuarioData">
                    @csrf
                    <div class="form-group row">
                        <label for="nombre" class="col-3">Nombre:</label>
                        <div class="col-9">
                            <input type="text" id="name" name="name" autocomplete="off" class="form-control" wire:model.lazy="name">

                           @error('name')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="rut" class="col-3">Email:</label>
                        <div class="col-9">
                            <input type="text" id="email" name="email" autocomplete="off" class="form-control" wire:model.lazy="email">
                            @error('email')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="password" class="col-3">Contraseña:</label>
                        <div class="col-9">
                            <input type="password" id="password" name="password" autocomplete="off" class="form-control" wire:model.lazy="password">
                            @error('password')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="password_confirmation" class="col-3">Re-Contraseña:</label>
                        <div class="col-9">
                            <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="off" class="form-control" wire:model.lazy="password_confirmation">
                            @error('password_confirmation')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="rol" id="rol" class="col-3">Rol:</label>
                        <div class="col-9">
                            <select wire:model.lazy="rol" name="role" class="form-select" id="rol" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm col-9 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                <option selected value="">Seleccione Rol</option>
                                @foreach( $roles as $role )
                                   <option value= "{{ $role->id }}" >{{$role->nombre}}</option>
                                @endforeach
                           </select>
                            @error('rol')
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
<div wire:ignore.self class="modal fade" id="editUsuarioModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">

    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Usuario</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="close_edit_usuario">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form wire:submit.prevent="editUsuarioData">
                    @csrf
                    <div class="form-group row">
                        <label for="name" class="col-3">Nombre:</label>
                        <div class="col-9">
                            <input type="text" autocomplete="off" id="name" class="form-control" wire:model.lazy="name">

                            @error('name')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="email" class="col-3">Email:</label>
                        <div class="col-9">
                            <input type="email" autocomplete="off" id="email" class="form-control" wire:model.lazy="email">
                            @error('email')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="password" class="col-3">Contraseña:</label>
                        <div class="col-9">
                            <input type="password" autocomplete="off" id="password" class="form-control" wire:model.lazy="password">
                            @error('password')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="rol" class="col-3">Rol:</label>
                        <div class="col-9">
                            <select wire:model.lazy="role_id" name="role_id" class="form-select" id="role_id" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm col-9 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                <option selected value="">Seleccione Rol</option>
                                @foreach( $roles as $role )
                                   <option value= "{{ $role->id }}" >{{$role->nombre}}</option>
                                @endforeach
                           </select>
                               @error('role_id')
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
                                            @if ($empresa->tipo == 0) <option value= "{{ $empresa->id }}" data-tipo="{{ $empresa->tipo }}">{{$empresa->razon}} - CLIENTE</option>
                                            @elseif ($empresa->tipo == 1) <option value= "{{ $empresa->id }}" data-tipo="{{ $empresa->tipo }}">{{$empresa->razon}} - TERCERIZADA</option>
                                            @elseif ($empresa->tipo == 2) <option value= "{{ $empresa->id }}" data-tipo="{{ $empresa->tipo }}">{{$empresa->razon}} - AMBAS</option>
                                            @elseif ($empresa->tipo == 3) <option value= "{{ $empresa->id }}" data-tipo="{{ $empresa->tipo }}">{{$empresa->razon}} - EMPRESA</option>
                                            @endif
                                        @endforeach
                                </select>
                                    @error('id_empresa')
                                        <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                                    @enderror
                            </div>

                    </div>
                    <div>
                         <div>
                             <label for="estado" >Activo:</label>
                             <input type="checkbox"  wire:model.lazy="estado" name="estado" id="estado" />
                         </div>
                         @error('estado')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                         @enderror
                    </div>
                    <div class="form-group row">
                        <label for="" class="col-3"></label>
                        <div class="col-9">
                            <button type="submit" id="submit" style="visibility:hidden" class="mdi mdi-checkbox-marked-circle">Aceptar</button>
                            <button type="button" id="btn" class="btn btn-success"><i class="fa fa-check"></i>Aceptar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Modal Borrar -->
<div wire:ignore.self class="modal fade" id="deleteUsuarioModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmación de borrar datos</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancel()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="pt-4 pb-4 modal-body">
                <h6>Está seguro? Usted borrará los datos del Usuario</h6>
            </div>
            <div class="modal-footer">
                <button class="btn btn-dark"  wire:click="cancel()" data-dismiss="modal" aria-label="Close"><i class="mdi mdi-close"></i>Cancelar</button>
                <button class="btn btn-success"  wire:click="delete()"><i class="fa fa-check"></i>Aceptar</button>
            </div>
        </div>
    </div>
</div>
<!-- Modal Restaurar -->
<div wire:ignore.self class="modal fade" id="restaurarUsuarioModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmación de restaurar datos</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancel()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="pt-4 pb-4 modal-body">
                <h6>Está seguro? Usted restaurará los datos del Usuario</h6>
            </div>
            <div class="modal-footer">
                <button class="btn btn-dark"  wire:click="cancel()" data-dismiss="modal" aria-label="Close"><i class="mdi mdi-close"></i>Cancelar</button>
                <button class="btn btn-success" wire:click="restaurar()"><i class="fa fa-check"></i>Aceptar</button>
            </div>
        </div>
    </div>
</div>
<!-- /.modal  <script src="{{ asset('assets/js/adminuser.js') }}"></script>-->
    <script>
        $(document).ready(function(){
                    $('[data-toggle="tooltip"]').tooltip();
                });
    </script>
    <script>
        $("#btn").on("click" ,function()
        {

            var e = document.getElementById("role_id");
            var idrole = e.options[e.selectedIndex].value;

            var emp = document.getElementById("id_empresa");
            var idemp = emp.options[emp.selectedIndex].value;
            var tipo = emp.options[emp.selectedIndex].dataset.tipo;
            var id = emp.options[emp.selectedIndex].dataset.id;

            if (idrole == 0) {
                if (tipo == 3) {
                    $("#submit").click();
                }
                else{
                    alert("Rol Administrador solamente puede asignarse Empresa RSM");
                }
            }
            if (idrole == 1) {
                if (tipo == 3) {
                    $("#submit").click();
                }
                else{
                    alert("Rol Usuario solamente puede asignarse Empresa RSM");
                }
            }
            if (idrole == 2) {
                if (tipo == 0) {
                    $("#submit").click();
                }
                else{
                    alert("Rol Cliente solamente puede asignarse Empresas Clientes");
                }
            }
            if (idrole == 3) {
                if (tipo != 0) {
                    $("#submit").click();
                }
                else{
                    alert("Rol Tercerizada solamente puede asignarse Empresas Tercerizadas");
                }
            }
        });
    </script>
</div>
