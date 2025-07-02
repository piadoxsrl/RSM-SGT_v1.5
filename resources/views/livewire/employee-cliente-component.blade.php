<div>
    <div class="mb-6">
        <label for="selectedDate" class="form-label"><h5 class="mb-2 text-lg font-bold">Seleccionar Fecha:</h5></label>
        <div class="col-md-6 col-lg-4">
            <input
                type="date"
                id="selectedDate"
                wire:model.live="selectedDate"
                class="form-control"
            >
            @error('selectedDate') <div class="mt-1 text-danger">{{ $message }}</div> @enderror
        </div>
    </div>
    </br>
    <h3 class="mb-2 text-lg font-bold">Empleados afectados al servicio - {{ $employees->count() }}</h3>
    @if ($employees->isEmpty())
        <div class="mb-8 text-center text-gray-500">
            <p>No hay empleados en esta categoría para la fecha seleccionada.</p>
        </div>
    @else
        <div class="mb-8 overflow-x-auto"> {{-- Contenedor para scroll horizontal en móviles --}}
            <table id="table_employees_active" class="table w-full table-striped table-bordered">
                <thead>
                    <tr>
                        <th class="text-uppercase">ID</th>
                        <th class="text-uppercase">Nombre</th>
                        <th class="text-uppercase">Apellidos</th>
                        <th class="text-uppercase">Empresa</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employees as $employee)
                        <tr>
                            <td>{{$employee->id_empl}}</td>
                            <td>{{$employee->nombre}}</td>
                            <td>{{$employee->apellido}}</td>
                            <td>{{$employee->razon}}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <hr class="my-6"> {{-- Separador visual --}}
    </br>
    {{-- Segunda Tabla: Empleados con egreso definido (o futura) --}}
    <h3 class="mb-2 text-lg font-bold">Empleados Egresados - {{ $employeese->count() }}</h3>
    @if ($employeese->isEmpty())
        <div class="mb-8 text-center text-gray-500">
            <p>No hay empleados en esta categoría para la fecha seleccionada.</p>
        </div>
    @else
        <div class="overflow-x-auto"> {{-- Contenedor para scroll horizontal en móviles --}}
            <table id="table_employees_egreso" class="table w-full table-striped table-bordered">
                <thead>
                    <tr>
                        <th class="text-uppercase">ID</th>
                        <th class="text-uppercase">Nombre</th>
                        <th class="text-uppercase">Apellidos</th>
                        <th class="text-uppercase">Empresa</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employeese as $employee) {{-- Iteramos sobre la segunda colección --}}
                        <tr>
                            <td>{{$employee->id_empl}}</td>
                            <td>{{$employee->nombre}}</td>
                            <td>{{$employee->apellido}}</td>
                            <td>{{$employee->razon}}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @push('js')
        <script>
            // Asegúrate de que jQuery y DataTables estén cargados globalmente ANTES de este script.
            // Si no lo están, podrías tener que incluirlos en tu layout principal.

            // Variables globales para almacenar las instancias de DataTables
            let dataTableInstanceActive = null;
            let dataTableInstanceEgreso = null;

            function initializeDataTables() {
                // Destruye la instancia de la tabla de empleados activos si ya existe
                if (dataTableInstanceActive !== null) {
                    dataTableInstanceActive.destroy();
                    dataTableInstanceActive = null;
                }

                // Destruye la instancia de la tabla de empleados con egreso si ya existe
                if (dataTableInstanceEgreso !== null) {
                    dataTableInstanceEgreso.destroy();
                    dataTableInstanceEgreso = null;
                }

                // Inicializa la tabla de empleados activos si existe en el DOM
                if ($('#table_employees_active').length) {
                    dataTableInstanceActive = $('#table_employees_active').DataTable({
                        "lengthMenu": [[10, 30, 50, 100, 200], [10, 30, 50, 100, 200]],
                        "paging": true,
                        "searching": true,
                        "ordering": true,
                        "info": true,
                        "autoWidth": false,
                        "responsive": true,
                        stateSave: true, // Esto puede causar problemas si la estructura de la tabla cambia mucho
                        language: {
                            url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}"
                        }
                    });
                }

                // Inicializa la tabla de empleados con egreso si existe en el DOM
                if ($('#table_employees_egreso').length) {
                    dataTableInstanceEgreso = $('#table_employees_egreso').DataTable({
                        "lengthMenu": [[10, 30, 50, 100, 200], [10, 30, 50, 100, 200]],
                        "paging": true,
                        "searching": true,
                        "ordering": true,
                        "info": true,
                        "autoWidth": false,
                        "responsive": true,
                        stateSave: true,
                        language: {
                            url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}"
                        }
                    });
                }
            }

            // Inicializa DataTables cuando el DOM está listo por primera vez
            $(document).ready(function() {
                $('[data-toggle="tooltip"]').tooltip();
                initializeDataTables();
            });

            // Escucha el evento de Livewire para reinicializar ambas tablas DataTables
            Livewire.on('tables-updated', () => {
                console.log('Evento tables-updated recibido en JS.'); // <-- Añade esto
                setTimeout(() => {
                    console.log('Intentando inicializar DataTables...'); // <-- Y esto
                    initializeDataTables();
                }, 500); // Prueba con un valor más alto como 300
            });
        </script>
    @endpush
</div>
