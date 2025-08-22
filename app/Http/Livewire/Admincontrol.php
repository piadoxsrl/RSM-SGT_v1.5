<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Tipo_control;
use App\Models\Security;
use App\Models\Control_empleado;
use App\Models\Empresa_tipo_control;
use App\Models\Permiso;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Mail\MessageExceptionSystem;
use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\SentMessage;

class Admincontrol extends Component
{
    public $tipocontrol, $edit_tipo_control_id, $permiso, $tipo_control, $visual, $orden, $edit_tipo_control_nombre, $tipo_control_restaurar_id, $tipo_control_delete_id;

    protected $listeners = [
        'reviewSectionRefresh' => '$refresh',
    ];

    protected $rules = [
        'tipo_control' => 'required|min:3|max:200|unique:App\Models\Tipo_control,tipo_control|regex:/^[a-zA-Z0-9-\/_.;ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'orden' => 'required|integer|min:1|max:100|unique:App\Models\Tipo_control,orden',
        'visual' => 'required',
    ];

    protected $rulest = [
        'tipo_control' => 'required|min:3|max:200|unique:App\Models\Tipo_control,tipo_control|regex:/^[a-zA-Z0-9-\/_.;ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
    ];

    protected $ruleso = [
        'orden' => 'required|integer|min:1|max:100|unique:App\Models\Tipo_control,orden',
    ];

    protected $rulesv = [
        'visual' => 'required',
    ];

    protected $rulesvo = [
        'visual' => 'required',
        'orden' => 'required|integer|min:1|max:100|unique:App\Models\Tipo_control,orden',
    ];

    protected $rulesvt = [
        'visual' => 'required',
        'tipo_control' => 'required|min:3|max:200|unique:App\Models\Tipo_control,tipo_control|regex:/^[a-zA-Z0-9-\/_.;ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
    ];

    protected $message = [
        'tipo_control.required' => 'Campo Tipo de Control es requerido.',
        'tipo_control.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
        'tipo_control.unique' => 'El Nombre de Tipo de Control ya existe.',
        'tipo_control.min' => 'Debe tener al menos 3 carcateres.',
        'tipo_control.max' => 'No puede tener más de 200 caracteres.',
        'orden.required' => 'Campo Orden es requerido.',
        'orden.integer' => 'Solamente pueden ser caracteres numéricos',
        'orden.unique' => 'Esta prioridad ya existe.',
        'orden.min' => 'Debe tener al menos 1 carcateres.',
        'orden.max' => 'No puede tener más de 100 caracteres.',
        'visual.required' => 'Campo Visual es requerido.',
    ];

    public function cleanVars()
    {
        $this->tipo_control = null;
        $this->visual = null;
        $this->orden = null;
    }

    public function updated($fields)
    {
        $message = [
            'tipo_control.required' => 'Campo Tipo de Control es requerido.',
            'tipo_control.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
            'tipo_control.unique' => 'El Nombre de Tipo de Control ya existe.',
            'tipo_control.min' => 'Debe tener al menos 3 carcateres.',
            'tipo_control.max' => 'No puede tener más de 200 caracteres.',
            'orden.required' => 'Campo Orden es requerido.',
            'orden.integer' => 'Solamente pueden ser caracteres numéricos',
            'orden.unique' => 'Esta prioridad ya existe.',
            'orden.min' => 'Debe tener al menos 1 carcateres.',
            'orden.max' => 'No puede tener más de 100 caracteres.',
            'visual.required' => 'Campo Visual es requerido.',
        ];
        $this->validateOnly($fields, [
            'tipo_control' => 'required|min:3|max:200|unique:App\Models\Tipo_control,tipo_control|regex:/^[a-zA-Z0-9-\/_.;ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
            'visual' => 'required',
            'orden' => 'required|integer|min:1|max:100|unique:App\Models\Tipo_control,orden',
        ], $message);
    }

    public function render()
    {
        if (auth()->check()) {
            $id_user = Auth::user()->id;
            $date = Carbon::now();
            $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
            session(['hoy' => $hoy]);
            $data = Tipo_control::orderBy('orden', 'asc')->get();
            return view('livewire.admincontrol', ['tcontroles'=>$data])->layout('livewire.layouts.base');
        }
        else {
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador Adminempresast.');
            return redirect()->to('/');
        }
    }

