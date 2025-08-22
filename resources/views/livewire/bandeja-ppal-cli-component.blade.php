<div>
    @hasPermission('main_tray.view')
        <form wire:submit.prevent="DocumentData">
            @csrf

            <!-- Empresa Tercerizada -->
            <div class="form-group row align-items-center">
                <label for="tercerizada" class="col-3"><dt>Empresa Tercerizada:</dt></label>
                <div class="col-6">
                    <input type="text" wire:model.debounce.300ms="searchTerm"
                        placeholder="Buscar empresa tercerizada..."
                        class="mb-2 form-control">

                    <select name="empresat" id="empresat" wire:model.lazy="empresat"
                        class="form-select">
                        <option value="">Seleccionar Empresa Tercerizada</option>
                        @foreach ($empresast as $empresat)
                            <option value="{{ $empresat->id }}">{{ $empresat->razon }}</option>
                        @endforeach
                    </select>
                    @error('empresat')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            @if($mostrarD == 1)
                <!-- Período Control -->
                <div class="form-group row align-items-center">
                    <label for="periodo" class="col-3 d-flex align-items-center">
                        <dt>Período Control:</dt>&nbsp;
                        <div class="ayuda-contenedor">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="16" height="16" fill="white"
                                class="ml-2 bi bi-exclamation-circle-fill"
                                viewBox="0 0 16 16"
                                style="background-color:#007bff; border-radius:50%; padding:2px; cursor:pointer;">
                                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM7.002 11a1 1 0 1 0 2 0 1 1 0 0 0-2 0zm.93-6.481-.082 3.993a.552.552 0 0 0 1.104 0l-.082-3.993a.552.552 0 0 0-1.04 0z"/>
                            </svg>
                            <span class="ayuda-mensaje">
                               El Período de Control permite elegir un rango de informes. Se incluyen todos los documentos cargados desde el informe inicial seleccionado hasta el informe final elegido.
                            </span>
                        </div>
                    </label>
                    <div class="col-3" wire:ignore>
                        <input type="text" autocomplete="off" class="form-control"
                            id="fechaInicio" wire:model.lazy="fechaInicio"
                            placeholder="MM-YYYY" required readonly>
                        <small class="form-text text-muted"><dt>Fecha Inicio</dt></small>
                    </div>
                    <div class="col-3" wire:ignore>
                        <input type="text" autocomplete="off" class="form-control"
                            id="fechaFin" wire:model.lazy="fechaFin"
                            placeholder="MM-YYYY" required readonly>
                        <small class="form-text text-muted"><dt>Fecha Final</dt></small>
                    </div>
                </div>

                <!-- Período carga de documentos -->
                <div class="form-group row align-items-center">
                    <label for="periodoT" class="col-3 d-flex align-items-center">
                        <dt>Período Carga de Documentos:</dt>&nbsp;
                        <div class="ayuda-contenedor">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="16" height="16" fill="white"
                                class="ml-2 bi bi-exclamation-circle-fill"
                                viewBox="0 0 16 16"
                                style="background-color:#007bff; border-radius:50%; padding:2px; cursor:pointer;">
                                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM7.002 11a1 1 0 1 0 2 0 1 1 0 0 0-2 0zm.93-6.481-.082 3.993a.552.552 0 0 0 1.104 0l-.082-3.993a.552.552 0 0 0-1.04 0z"/>
                            </svg>
                            <span class="ayuda-mensaje">
                                El Período de Carga de Documentos define el rango de fechas en que los documentos fueron cargados, sin importar a qué mes de control correspondan.
                            </span>
                        </div>
                    </label>
                    <div class="col-3" wire:ignore>
                        <input type="text" autocomplete="off" class="form-control"
                            id="fechaInicioT" wire:model.lazy="fechaInicioT"
                            placeholder="DD-MM-YYYY" required readonly>
                        <small class="form-text text-muted"><dt>Fecha Inicio</dt></small>
                    </div>
                    <div class="col-3" wire:ignore>
                        <input type="text" autocomplete="off" class="form-control"
                            id="fechaFinT" wire:model.lazy="fechaFinT"
                            placeholder="DD-MM-YYYY" required readonly>
                        <small class="form-text text-muted"><dt>Fecha Final</dt></small>
                    </div>
                </div>

                <!-- Tipo de Documento -->
                @if ($mostrarTipo == 1)
                    <div class="form-group row align-items-center" wire:ignore>
                        <label for="tipodoc" class="col-3"><dt>Tipo de Documento:</dt></label>
                        <div class="col-6">
                            <select name="tipodoc" id="tipodoc" wire:model.lazy="tipodoc" class="form-select">
                                <option value="">Seleccionar Tipo Documento</option>
                                <option value="1">Todos</option>
                                @foreach ($tipo_docs as $tipo_doc)
                                    <option value="{{ $tipo_doc->id_tipo_doc }}">{{ $tipo_doc->tipo_documento }}</option>
                                @endforeach
                            </select>
                            @error('tipodoc')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                @endif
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

                                                        @endif
                                                        @if ($documento->revisado == 1)
                                                            @hasPermission('main_tray.view')
                                                                <a href="/storage/{{$documento->id}}.{{$documento->extension}}" target="_blank"><button class="mdi mdi-book-open-variant text-info" data-toggle="tooltip" data-placement="top" title="Ver"></button></a>
                                                            @endhasPermission

                                                        @endif
                                                        @if ($documento->revisado == 2)
                                                            @hasPermission('main_tray.view')
                                                                <a href="/storage/{{$documento->id}}.{{$documento->extension}}" target="_blank"><button class="mdi mdi-book-open-variant text-info" data-toggle="tooltip" data-placement="top" title="Ver"></button></a>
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
            @if($mostrar == 3)
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <strong>Bandeja Principal de Documentos por Transacciones.</strong>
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
                                            <th class="text-uppercase">ID</th>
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
                                        @if (count($documentosT) > 0)
                                            @foreach($documentosT as $documentoT)
                                                <tr>
                                                    <td>{{$documentoT->id_doc}}</td>
                                                    <td>{{$documentoT->mes}}/{{$documentoT->anio}}</td>
                                                    <td>{{$documentoT->fecha}}</td>
                                                    <td>{{$documentoT->razon_empresa}}</td>
                                                    <td>{{$documentoT->nombre_original}}</td>
                                                    <td>{{$documentoT->tipo_documento}}</td>
                                                    <td>
                                                        @if ($documentoT->revisado == 1) <span class="label label-success">VERIFICADO</span>
                                                        @elseif ($documentoT->revisado == 2) <span class="label label-warning">NO VERIFICADO</span>
                                                        @elseif ($documentoT->revisado == 3) <span class="label label-danger">ELIMINADO</span>
                                                        @else <span class="label label-info">REVISAR</span>
                                                        @endif
                                                    </td>
                                                    <td style="white-space: nowrap; display: table-cell;">
                                                        @if ($documentoT->revisado == 0)
                                                            @hasPermission('main_tray.view')
                                                                <a href="/storage/{{$documentoT->id_doc}}.{{$documentoT->extension}}" target="_blank"><button class="mdi mdi-book-open-variant text-info" data-toggle="tooltip" data-placement="top" title="Ver"></button></a>
                                                            @endhasPermission

                                                        @endif
                                                        @if ($documentoT->revisado == 1)
                                                            @hasPermission('main_tray.view')
                                                                <a href="/storage/{{$documentoT->id_doc}}.{{$documentoT->extension}}" target="_blank"><button class="mdi mdi-book-open-variant text-info" data-toggle="tooltip" data-placement="top" title="Ver"></button></a>
                                                            @endhasPermission

                                                        @endif
                                                        @if ($documentoT->revisado == 2)
                                                            @hasPermission('main_tray.view')
                                                                <a href="/storage/{{$documentoT->id_doc}}.{{$documentoT->extension}}" target="_blank"><button class="mdi mdi-book-open-variant text-info" data-toggle="tooltip" data-placement="top" title="Ver"></button></a>
                                                            @endhasPermission

                                                        @endif
                                                        @if ($documentoT->revisado == 3)

                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="7" style="text-align: center;"><small>No hay datos de Documentos por Transacciones </small></td>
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
        <script>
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
        </script>
        <script>
            document.addEventListener('livewire:load', function () {
                let pickerInicio, pickerFin, pickerInicioT, pickerFinT;

                initPickers();

                Livewire.hook('message.processed', () => {
                    initPickers();
                });

                function initPickers() {
                    // ================== RANGO MES-AÑO ==================
                    const inputInicio = document.getElementById('fechaInicio');
                    const inputFin = document.getElementById('fechaFin');

                    if (inputInicio && !inputInicio.dataset.hasPicker) {
                        pickerInicio = new Pikaday({
                            field: inputInicio,
                            format: 'MM-YYYY',
                            toString(date) {
                                date.setDate(1); // fuerza día 1 para formato MM-YYYY
                                const month = String(date.getMonth() + 1).padStart(2, '0');
                                const year = date.getFullYear();
                                return `${month}-${year}`;
                            },
                            onSelect(date) {
                                date.setDate(1);
                                this._o.field.value = this.toString(date);
                                inputFin.disabled = false; // habilitar fecha final
                                if (pickerFin) pickerFin.setMinDate(date);
                            }
                        });
                        inputInicio.dataset.hasPicker = true;

                        // Limpiar fecha fin si se borra inicio
                        inputInicio.addEventListener('input', () => {
                            if (!inputInicio.value) {
                                inputFin.value = '';
                                inputFin.disabled = true;
                            }
                        });
                    }

                    if (inputFin && !inputFin.dataset.hasPicker) {
                        inputFin.disabled = !inputInicio.value; // deshabilitado si no hay inicio
                        pickerFin = new Pikaday({
                            field: inputFin,
                            format: 'MM-YYYY',
                            toString(date) {
                                date.setDate(1);
                                const month = String(date.getMonth() + 1).padStart(2, '0');
                                const year = date.getFullYear();
                                return `${month}-${year}`;
                            },
                            onSelect(date) {
                                date.setDate(1);
                                this._o.field.value = this.toString(date);
                                if (pickerInicio && pickerInicio.getDate() && date < pickerInicio.getDate()) {
                                    alert("La fecha fin no puede ser anterior a la fecha inicio.");
                                    this._o.field.value = '';
                                }
                            }
                        });
                        inputFin.dataset.hasPicker = true;
                    }

                    // ================== RANGO DÍA-MES-AÑO ==================
                    const inputInicioT = document.getElementById('fechaInicioT');
                    const inputFinT = document.getElementById('fechaFinT');

                    if (inputInicioT && !inputInicioT.dataset.hasPicker) {
                        pickerInicioT = new Pikaday({
                            field: inputInicioT,
                            format: 'DD-MM-YYYY',
                            toString(date) {
                                const day = String(date.getDate()).padStart(2, '0');
                                const month = String(date.getMonth() + 1).padStart(2, '0');
                                const year = date.getFullYear();
                                return `${day}-${month}-${year}`;
                            },
                            onSelect(date) {
                                this._o.field.value = this.toString(date);
                                inputFinT.disabled = false;
                                if (pickerFinT) pickerFinT.setMinDate(date);
                            }
                        });
                        inputInicioT.dataset.hasPicker = true;

                        // Limpiar fecha finT si se borra inicioT
                        inputInicioT.addEventListener('input', () => {
                            if (!inputInicioT.value) {
                                inputFinT.value = '';
                                inputFinT.disabled = true;
                            }
                        });
                    }

                    if (inputFinT && !inputFinT.dataset.hasPicker) {
                        inputFinT.disabled = !inputInicioT.value; // deshabilitado si no hay inicioT
                        pickerFinT = new Pikaday({
                            field: inputFinT,
                            format: 'DD-MM-YYYY',
                            toString(date) {
                                const day = String(date.getDate()).padStart(2, '0');
                                const month = String(date.getMonth() + 1).padStart(2, '0');
                                const year = date.getFullYear();
                                return `${day}-${month}-${year}`;
                            },
                            onSelect(date) {
                                this._o.field.value = this.toString(date);
                                if (pickerInicioT && pickerInicioT.getDate() && date < pickerInicioT.getDate()) {
                                    alert("La fecha fin no puede ser anterior a la fecha inicio.");
                                    this._o.field.value = '';
                                }
                            }
                        });
                        inputFinT.dataset.hasPicker = true;
                    }
                }
            });
        </script>
    @endpush

</div>
