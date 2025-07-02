<div>
    @section('titulo')
        Administrar Convenios
    @endsection

<!-- ============================================================== -->
<!-- Start Page Content -->
<!-- ============================================================== -->
@if ($mostrar == 1)
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <a href='javascript:history.back()'><button class="mdi mdi-sync mdi-18px btn-success" style="float: right;"  aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Volver"></button></a>
                    </div>
                    <div class="card-header">
                        <strong>Registrar, editar y eliminar Convenios del Sistema.</strong>
                            @hasPermission('agreements.create')
                                <button class="mdi mdi-file-multiple mdi-18px btn-success" style="float: right;" wire:click="crearconvenio()" data-toggle="tooltip" data-placement="top" title="Registrar Convenio" > </button></br>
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
                                    <th class="text-uppercase">Nombre </th>
                                    <th class="text-uppercase">Descripción </th>
                                    <th class="text-uppercase">Facha Actualización </th>
                                    <th class="text-uppercase">% Aumento </th>
                                    <th class="text-uppercase">Acciones </th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($convenios->count() > 0)
                                    @foreach($convenios as $convenio)
                                        <tr>
                                            <td>{{$convenio->nombre}}</td>
                                            <td>{{$convenio->descrip}}</td>
                                            <td>{{$convenio->fecha_act}}</td>
                                            <td>{{$convenio->por_aumento}}</td>
                                            <td>
                                                @hasPermission('agreements.view')
                                                    <button class="mdi mdi-book-open-page-variant text-info" wire:click="verConvenio({{ $convenio->id_grupo }})" data-toggle="tooltip" data-placement="top" title="Ver Convenio"></button>
                                                @endhasPermission
                                                @hasPermission('agreements.edit')
                                                    <button class="mdi mdi-table-edit text-info" wire:click="editConvenio({{ $convenio->id_grupo }})" data-toggle="tooltip" data-placement="top" title="Editar Convenio"></button>
                                                @endhasPermission
                                                @hasPermission('agreements.delete')
                                                    <button class="mdi mdi-delete text-danger" wire:click="deleteConfirmation({{ $convenio->id_grupo }})" data-toggle="tooltip" data-placement="top" title="Eliminar Convenio"></button>
                                                @endhasPermission
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="7" style="text-align: center;"><small>No hay datos de Convenios</small></td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@elseif ($mostrar == 2)
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3>GRUPO:</h3><h4><strong>{{ $conveniog->nombre }}</strong></h4>
                        <h5>FECHA ACTUALIZAZCIÓN: <strong>{{ $conveniog->fecha_act }}</strong></h5>
                        <h5>% AUMENTO: <strong>{{ $conveniog->por_aumento }}</strong></h5>
                    </div>
                    <div class="card-body">
                        @if (session()->has('message'))
                            <div class="text-center alert alert-success">{{ session('message') }}</div>
                        @endif
                        @if (session()->has('messaged'))
                            <div class="text-center alert alert-danger">{{ session('messaged') }}</div>
                        @endif
                         <table class="table table-striped table-bordered" border="1">
                            <thead>
                                <tr>
                                    <th colspan="3"></th>
                                    <th colspan="4" style="text-align:center">{{ $conveniog->periodo }}</th>
                                </tr>
                                <tr>
                                    <th colspan="3"></th>
                                    <th colspan="2" style="text-align:center">EMPLEADO MENSUAL</th>
                                    <th colspan="2" style="text-align:center">EMPLEADO JORNALERO</th>
                                </tr>

                                <tr>
                                    <th class="text-uppercase" style="text-align:center">Sector </th>
                                    <th class="text-uppercase" style="text-align:center">Categoría </th>
                                    <th class="text-uppercase" style="text-align:center">Cargo </th>
                                    <th class="text-uppercase" style="text-align:center">Laudo Mínimo Mensual </th>
                                    <th class="text-uppercase" style="text-align:center">Laudo Mínino Hora </th>
                                    <th class="text-uppercase" style="text-align:center">Jornal Diario </th>
                                    <th class="text-uppercase" style="text-align:center">Jornal Hora </th>
                                    <th class="text-uppercase" style="text-align:center">Partida </th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($convenios->count() > 0)
                                    @foreach($convenios as $convenio)
                                        <tr>
                                            <td>{{$convenio->sector}}</td>
                                            <td>{{$convenio->categoria}}</td>
                                            <td>{{$convenio->cargo}}</td>
                                            <td>{{$convenio->lau_min_men}}</td>
                                            <td>{{$convenio->lau_min_h}}</td>
                                            <td>{{$convenio->jornada_d}}</td>
                                            <td>{{$convenio->jornada_h}}</td>
                                            <td>{{$convenio->partida}}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="7" style="text-align: center;"><small>No hay datos de Convenios</small></td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@else
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3>GRUPO:</h3><h4><strong>{{ $conveniog->nombre }}</strong></h4>
                        <h5>FECHA ACTUALIZAZCIÓN: <strong>{{ $conveniog->fecha_act }}</strong></h5>
                        <h5>% AUMENTO: <strong>{{ $conveniog->por_aumento }}</strong></h5>
                    </div>
                    <div class="card-body">
                        <form wire:submit.prevent="submit">
                            {!! csrf_field() !!}
                            @if (session()->has('message'))
                                <div class="text-center alert alert-success">{{ session('message') }}</div>
                            @endif
                            @if (session()->has('messaged'))
                                <div class="text-center alert alert-danger">{{ session('messaged') }}</div>
                            @endif

                                <table class="table table-striped table-bordered" border="1">
                                    <thead>
                                        <tr>
                                            <th colspan="3"></th>
                                            <th colspan="4" style="text-align:center">{{ $conveniog->periodo }}</th>
                                        </tr>
                                        <tr>
                                            <th colspan="3"></th>
                                            <th colspan="2" style="text-align:center">EMPLEADO MENSUAL</th>
                                            <th colspan="2" style="text-align:center">EMPLEADO JORNALERO</th>
                                        </tr>
                                        <tr>
                                            <th class="text-uppercase" style="text-align:center">Sector </th>
                                            <th class="text-uppercase" style="text-align:center">Categoría </th>
                                            <th class="text-uppercase" style="text-align:center">Cargo </th>
                                            <th class="text-uppercase" style="text-align:center">Laudo Mínimo Mensual </th>
                                            <th class="text-uppercase" style="text-align:center">Laudo Mínino Hora </th>
                                            <th class="text-uppercase" style="text-align:center">Jornal Diario </th>
                                            <th class="text-uppercase" style="text-align:center">Jornal Hora </th>
                                            <th class="text-uppercase" style="text-align:center">Partida </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($convenioDatos as $index => $convenioDato)
                                                <tr>
                                                    <td>
                                                        <input class="form-control" id="sector_{{ $convenioDato->id }}" wire:model.defer="convenioDatos.{{ $index }}.sector"  type="text" autocomplete="off">
                                                        @error("convenioDatos.$index.sector") <span class="text-danger">{{ $message }}</span> @enderror
                                                    </td>
                                                    <td>
                                                        <input class="form-control" id="categoria_{{ $convenioDato->id }}" wire:model.defer="convenioDatos.{{ $index }}.categoria"  type="text"  autocomplete="off">
                                                        @error("convenioDatos.$index.categoria") <span class="text-danger">{{ $message }}</span> @enderror
                                                    </td>
                                                    <td>
                                                        <input class="form-control" id="cargo_{{ $convenioDato->id }}" wire:model.defer="convenioDatos.{{ $index }}.cargo"  type="text"  autocomplete="off">
                                                        @error("convenioDatos.$index.cargo") <span class="text-danger">{{ $message }}</span> @enderror
                                                    </td>
                                                    <td>
                                                        <input class="form-control" id="lau_min_men_{{ $convenioDato->id }}" wire:model.defer="convenioDatos.{{ $index }}.lau_min_men"  type="text"   autocomplete="off">
                                                        @error("convenioDatos.$index.lau_min_men") <span class="text-danger">{{ $message }}</span> @enderror
                                                    </td>
                                                    <td>
                                                        <input class="form-control" id="lau_min_h_{{ $convenioDato->id }}" wire:model.defer="convenioDatos.{{ $index }}.lau_min_h" type="text"   autocomplete="off">
                                                        @error("convenioDatos.$index.lau_min_h") <span class="text-danger">{{ $message }}</span> @enderror
                                                    </td>
                                                    <td>
                                                        <input class="form-control" id="jornada_d_{{ $convenioDato->id }}" wire:model.defer="convenioDatos.{{ $index }}.jornada_d" type="text"   autocomplete="off">
                                                        @error("convenioDatos.$index.jornada_d") <span class="text-danger">{{ $message }}</span> @enderror
                                                    </td>
                                                    <td>
                                                        <input class="form-control" id="jornada_h_{{ $convenioDato->id }}" wire:model.defer="convenioDatos.{{ $index }}.jornada_h"  type="text"   autocomplete="off">
                                                        @error("convenioDatos.$index.jornada_h") <span class="text-danger">{{ $message }}</span> @enderror
                                                    </td>
                                                    <td>
                                                        <input class="form-control" id="partida{{ $convenioDato->id }}" wire:model.defer="convenioDatos.{{ $index }}.partida"  type="text"   autocomplete="off">
                                                        @error("convenioDatos.$index.partida") <span class="text-danger">{{ $message }}</span> @enderror
                                                    </td>

                                                </tr>
                                            @endforeach

                                    </tbody>
                                    {{-- <tbody>
                                        @if ($convenios->count() > 0)
                                            @foreach($convenios as $convenio)
                                                <tr>
                                                    <td>
                                                        <input class="form-control" name="sector[]" id="sector[]"  type="text" value="{{$convenio->sector}}"  autocomplete="off">
                                                    </td>
                                                    <td>
                                                        <input class="form-control" name="categoria[]" id="categoria[]"  type="text" value="{{$convenio->categoria}}"  autocomplete="off">
                                                    </td>
                                                    <td>
                                                        <input class="form-control" name="cargoA[]" id="cargoA[]"  type="text" value="{{$convenio->cargo}}" wire:model='cargoA' autocomplete="off">
                                                    </td>
                                                    <td>
                                                        <input class="form-control" name="lau_min_men[]" id="lau_min_men[]"  type="text" value="{{$convenio->lau_min_men}}"  autocomplete="off">
                                                    </td>
                                                    <td>
                                                        <input class="form-control" name="lau_min_h[]" id="lau_min_h[]" type="text" value="{{$convenio->lau_min_h}}"  autocomplete="off">
                                                    </td>
                                                    <td>
                                                        <input class="form-control" name="jornada_d[]" id="jornada_d[]"  type="text" value="{{$convenio->jornada_d}}"  autocomplete="off">
                                                    </td>
                                                    <td>
                                                        <input class="form-control" name="jornada_h[]" id="jornada_h[]" type="text" value="{{$convenio->jornada_h}}"  autocomplete="off">
                                                    </td>

                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="7" style="text-align: center;"><small>No hay datos de Convenios</small></td>
                                            </tr>
                                        @endif
                                    </tbody> --}}
                                </table>
                                <div class="mb-3">
                                    <button class="text-white btn btn-info waves-effect waves-light m-r-10" type="submit" >GUARDAR</button>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

