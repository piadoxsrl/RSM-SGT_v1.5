<?php

namespace App\Http\Livewire;

use App\Models\Role;
use App\Models\User;
use Livewire\Component;
use App\Models\Empresa;
use App\Models\Empresat;
use App\Models\Permiso;
use Illuminate\Support\Carbon;

use Illuminate\Support\Facades\Auth;

class Adminusers extends Component
{
    public $user_id, $name, $email, $rol, $usuario_incluir_id, $estado, $edit_usuario_id, $edit_usuario_name, $usuario_delete_id, $usuario_restaurar_id;
    public $role_id = null, $id_empresa = null;
    //public $roles = [];
    //public $empresas = [];

    protected $listeners = [
        'reviewSectionRefresh' => '$refresh',
    ];
    protected $rulesadd = [
        'name' => 'required|min:3|max:30|unique:App\Models\User,name|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'role_id' => 'required',
        'email' => 'required|email|min:3|max:30|unique:App\Models\User,email',
        'id_empresa' => 'required',
    ];
    protected $rulesname = [
        'name' => 'required|min:3|max:30|unique:App\Models\User,name|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'email' => 'required|email|min:3|max:30',
        'role_id' => 'required',
        'id_empresa' => 'required',
    ];
    protected $rulesedit = [
        'name' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'email' => 'required|min:3|max:30|email|unique:App\Models\User,email',
        'role_id' => 'required',
        'id_empresa' => 'required',
    ];
    protected $ruleseditmail = [
        'name' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'email' => 'required|email|min:3|max:30',
        'role_id' => 'required',
        'id_empresa' => 'required',
    ];
    protected $message = [
        'name.required' => 'Campo Nombre es requerido.',
        'name.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
        'name.unique' => 'El Nombre de usuario ya existe.',
        'email.required' => 'Campo Email es requerido.',
        'email.unique' => 'El Email ya existe.',
        'email.email' => 'Campo Email no tiene un formato establecido.',
        'role_id.required' => 'Campo Rol es requerido.',
        'id_empresa.required' => 'Campo Empresa es requerido.',
    ];
    public function cleanVars()
    {
        $this->name = null;
        $this->role_id = null;
        $this->email = null;
        $this->id_empresa = null;
    }

    //ValidateOnly
    public function updated($fields)
    {
        $message = [
            'name.required' => 'Campo Nombre es requerido.',
            'name.unique' => 'El Nombre de usuario ya existe.',
            'name.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
            'email.required' => 'Campo Email es requerido.',
            'email.unique' => 'El Email ya existe.',
            'email.email' => 'Campo Email no tiene un formato establecido.',
            'role_id.required' => 'Campo Rol es requerido.',
            'id_empresa.required' => 'Campo Empresa es requerido.',
        ];
        $this->validateOnly($fields, [
            'name' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
            'role_id' => 'required',
            'email' => 'required|min:3|max:30|email|unique:App\Models\User,email',
            'id_empresa' => 'required',
        ], $message);
    }

    //Render function
    public function render()
    {
        if (auth()->check()) {
            # code...
            if (Auth::user()->role_id == 0) {
                # code...
                $date = Carbon::now();
                $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
                session(['hoy' => $hoy]);
                $roles = Role::all();
                $empresasc = null;
                $empresas = Empresa::all();
                $empresats = Empresa::all()->where('tipo', 1);
                $empresacs = Empresa::all()->where('tipo', 0);
                $data = User::withTrashed()
                    ->join("roles", "users.role_id", "=", "roles.id")
                    ->join('empresas', 'empresas.id', '=', 'users.id_empresa')
                    ->select("users.*", "roles.id as idrol", "roles.nombre", "empresas.nombre as nombreemp")
                    ->orderby('users.id')
                    ->get();
                return view('livewire.adminusers', ['usuarios'=>$data, 'roles'=>$roles, 'empresas'=>$empresas, 'empresacs'=>$empresacs, 'empresats'=>$empresats])->layout('livewire.layouts.base');
            }
            else {
                # code...
                return view('error.403');
            }
        }
        else {
            # code...
            return view('/');
        }

    }
    //

    //Editar Usuario
    public function editUsuario($id)
    {
        $usuario = User::where('id', $id)->first();
        $permiso = Permiso::Where('id', $id)->get();
        $this->edit_usuario_id = $usuario->id;
        $this->edit_usuario_name = $usuario->name;
        $this->name =  mb_strtoupper($usuario->name);
        $this->email =  $usuario->email;
        $this->role_id =  $usuario->role_id;

        $this->id_empresa =  $usuario->id_empresa;
        if($usuario->estado == 1)
        {
            $this->estado = true;
        }
        else{
            $this->estado = false;
        }
        $this->dispatchBrowserEvent('show-edit-usuario-modal');
    }

