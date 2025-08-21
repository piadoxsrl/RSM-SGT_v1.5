<div>
    {{-- If your happiness depends on money, you will never be happy with yourself. --}}
    @section('titulo')
            Categorías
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
                            <a href='javascript:history.back()'><button class="mdi mdi-sync mdi-18px btn-success" style="float: right;"  aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Volver"></button></a>
                        </div>
                        <div class="card-header">
                            <strong>Registrar, editar Tipos de Categorías del Sistema.</strong>
                            @hasPermission('categories.create')
                                <button class="mdi mdi-file-multiple mdi-18px btn-success" style="float: right;" wire:click="crearcategorias()" data-toggle="tooltip" data-placement="top" title="Registrar Categoría" > </button></br>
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
                                        <th class="text-uppercase">Valor </th>
                                        <th class="text-uppercase">Categoría </th>
                                        <th class="text-uppercase">Descripción </th>
                                        <th class="text-uppercase">Color </th>
                                        <th class="text-uppercase">Acciones </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($categorias->count() > 0)
                                        @foreach($categorias as $categoria)
                                            <tr>
                                                <td>{{$categoria->valor}}</td>
                                                <td>{{$categoria->estado}}</td>
                                                <td>{{$categoria->descrip}}</td>
                                                <td>
                                                    <input type="color" value="{{$categoria->color}}" disabled>
                                                    </td>
                                                <td>
                                                    @hasPermission('categories.edit')
                                                        <button class="mdi mdi-table-edit text-info" wire:click="editCategoria({{ $categoria->valor }})" data-toggle="tooltip" data-placement="top" title="Editar Categoría"></button>
                                                    @endhasPermission
                                                    @hasPermission('categories.delete')
                                                        <button class="mdi mdi-delete text-danger" wire:click="deleteConfirmation({{ $categoria->valor }})" data-toggle="tooltip" data-placement="top" title="Eliminar Categoría"></button>
                                                    @endhasPermission
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="7" style="text-align: center;"><small>No hay datos de Categorías</small></td>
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
<div wire:ignore.self class="modal fade" id="addCategoriaModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar Categoría</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancelcrear()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form wire:submit.prevent="storeCategoriaData">
                    @csrf
                    <div class="form-group row">
                        <label for="valor" class="col-3">Valor:</label>
                        <div class="col-9">
                            <input type="text" id="valor" name="valor" autocomplete="off" class="form-control" wire:model.lazy="valor">
                            @error('valor')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="estado" id="estado" class="col-3">Categoría:</label>
                        <div class="col-9">
                            <input type="text" id="estado" name="estado" autocomplete="off" class="form-control" wire:model.lazy="estado">
                            @error('estado')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                    <div class="form-group row">
                        <label for="descrip" class="col-3">Descripción:</label>
                        <div class="col-9">
                            {{-- <input type="text" id="descrip" name="descrip" autocomplete="off" class="form-control" wire:model.lazy="descrip">
                             --}}
                             <textarea id="descrip" name="descrip" autocomplete="off" class="form-control" wire:model.lazy="descrip" rows="4" cols="50">

                             </textarea>
                            @error('descrip')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                    <div class="form-group row">
                        <label for="color" id="color" class="col-3">Color:</label>
                        <div class="col-9">
                            <input type="color" id="color" name="color" autocomplete="off" class="form-control" wire:model.lazy="color">
                            @error('color')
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
<div wire:ignore.self class="modal fade" id="editCategoriaModal" tabindex="-1" data-backdrop="static" data-keyboard="false" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Categoría</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="close_edit_categoria">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form wire:submit.prevent="editCategoriaData">
                    @csrf

                    <div class="form-group row">
                        <label for="valor" class="col-3">Valor:</label>
                        <div class="col-9">
                            <input type="text" autocomplete="off" id="valor" readonly class="form-control" wire:model.lazy="valor">

                            @error('valor')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="estado" class="col-3">Categoría:</label>
                        <div class="col-9">
                            <input type="text" autocomplete="off" id="estado" class="form-control" wire:model.lazy="estado">
                            @error('estado')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="descrip" id="descrip" class="col-3">Descripción:</label>
                        <div class="col-9">
                            {{-- <input type="text" id="descrip" name="descrip" autocomplete="off" class="form-control" wire:model.lazy="descrip">
                             --}}
                             <textarea id="descrip" name="descrip" autocomplete="off" class="form-control" wire:model.lazy="descrip" rows="4" cols="50">

                             </textarea>
                            @error('descrip')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                    <div class="form-group row">
                        <label for="color" id="color" class="col-3">Color:</label>
                        <div class="col-9">
                            <input type="color" id="color" name="color" autocomplete="off" value="" class="form-control" wire:model.lazy="color">

                            @error('color')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="" class="col-3"></label>
                        <div class="col-9">
                            <button type="button" class="btn btn-dark" wire:click="close_edit_categoria()" data-dismiss="modal" aria-label="Close"><i class="mdi mdi-close"></i>Cancelar</button>
                            <button type="submit" class="btn btn-success"><i class="fa fa-check"></i>Aceptar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Modal Borrar -->
<div wire:ignore.self class="modal fade" id="deleteCategoriaModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmación de borrar datos</h5>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancel()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="pt-4 pb-4 modal-body">
                <h6>Está seguro? Usted borrará los datos de Categoría</h6>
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
