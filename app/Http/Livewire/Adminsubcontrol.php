<?php

namespace App\Http\Livewire;

use App\Mail\MessageExceptionSystem;
use App\Models\Permiso;
use App\Models\Relacion_control_subcontrol;
use App\Models\Security;
use App\Models\Tipo_control;
use App\Models\Tipo_subcontrol;
use Carbon\Carbon;
use Illuminate\Mail\SentMessage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class Adminsubcontrol extends Component
{
    public $tipo_subcontrol, $cancel, $tipo_subcontrol_del, $subcontrol, $nombre, $edit_tipo_subcontrol_id, $permiso, $tipo_sub, $edit_tipo_subcontrol_nombre, $tipo_subcontrol_restaurar_id, $tipo_subcontrol_delete_id;

    protected $listeners = [
        'reviewSectionRefresh' => '$refresh',
    ];

    protected $rules = [
        'nombre' => 'required|min:3|max:100|unique:App\Models\Tipo_subcontrol,tipo_subcontrol|regex:/^[a-zA-Z0-9-\/_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
    ];

    protected $message = [
        'nombre.required' => 'Campo Tipo de Subcontrol es requerido.',
        'nombre.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
        'nombre.unique' => 'El Nombre de Tipo de Subcontrol ya existe.',
    ];

    public function cleanVars()
    {
        $this->tipo_subcontrol = null;
        $this->tipo_subcontrol = null;
        $this->subcontrol = null;
        $this->nombre = null;
        $this->edit_tipo_subcontrol_id = null;
        $this->permiso = null;
        $this->edit_tipo_subcontrol_nombre = null;
        $this->tipo_subcontrol_restaurar_id = null;
        $this->tipo_subcontrol_delete_id = null;
    }

    //ValidateOnly
    public function updated($fields)
    {
        $message = [
            'nombre.required' => 'Campo Tipo de Subcontrol es requerido.',
            'nombre.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
            'nombre.unique' => 'El Nombre de Tipo de Subcontrol ya existe.',
        ];
        $this->validateOnly($fields, [
            'nombre' => 'required|min:3|max:100|unique:App\Models\Tipo_subcontrol,tipo_subcontrol|regex:/^[a-zA-Z0-9-\/_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        ], $message);
    }

    public function render()
    {
        if (auth()->check()) {
            # code...
            if (Auth::user()->role_id == 0) {
                # code...
                $id_user = Auth::user()->id;
                $date = Carbon::now();
                $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
                session(['hoy' => $hoy]);
                $permiso = Permiso::where('id_usuario', $id_user)
                            ->where('permiso', 'EDT')
                            ->first();
                if (empty($permiso)) {
                    # code...
                    $perm = 'N';
                }
                else{
                    $perm = $permiso->permiso;
                }
                $data = Tipo_subcontrol::all();
                $data1 = Tipo_subcontrol::onlyTrashed()->get();
                return view('livewire.adminsubcontrol', ['subcontroles'=>$data, 'esubcontroles'=>$data1, 'perm'=>$perm]);
            } else {
                # code...
                Log::warning('Error 403. '. Auth::user()->role_id.' No es Administrador.');
                return view('error.403');
            }

        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador Adminsubcontrol.');
            return view('/');
        }
    }

    //Registrar Tipo SubControl
    public function storeTipo_SubControlData()
    {
        $data = [
            $this->nombre,
        ];
        $this->validate($this->rules, $this->message, $data);
        //Registrar datos de tipo de control
        try {
            DB::beginTransaction();
            Tipo_subcontrol::create( [
                'tipo_subcontrol' =>  $this->nombre,
            ]);
            $date = Carbon::now();
            $id_user = Auth::user()->id;
            $fecha = $date->format('Y-m-d');
            $hora = $date->format('h:i:s');
            $oper = 'REGISTRAR';
            $modulo = 'CONTROLES';
            $descrip = 'Registrado Tipo de Subcontrol: '. $this->nombre;
            Security::create( [
                'id_user' =>  $id_user,
                'fecha' => $fecha,
                'hora' => $hora,
                'operacion' => $oper,
                'modulo' => $modulo,
                'descrip' =>  $descrip,
            ]);
            session()->flash('message', 'Nuevo Tipo de Subcontrol ha sido registrado correctamente !!!');

            DB::commit();
            Log::info(''. $descrip .'',
            [
                'módulo' => 'CONTROL',
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 1: (Adminsubcontrol). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'code' =>  $e->getCode(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('messaged', 'Error # 1: (Adminsubcontrol). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 1: (Adminsubcontrol). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage()
            );
            $emailexception = 'regis.cacerest@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
            /* Transaction failed. */
        }
        //Limpiar
        $this->cleanVars();
        //Para ocultar la modal
        $this->dispatchBrowserEvent('close-modal-tipo_subcontrol');
        return redirect()->to('/subcontrol');
    }
    public function creartipo_subcontrol()
    {
        $this->resetValidation();
        $this->cleanVars();
        $this->dispatchBrowserEvent('show-crear-tipo_subcontrol-modal');
    }
    public function cancelcrear()
    {
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal-tipo_subcontrol');
        return redirect()->to('/subcontrol');
    }
    //Fin Registrar Tipo Subcontrol

    //Editar Tipo Subcontrol
    public function editTipo_SubControl($id)
    {
        $subcontrol = Tipo_subcontrol::where('id', $id)->first();
        $this->edit_tipo_subcontrol_id = $subcontrol->id;
        $this->nombre = $subcontrol->tipo_subcontrol;
        $this->dispatchBrowserEvent('show-edit-tipo_subcontrol-modal');
    }

    public function editTipo_SubControlData()
    {
        if ($this->cancel == 1) {
            # code...
            $this->dispatchBrowserEvent('close-modal_tipo_subcontrol');
            $this->cancel = 0;
        } else {
            # code...
            try {
                DB::beginTransaction();
                $subcontrol = Tipo_subcontrol::where('id', $this->edit_tipo_subcontrol_id)->first();
                $date = Carbon::now();
                $id_user = Auth::user()->id;
                $fecha = $date->format('Y-m-d');
                $hora = $date->format('h:i:s');
                $oper = 'UPDATE';
                $modulo = 'CONTROLES';
                $descrip = 'Se ha actualizado Tipo de Subcontrol: '. $subcontrol->tipo_subcontrol.' -> '.$this->nombre;
                if ($subcontrol->tipo_subcontrol === $this->nombre) {
                    # code...
                    session()->flash('message', 'No se han cambiado datos del Tipo de Subcontrol !!!');

                } else {
                    # code...
                    $this->validate($this->rules, $this->message);
                    $subcontrol->tipo_subcontrol = $this->nombre;
                    session()->flash('message', 'Se ha actualizado Tipo de Subcontrol ' . $subcontrol->tipo_subcontrol);

                }
                //Adicionar datos de Tipo de Control
                $subcontrol->save();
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
                Log::error('Error # 2: (Adminsubcontrol). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 2: (Adminsubcontrol). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 2: (Adminsubcontrol). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
            //Limpiar
            $this->resetInputs();
            //Para ocultar la modal
            $this->dispatchBrowserEvent('close-modal_tipo_subcontrol');
            return redirect()->to('/subcontrol');
        }
    }

    //Cerrar Modal
    public function close_edit_tipo_subcontrol()
    {
        $this->resetValidation();
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_tipo_subcontrol');
        $this->emit('reviewSectionRefresh');
        return redirect()->to('/subcontrol');
    }

    //Reset inputs
    public function resetInputs()
    {
        $this->nombre = '';
    }
    //Fin Editar

    //Borrar Subcontrol
    //Delete Confirmation
    public function deleteConfirmation($id)
    {
        $this->tipo_subcontrol_delete_id = $id; //tipo_subcontrol id
        $this->dispatchBrowserEvent('show-deletetipo_subcontrol-confirmation-modal');
    }

    public function delete()
    {
        try{
            DB::beginTransaction();
            $subcontrol = Tipo_subcontrol::where('id', $this->tipo_subcontrol_delete_id)->first();
            $countsubcontrol = Relacion_control_subcontrol::where('id_tipo_subcontrol', $this->tipo_subcontrol_delete_id)->get()->count();
            if ($countsubcontrol > 1) {
                # code...
                session()->flash('messaged', 'No se puede eliminar este Tipo de Subcontrol, existen otros Controles configurados !!!');
            } else {
                # code...
                $tipo_subcontrol_del = Tipo_subcontrol::find($this->tipo_subcontrol_delete_id);
                $tipo_subcontrol_del->delete();
                $tipo_subcontrol_rel = DB::table('relacion_control_subcontrols')->where('id_tipo_subcontrol', '=', $this->tipo_subcontrol_delete_id)->delete();
                $date = Carbon::now();
                $id_user = Auth::user()->id;
                $fecha = $date->format('Y-m-d');
                $hora = $date->format('h:i:s');
                $oper = 'DELETE';
                $modulo = 'CONTROLES';
                $descrip = 'Se ha eliminado Tipo Subcontrol: '. $subcontrol->tipo_subcontrol .'';
                Security::create( [
                    'id_user' =>  $id_user,
                    'fecha' => $fecha,
                    'hora' => $hora,
                    'operacion' => $oper,
                    'modulo' => $modulo,
                    'descrip' =>  $descrip,
                ]);
                Log::info(''. $descrip .'',
                [
                    'módulo' => 'CONTROLES',
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('message', 'Se ha eliminado Tipo de Subcontrol ' . $tipo_subcontrol_del->tipo_subcontrol);
            }
            DB::commit();
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 3: (Adminsubcontrol). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'code' =>  $e->getCode(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('messaged', 'Error # 3: (Adminsubcontrol). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 3: (Adminsubcontrol). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage()
            );
            $emailexception = 'regis.cacerest@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
            /* Transaction failed. */
        }
        $this->dispatchBrowserEvent('close-modal_tipo_subcontrol');
        $this->tipo_subcontrol_delete_id = '';
        return redirect()->to('/subcontrol');
    }

    //Restaurar
    public function restaurarConfirmation($id)
    {
        $this->tipo_subcontrol_restaurar_id = $id; // id
        $this->dispatchBrowserEvent('show-restaurartipo_subcontrol-confirmation-modal');
    }

    public function restaurar()
    {
        try{
            DB::beginTransaction();
            $subcontrol = Tipo_subcontrol::where('id', $this->tipo_subcontrol_restaurar_id)
                        ->onlyTrashed()
                        ->first();
            $date = Carbon::now();
            $id_user = Auth::user()->id;
            $fecha = $date->format('Y-m-d');
            $hora = $date->format('h:i:s');
            $oper = 'RESTAURAR';
            $modulo = 'CONTROLES';
            $descrip = 'Se ha restaurado Tipo Subcontrol: '. $subcontrol->tipo_subcontrol .'';

            $subcontrol->restore();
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
                'módulo' => 'CONTROL',
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('message', 'Tipo Subcontrol '. $subcontrol->tipo_subcontrol .' Restaurado Correctamente !!!');
            $this->dispatchBrowserEvent('close-modal_tipo_subcontrol');
            $this->tipo_subcontrol_restaurar_id = '';
            return redirect()->to('/subcontrol');
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 4: (Adminsubcontrol). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'code' =>  $e->getCode(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('messaged', 'Error # 4: (Adminsubcontrol). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 4: (Adminsubcontrol). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage()
            );
            $emailexception = 'regis.cacerest@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
            /* Transaction failed. */
        }
    }

    public function cancel()
    {
        $this->cancel = 1;
        $this->dispatchBrowserEvent('close-modal_tipo_subcontrol');
    }
}
