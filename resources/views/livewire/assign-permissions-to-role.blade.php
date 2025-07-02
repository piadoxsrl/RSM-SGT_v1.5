<div class="table-responsive">
    <div wire:ignore>
        <table id="roles_data" class="table table-striped table-bordered table-hover">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">{{ __('Permission') }}</th> {{-- O Descripción --}}
                    <th scope="col">{{ __('Description') }}</th>
                    <th scope="col" class="text-center" style="width: 50px;">
                        <input type="checkbox"
                            wire:model.live="selectAllPermissions"
                            title="Seleccionar/Deseleccionar Todos">
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse ($permissions as $permission)
                    <tr wire:key="permission-{{ $permission->id }}">
                        <th scope="row">{{ $permission->id }}</th>
                        <td>{{ $permission->name }}</td> {{-- O description --}}
                         <td>{{ $permission->label }}</td> {{-- O description --}}
                        <td class="text-center">
                            <input type="checkbox"
                                value="{{ $permission->id }}"
                                wire:change="togglePermission({{ $permission->id }}, $event.target.checked)"
                                @checked(in_array($permission->id, $selectedPermissions))
                                title="Asignar/Quitar permiso {{ $permission->name }}">
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">No hay permisos definidos.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @push('js')

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener('open-modal-role-edit', function () {
                const modalroleeditopen = new bootstrap.Modal(document.getElementById('roleEditModal'));
                modalroleeditopen.show();
            });
            document.addEventListener('open-modal-role-delete', function () {
                const modalroledeleteopen = new bootstrap.Modal(document.getElementById('roleDeleteModal'));
                modalroledeleteopen.show();
            });
            document.addEventListener('open-modal-role-permissions', function () {
                const modalrolepermissionsopen = new bootstrap.Modal(document.getElementById('roleAssingPermissionsModal'));
                modalrolepermissionsopen.show();
            });
            document.addEventListener('open-modal-role-users', function () {
                const modalroleusersopen = new bootstrap.Modal(document.getElementById('roleAssingUsersModal'));
                modalroleusersopen.show();
            });
            window.addEventListener('close-modal', () => {
                const modal = new bootstrap.Modal(document.getElementById('roleRegistrationModal'));
                modal.hide();
                const modal1 = new bootstrap.Modal(document.getElementById('roleEditModal'));
                modal1.hide();
                const modal2 = new bootstrap.Modal(document.getElementById('roleDeleteModal'));
                modal2.hide();
                const modal3 = new bootstrap.Modal(document.getElementById('roleAssingPermissionsModal'));
                modal3.hide();
                const modal4 = new bootstrap.Modal(document.getElementById('roleAssingUsersModal'));
                modal4.hide();
            });
        </script>
        <script>
            function showAlert(data) {
                try {
                    const parsedData = JSON.parse(data)
                    Swal.fire({
                        title: parsedData.title || '{{ __('Default Title') }}',
                        text: parsedData.text || 'Default text',
                        icon: parsedData.icon || 'info',
                        confirmButtonText: parsedData.confirmButtonText || 'Aceptar',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Livewire.dispatch('processAfterSwal');
                        }
                    });

                } catch (error) {
                    console.error("Error mostrando el SweetAlert:", error);
                }
            }

            document.addEventListener('DOMContentLoaded', () => {
                Livewire.on('role_alert', (data) => {
                    showAlert(data);
                });
            });

        </script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Inicializa los tooltips cuando la página se carga
                const tooltipElements = document.querySelectorAll('[data-bs-toggle="tooltip"]');
                tooltipElements.forEach(function (element) {
                    new bootstrap.Tooltip(element);
                });

                // Asegúrate de que los tooltips se reconfiguren después de cada actualización de Livewire
                if (typeof window.Livewire !== 'undefined') {
                    window.Livewire.hook('message.processed', function() {
                        const tooltipElements = document.querySelectorAll('[data-bs-toggle="tooltip"]');
                        tooltipElements.forEach(function (element) {
                            new bootstrap.Tooltip(element); // Asegura que los tooltips sean reactivados
                        });
                    });
                }
            });
        </script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                iniciarDataTable();
            });

            function iniciarDataTable() {
                if ($.fn.DataTable.isDataTable('#roles_data')) {
                    $('#roles_data').DataTable().destroy();
                }

                $('#roles_data').DataTable({
                    lengthMenu: [[10, 30, 50, 100, 200], [10, 30, 50, 100, 200]],
                    paging: true,
                    searching: true,
                    ordering: true,
                    info: true,
                    autoWidth: false,
                    responsive: true,
                    stateSave: true,
                    language: {
                        url: "{{ asset('assets/dash/dist/extra-libs/DataTables/es-cu.json') }}"
                    }
                });
            }

            Livewire.on('refreshDataTable', () => {
                iniciarDataTable();
            });
        </script>
    @endpush
</div>