    public function editUsuarioData()
    {
        $usuario = User::where('id', $this->edit_usuario_id)->first();
        if($this->estado){
            $estado = '1';
            $estadoa = 'ACTIVO';
        }
        else{
            $estado = '0';
            $estadoa = 'INACTIVO';
        }
        if($usuario->estado == 1){
            $estadoaa = 'ACTIVO';
        }
        else{
            $estadoaa = 'INACTIVO';
        }
        if($usuario->email === $this->email)
        {
            # code...
            $this->validate($this->ruleseditmail, $this->message);
            $usuario->name = mb_strtoupper($this->name);
            $usuario->email = $this->email;
            $usuario->id_empresa = $this->id_empresa;
            $usuario->role_id = $this->role_id;
            $usuario->estado = $estado;
            session()->flash('message', 'Usuario ha sido actualizado correctamente !!!');
        }
        else {
            # code...
            $this->validate($this->rulesedit, $this->message);
            $usuario->name = mb_strtoupper($this->name);
            $usuario->email = $this->email;
            $usuario->role_id = $this->role_id;
            $usuario->id_empresa = $this->id_empresa;
            $usuario->estado = $estado;
            session()->flash('message', 'Usuario ha sido actualizado correctamente !!!');
        }
        //Adicionar datos de usuario

        $usuario->save();
        f:
        //Limpiar
        $this->resetInputs();
        //Para ocultar la modal
        $this->dispatchBrowserEvent('close-modal_usuario');
        return redirect()->to('/adminusers');
    }

    //Cerrar Modal
    public function close_edit_usuario()
    {
        $this->resetValidation();
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_usuario');
        $this->emit('reviewSectionRefresh');
        return redirect()->to('/adminusers');
    }

    //Reset inputs
    public function resetInputs()
    {
        $this->name = '';
        $this->email = '';
        $this->role_id = '';
        $this->id_empresa = '';
    }
    //Fin editar Usuario

    //Borrar Usuario
    //Delete Confirmation
    public function deleteConfirmation($id)
    {
        $this->usuario_delete_id = $id; //Empresa id
        $this->dispatchBrowserEvent('show-deleteusuario-confirmation-modal');
    }

    public function delete()
    {
        $usuario = User::where('id', $this->usuario_delete_id)->first();

           $usuario->delete();
           /*
           //LOG DE SISTEMA
           $name = 'AdminUser';
           $descrip = auth()->user()->name.' ha borrado el usuario '.$usuario->name.' con id de usuario '.$usuario->id;
           $datoact = '';
           $datoupd = '';
           $oper = 'BORRAR DATOS';
           $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);
           //
           */
           session()->flash('message', 'Usuario Borrado Correctamente.');

        $this->dispatchBrowserEvent('close-modal_usuario');
        $this->usuario_delete_id = '';
        return redirect()->to('/adminusers');
    }

    public function cancel()
    {
        $this->usuario_delete_id = '';
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_usuario');
        return redirect()->to('/adminusers');
    }

    //Restaurar Usuario
    public function restaurarConfirmation($id)
    {
        $this->usuario_restaurar_id = $id; //usuario id
        $this->dispatchBrowserEvent('show-restaurarusuario-confirmation-modal');
    }

    public function restaurar()
    {
        $usuario = User::withTrashed()
            ->where('id', $this->usuario_restaurar_id)->first();

           $usuario->restore();
           /*
           //LOG DE SISTEMA
           $name = 'AdminUser';
           $descrip = auth()->user()->name.' ha borrado el usuario '.$usuario->name.' con id de usuario '.$usuario->id;
           $datoact = '';
           $datoupd = '';
           $oper = 'BORRAR DATOS';
           $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);
           //
           */
           session()->flash('message', 'Usuario Restaurado Correctamente.');

        $this->dispatchBrowserEvent('close-modal_usuario');
        $this->usuario_incluir_id = '';
        return redirect()->to('/adminusers');
    }

    public function canceli()
    {
        $this->usuario_delete_id = '';
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_usuario');
        return redirect()->to('/adminusers');
    }
    //
    //LOG SISTEMA
    public function logSystem($name, $descrip, $datoact, $datoupd, $oper)
    {
       /* Logsystem::create( [
            'name' =>  $name,
            'descrip' =>  $descrip,
            'datoact' => $datoact,
            'datoupd' => $datoupd,
            'oper' =>$oper,
            'id_usuario' => auth()->user()->id,
        ]);  */
    }

    //
}