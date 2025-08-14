<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Security;
use App\Models\Empresa_tipo_documento;
use App\Models\Permiso;
use App\Models\Tipo_documento;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use App\Mail\MessageExceptionSystem;
use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\SentMessage;

class Admindocum extends Component
{
    public $tipodocumento, $prioridad, $edit_tipo_documento_id, $tipo_documento, $edit_tipo_documento_nombre, $tipo_documento_restaurar_id, $tipo_documento_delete_id;

    protected $listeners = [
        'reviewSectionRefresh' => '$refresh',
    ];

    protected $rules = [
        'tipo_documento' => 'required|min:3|max:100|unique:App\Models\Tipo_documento,tipo_documento|regex:/^[a-zA-Z0-9-\/_.;ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'prioridad' => 'required|integer|min:1|max:100|unique:App\Models\Tipo_documento,prioridad',
    ];

    protected $rulesa = [
        'tipo_documento' => 'required|min:3|max:100|unique:App\Models\Tipo_documento,tipo_documento|regex:/^[a-zA-Z0-9-\/_.;ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
    ];

    protected $rulesb = [
        'prioridad' => 'required|integer|min:1|max:100|unique:App\Models\Tipo_documento,prioridad',
    ];

    protected $message = [
        'tipo_documento.required' => 'Campo Tipo de Documento es requerido.',
        'tipo_documento.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
        'tipo_documento.unique' => 'El Nombre de Tipo de Documento ya existe.',
        'prioridad.required' => 'Campo Prioridad es requerido.',
        'prioridad.min' => 'El campo Prioridad debe ser mayor a 0.',
        'prioridad.max' => 'El campo Prioridad debe ser menor a 100.',
        'prioridad.unique' => 'El campo Prioridad ya existe.',
        'prioridad.integer' => 'Solamente pueden ser caracteres numéricos',
    ];

    public function cleanVars()
    {
        $this->tipo_documento = null;
        $this->prioridad = null;
    }

    //ValidateOnly
    public function updated($fields)
    {
        $message = [
            'tipo_documento.required' => 'Campo Tipo de Documento es requerido.',
            'tipo_documento.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
            'tipo_documento.unique' => 'El Nombre de Tipo de Documento ya existe.',
            'prioridad.required' => 'Campo Prioridad es requerido.',
            'prioridad.min' => 'El campo Prioridad debe ser mayor a 0.',
            'prioridad.max' => 'El campo Prioridad debe ser menor a 100.',
            'prioridad.unique' => 'El campo Prioridad ya existe.',
            'prioridad.integer' => 'Solamente pueden ser caracteres numéricos',

        ];
        $this->validateOnly($fields, [
            'tipo_documento' => 'required|min:3|max:100|unique:App\Models\Tipo_documento,tipo_documento|regex:/^[a-zA-Z0-9-\/_.;ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
            'prioridad' => 'required|integer|min:1|max:100|unique:App\Models\Tipo_documento,prioridad',
        ], $message);
    }

