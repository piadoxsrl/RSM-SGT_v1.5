<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Carbon;
use App\Models\Mensaje;

use Illuminate\Support\Facades\Auth;

class Roles extends Component
{
    public $user_id, $name, $rol, $edit_rol_id, $rol_restaurar_id, $rol_delete_id, $nombre, $slug, $edit_rol_nombre;

    protected $listeners = [
        'reviewSectionRefresh' => '$refresh',
    ];
    protected $rules = [
        'nombre' => 'required|min:3|max:30|unique:App\Models\Role,nombre|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'slug' => 'required|min:3|max:30|unique:App\Models\Role,slug|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
    ];
    protected $rulesnom = [
        'nombre' => 'required|min:3|max:30|unique:App\Models\Role,nombre|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'slug' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
    ];
    protected $ruleslug = [
        'nombre' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'slug' => 'required|min:3|max:30|unique:App\Models\Role,slug|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
    ];

    protected $message = [
        'nombre.required' => 'Campo Nombre es requerido.',
        'nombre.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
        'nombre.unique' => 'El Nombre de rol ya existe.',
        'slug.required' => 'Campo Slug es requerido.',
        'slug.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
        'slug.unique' => 'El Slug de rol ya existe.',
    ];

    public function cleanVars()
    {
        $this->nombre = null;
        $this->slug = null;
    }

    //ValidateOnly
    public function updated($fields)
    {
        $message = [
            'nombre.required' => 'Campo Nombre es requerido.',
            'nombre.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
            'nombre.unique' => 'El Nombre de rol ya existe.',
            'slug.required' => 'Campo Slug es requerido.',
            'slug.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
            'slug.unique' => 'El Slug de rol ya existe.',
        ];
        $this->validateOnly($fields, [
            'nombre' => 'required|min:3|max:30|unique:App\Models\Role,nombre|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
            'slug' => 'required|min:3|max:30|unique:App\Models\Role,slug|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
        ], $message);
    }

    public function render()
    {
        if (auth()->check()) {
            # code...
            if (Auth::user()->role_id == 0) {
                # code...
                $date = Carbon::now();
                $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
                session(['hoy' => $hoy]);
               $data = Role::withTrashed()->get();
               $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                        ->where('id_userR', Auth::user()->id)
                        ->where('mensajes.estado', '=', '1')
                        ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                        ->get();
                $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                    ->where('estado', '=', '1')
                    ->count();
                return view('livewire.roles', ['bandejas'=>$bandeja, 'emails'=>$mailcount, 'roles'=>$data])->layout('livewire.layouts.base');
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

    //Registrar Rol
    public function storeRolData()
    {
        $data = [
            $this->nombre,
            $this->slug
        ];
        $this->validate($this->rules, $this->message, $data);
        //Registrar datos Rol
        Role::create( [
            'nombre' =>  mb_strtoupper($this->nombre),
            'slug' =>  mb_strtoupper($this->slug),
            'user_id' => auth()->user()->id,
        ]);
        //LOG DE SISTEMA
        /*$name = 'AdminClientes';
        $descrip = auth()->user()->name.' ha creado el Cliente '.$this->name.', Dirección - '.$this->direccion.', Teléfono - '.$this->telefono.', Representante - '.$this->representante;
        $datoact = '';
        $datoupd = '';
        $oper = 'INSERTAR DATOS';
        $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
        //
        session()->flash('message', 'Nuevo Rol ha sido registrado correctamente !!!');
        //Limpiar
        $this->cleanVars();
        //Para ocultar la modal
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
        $this->edit_rol_nombre = $rol->nombre;
        $this->nombre =  $rol->nombre;
        $this->slug =  $rol->slug;
        $this->dispatchBrowserEvent('show-edit-rol-modal');
    }

    public function editRolData()
    {
        $rol = Role::where('id', $this->edit_rol_id)->first();
        //$empresas = Empresa::all();
        if ($rol->nombre === $this->nombre) {
            # code...
            if ($rol->slug === $this->slug) {
                # code...
                session()->flash('message', 'No se han cambiado datos en Rol !!!');
                goto f;
            }
            else {
                # code...
                //LOG DE SISTEMA - ESTADO DIFF
                /*$name = 'AdminUser';
                $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                $datoact = 'Estado - '.$estadoaa;
                $datoupd = 'Estado - '.$estadoa;
                $oper = 'ACTUALIZAR DATOS';
                $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                //
                $this->validate($this->ruleslug, $this->message);
                $rol->slug = mb_strtoupper($this->slug);
                session()->flash('message', 'Se ha actualizado correctamente el Slug del Rol !!!');
            }
        }
        else {
            # code...
            if ($rol->slug === $this->slug) {
                # code...
               //LOG DE SISTEMA - ESTADO DIFF
                /*$name = 'AdminUser';
                $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                $datoact = 'Estado - '.$estadoaa;
                $datoupd = 'Estado - '.$estadoa;
                $oper = 'ACTUALIZAR DATOS';
                $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                //
                $this->validate($this->rulesnom, $this->message);
                $rol->nombre = mb_strtoupper($this->nombre);
                session()->flash('message', 'Se ha actualizado correctamente el Nombre del Rol !!!');
            }
            else {
                # code...
                //LOG DE SISTEMA - ESTADO DIFF
                /*$name = 'AdminUser';
                $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                $datoact = 'Estado - '.$estadoaa;
                $datoupd = 'Estado - '.$estadoa;
                $oper = 'ACTUALIZAR DATOS';
                $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                //
                $this->validate($this->rules, $this->message);
                $rol->nombre = mb_strtoupper($this->nombre);
                $rol->slug = mb_strtoupper($this->slug);
                session()->flash('message', 'Se ha actualizado correctamente el Nombre, Slug del Rol !!!');
            }
        }
        //Registrar datos de Rol
        $rol->save();
        f:
        //Limpiar
        $this->resetInputs();
        //Para ocultar la modal
        $this->dispatchBrowserEvent('close-modal_rol');
        return redirect()->to('/roles');
    }

    //Cerrar Modal
    public function close_edit_rol()
    {
        $this->resetValidation();
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_rol');
        $this->emit('reviewSectionRefresh');
        return redirect()->to('/roles');
    }

    //Reset inputs
    public function resetInputs()
    {
        $this->nombre = '';
        $this->slug = '';
    }
    //Fin Editar

    //Borrar Rol
    //Delete Confirmation
    public function deleteConfirmation($id)
    {
        $this->rol_delete_id = $id; //rol id
        $this->dispatchBrowserEvent('show-deleterol-confirmation-modal');
    }

    public function delete()
    {
        $rol = Role::where('id', $this->rol_delete_id)->first();
        $rolact = User::where('role_id', $rol->id)->first();
        if (isset($permisoact)) {
            # code...
            session()->flash('messaged', 'Existen usuarios con este Rol activos, no puede borrarse. !!!'. $permisoact);
        }
        else{
            $rol->delete();
            session()->flash('message', 'Rol Borrado Correctamente.');
        }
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
            session()->flash('message', 'Rol Borrado Correctamente.');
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
    //

    //Restaurar Rol
    public function restaurarConfirmation($id)
    {
        $this->rol_restaurar_id = $id; //usuario id
        $this->dispatchBrowserEvent('show-restaurarrol-confirmation-modal');
    }

    public function restaurar()
    {
        $rol = Role::withTrashed()
            ->where('id', $this->rol_restaurar_id)->first();

           $rol->restore();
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
           session()->flash('message', 'Rol Restaurado Correctamente.');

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
