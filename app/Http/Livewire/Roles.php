<?php

namespace App\Http\Livewire;

use App\Mail\MessageExceptionSystem;
use Livewire\Component;
use App\Models\Role;
use Illuminate\Support\Carbon;
use App\Models\Security;
use Illuminate\Mail\SentMessage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class Roles extends Component
{
    public $user_id, $rol, $edit_rol_id, $rol_restaurar_id, $rol_delete_id, $name, $label, $edit_rol_name;

    protected $listeners = [
        'reviewSectionRefresh' => '$refresh',
    ];
    protected $rules = [
        'name' => 'required|min:3|max:30|unique:App\Models\Role,name|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'label' => 'required|min:3|max:30|unique:App\Models\Role,label|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
    ];
    protected $rulesnom = [
        'name' => 'required|min:3|max:30|unique:App\Models\Role,name|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'label' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
    ];
    protected $rulelabel = [
        'name' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'label' => 'required|min:3|max:30|unique:App\Models\Role,label|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
    ];

    protected $message = [
        'name.required' => 'Campo Nombre es requerido.',
        'name.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
        'name.unique' => 'El Nombre de rol ya existe.',
        'label.required' => 'Campo Descripción es requerido.',
        'label.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
        'label.unique' => 'El Descripción de rol ya existe.',
    ];

    public function cleanVars()
    {
        $this->name = null;
        $this->label = null;
    }

    public function updated($fields)
    {
        $message = [
            'name.required' => 'Campo Nombre es requerido.',
            'name.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
            'name.unique' => 'El Nombre de rol ya existe.',
            'label.required' => 'Campo Descripción es requerido.',
            'label.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
            'label.unique' => 'El Descripción de rol ya existe.',
        ];
        $this->validateOnly($fields, [
            'name' => 'required|min:3|max:30|unique:App\Models\Role,name|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
            'label' => 'required|min:3|max:30|unique:App\Models\Role,label|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
        ], $message);
    }

    public function render()
    {
        if (auth()->check()) {

            if (session('user_main_role_id') <= 5) {

                $date = Carbon::now();
                $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
                session(['hoy' => $hoy]);
                if (session('user_main_role_id') == 1) {

                    $data = Role::withTrashed()->get();
                    return view('livewire.roles', ['roles'=>$data])->layout('livewire.layouts.base');
                } else {

                    $data = Role::withTrashed()
                                ->where('id', '!=', 1)
                                ->get();
                    return view('livewire.roles', ['roles'=>$data])->layout('livewire.layouts.base');
                }
            }
            else {

                Log::warning('Error 403. '. Auth::user()->name.' No es Administrador.');
                return view('errors.403');
            }
        }
        else {

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador Roles.');
            return redirect()->to('/');
        }
    }

    //Registrar Rol
    public function storeRolData()
    {
        $data = [
            $this->name,
            $this->label
        ];
        $this->validate($this->rules, $this->message, $data);
        try{
            DB::beginTransaction();
            Role::create( [
                'name' =>  $this->name,
                'label' =>  $this->label,
            ]);
            $date = Carbon::now();
            $id_user = Auth::user()->id;
            $fecha = $date->format('Y-m-d');
            $hora = $date->format('h:i:s');
            $oper = 'REGISTRAR';
            $modulo = 'ROLES';
            $descrip = 'Se ha creado el Rol: '. mb_strtoupper($this->name) .'';
            Security::create( [
                'id_user' =>  $id_user,
                'fecha' => $fecha,
                'hora' => $hora,
                'operacion' => $oper,
                'modulo' => $modulo,
                'descrip' =>  $descrip,
            ]);
            DB::commit();
            Log::info('Se ha creado el Rol: '. mb_strtoupper($this->name) .'',
            [
                'módulo' => 'ROLES',
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('message', 'Nuevo Rol '. mb_strtoupper($this->name) .' ha sido registrado correctamente !!!');
            /* Transaction successful. */
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 1: (Roles). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'code' =>  $e->getCode(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('messaged', 'Error # 1: (Roles). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 1: (Roles). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage()
            );
            $emailexception = 'regis.cacerest@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
            /* Transaction failed. */
        }
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal-rol');
        return redirect()->to('/roles');
    }
    public function crearrol()
    {
        $this->resetValidation();
        $this->cleanVars();
        $this->dispatchBrowserEvent('show-crear-rol-modal');
    }
    public function cancelcrear()
    {
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal-rol');
        return redirect()->to('/roles');
    }
    //Fin crear Rol

    //Editar Rol
    public function editRol($id)
    {
        $rol = Role::where('id', $id)->first();
        $this->edit_rol_id = $rol->id;
        $this->edit_rol_name = $rol->name;
        $this->name = $rol->name;
        $this->label = $rol->label;
        $this->dispatchBrowserEvent('show-edit-rol-modal');
    }

    public function editRolData()
    {
        try{
            DB::beginTransaction();
            $rol = Role::where('id', $this->edit_rol_id)->first();
            $date = Carbon::now();
            $id_user = Auth::user()->id;
            $fecha = $date->format('Y-m-d');
            $hora = $date->format('h:i:s');
            $oper = 'UPDATE';
            $modulo = 'ROLES';
            $descrip = 'ACTUALIZADO Rol: '. $rol->name .' -> '.$this->name.' - Descripción: '. $rol->label .' -> '.$this->label.'';
            if ($rol->name === $this->name) {

                if ($rol->label === $this->label) {

                    session()->flash('message', 'No se han cambiado datos en Rol '. mb_strtoupper($this->name) .' !!!');
                }
                else {

                    $this->validate($this->rulelabel, $this->message);
                    $rol->label = $this->label;
                    session()->flash('message', 'Se ha actualizado correctamente el label del Rol '. mb_strtoupper($this->name) .' !!!');
                }
            }
            else {

                if ($rol->label === $this->label) {

                    $this->validate($this->rulesnom, $this->message);
                    $rol->name = $this->name;
                    session()->flash('message', 'Se ha actualizado correctamente el nombre del Rol '. mb_strtoupper($this->name) .'!!!');
                }
                else {

                    $this->validate($this->rules, $this->message);
                    $rol->name = $this->name;
                    $rol->label = $this->label;
                    session()->flash('message', 'Se ha actualizado correctamente el nombre, Descripción del Rol '. mb_strtoupper($this->name) .'!!!');
                }
            }
            Security::create( [
                'id_user' =>  $id_user,
                'fecha' => $fecha,
                'hora' => $hora,
                'operacion' => $oper,
                'modulo' => $modulo,
                'descrip' =>  $descrip,
            ]);
            $rol->save();
            DB::commit();
            Log::info('ACTUALIZADO Rol: '. $rol->name .' -> '.$this->name.' - Descripción: '. $rol->label .' -> '.$this->label.'',
            [
                'módulo' => 'ROLES',
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            /* Transaction successful. */
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 2: (Roles). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'code' =>  $e->getCode(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('messaged', 'Error # 2: (Roles). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 2: (Roles). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage()
            );
            $emailexception = 'regis.cacerest@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
            /* Transaction failed. */
        }
        $this->resetInputs();
        $this->dispatchBrowserEvent('close-modal_rol');
        return redirect()->to('/roles');
    }

    public function close_edit_rol()
    {
        $this->resetValidation();
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_rol');
        $this->emit('reviewSectionRefresh');
        return redirect()->to('/roles');
    }

    public function resetInputs()
    {
        $this->name = '';
        $this->label = '';
    }
    //Fin Editar

    //Borrar Rol
    //Delete Confirmation
    public function deleteConfirmation($id)
    {
        $this->rol_delete_id = $id;
        $this->dispatchBrowserEvent('show-deleterol-confirmation-modal');
    }

    public function delete()
    {
        try{
            DB::beginTransaction();
            $rol = Role::where('id', $this->rol_delete_id)->first();
            $date = Carbon::now();
            $id_user = Auth::user()->id;
            $fecha = $date->format('Y-m-d');
            $hora = $date->format('h:i:s');
            $oper = 'DELETE';
            $modulo = 'ROLES';
            $descrip = 'Se ha borrado Rol: '. mb_strtoupper($rol->name) .'';

            $existe = DB::table('role_user')->where('role_id', $this->rol_delete_id)->exists();
            if ($existe) {
                session()->flash('messaged', 'Existen usuarios con este Rol '. mb_strtoupper($this->name) .', no puede borrarse. !!!');
            }
            else{
                $rol->delete();
                Security::create( [
                    'id_user' =>  $id_user,
                    'fecha' => $fecha,
                    'hora' => $hora,
                    'operacion' => $oper,
                    'modulo' => $modulo,
                    'descrip' =>  $descrip,
                ]);
                session()->flash('message', 'Rol '. mb_strtoupper($rol->name) .' Borrado Correctamente.');
            }
            DB::commit();
            Log::info('Se ha borrado Rol: '. $rol->name .'',
                [
                    'módulo' => 'ROLES',
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);

            /* Transaction successful. */
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 3: (Roles). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'code' =>  $e->getCode(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('messaged', 'Error # 3: (Roles). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 3: (Roles). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage()
            );
            $emailexception = 'regis.cacerest@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
            /* Transaction failed. */
        }

        $this->dispatchBrowserEvent('close-modal_rol');
        $this->rol_delete_id = '';
        return redirect()->to('/roles');
    }

    public function cancel()
    {
        $this->rol_delete_id = '';
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_rol');
        return redirect()->to('/roles');
    }

    //Restaurar Rol
    public function restaurarConfirmation($id)
    {
        $this->rol_restaurar_id = $id; //usuario id
        $this->dispatchBrowserEvent('show-restaurarrol-confirmation-modal');
    }

    public function restaurar()
    {
        try{
            DB::beginTransaction();
            $rol = Role::withTrashed()
                ->where('id', $this->rol_restaurar_id)->first();
            $date = Carbon::now();
            $id_user = Auth::user()->id;
            $fecha = $date->format('Y-m-d');
            $hora = $date->format('h:i:s');
            $oper = 'RESTAURAR';
            $modulo = 'ROLES';
            $descrip = 'Se ha restaurado Rol: '. $rol->name .'';
            $rol->restore();
            Security::create( [
                'id_user' =>  $id_user,
                'fecha' => $fecha,
                'hora' => $hora,
                'operacion' => $oper,
                'modulo' => $modulo,
                'descrip' =>  $descrip,
            ]);
            DB::commit();
            Log::info('Se ha restaurado Rol: '. $rol->name .'',
            [
                'módulo' => 'ROLES',
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('message', 'Rol '. mb_strtoupper($rol->name) .' Restaurado Correctamente.');
            /* Transaction successful. */
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 4: (Roles). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'code' =>  $e->getCode(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('messaged', 'Error # 4: (Roles). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 4: (Roles). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage()
            );
            $emailexception = 'regis.cacerest@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
            /* Transaction failed. */
        }

        $this->dispatchBrowserEvent('close-modal_rol');
        $this->rol_restaurar_id = '';
        return redirect()->to('/roles');
    }

    public function canceli()
    {
        $this->rol_restaurar_id = '';
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_rol');
        return redirect()->to('/roles');
    }

    //Fin Restaurar Rol

    public function asignarRolesUsers($id)
    {
        return redirect()->route('rolesassignusers', ['id' => $id]);
    }

    public function asignarRolesPermissions($id)
    {
        return redirect()->route('rolesassignpermissions', ['id' => $id]);
    }
}
