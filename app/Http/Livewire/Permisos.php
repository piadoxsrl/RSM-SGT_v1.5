<?php

namespace App\Http\Livewire;

use App\Models\Permiso;
use App\Models\Permission;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class Permisos extends Component
{
    public $user_id, $permiso, $edit_permiso_id, $descrip, $edit_permiso_nombre, $permiso_restaurar_id, $permiso_delete_id;

    protected $listeners = [
        'reviewSectionRefresh' => '$refresh',
    ];

    protected $rules = [
        'permiso' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'descrip' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
    ];


    protected $message = [
        'permiso.required' => 'Campo Permiso es requerido.',
        'permiso.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
        'permiso.unique' => 'El Nombre de Permiso ya existe.',
        'descrip.required' => 'Campo Descripción es requerido.',
        'descrip.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
        'descrip.unique' => 'La Descripción de permiso ya existe.',
    ];

    public function cleanVars()
    {
        $this->permiso = null;
        $this->descrip = null;
    }

    //ValidateOnly
    public function updated($fields)
    {
        $message = [
            'permiso.required' => 'Campo Permiso es requerido.',
            'permiso.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
            'permiso.unique' => 'El Nombre de permiso ya existe.',
            'descrip.required' => 'Campo Descripción es requerido.',
            'descrip.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
            'descrip.unique' => 'La Descripción del permiso ya existe.',
        ];
        $this->validateOnly($fields, [
            'permiso' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
            'descrip' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
        ], $message);
    }
    //Render
    public function render()
    {
        if (auth()->check()) {
            # code...
            if (Auth::user()->role_id == 0) {
                # code...
                $date = Carbon::now();
                $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
                session(['hoy' => $hoy]);
                $data = Permission::all();
                return view('livewire.permisos', ['permisos'=>$data])->layout('livewire.layouts.base');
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

    //Registrar Permiso
    public function storePermisoData()
    {
        $data = [
            $this->permiso,
            $this->descrip
        ];
        $this->validate($this->rules, $this->message, $data);
        //Registrar datos Permiso
        Permission::create( [
            'permiso' => mb_strtoupper($this->permiso),
            'descrip' => mb_strtoupper($this->descrip),
        ]);
        //LOG DE SISTEMA
        /*$name = 'AdminClientes';
        $descrip = auth()->user()->name.' ha creado el Cliente '.$this->name.', Dirección - '.$this->direccion.', Teléfono - '.$this->telefono.', Representante - '.$this->representante;
        $datoact = '';
        $datoupd = '';
        $oper = 'INSERTAR DATOS';
        $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
        //
        session()->flash('message', 'Nuevo Permiso ha sido registrado correctamente !!!');
        //Limpiar
        $this->cleanVars();
        //Para ocultar la modal
        $this->dispatchBrowserEvent('close-modal-permiso');
        return redirect()->to('/permisos');
    }
    public function crearpermiso()
    {
        $this->resetValidation();
        $this->cleanVars();
        $this->dispatchBrowserEvent('show-crear-permiso-modal');
    }
    public function cancelcrear()
    {
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal-permiso');
        return redirect()->to('/permisos');
    }
    //Fin Registrar Permiso

    //Editar Permiso
    public function editPermiso($id)
    {
        $permiso = Permission::where('id', $id)->first();
        $this->edit_permiso_id = $permiso->id;
        $this->edit_permiso_nombre = $permiso->permiso;
        $this->permiso =  $permiso->permiso;
        $this->descrip =  $permiso->descrip;
        $this->dispatchBrowserEvent('show-edit-permiso-modal');
    }

    public function editPermisoData()
    {
        $permiso = Permission::where('id', $this->edit_permiso_id)->first();
        if ($permiso->permiso === $this->permiso) {
            # code...
            if ($permiso->descrip === $this->descrip) {
                # code...
                session()->flash('message', 'No se han cambiado datos del Permiso !!!');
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
                $this->validate($this->rules, $this->message);
                $permiso->descrip = mb_strtoupper($this->descrip);
                session()->flash('message', 'Se ha actualizado correctamente la Descripción del Permiso!!!');
            }
        }
        else {
            # code...
            if ($permiso->descrip === $this->descrip) {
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
                $permiso->permiso = mb_strtoupper($this->permiso);
                session()->flash('message', 'Se ha actualizado correctamente el Nombre del Permiso !!!');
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
                $permiso->descrip = mb_strtoupper($this->descrip);
                $permiso->permiso = mb_strtoupper($this->permiso);
                $this->validate($this->rules, $this->message);
                session()->flash('message', 'Se ha actualizado correctamente el Nombre y Descripción del Permiso !!!');
            }
        }
        //Adicionar datos de Permisos
        $permiso->save();
        f:
        //Limpiar
        $this->resetInputs();
        //Para ocultar la modal
        $this->dispatchBrowserEvent('close-modal_permiso');
        return redirect()->to('/permisos');
    }

    //Cerrar Modal
    public function close_edit_permiso()
    {
        $this->resetValidation();
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_permiso');
        $this->emit('reviewSectionRefresh');
        return redirect()->to('/permisos');
    }

    //Reset inputs
    public function resetInputs()
    {
        $this->permiso = '';
        $this->descrip = '';
    }
    //Fin Editar

    //Borrar Permiso
    //Delete Confirmation
    public function deleteConfirmation($id)
    {
        $this->permiso_delete_id = $id; //permiso id
        $this->dispatchBrowserEvent('show-deletepermiso-confirmation-modal');
    }

    public function delete()
    {
        $permiso = Permission::where('id', $this->permiso_delete_id)->first();
        $permisoact = Permiso::where('id', $permiso->permiso)->first();
        if (isset($permisoact)) {
            # code...
            session()->flash('messaged', 'Existen Permisos activos, no puede borrarse. !!!');

        }
        else{
            $permiso->delete();
            session()->flash('message', 'Permiso Borrado Correctamente.');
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


        $this->dispatchBrowserEvent('close-modal_permiso');
        $this->permiso_delete_id = '';
        return redirect()->to('/permisos');
    }

    public function cancel()
    {
        $this->permiso_delete_id = '';
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_permiso');
        return redirect()->to('/permisos');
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