    //Registrar Tipo Control
    public function storeTipo_ControlData()
    {
        $data = [
            $this->tipo_control,
            $this->orden,
            $this->visual,
        ];
        $this->validate($this->rules, $this->message, $data);
        try{
            DB::beginTransaction();
            Tipo_control::create( [
                'tipo_control' =>  $this->tipo_control,
                'orden' => $this->orden,
                'visual' => $this->visual,
            ]);
            $date = Carbon::now();
            $id_user = Auth::user()->id;
            $fecha = $date->format('Y-m-d');
            $hora = $date->format('h:i:s');
            $oper = 'REGISTRAR';
            $modulo = 'CONTROLES';
            $descrip = 'Registrado Tipo de Control: '. $this->tipo_control;
            Security::create( [
                'id_user' =>  $id_user,
                'fecha' => $fecha,
                'hora' => $hora,
                'operacion' => $oper,
                'modulo' => $modulo,
                'descrip' =>  $descrip,
            ]);
            session()->flash('message', 'Nuevo Tipo de Control ha sido registrado correctamente !!!');
            DB::commit();
            Log::info(''. $descrip .'',
            [
                'módulo' => 'CONTROLES',
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 1: (Admincontrol). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'code' =>  $e->getCode(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('messaged', 'Error # 1: (Admincontrol). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 1: (Admincontrol). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage()
            );
            $emailexception = 'regis.cacerest@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
            /* Transaction failed. */
        }
        $this->cleanVars();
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
        $date = Carbon::now();
        $id_user = Auth::user()->id;
        $fecha = $date->format('Y-m-d');
        $hora = $date->format('h:i:s');
        $oper = 'UPDATE';
        $modulo = 'CONTROLES';
        $descrip = 'Se ha actualizado Tipo de Control: '. $control->tipo_control.' -> '.$this->tipo_control;
        if ($control->tipo_control === $this->tipo_control) {

            if ($control->orden === $this->orden) {

                if ($control->visual === $this->visual) {

                    session()->flash('message', 'No se han cambiado datos del Tipo de Control !!!');
                    goto f;
                }
                else {

                    $this->validate($this->rulesv, $this->message);
                    $control->visual = $this->visual;
                    session()->flash('message', 'Se ha actualizado correctamente la Visual del Tipo de Control !!!');
                }
            }
            else {

                if ($control->visual === $this->visual) {

                    $this->validate($this->ruleso, $this->message);
                    $control->orden = $this->orden;
                    session()->flash('message', 'Se ha actualizado correctamente la Orden del Tipo de Control !!!');
                }
                else {

                    $this->validate($this->rulesvo, $this->message);
                    $control->visual = $this->visual;
                    $control->orden = $this->orden;
                    session()->flash('message', 'Se ha actualizado correctamente Visual y Orden del Tipo de Control !!!');
                }
            }
        }
        else {

            if ($control->orden === $this->orden) {

                if ($control->visual === $this->visual) {

                    $this->validate($this->rulest, $this->message);
                    $control->tipo_control = $this->tipo_control;
                    session()->flash('message', 'Se ha actualizado correctamente la Nombre del Tipo de Control !!!');
                }
                else {

                    $this->validate($this->rulesvt, $this->message);
                    $control->visual = $this->visual;
                    $control->tipo_control = $this->tipo_control;
                    session()->flash('message', 'Se ha actualizado correctamente la Nombre y Visual del Tipo de Control !!!');
                }
            }
            else {

                if ($control->visual === $this->visual) {

                    $this->validate($this->ruleso, $this->message);
                    $control->orden = $this->orden;
                    $control->tipo_control = $this->tipo_control;
                    session()->flash('message', 'Se ha actualizado correctamente la Nombre y Orden del Tipo de Control !!!');
                }
                else {

                    $this->validate($this->rules, $this->message);
                    $control->orden = $this->orden;
                    $control->visual = $this->visual;
                    $control->tipo_control = $this->tipo_control;
                    session()->flash('message', 'Se ha actualizado correctamente Tipo de Control !!!');
                }
            }
        }
        try{
            DB::beginTransaction();
            $control->save();
            Security::create( [
                'id_user' =>  $id_user,
                'fecha' => $fecha,
                'hora' => $hora,
                'operacion' => $oper,
                'modulo' => $modulo,
                'descrip' =>  $descrip,
            ]);
            DB::commit();
            Log::info(''. $descrip .'',
            [
                'módulo' => 'CONTROLES',
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);

        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 2: (Admincontrol). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'code' =>  $e->getCode(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('messaged', 'Error # 2: (Admincontrol). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 2: (Admincontrol). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage()
            );
            $emailexception = 'regis.cacerest@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
            /* Transaction failed. */
        }

        f:
        $this->resetInputs();
        $this->dispatchBrowserEvent('close-modal_tipo_control');
        return redirect()->to('/admcontrol');
    }

    public function editTipo_ControlData1()
    {
        $control = Tipo_control::where('id', $this->edit_tipo_control_id)->first();
        $date = Carbon::now();
        $id_user = Auth::user()->id;
        $fecha = $date->format('Y-m-d');
        $hora = $date->format('h:i:s');
        $oper = 'UPDATE';
        $modulo = 'CONTROLES';
        $descrip = 'Se ha actualizado Tipo de Control: '. $control->tipo_control.' -> '.$this->tipo_control;
        if ($control->tipo_control === $this->tipo_control) {

            if ($control->orden === $this->orden) {

                if ($control->visual === $this->visual) {

                    session()->flash('message', 'No se han cambiado datos del Tipo de Control !!!');
                    goto f;
                }
                else {

                    $this->validate($this->rulesv, $this->message);
                    $control->visual = $this->visual;
                    session()->flash('message', 'Se ha actualizado correctamente la Visual del Tipo de Control !!!');
                }
            }
            else {

                if ($control->visual === $this->visual) {


                    $this->validate($this->rules, $this->message);
                    $control->orden = $this->orden;
                    session()->flash('message', 'Se ha actualizado correctamente la Orden del Tipo de Control !!!');
                }
                else {


                    $this->validate($this->rules, $this->message);
                    $control->orden = $this->orden;
                    $control->visual = $this->visual;
                    session()->flash('message', 'Se ha actualizado correctamente Visual y Orden del Tipo de Control !!!');
                }
            }
        }
        else {

            if ($control->orden === $this->orden) {

                if ($control->visual === $this->visual) {

                    $this->validate($this->rules, $this->message);
                    $control->tipo_control = $this->tipo_control;
                    session()->flash('message', 'Se ha actualizado correctamente la Nombre del Tipo de Control !!!');
                }
                else {

                    $this->validate($this->rules, $this->message);
                    $control->visual = $this->visual;
                    $control->tipo_control = $this->tipo_control;
                    session()->flash('message', 'Se ha actualizado correctamente la Nombre, Visual del Tipo de Control !!!');
                }
            }
            else{
                if ($control->visual === $this->visual) {

                    $this->validate($this->rules, $this->message);
                    $control->orden = $this->orden;
                    $control->tipo_control = $this->tipo_control;
                    session()->flash('message', 'Se ha actualizado correctamente la Nombre, Orden del Tipo de Control !!!');
                }
                else {

                    $this->validate($this->rules, $this->message);
                    $control->orden = $this->orden;
                    $control->visual = $this->visual;
                    $control->tipo_control = $this->tipo_control;
                    session()->flash('message', 'Se ha actualizado correctamente la Nombre, Orden y Visual del Tipo de Control !!!');
                }
            }
        }
        try{
            DB::beginTransaction();
            $control->save();
            Security::create( [
                'id_user' =>  $id_user,
                'fecha' => $fecha,
                'hora' => $hora,
                'operacion' => $oper,
                'modulo' => $modulo,
                'descrip' =>  $descrip,
            ]);
            DB::commit();
            Log::info(''. $descrip .'',
            [
                'módulo' => 'CONTROLES',
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);

        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 2: (Admincontrol). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'code' =>  $e->getCode(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('messaged', 'Error # 2: (Admincontrol). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 2: (Admincontrol). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage()
            );
            $emailexception = 'regis.cacerest@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
            /* Transaction failed. */
        }

        f:
        $this->resetInputs();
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

    //Borrar Tipo Control
    //Delete Confirmation
    public function deleteConfirmation($id)
    {
        $this->tipo_control_delete_id = $id;
        $this->dispatchBrowserEvent('show-deletetipo_control-confirmation-modal');
    }

    public function delete()
    {
        $control = Tipo_control::where('id', $this->tipo_control_delete_id)->first();
        $controlact = Control_empleado::where('id_tipo_control', $control->id)->first();
        $controlEact = Empresa_tipo_control::where('id_tipo_control', $control->id)->first();
        if (isset($controlact) || isset($controlEact)) {

            session()->flash('messaged', 'Tipo de Control activo, no puede borrarse. !!!');
        }
        else{
            try{
                DB::beginTransaction();
                $control->delete();
                $date = Carbon::now();
                $id_user = Auth::user()->id;
                $fecha = $date->format('Y-m-d');
                $hora = $date->format('h:i:s');
                $oper = 'DELETE';
                $modulo = 'CONTROLES';
                $descrip = 'Se ha borrado Tipo de Control: '. $control->tipo_control;
                Security::create( [
                    'id_user' =>  $id_user,
                    'fecha' => $fecha,
                    'hora' => $hora,
                    'operacion' => $oper,
                    'modulo' => $modulo,
                    'descrip' =>  $descrip,
                ]);
                session()->flash('message', 'Tipo de Control Borrado Correctamente.');
                DB::commit();
                Log::info(''. $descrip .'',
                [
                    'módulo' => 'CONTROLES',
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 3: (Admincontrol). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 3: (Admincontrol). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 3: (Admincontrol). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
        }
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
}