    //RENDER
    public function render()
    {
        if (auth()->check()) {
            $id_user = Auth::user()->id;
            $date = Carbon::now();
            $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
            session(['hoy' => $hoy]);

            $data = Tipo_documento::orderBy('prioridad')->get();
            return view('livewire.admindocum', ['tdocumentos'=>$data])->layout('livewire.layouts.base');
        }
        else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador Adminempresast.');
            return redirect()->route('inicio');
        }
    }

    //Registrar Tipo Documento
    public function storeTipo_DocumentoData()
    {
        $data = [
            $this->tipo_documento,
            $this->prioridad,
        ];
        $this->validate($this->rules, $this->message, $data);
        //Registrar datos de tipo de documento
        try{
            DB::beginTransaction();
            Tipo_documento::create( [
                'tipo_documento' =>  $this->tipo_documento,
                'prioridad' =>  $this->prioridad,
            ]);
            $date = Carbon::now();
            $id_user = Auth::user()->id;
            $fecha = $date->format('Y-m-d');
            $hora = $date->format('h:i:s');
            $oper = 'REGISTRAR';
            $modulo = 'DOCUMENTOS';
            $descrip = 'Registrado Tipo de Documento: '. $this->tipo_documento;
            Security::create( [
                'id_user' =>  $id_user,
                'fecha' => $fecha,
                'hora' => $hora,
                'operacion' => $oper,
                'modulo' => $modulo,
                'descrip' =>  $descrip,
            ]);
            session()->flash('message', 'Nuevo Tipo de Documento ha sido registrado correctamente !!!');
            DB::commit();
            Log::info(''. $descrip .'',
            [
                'módulo' => 'DOCUMENTOS',
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 1: (Admindocum). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'code' =>  $e->getCode(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('messaged', 'Error # 1: (Admindocum). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 1: (Admindocum). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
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
        $this->dispatchBrowserEvent('close-modal-tipo_documento');
        return redirect()->to('/admdocum');
    }

    public function creartipo_documento()
    {
        $this->resetValidation();
        $this->cleanVars();
        $this->dispatchBrowserEvent('show-crear-tipo_documento-modal');
    }

    public function cancelcrear()
    {
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal-tipo_documento');
        return redirect()->to('/admdocum');
    }
    //Fin Registrar Tipo Control

    //Editar Tipo Control
    public function editTipo_Documento($id)
    {
        $documento = Tipo_documento::where('id', $id)->first();
        $this->edit_tipo_documento_id = $documento->id;
        $this->edit_tipo_documento_nombre = $documento->tipo_documento;
        $this->tipo_documento =  $documento->tipo_documento;
        $this->prioridad =  $documento->prioridad;
        $this->dispatchBrowserEvent('show-edit-tipo_documento-modal');
    }

    public function editTipo_DocumentoData()
    {
        $documento = Tipo_documento::where('id', $this->edit_tipo_documento_id)->first();
        $date = Carbon::now();
        $id_user = Auth::user()->id;
        $fecha = $date->format('Y-m-d');
        $hora = $date->format('h:i:s');
        $oper = 'UPDATE';
        $modulo = 'DOCUMENTOS';
        $descrip = 'Se ha actualizado Tipo de Documento: '. $documento->tipo_documento.' -> '.$this->tipo_documento;
        if ($documento->tipo_documento === $this->tipo_documento) {
            # code...
            if ($documento->prioridad === $this->prioridad) {
                # code...
                session()->flash('message', 'No se han cambiado datos del Tipo de Documento !!!');
                    goto f;
            } else {
                # code...
                $documento->prioridad = $this->prioridad;
                $this->validate($this->rulesb, $this->message);
                session()->flash('message', 'No se ha cambiado prioridad del Tipo de Documento !!!');
            }
        }
        else {
            # code...
            if ($documento->prioridad === $this->prioridad) {
                # code...
                $documento->tipo_documento = $this->tipo_documento;
                $this->validate($this->rulesa, $this->message);
                session()->flash('message', 'Se ha actualizado correctamente el Tipo de Documento !!!');
            } else {
                # code...
                $documento->tipo_documento = $this->tipo_documento;
                $documento->prioridad = $this->prioridad;
                $this->validate($this->rules, $this->message);
                session()->flash('message', 'Se ha actualizado correctamente el Tipo de Documento !!!');
            }
        }
        try{
            DB::beginTransaction();
            $documento->save();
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
                'módulo' => 'DOCUMENTOS',
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 2: (Adminempleados). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'code' =>  $e->getCode(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('messaged', 'Error # 2: (Adminempleados). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 2: (Adminempleados). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage()
            );
            $emailexception = 'regis.cacerest@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
            /* Transaction failed. */
        }

        f:
        //Limpiar
        $this->resetInputs();
        //Para ocultar la modal
        $this->dispatchBrowserEvent('close-modal_tipo_documento');
        return redirect()->to('/admdocum');
    }

    //Cerrar Modal
    public function close_edit_tipo_documento()
    {
        $this->resetValidation();
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_tipo_documento');
        $this->emit('reviewSectionRefresh');
        return redirect()->to('/admdocum');
    }

    //Reset inputs
    public function resetInputs()
    {
        $this->tipo_documento = '';
    }
    //Fin Editar

    //Borrar Tipo de Documento
    //Delete Confirmation
    public function deleteConfirmation($id)
    {
        $this->tipo_documento_delete_id = $id; //tipo_documento id
        $this->dispatchBrowserEvent('show-deletetipo_documento-confirmation-modal');
    }

    public function delete()
    {
        $documento = Tipo_documento::where('id', $this->tipo_documento_delete_id)->first();
        $documentoact = Empresa_tipo_documento::where('id_tipo_doc', $documento->id)->first();
        if (isset($documentoact)) {
            # code...
            session()->flash('messaged', 'Tipo de Documento activo, no puede borrarse. !!!');
        }
        else{
            try{
                DB::beginTransaction();
                $documento->delete();
                $date = Carbon::now();
                $id_user = Auth::user()->id;
                $fecha = $date->format('Y-m-d');
                $hora = $date->format('h:i:s');
                $oper = 'DELETE';
                $modulo = 'DOCUMENTOS';
                $descrip = 'Se ha borrado Tipo de Documento: '. $documento->tipo_documento;
                Security::create( [
                    'id_user' =>  $id_user,
                    'fecha' => $fecha,
                    'hora' => $hora,
                    'operacion' => $oper,
                    'modulo' => $modulo,
                    'descrip' =>  $descrip,
                ]);
                session()->flash('message', 'Tipo de Documento Borrado Correctamente.');
                DB::commit();
                Log::info(''. $descrip .'',
                [
                    'módulo' => 'DOCUMENTOS',
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 3: (Adminempleados). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 3: (Adminempleados). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 3: (Adminempleados). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
        }
        $this->dispatchBrowserEvent('close-modal_tipo_documento');
        $this->tipo_documento_delete_id = '';
        return redirect()->to('/admdocum');
    }

    public function cancel()
    {
        $this->tipo_documento_delete_id = '';
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_tipo_documento');
        return redirect()->to('/admdocum');
    }
}
