<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Carbon;
use App\Models\Mensaje;
use App\Models\Security;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

class Roles extends Component
{
    public $user_id, $name, $rol, $edit_rol_id, $rol_restaurar_id, $rol_delete_id, $nombre, $slug, $edit_rol_nombre;

    protected $listeners = [
        'reviewSectionRefresh' => '$refresh',
    ];
    protected $rules = [
        'nombre' => 'required|min:3|max:30|unique:App\Models\Role,nombre|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'slug' => 'required|min:3|max:30|unique:App\Models\Role,slug|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
    ];
    protected $rulesnom = [
        'nombre' => 'required|min:3|max:30|unique:App\Models\Role,nombre|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'slug' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
    ];
    protected $ruleslug = [
        'nombre' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'slug' => 'required|min:3|max:30|unique:App\Models\Role,slug|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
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
        $date = Carbon::now();
        $id_user = Auth::user()->id;
        $fecha = $date->format('Y-m-d');
        $hora = $date->format('h:i:s');
        $oper = 'REGISTRAR';
        $modulo = 'ROLES';
        $descrip = 'Se ha creado el Rol: '. mb_strtoupper($this->nombre) .'';
        Security::create( [
            'id_user' =>  $id_user,
            'fecha' => $fecha,
            'hora' => $hora,
            'operacion' => $oper,
            'modulo' => $modulo,
            'descrip' =>  $descrip,
        ]);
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
        $this->edit_rol_nombre = mb_strtoupper($rol->nombre);
        $this->nombre =  mb_strtoupper($rol->nombre);
        $this->slug =  mb_strtoupper($rol->slug);
        $this->dispatchBrowserEvent('show-edit-rol-modal');
    }

    public function editRolData()
    {
        $rol = Role::where('id', $this->edit_rol_id)->first();

        $date = Carbon::now();
        $id_user = Auth::user()->id;
        $fecha = $date->format('Y-m-d');
        $hora = $date->format('h:i:s');
        $oper = 'UPDATE';
        $modulo = 'ROLES';
        $descrip = 'ACTUALIZADO Rol: '. $rol->nombre .' -> '.$this->nombre.' - Slug: '. $rol->slug .' -> '.$this->slug.'';

        if ($rol->nombre === $this->nombre) {
            # code...
            if ($rol->slug === $this->slug) {
                # code...
                session()->flash('message', 'No se han cambiado datos en Rol !!!');
                goto f;
            }
            else {
                # code...
                $this->validate($this->ruleslug, $this->message);
                $rol->slug = mb_strtoupper($this->slug);
                session()->flash('message', 'Se ha actualizado correctamente el Slug del Rol !!!');
            }
        }
        else {
            # code...
            if ($rol->slug === $this->slug) {
                # code...
                $this->validate($this->rulesnom, $this->message);
                $rol->nombre = mb_strtoupper($this->nombre);
                session()->flash('message', 'Se ha actualizado correctamente el Nombre del Rol !!!');
            }
            else {
                # code...
                $this->validate($this->rules, $this->message);
                $rol->nombre = mb_strtoupper($this->nombre);
                $rol->slug = mb_strtoupper($this->slug);
                session()->flash('message', 'Se ha actualizado correctamente el Nombre, Slug del Rol !!!');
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
        $date = Carbon::now();
        $id_user = Auth::user()->id;
        $fecha = $date->format('Y-m-d');
        $hora = $date->format('h:i:s');
        $oper = 'DELETE';
        $modulo = 'ROLES';
        $descrip = 'Se ha borrado Rol: '. $rol->nombre .'';

        $rolact = User::where('role_id', $rol->id)->first();
        if (isset($rolact)) {
            # code...
            session()->flash('messaged', 'Existen usuarios con este Rol activos, no puede borrarse. !!!');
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
            session()->flash('message', 'Rol Borrado Correctamente.');
        }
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
        $date = Carbon::now();
        $id_user = Auth::user()->id;
        $fecha = $date->format('Y-m-d');
        $hora = $date->format('h:i:s');
        $oper = 'RESTAURAR';
        $modulo = 'ROLES';
        $descrip = 'Se ha restaurado Rol: '. $rol->nombre .'';
        $rol->restore();
        Security::create( [
            'id_user' =>  $id_user,
            'fecha' => $fecha,
            'hora' => $hora,
            'operacion' => $oper,
            'modulo' => $modulo,
            'descrip' =>  $descrip,
        ]);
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

}