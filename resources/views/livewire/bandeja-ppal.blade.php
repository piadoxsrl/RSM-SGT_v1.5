<div>
    {{-- Because she competes with no one, no one can compete with her. --}}
    @hasPermission('main_tray.view')
        <form wire:submit.prevent="DocumentData">
            @csrf
            <div class="form-group row">
                <label for="cliente" id="cliente" class="col-3">Empresa Cliente:</label>
                <div class="col-9">
                    <select name="empresa" id="empresa" class="form-select" wire:model.lazy="empresa" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm col-9 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" >
                        <option value="">Seleccionar Empresa</option>
                        @foreach ($empresas as $empresa)
                            <option value="{{ $empresa->id }}">{{ $empresa->razon }}</option>
                        @endforeach
                    </select>
                    @error('empresa')
                        <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            @if($mostrarD == 1)
                <div class="form-group row">
                    <label for="tercerizada" id="tercerizada" class="col-3">Empresa Tercerizada:</label>
                    <div class="col-9">
                        <div class="mb-2">
                            <input type="text" wire:model.debounce.300ms="searchTerm"
                                placeholder="Buscar empresa tercerizada..."
                                class="mb-2 form-control"
                                @if(!$empresa) disabled @endif>
                        </div>
                        <select name="empresat" id="empresat" wire:model.lazy="empresat" class="form-select"  class="block w-full mt-1 border-gray-300 rounded-md shadow-sm col-9 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" >
                            <option value="">Seleccionar Empresa Tercerizada</option>
                            @foreach ($empresast as $empresat)
                                <option value="{{ $empresat->id }}">{{ $empresat->razon }}</option>
                            @endforeach
                        </select>
                        @error('empresat')
                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="form-group row">
                    <label for="periodow" id="periodow" class="col-3">Escoja un Período:</label>
                    <div class="col-3">
                        <input type="date" class="form-control" wire:model.lazy="periodo" name="periodo" id="singledate" required/>

                    </div>
                </div>
                <div class="form-group row">
                    <label for="" class="col-3"></label>
                    <div class="col-9">
                        <button type="submit" class="btn btn-success"><i class="fa fa-check"></i>Aceptar</button>
                    </div>
                </div>
            @endif

        </form>

        <div class="container mt-5">
            @if($mostrar == 2)
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <strong>Bandeja Principal de Documentos.</strong>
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
                                            <th class="text-uppercase">FECHA CONTROL</th>
                                            <th class="text-uppercase">FECHA CARGA </th>
                                            <th class="text-uppercase">EMPRESA </th>
                                            <th class="text-uppercase">NOMBRE </th>
                                            <th class="text-uppercase">TIPO DOCUMENTO </th>
                                            <th class="text-uppercase">ESTADO </th>
                                            <th class="text-uppercase">ACCIONES </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($documentos) > 0)
                                            @foreach($documentos as $documento)
                                                <tr>
                                                    <td>{{$documento->mes}}/{{$documento->anio}}</td>
                                                    <td>{{$documento->fecha}}</td>
                                                    <td>{{$documento->razon_empresa}}</td>
                                                    <td>{{$documento->nombre_original}}</td>
                                                    <td>{{$documento->tipo_documento}}</td>
                                                    <td>
                                                        @if ($documento->revisado == 1) <span class="label label-success">VERIFICADO</span>
                                                        @elseif ($documento->revisado == 2) <span class="label label-warning">NO VERIFICADO</span>
                                                        @elseif ($documento->revisado == 3) <span class="label label-danger">ELIMINADO</span>
                                                        @else <span class="label label-info">REVISAR</span>
                                                        @endif
                                                    </td>
                                                    <td style="white-space: nowrap; display: table-cell;">
                                                        @if ($documento->revisado == 0)
                                                            @hasPermission('main_tray.view')
                                                                <a href="/storage/{{$documento->id}}.{{$documento->extension}}" target="_blank"><button class="mdi mdi-book-open-variant text-info" data-toggle="tooltip" data-placement="top" title="Ver"></button></a>
                                                            @endhasPermission
                                                            @hasPermission('main_tray.verify')
                                                                <button wire:click="$emit('confirmarbp', {{ $documento->id }})" class="mdi mdi-bookmark-check text-success" data-toggle="tooltip" data-placement="top" title="Verificar"></button>
                                                                <button wire:click="$emit('noconfirmar', {{ $documento->id }})" class="mdi mdi-bookmark-remove text-warning" data-toggle="tooltip" data-placement="top" title="No Verificar"></button>
                                                            @endhasPermission
                                                        @endif
                                                        @if ($documento->revisado == 1)
                                                            @hasPermission('main_tray.view')
                                                                <a href="/storage/{{$documento->id}}.{{$documento->extension}}" target="_blank"><button class="mdi mdi-book-open-variant text-info" data-toggle="tooltip" data-placement="top" title="Ver"></button></a>
                                                            @endhasPermission
                                                            @hasPermission('main_tray.verify')
                                                                <button wire:click="$emit('noconfirmar', {{ $documento->id }})" class="mdi mdi-bookmark-remove text-warning" data-toggle="tooltip" data-placement="top" title="No Verificar"></button>
                                                            @endhasPermission
                                                        @endif
                                                        @if ($documento->revisado == 2)
                                                            @hasPermission('main_tray.view')
                                                                <a href="/storage/{{$documento->id}}.{{$documento->extension}}" target="_blank"><button class="mdi mdi-book-open-variant text-info" data-toggle="tooltip" data-placement="top" title="Ver"></button></a>
                                                            @endhasPermission
                                                            @hasPermission('main_tray.verify')
                                                                <button wire:click="$emit('confirmarbp', {{ $documento->id }})" class="mdi mdi-bookmark-check text-success" data-toggle="tooltip" data-placement="top" title="Verificar"></button>
                                                            @endhasPermission
                                                            @hasPermission('main_tray.delete')
                                                                <button onclick="deleteClick({{ $documento->id }})" class="mdi mdi-delete text-danger" data-toggle="tooltip" data-placement="top" title="Eliminar"></button>
                                                            @endhasPermission
                                                        @endif
                                                        @if ($documento->revisado == 3)

                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="7" style="text-align: center;"><small>No hay datos de Documentos</small></td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            @endif

        </div>
    @endhasPermission
    @push('js')
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            //bandeja Primaria
            function addClick(bandsecId) {
                Swal.fire({
                    title: "Está seguro?",
                    text: "Este documento será enviado a la Bandeja Secundaria del Sistema!",
                    icon: "warning",
                    showCancelButton: true,
                    allowOutsideClick: false,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Aceptar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        Livewire.emitTo('bandeja-ppal', 'bandejasecond', bandsecId)
                        Swal.fire({
                        title: "Enviado!",
                        text: "El fichero se ha enviado a la Bandeja Secundaria.",
                        icon: "success"
                        });
                        Livewire.emitTo('bandeja-ppal', 'bandejasecond', bandsecId)
                    }
                });
            }
            //eliminar
            function deleteClick(fileId) {
                Swal.fire({
                    title: "Está seguroooo?",
                    text: "Este documento será eliminado del Sistema y no podrá ser recuperado!",
                    icon: "warning",
                    showCancelButton: true,
                    allowOutsideClick: false,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Aceptar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        Livewire.emitTo('bandeja-ppal', 'eliminar', fileId)
                        Swal.fire({
                        title: "Eliminado!",
                        text: "El fichero se ha eliminado correctamente.",
                        icon: "success"
                        });
                        Livewire.emitTo('bandeja-ppal', 'eliminar', fileId)
                    }
                });
            }
            //confirmar
            Livewire.on('confirmarbp', fileId => {
                Swal.fire({
                    title: "Guardar los cambios?",
                    allowOutsideClick: false,
                    confirmButtonText: "Aceptar",
                    icon: "info",

                    }).then((result) => {
                    /* Read more about isConfirmed, isDenied below */
                    if (result.isConfirmed) {
                        Livewire.emitTo('bandeja-ppal', 'confirmarbp', fileId)
                        Swal.fire("Se ha verificado el Documento!", "", "success");
                    }
                });
            })
            //no confirmar
            Livewire.on('noconfirmar', fileId => {
                Swal.fire({
                    title: "Guardar los cambios?",
                    allowOutsideClick: false,
                    confirmButtonText: "Aceptar",
                    icon: "info",

                    }).then((result) => {
                    /* Read more about isConfirmed, isDenied below */
                    if (result.isConfirmed) {
                        Livewire.emitTo('bandeja-ppal', 'noconfirmar', fileId)
                        Swal.fire("No se ha verificado el Documento!", "", "success");
                    }
                });
            })
            //fichero no existe
            Livewire.on('noexistFile', (fileName) => {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    allowOutsideClick: false,
                    text: fileName+" no existe!",

                });
            })
        </script>
        <Script>
            $(document).ready(function() {

            // ...

            // Enable Bootstrap tooltips on page load
            $('[data-toggle="tooltip"]').tooltip();

            // Ensure Livewire updates re-instantiate tooltips
            if (typeof window.Livewire !== 'undefined') {
            window.Livewire.hook('message.processed', (message, component) => {
                $('[data-toggle="tooltip"]').tooltip('dispose').tooltip();
            });
            }

            });
        </Script>
    @endpush

</div>

