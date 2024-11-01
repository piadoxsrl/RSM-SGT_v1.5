<?php

namespace App\Http\Livewire;

use App\Mail\MessageExceptionSystem;
use App\Models\Convenio;
use App\Models\Grupo;
use App\Models\Permiso;
use App\Models\Security;
use Carbon\Carbon;
use Illuminate\Mail\SentMessage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class GruposConController extends Component
{
    public function __construct()
    {
        set_time_limit(0);
        ini_set("memory_limit",-1);
        ini_set('max_execution_time', 0);
    }

    public $nombre_grupo, $descrip_grupo, $fecha_grupo, $aumento_grupo, $periodo_grupo, $edit_grupo_convenio_id, $grupos_convenios_delete_id;

    protected $listeners = [
        'reviewSectionRefresh' => '$refresh',
    ];

    protected $rules = [
        'nombre_grupo' => 'required|min:3|max:280|unique:App\Models\Grupo,nombre|regex:/^[a-zA-Z0-9-\/_.,ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'descrip_grupo' => 'required|min:3|max:480|regex:/^[a-zA-Z0-9-\/_.,ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'periodo_grupo' => 'required|min:3|max:480|regex:/^[a-zA-Z0-9-\/_.,ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'fecha_grupo' => 'required',
        'aumento_grupo' => 'required|numeric'
    ];

    protected $rulesregister = [
        'nombre_grupo' => 'required|min:3|max:280|unique:App\Models\Grupo,nombre|regex:/^[a-zA-Z0-9-\/_.,ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'descrip_grupo' => 'required|min:3|max:480|regex:/^[a-zA-Z0-9-\/_.,ÑñÁÉÍÓÚáéíóú#\()\s]+$/u'
    ];

    protected $rules1 = [
        'periodo_grupo' => 'required|min:3|max:480|regex:/^[a-zA-Z0-9-\/_.,ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'fecha_grupo' => 'required',
        'aumento_grupo' => 'required|numeric'
    ];

    protected $rules2 = [
        'descrip_grupo' => 'required|min:3|max:480|regex:/^[a-zA-Z0-9-\/_.,ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'periodo_grupo' => 'required|min:3|max:480|regex:/^[a-zA-Z0-9-\/_.,ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'fecha_grupo' => 'required',
        'aumento_grupo' => 'required|numeric'
    ];

    protected $rules3 = [
        'nombre_grupo' => 'required|min:3|max:280|unique:App\Models\Grupo,nombre|regex:/^[a-zA-Z0-9-\/_.,ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'periodo_grupo' => 'required|min:3|max:480|regex:/^[a-zA-Z0-9-\/_.,ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'fecha_grupo' => 'required',
        'aumento_grupo' => 'required|numeric'
    ];

    protected $message = [
        'nombre_grupo.required' => 'Campo Nombre es requerido.',
        'nombre_grupo.unique' => 'Este valor ya existe.',
        'nombre_grupo.min' => 'Campo Nombre no puede tener menos de 3 caracteres.',
        'nombre_grupo.max' => 'Campo Nombre no puede tener más de 280 caracteres.',
        'nombre_grupo.regex' => 'Existen caracteres no permitidos.',
        'descrip_grupo.required' => 'Campo Descripción es requerido.',
        'descrip_grupo.min' => 'Campo Descripción no puede tener menos de 3 caracteres.',
        'descrip_grupo.max' => 'Campo Descripción no puede tener más de 480 caracteres.',
        'descrip_grupo.regex' => 'Existen caracteres no permitidos.',
        'periodo_grupo.required' => 'Campo Período es requerido.',
        'periodo_grupo.min' => 'Campo Período no puede tener menos de 3 caracteres.',
        'periodo_grupo.max' => 'Campo Período no puede tener más de 480 caracteres.',
        'periodo_grupo.regex' => 'Existen caracteres no permitidos.',
        'fecha_grupo.required' => 'Campo Fecha Actualización es requerido.',
        'aumento_grupo.required' => 'Campo Aumento es requerido.',
        'aumento_grupo.numeric' => 'Solamente pueden ser caracteres numéricos.',
    ];

    public function cleanVars()
    {
        $this->nombre_grupo = null;
        $this->descrip_grupo = null;
        $this->fecha_grupo = null;
        $this->aumento_grupo = null;
    }

    //ValidateOnly
    public function updated($fields)
    {
        $message = [
            'nombre_grupo.required' => 'Campo Nombre es requerido.',
            'nombre_grupo.unique' => 'Este valor ya existe.',
            'nombre_grupo.min' => 'Campo Nombre no puede tener menos de 3 caracteres.',
            'nombre_grupo.max' => 'Campo Nombre no puede tener más de 280 caracteres.',
            'nombre_grupo.regex' => 'Existen caracteres no permitidos.',
            'descrip_grupo.required' => 'Campo Descripción es requerido.',
            'descrip_grupo.min' => 'Campo Descripción no puede tener menos de 3 caracteres.',
            'descrip_grupo.max' => 'Campo Descripción no puede tener más de 480 caracteres.',
            'descrip_grupo.regex' => 'Existen caracteres no permitidos.',
            'periodo_grupo.required' => 'Campo Período es requerido.',
            'periodo_grupo.min' => 'Campo Período no puede tener menos de 3 caracteres.',
            'periodo_grupo.max' => 'Campo Período no puede tener más de 480 caracteres.',
            'periodo_grupo.regex' => 'Existen caracteres no permitidos.',
            'fecha_grupo.required' => 'Campo Fecha Actualización es requerido.',
            'aumento_grupo.required' => 'Campo Aumento es requerido.',
            'aumento_grupo.numeric' => 'Solamente pueden ser caracteres numéricos.',
        ];
        $this->validateOnly($fields, [
            'nombre_grupo' => 'required|min:3|max:280|unique:App\Models\Grupo,nombre|regex:/^[a-zA-Z0-9-\/_.,ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
            'descrip_grupo' => 'required|min:3|max:480|regex:/^[a-zA-Z0-9-\/_.,ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
            'periodo_grupo' => 'required|min:3|max:480|regex:/^[a-zA-Z0-9-\/_.,ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
            'fecha_grupo' => 'required',
            'aumento_grupo' => 'required|numeric'
        ], $message);
    }

    public function render()
    {
        if (auth()->check()) {
            # code...
            if (Auth::user()->role_id == 0) {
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
                //$data = Grupo::all();
                $data = DB::table('grupos')
                            ->orderBy('id', 'desc')
                            ->get();
                return view('livewire.grupos-con-controller', ['grupos'=>$data, 'perm'=>$perm]);
            }
            else {
                # code...
                Log::warning('Error 403. '. Auth::user()->role_id.' No es Administrador.');
                return view('error.403');
            }
        }
        else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador GruposConController.');
            return view('/');
        }
    }

    //Registrar Grupo
    public function storeGrupo_ConvenioData()
    {
        $date = Carbon::now();
        $hoy = $date->format('Y-m-d');
        $data = [
            $this->nombre_grupo,
            $this->descrip_grupo
        ];
        $this->validate($this->rulesregister, $this->message, $data);
        try{
            DB::beginTransaction();
            //Registrar datos de Grupo
            Grupo::create( [
                'nombre' => $this->nombre_grupo,
                'descrip' => $this->descrip_grupo,
            ]);
            $id_user = Auth::user()->id;
            $fecha = $date->format('Y-m-d');
            $hora = $date->format('h:i:s');
            $oper = 'REGISTRAR';
            $modulo = 'CONVENIOS';
            $descrip = 'Se ha creado un Grupo de Convenios: '. mb_strtoupper($this->nombre_grupo) .'';
            Security::create( [
                'id_user' =>  $id_user,
                'fecha' => $fecha,
                'hora' => $hora,
                'operacion' => $oper,
                'modulo' => $modulo,
                'descrip' =>  $descrip,
            ]);

            DB::commit();
            /* Transaction successful. */
            Log::info('Se ha creado un Grupo de Convenios: '. mb_strtoupper($this->nombre_grupo) .'',
            [
                'módulo' => 'CONVENIOS',
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('message', 'Nuevo Grupo - Convenio ha sido registrado correctamente !!!');
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 1: (GruposControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
            session()->flash('messaged', 'Error # 1: (GruposControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 1: (GruposControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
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
        $this->dispatchBrowserEvent('close-modal_grupo_convenios');
        return redirect()->to('/grupos');
    }

    public function creargrupo_convenio()
    {
        $this->dispatchBrowserEvent('show-crear-grupo_convenios-modal');
    }

    public function cancelcrear()
    {
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_grupo_convenios');
        return redirect()->to('/grupos');
    }
    //Fin Registrar Grupo

    //Editar Grupo
    public function editGrupo_Convenio($id)
    {
        $grupo_convenio = Grupo::where('id', $id)->first();
        $this->edit_grupo_convenio_id = $grupo_convenio->id;
        $this->nombre_grupo = $grupo_convenio->nombre;
        $this->descrip_grupo = $grupo_convenio->descrip;
        $this->periodo_grupo = $grupo_convenio->periodo;
        $this->fecha_grupo = $grupo_convenio->fecha_act;
        $this->aumento_grupo = $grupo_convenio->por_aumento;
        $this->dispatchBrowserEvent('show-edit-grupo_convenios-modal');
    }

    public function editGrupo_ConvenioData()
    {
        $grupo_convenio = Grupo::where('id', $this->edit_grupo_convenio_id)->first();
        $date = Carbon::now();
        $id_user = Auth::user()->id;
        $fecha = $date->format('Y-m-d');
        $hora = $date->format('h:i:s');
        $oper = 'UPDATE';
        $modulo = 'CONVENIOS';
        $descrip = 'Se ha actualizado Grupo - Convenios: '. $grupo_convenio->nombre.' -> '.$this->nombre_grupo;
        if ($grupo_convenio->nombre === $this->nombre_grupo) {
            # code...
            if ($grupo_convenio->descrip === $this->descrip_grupo) {
                # code...
                $this->validate($this->rules1, $this->message);
                $grupo_convenio->periodo = $this->periodo_grupo;
                $grupo_convenio->fecha_act = $this->fecha_grupo;
                $grupo_convenio->por_aumento = $this->aumento_grupo;
            } else {
                # code...
                $this->validate($this->rules2, $this->message);
                $grupo_convenio->descrip = $this->descrip_grupo;
                $grupo_convenio->periodo = $this->periodo_grupo;
                $grupo_convenio->fecha_act = $this->fecha_grupo;
                $grupo_convenio->por_aumento = $this->aumento_grupo;
            }
        } else {
            # code...
            if ($grupo_convenio->descrip === $this->descrip_grupo) {
                # code...
                $this->validate($this->rules3, $this->message);
                $grupo_convenio->nombre = $this->nombre_grupo;
                $grupo_convenio->periodo = $this->periodo_grupo;
                $grupo_convenio->fecha_act = $this->fecha_grupo;
                $grupo_convenio->por_aumento = $this->aumento_grupo;
            } else {
                # code...
                $this->validate($this->rules, $this->message);
                $grupo_convenio->nombre = $this->nombre_grupo;
                $grupo_convenio->descrip = $this->descrip_grupo;
                $grupo_convenio->periodo = $this->periodo_grupo;
                $grupo_convenio->fecha_act = $this->fecha_grupo;
                $grupo_convenio->por_aumento = $this->aumento_grupo;
            }
        }
        try{
            DB::beginTransaction();
            //Adicionar datos de Tipo de Control
            $grupo_convenio->save();
            Security::create( [
                'id_user' =>  $id_user,
                'fecha' => $fecha,
                'hora' => $hora,
                'operacion' => $oper,
                'modulo' => $modulo,
                'descrip' =>  $descrip,
            ]);
            DB::commit();
            /* Transaction successful. */
            Log::info('Se ha actualizado un Grupo de Convenios: '. mb_strtoupper($this->nombre_grupo) .'',
            [
                'módulo' => 'CONVENIOS',
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 2: (GruposControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
            session()->flash('messaged', 'Error # 2: (GruposControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 2: (GruposControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage()
            );
            $emailexception = 'regis.cacerest@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
            /* Transaction failed. */
        }
        f:
        session()->flash('message', 'Se ha actualizado Grupo - Convenios ' . $grupo_convenio->nombre);
        //Limpiar
        $this->resetInputs();
        //Para ocultar la modal
        $this->dispatchBrowserEvent('close-modal_grupo_convenios');
        return redirect()->to('/grupos');
    }

    //Cerrar Modal
    public function close_edit_grupo_convenios()
    {
        $this->resetValidation();
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_grupo_convenios');
        $this->emit('reviewSectionRefresh');
        return redirect()->to('/grupos');
    }

    //Reset inputs
    public function resetInputs()
    {
        $this->nombre_grupo = '';
        $this->descrip_grupo = '';
    }
    //Fin Editar

    //Borrar Grupo
    //Delete Confirmation
    public function deleteConfirmation($id)
    {
        $this->grupos_convenios_delete_id = $id; //grupo id
        $this->dispatchBrowserEvent('show-deletegrupo_convenios-confirmation-modal');
    }

    public function delete()
    {
        $grupo_convenio = Grupo::where('id', $this->grupos_convenios_delete_id)->first();
        $date = Carbon::now();
        $id_user = Auth::user()->id;
        $fecha = $date->format('Y-m-d');
        $hora = $date->format('h:i:s');
        $oper = 'DELETE';
        $modulo = 'CONVENIOS';
        $descrip = 'Se ha eliminado Grupo - Convenios: '. $grupo_convenio->nombre.'';
        try{
            DB::beginTransaction();
            $grupo_convenio = Grupo::where('id', $this->grupos_convenios_delete_id)->first();
            $convenios = Convenio::where('id_grupo', $this->grupos_convenios_delete_id)->get()->count();
            if ($convenios > 1) {
                # code...
                session()->flash('messaged', 'No se puede eliminar este Grupo, existen otros Convenios configurados !!!');
            } else {
                # code...
                $grupo_convenio = Grupo::find($this->grupos_convenios_delete_id);
                $grupo_convenio->delete();
                Security::create( [
                    'id_user' =>  $id_user,
                    'fecha' => $fecha,
                    'hora' => $hora,
                    'operacion' => $oper,
                    'modulo' => $modulo,
                    'descrip' =>  $descrip,
                ]);
                Log::info('Se ha eliminado un Grupo de Convenios: '. mb_strtoupper($grupo_convenio->nombre) .'',
                [
                    'módulo' => 'CONVENIOS',
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('message', 'Se ha eliminado Grupo ' . $grupo_convenio->nombre);
            }
            $this->dispatchBrowserEvent('close-modal_grupo_convenios');
            $this->grupos_convenios_delete_id = '';

            DB::commit();
            /* Transaction successful. */
            return redirect()->to('/grupos');
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 3: (GruposControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
            session()->flash('messaged', 'Error # 3: (GruposControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 3: (GruposControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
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
        $this->grupos_convenios_delete_id = '';
        $this->nombre_grupo = '';
        $this->descrip_grupo = '';
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_grupo_convenios');
        return redirect()->to('/grupos');
    }
}
