<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Tipo_control;
use App\Models\Control_empleado;
use App\Models\Empresa_tipo_control;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class Admincontrol extends Component
{
    public $tipocontrol, $edit_tipo_control_id, $tipo_control, $visual, $orden, $edit_tipo_control_nombre, $tipo_control_restaurar_id, $tipo_control_delete_id;

    protected $listeners = [
        'reviewSectionRefresh' => '$refresh',
    ];

    protected $rules = [
        'tipo_control' => 'required|min:3|max:200|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'orden' => 'required|regex:/^[0-9]+$/u',
        'visual' => 'required',
    ];

    protected $message = [
        'tipo_control.required' => 'Campo Tipo de Control es requerido.',
        'tipo_control.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
        'tipo_control.unique' => 'El Nombre de Tipo de Control ya existe.',
        'orden.required' => 'Campo Orden es requerido.',
        'orden.numeric' => 'Solamente pueden ser caracteres numéricos',
        'orden.unique' => 'La Orden de permiso ya existe.',
        'visual.required' => 'Campo Visual es requerido.',
    ];

    public function cleanVars()
    {
        $this->tipo_control = null;
        $this->orden = null;
        $this->visual = null;
    }

    //ValidateOnly
    public function updated($fields)
    {
        $message = [
            'tipo_control.required' => 'Campo Tipo de Control es requerido.',
            'tipo_control.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
            'tipo_control.unique' => 'El Nombre de Tipo de Control ya existe.',
            'orden.required' => 'Campo Orden es requerido.',
            'orden.numeric' => 'Solamente pueden ser caracteres numéricos',
            'orden.unique' => 'La Orden de permiso ya existe.',
            'visual.required' => 'Campo Visual es requerido.',
        ];
        $this->validateOnly($fields, [
            'tipo_control' => 'required|min:3|max:200|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
            'orden' => 'required|regex:/^[0-9]+$/u',
            'visual' => 'required',
        ], $message);
    }

    //RENDER
    public function render()
    {
        if (auth()->check()) {
            # code...
            if (Auth::user()->role_id == 0) {
                # code...
                $date = Carbon::now();
                $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
                session(['hoy' => $hoy]);
                $data = Tipo_control::all();
                return view('livewire.admincontrol', ['tcontroles'=>$data])->layout('livewire.layouts.base');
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

    //Registrar Tipo Control
    public function storeTipo_ControlData()
    {
        $data = [
            $this->tipo_control,
            $this->orden,
            $this->visual
        ];
        $this->validate($this->rules, $this->message, $data);
        //Registrar datos de tipo de control
        Tipo_control::create( [
            'tipo_control' =>  $this->tipo_control,
            'orden' =>  $this->orden,
            'visual' => $this->visual,
        ]);
        //LOG DE SISTEMA
        /*$name = 'AdminClientes';
        $descrip = auth()->user()->name.' ha creado el Cliente '.$this->name.', Dirección - '.$this->direccion.', Teléfono - '.$this->telefono.', Representante - '.$this->representante;
        $datoact = '';
        $datoupd = '';
        $oper = 'INSERTAR DATOS';
        $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
        //
        session()->flash('message', 'Nuevo Tipo de Control ha sido registrado correctamente !!!');
        //Limpiar
        $this->cleanVars();
        //Para ocultar la modal
        $this->dispatchBrowserEvent('close-modal-tipo_control');
        return redirect()->to('/admcontrol');
    }
    public function creartipo_control()
    {
        $this->resetValidation();
        $this->cleanVars();
        $this->dispatchBrowserEvent('show-crear-tipo_control-modal');
    }
    public function cancelcrear()
    {
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal-tipo_control');
        return redirect()->to('/admcontrol');
    }
    //Fin Registrar Tipo Control

    //Editar Tipo Control
    public function editTipo_Control($id)
    {
        $control = Tipo_control::where('id', $id)->first();
        $this->edit_tipo_control_id = $control->id;
        $this->edit_tipo_control_nombre = $control->tipo_control;
        $this->tipo_control =  $control->tipo_control;
        $this->orden =  $control->orden;
        $this->visual =  $control->visual;
        $this->dispatchBrowserEvent('show-edit-tipo_control-modal');
    }

    public function editTipo_ControlData()
    {
        $control = Tipo_control::where('id', $this->edit_tipo_control_id)->first();
        if ($control->tipo_control === $this->tipo_control) {
            # code...
            if ($control->orden === $this->orden) {
                # code...
                if ($control->visual === $this->visual) {
                    # code...
                    session()->flash('message', 'No se han cambiado datos del Tipo de Control !!!');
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
                    $control->visual = $this->visual;
                    session()->flash('message', 'Se ha actualizado correctamente la Visual del Tipo de Control !!!');
                }
            }
            else {
                # code...
                if ($control->visual === $this->visual) {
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
                    $control->orden = $this->orden;
                    session()->flash('message', 'Se ha actualizado correctamente la Orden del Tipo de Control !!!');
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
                    $control->orden = $this->orden;
                    $control->visual = $this->visual;
                    session()->flash('message', 'Se ha actualizado correctamente Visual y Orden del Tipo de Control !!!');
                }
            }
        }
        else {
            # code...
            if ($control->orden === $this->orden) {
                # code...
                if ($control->visual === $this->visual) {
                    # code...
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
                    $control->tipo_control = $this->tipo_control;
                    session()->flash('message', 'Se ha actualizado correctamente la Nombre del Tipo de Control !!!');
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
                    $control->visual = $this->visual;
                    $control->tipo_control = $this->tipo_control;
                    session()->flash('message', 'Se ha actualizado correctamente la Nombre, Visual del Tipo de Control !!!');
                }
            }
            else{
                if ($control->visual === $this->visual) {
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
                    $control->orden = $this->orden;
                    $control->tipo_control = $this->tipo_control;
                    session()->flash('message', 'Se ha actualizado correctamente la Nombre, Orden del Tipo de Control !!!');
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
                    $control->orden = $this->orden;
                    $control->visual = $this->visual;
                    $control->tipo_control = $this->tipo_control;
                    session()->flash('message', 'Se ha actualizado correctamente la Nombre, Orden y Visual del Tipo de Control !!!');
                }
            }
        }
        //Adicionar datos de Tipo de Control
        $control->save();
        f:
        //Limpiar
        $this->resetInputs();
        //Para ocultar la modal
        $this->dispatchBrowserEvent('close-modal_tipo_control');
        return redirect()->to('/admcontrol');
    }

    //Cerrar Modal
    public function close_edit_tipo_control()
    {
        $this->resetValidation();
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_tipo_control');
        $this->emit('reviewSectionRefresh');
        return redirect()->to('/admcontrol');
    }

    //Reset inputs
    public function resetInputs()
    {
        $this->tipo_control = '';
        $this->orden = '';
        $this->visual = '';
    }
    //Fin Editar

    //Borrar Rol
    //Delete Confirmation
    public function deleteConfirmation($id)
    {
        $this->tipo_control_delete_id = $id; //tipo_control id
        $this->dispatchBrowserEvent('show-deletetipo_control-confirmation-modal');
    }

    public function delete()
    {
        $control = Tipo_control::where('id', $this->tipo_control_delete_id)->first();
        $controlact = Control_empleado::where('id_tipo_control', $control->id)->first();
        $controlEact = Empresa_tipo_control::where('id_tipo_control', $control->id)->first();
        if (isset($controlact) || isset($controlEact)) {
            # code...
            session()->flash('messaged', 'Tipo de Control activos, no puede borrarse. !!!');
        }
        else{

            $control->delete();
            session()->flash('message', 'Tipo de Control Borrado Correctamente.');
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


        $this->dispatchBrowserEvent('close-modal_tipo_control');
        $this->tipo_control_delete_id = '';
        return redirect()->to('/admcontrol');
    }

    public function cancel()
    {
        $this->tipo_control_delete_id = '';
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_tipo_control');
        return redirect()->to('/admcontrol');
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
}