<?php

namespace App\Http\Livewire;

use App\Models\Permission;
use App\Models\Role;
use App\Models\Security;
use Livewire\Component;
use App\Mail\MessageExceptionSystem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Throwable;

class AssignPermissionsToRole extends Component
{
    public $roleId;
    public $role;
    public $name;
    public $permissions;
    public $selectedPermissions = [];
    public $selectAllPermissions = false;

    public function mount($roleId)
    {
        try {
            $this->roleId = $roleId;
            $this->role = Role::findOrFail($roleId);
            $this->name = $this->role->name;

            $this->loadPermissions();
            $this->loadSelectedPermissions();
            $this->updateSelectAllPermissionsState();

        } catch (Throwable $e) {
            // Usa códigos de error distintos si quieres (ej, 70xx, 80xx)
            $redirect = $this->handleException($e, 70, 'RoleAssignPermissionsComponent::mount');
        }
    }

    protected function loadPermissions()
    {
        $this->permissions = Permission::orderBy('id')->get();
    }

    protected function loadSelectedPermissions()
    {
        $this->selectedPermissions = $this->role->permissions()
                                         ->pluck('permissions.id')
                                         ->toArray();
    }

    protected function updateSelectAllPermissionsState()
    {
        if ($this->permissions && $this->permissions->count() > 0) {
            $this->selectAllPermissions = count($this->selectedPermissions) === $this->permissions->count();
        } else {
            $this->selectAllPermissions = false;
        }
    }

    public function updatedSelectAllPermissions($value)
    {
        DB::beginTransaction(); // Iniciar transacción aquí
        try {
            $allPermissionIds = $this->permissions->pluck('id')->toArray();

            if ($value) {
                $this->role->permissions()->syncWithoutDetaching($allPermissionIds); // syncWithoutDetaching es seguro
                $this->selectedPermissions = $allPermissionIds; // Actualizar estado local
                $this->logSecurityAction("Se asignaron todos los permisos disponibles al Rol: {$this->name}");
            } else {
                 $currentlyAssigned = $this->role->permissions()->pluck('permissions.id')->toArray(); // Re-consultar por si acaso
                 $this->role->permissions()->detach($currentlyAssigned);
                 $this->selectedPermissions = []; // Actualizar estado local
                 $this->logSecurityAction("Se desasignaron todos los permisos del Rol: {$this->name}");
            }

            DB::commit();
            $this->updateSelectAllPermissionsState();
            return redirect()->to('/rolesassignpermissions/' . $this->roleId);

        } catch (Throwable $e) {
            $this->handleException($e, 80, 'RoleAssignPermissionsComponent::updatedSelectAllPermissions');
            $this->loadSelectedPermissions();
            $this->updateSelectAllPermissionsState();
        }
    }

    public function togglePermission($permissionId, $isChecked)
    {
        DB::beginTransaction();
        try {
             $permission = Permission::find($permissionId);
             if (!$permission) throw new \Exception("Permiso no encontrado con ID: {$permissionId}");

            if ($isChecked) {
                $this->role->permissions()->syncWithoutDetaching([$permissionId]);
                $this->logSecurityAction("Se asignó el permiso: '{$permission->name}' al Rol: {$this->name}");
            } else {
                $this->role->permissions()->detach($permissionId);
                $this->logSecurityAction("Se desasignó el permiso: '{$permission->name}' del Rol: {$this->name}");
            }

            DB::commit();
            $this->loadSelectedPermissions();
            $this->updateSelectAllPermissionsState();
            $this->emit('refreshDataTable');

        } catch (Throwable $e) {
             $this->handleException($e, 90, 'RoleAssignPermissionsComponent::togglePermission');
             $this->loadSelectedPermissions();
             $this->updateSelectAllPermissionsState();
        }
    }

    protected function logSecurityAction(string $description) {
         Security::create([
             'user_id'   => Auth::id(),
             'fecha'     => now()->format('Y-m-d'),
             'hora'      => now()->format('H:i:s'),
             'operacion' => 'UPDATE',
             'modulo'    => 'ROLES',
             'descrip'   => $description,
         ]);
         Log::info($description, [
             'módulo' => 'ROLES',
             'role_id' => $this->roleId,
             'role_name' => $this->name,
             'user_id' => Auth::id(),
             'user_name' => optional(Auth::user())->name
         ]);
    }

    protected function handleException(Throwable $e, string $errorCodePrefix, string $methodName)
    {
        DB::rollBack();

        $errorType = ($e instanceof QueryException) ? 'QueryException' : 'Throwable';
        $logMethod = ($e instanceof QueryException) ? 'error' : 'critical';
        $errorNumber = ($e instanceof QueryException) ? '01' : '02';
        $errorCode = "#{$errorCodePrefix}0{$errorNumber}";
        $errorMessageBase = "Error {$errorCode}: ({$methodName}). Ha ocurrido un error inesperado";
        $user = Auth::user();

        $logContext = [
            'error' => $e->getMessage(),
            'code' => $e->getCode(),
            'user_id' => $user->id ?? null,
            'user_name' => $user->name ?? 'N/A',
            'role_id' => $this->roleId ?? 'N/A',
            'role_name' => $this->name ?? 'N/A',
        ];

        $dataexception = [
            'code'      => $e->getCode(),
            'error'     => "{$errorMessageBase}, no se han guardado los datos, debe notificar al Administrador del Sistema.",
            'message'   => $e->getMessage(),
            'user_id'   => $user->id ?? null,
            'user_name' => $user->name ?? 'N/A',
        ];

        if ($e instanceof QueryException) {
            $logContext['sql'] = $e->getSql();
            $logContext['bindings'] = $e->getBindings();
            $dataexception['sql'] = $e->getSql();
            $dataexception['bindings'] = $e->getBindings();
        } else {
            $logContext['file'] = $e->getFile();
            $logContext['line'] = $e->getLine();
        }

        Log::$logMethod($errorMessageBase, $logContext);
        session()->flash('error', $dataexception['error']);

        try {
            $emailexception = 'piadoxsrl@gmail.com';
            if (!empty($emailexception)) {
                 Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception));
             }
        } catch (Throwable $mailError) {
             Log::error("Error enviando correo de notificación de excepción: " . $mailError->getMessage());
        }

        return null;
    }

    public function render()
    {
        return view('livewire.assign-permissions-to-role');
    }
}