<!-- Modal Registrar -->
<div wire:ignore.self class="modal fade" id="addConvenioModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
<div class="modal-dialog" role="document">
<div class="modal-content">
    <div class="modal-header">
        <h5 class="modal-title">Registrar Convenio</h5>
        <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancelcrear()">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
        <form wire:submit.prevent="storeConvenioData">
            @csrf
            <div class="form-group row">
                <label for="id_grupo" id="id_grupo" class="col-3">Grupo:</label>
                <div class="col-9">
                    <select wire:model.lazy="id_grupo" class="form-select" name="id_grupo" id="id_grupo" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm col-9 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                        <option selected value="">Seleccione Grupo</option>
                            @foreach( $grupos as $grupo )
                                <option value= "{{ $grupo->id }}" data-tipo="{{ $grupo->descrip }}"> {{$grupo->nombre}}</option>
                            @endforeach
                    </select>
                        @error('id_grupo')
                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                </div>
            </div>
            <div class="form-group row">
                <label for="sector" class="col-3">Sector:</label>
                <div class="col-9">
                    <input type="text" id="sector" autocomplete="off" class="form-control" wire:model.lazy="sector">
                   @error('sector')
                        <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="form-group row">
                <label for="categoria" id="categoria" class="col-3">Categoría:</label>
                <div class="col-9">
                    <input type="text" id="categoria" autocomplete="off" class="form-control" wire:model.lazy="categoria">
                    @error('categoria')
                        <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="form-group row">
                <label for="cargo" id="cargo" class="col-3">Cargo:</label>
                <div class="col-9">
                    <input type="text" id="cargo" autocomplete="off" class="form-control" wire:model.lazy="cargo">
                    @error('cargo')
                        <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            {{-- <div class="form-group row">
                <label for="lau_min_men" id="lau_min_men" class="col-3">Laudo Mínimo Mensual:</label>
                <div class="col-9">
                    <input type="text" id="lau_min_men" autocomplete="off" class="form-control" wire:model.lazy="lau_min_men">
                    @error('lau_min_men')
                        <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="form-group row">
                <label for="lau_min_h" id="lau_min_h" class="col-3">Laudo Mínimo Hora:</label>
                <div class="col-9">
                    <input type="text" id="lau_min_h" autocomplete="off" class="form-control" wire:model.lazy="lau_min_h">
                    @error('lau_min_h')
                        <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="form-group row">
                <label for="jornada_d" id="jornada_d" class="col-3">Jornal Diario:</label>
                <div class="col-9">
                    <input type="text" id="jornada_d" autocomplete="off" class="form-control" wire:model.lazy="jornada_d">
                    @error('jornada_d')
                        <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="form-group row">
                <label for="jornada_h" id="jornada_h" class="col-3">Jornal Hora:</label>
                <div class="col-9">
                    <input type="text" id="jornada_h" autocomplete="off" class="form-control" wire:model.lazy="jornada_h">
                    @error('jornada_h')
                        <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                    @enderror
                </div>
            </div> --}}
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
                <label for="nombre_grupo" class="col-3">Grupo:</label>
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
<div wire:ignore.self class="modal fade" id="deleteConvenioModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
<div class="modal-dialog" role="document">
<div class="modal-content">
    <div class="modal-header">
        <h5 class="modal-title">Confirmación de borrar datos</h5>
        <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="cancel()">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="pt-4 pb-4 modal-body">
        <h6>Está seguro? Usted borrará los datos del Convenio</h6>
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
document.addEventListener('livewire:load', () => {
    initializeTooltips();
});

document.addEventListener('livewire:update', () => {
    initializeTooltips();
});

function initializeTooltips() {
    // Limpia y reinicia los tooltips en la vista
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
}
</script>
</div>

</div>
