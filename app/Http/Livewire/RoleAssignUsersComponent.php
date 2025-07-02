<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use App\Mail\MessageExceptionSystem;
use App\Models\User;
use App\Models\Security;
use App\Models\Role;
use Illuminate\Mail\SentMessage;
use Illuminate\Database\QueryException;
use Throwable;

class RoleAssignUsersComponent extends Component
{
    public $roleId;
    public $role;
    public $tipo;
    public $name;
    public $users;
    public $selectedUsers = [];
    public $selectAllUsers = false;

    public function mount($roleId, $tipo)
    {
        try {
            $this->roleId = $roleId;
            $this->role = Role::findOrFail($roleId);
            $this->name = $this->role->name;

            $this->loadUsers();
            $this->loadSelectedUsers();
            $this->updateSelectAllUsersState();

        } catch (Throwable $e) {
            $redirect = $this->handleException($e, 70, 'RoleAssignUsersComponent::mount');
        }
    }

    protected function loadUsers()
    {
        $id_role = $this->roleId;
        $this->users = User::withoutTrashed()
            ->whereHas('empresa', function (Builder $query) {
                $query->where('empresas.tipo', $this->tipo);
            })
            ->where(function (Builder $query) use ($id_role) {
                $query->whereDoesntHave('roles')
                    ->orWhereHas('roles', function (Builder $q) use ($id_role) {
                        $q->where('roles.id', $id_role);
                    });
            })
            ->where('users.id', '!=', 476)
            ->get();
    }

    protected function loadSelectedUsers()
    {
        $id_role = $this->roleId;
        $this->selectedUsers = User::whereHas('roles', function ($q) use ($id_role) {
                $q->where('roles.id', $id_role);
            })->pluck('users.id')->toArray();
    }

    protected function updateSelectAllusersState()
    {
        if ($this->users && $this->users->count() > 0) {
            $this->selectAllUsers = !empty($this->users) && count($this->selectedUsers) === $this->users->count();
        } else {
            $this->selectAllUsers = false;
        }
    }

    public function updatedSelectAllusers($value)
    {
        DB::beginTransaction();
        try {
            $allUserIds = $this->users->pluck('id')->toArray();

            if ($value) {

                $this->role->users()->syncWithoutDetaching($allUserIds);
                $this->selectedUsers = $allUserIds;
                $this->logSecurityAction("Se asignaron todos los usuarios disponibles al Rol: {$this->name}");
            } else {
                 $currentlyAssigned = $this->role->users()->pluck('users.id')->toArray();
                 $this->role->users()->detach($currentlyAssigned);
                 $this->selectedUsers = [];
                 $this->logSecurityAction("Se desasignaron todos los usuarios del Rol: {$this->name}");
            }

            DB::commit();
            $this->updateSelectAllUsersState();
            return redirect()->to('/rolesassignusers/' . $this->roleId);

        } catch (Throwable $e) {
            $this->handleException($e, 80, 'RoleAssignUsersComponent::updatedSelectAllusers');
            $this->loadSelectedusers();
            $this->updateSelectAllusersState();
        }
    }

    public function toggleUser($userId, $isChecked)
    {
        DB::beginTransaction();
        try {
             $user = User::find($userId);
             if (!$user) throw new \Exception("Usuario no encontrado con ID: {$userId}");

            if ($isChecked) {
                $this->role->users()->syncWithoutDetaching([$userId]);
                $this->logSecurityAction("Se asignó el permiso: '{$user->name}' al Rol: {$this->name}");
            } else {
                $this->role->users()->detach($userId);
                $this->logSecurityAction("Se desasignó el permiso: '{$user->name}' del Rol: {$this->name}");
            }

            DB::commit();
            $this->loadSelectedusers();
            $this->updateSelectAllusersState();
            $this->emit('refreshDataTable');

        } catch (Throwable $e) {
             $this->handleException($e, 90, 'RoleAssignUsersComponent::togglePermission');
             $this->loadSelectedusers();
             $this->updateSelectAllusersState();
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
        return view('livewire.role-assign-users-component');
    }
}