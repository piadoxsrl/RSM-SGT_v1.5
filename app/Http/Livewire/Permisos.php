<?php

namespace App\Http\Livewire;

use App\Models\Permiso;
use App\Models\Permission;
use App\Models\Security;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use App\Mail\MessageExceptionSystem;
use Illuminate\Mail\SentMessage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;


class Permisos extends Component
{
    public $user_id, $permiso, $edit_permiso_id, $descrip, $edit_permiso_nombre, $permiso_restaurar_id, $permiso_delete_id;

    protected $listeners = [
        'reviewSectionRefresh' => '$refresh',
    ];

    protected $rules = [
        'permiso' => 'required|min:3|max:30|unique:App\Models\Permission,permiso|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'descrip' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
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
            'permiso' => 'required|min:3|max:30|unique:App\Models\Permission,permiso|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
            'descrip' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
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
                Log::warning('Error 403. '. Auth::user()->role_id.' No es Administrador.');
                return view('error.403');
            }
        }
        else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador Permisos.');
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
        try{
            DB::beginTransaction();
            Permission::create( [
                'permiso' => $this->permiso,
                'descrip' => $this->descrip,
            ]);
            $date = Carbon::now();
            $id_user = Auth::user()->id;
            $fecha = $date->format('Y-m-d');
            $hora = $date->format('h:i:s');
            $oper = 'REGISTRAR';
            $modulo = 'PERMISOS';
            $descrip = 'Se ha creado el Permiso: '. mb_strtoupper($this->permiso) .'';
            Security::create( [
                'id_user' =>  $id_user,
                'fecha' => $fecha,
                'hora' => $hora,
                'operacion' => $oper,
                'modulo' => $modulo,
                'descrip' =>  $descrip,
            ]);
            DB::commit();
            session()->flash('message', 'Nuevo Permiso ha sido registrado correctamente !!!');
            Log::info('Se ha creado el Permiso: '. mb_strtoupper($this->permiso) .'',
            [
                'módulo' => 'PERMISOS',
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            /* Transaction successful. */
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 1: (Permisos). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'code' =>  $e->getCode(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('messaged', 'Error # 1: (Permisos). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 1: (Permisos). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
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
        $date = Carbon::now();
        $id_user = Auth::user()->id;
        $fecha = $date->format('Y-m-d');
        $hora = $date->format('h:i:s');
        $oper = 'UPDATE';
        $modulo = 'PERMISOS';
        $descrip = 'ACTUALIZADO Permiso: '. $permiso->permiso .' -> '.$this->permiso.' - Descripción: '. $permiso->descrip .' -> '.$this->descrip.'';
        try{
            DB::beginTransaction();
            if ($permiso->permiso === $this->permiso) {
                # code...
                if ($permiso->descrip === $this->descrip) {
                    # code...
                    session()->flash('message', 'No se han cambiado datos del Permiso !!!');
                    //goto f;
                }
                else {
                    # code...
                    $this->validate($this->rules, $this->message);
                    $permiso->descrip = $this->descrip;
                    session()->flash('message', 'Se ha actualizado correctamente la Descripción del Permiso!!!');
                }
            }
            else {
                # code...
                if ($permiso->descrip === $this->descrip) {
                    # code...

                    $this->validate($this->rules, $this->message);
                    $permiso->permiso = $this->permiso;
                    session()->flash('message', 'Se ha actualizado correctamente el Nombre del Permiso !!!');
                }
                else {
                    # code...
                    $permiso->descrip = $this->descrip;
                    $permiso->permiso = $this->permiso;
                    $this->validate($this->rules, $this->message);
                    session()->flash('message', 'Se ha actualizado correctamente el Nombre y Descripción del Permiso !!!');
                }
            }
            //Adicionar datos de Permisos
            $permiso->save();
            Security::create( [
                'id_user' =>  $id_user,
                'fecha' => $fecha,
                'hora' => $hora,
                'operacion' => $oper,
                'modulo' => $modulo,
                'descrip' =>  $descrip,
            ]);
            DB::commit();
            Log::info('ACTUALIZADO Permiso: '. $permiso->permiso .' -> '.$this->permiso.' - Descripción: '. $permiso->descrip .' -> '.$this->descrip.'',
            [
                'módulo' => 'PERMISOS',
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            /* Transaction successful. */
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 2: (Permisos). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'code' =>  $e->getCode(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('messaged', 'Error # 2: (Permisos). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 2: (Permisos). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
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
        try{
            DB::beginTransaction();
            $permiso = Permission::where('id', $this->permiso_delete_id)->first();
            $permisoact = Permiso::where('permiso', $permiso->permiso)->first();
            $date = Carbon::now();
            $id_user = Auth::user()->id;
            $fecha = $date->format('Y-m-d');
            $hora = $date->format('h:i:s');
            $oper = 'DELETE';
            $modulo = 'PERMISOS';
            $descrip = 'Se ha borrado Permiso: '. $permiso->permiso .'';
            if (isset($permisoact)) {
                # code...
                session()->flash('messaged', 'Existen Permisos activos, no puede borrarse. !!!');
            }
            else{
                $permiso->delete();
                Security::create( [
                    'id_user' =>  $id_user,
                    'fecha' => $fecha,
                    'hora' => $hora,
                    'operacion' => $oper,
                    'modulo' => $modulo,
                    'descrip' =>  $descrip,
                ]);
                session()->flash('message', 'Permiso Borrado Correctamente.');
            }
            DB::commit();
            Log::info('Se ha borrado Permiso: '. $permiso->permiso .'',
            [
                'módulo' => 'PERMISOS',
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            /* Transaction successful. */
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 3: (Permisos). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'code' =>  $e->getCode(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('messaged', 'Error # 3: (Permisos). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 3: (Permisos). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage()
            );
            $emailexception = 'regis.cacerest@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
            /* Transaction failed. */
        }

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
}
