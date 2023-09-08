<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Tipo_control;
use App\Models\Control_empleado;
use App\Models\Security;
use App\Models\Empresa_tipo_documento;
use App\Models\Tipo_documento;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class Admindocum extends Component
{
    public $tipodocumento, $edit_tipo_documento_id, $tipo_documento, $edit_tipo_documento_nombre, $tipo_documento_restaurar_id, $tipo_documento_delete_id;

    protected $listeners = [
        'reviewSectionRefresh' => '$refresh',
    ];

    protected $rules = [
        'tipo_documento' => 'required|min:3|max:100|unique:App\Models\Tipo_documento,tipo_documento|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
    ];

    protected $message = [
        'tipo_documento.required' => 'Campo Tipo de Documento es requerido.',
        'tipo_documento.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
        'tipo_documento.unique' => 'El Nombre de Tipo de Documento ya existe.',

    ];

    public function cleanVars()
    {
        $this->tipo_documento = null;
    }

    //ValidateOnly
    public function updated($fields)
    {
        $message = [
            'tipo_documento.required' => 'Campo Tipo de Control es requerido.',
            'tipo_documento.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
            'tipo_documento.unique' => 'El Nombre de Tipo de Control ya existe.',

        ];
        $this->validateOnly($fields, [
            'tipo_documento' => 'required|min:3|max:100|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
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
                $data = DB::table('tipo_documentos')->get();
                return view('livewire.admindocum', ['tdocumentos'=>$data])->layout('livewire.layouts.base');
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

    //Registrar Tipo Documento
    public function storeTipo_DocumentoData()
    {
        $data = [
            $this->tipo_documento
        ];
        $this->validate($this->rules, $this->message, $data);
        //Registrar datos de tipo de documento
        Tipo_documento::create( [
            'tipo_documento' =>  $this->tipo_documento,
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
            session()->flash('message', 'No se han cambiado datos del Tipo de Documento !!!');
                    goto f;
        }
        else {
            # code...
            $documento->tipo_documento = $this->tipo_documento;
            $this->validate($this->rules, $this->message);
            session()->flash('message', 'Se ha actualizado correctamente el Tipo de Documento !!!');
        }
        //Registrar datos de Tipo de Documento
        $documento->save();
        Security::create( [
            'id_user' =>  $id_user,
            'fecha' => $fecha,
            'hora' => $hora,
            'operacion' => $oper,
            'modulo' => $modulo,
            'descrip' =>  $descrip,
        ]);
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