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

class AdminConveniosController extends Component
{
    public function __construct()
    {
        set_time_limit(0);
        ini_set("memory_limit",-1);
        ini_set('max_execution_time', 0);
    }

    public $csrfToken, $mostrar, $partida, $id_grupo, $sector, $categoria, $cargo, $lau_min_men, $lau_min_h, $jornada_d, $jornada_h, $nombre_grupo, $convenios_delete_id;
    public $convenioDatos = [];

    protected $listeners = [
        'reviewSectionRefresh' => '$refresh',
    ];

    protected $rules = [
        'id_grupo' => 'required',
        'sector' => 'max:480|regex:/^[a-zA-Z0-9-\/_.,ºÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'categoria' => 'max:480|regex:/^[a-zA-Z0-9-\/_.,ºÑñÁÉÍÓÚáéíóú#\()\s%:]+$/u',
        'cargo' => 'max:480|regex:/^[a-zA-Z0-9-\/_.,ºÑñÁÉÍÓÚáéíóú#\()\s%:]+$/u',
        'lau_min_men' => 'numeric',
        'lau_min_h' => 'numeric',
        'jornada_d' => 'numeric',
        'jornada_h' => 'numeric'
    ];

    protected $rulesregister = [
        'id_grupo' => 'required',
        'sector' => 'required|min:3|max:480|regex:/^[a-zA-Z0-9-\/_.,ºÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'categoria' => 'required|min:3|max:480|regex:/^[a-zA-Z0-9-\/_.,ºÑñÁÉÍÓÚáéíóú#\()\s%:]+$/u',
        'cargo' => 'required|min:3|max:480|regex:/^[a-zA-Z0-9-\/_.,ºÑñÁÉÍÓÚáéíóú#\()\s%:]+$/u'
    ];

    protected $rulesregister1 = [
        'id_grupo' => 'required',
        'cargo' => 'required|min:3|max:480|regex:/^[a-zA-Z0-9-\/_.,ºÑñÁÉÍÓÚáéíóú#\()\s%:]+$/u'

    ];

    protected $rulesregister2 = [
        'id_grupo' => 'required',
        'categoria' => 'required|min:3|max:480|regex:/^[a-zA-Z0-9-\/_.,ºÑñÁÉÍÓÚáéíóú#\()\s%:]+$/u',
        'cargo' => 'required|min:3|max:480|regex:/^[a-zA-Z0-9-\/_.,ºÑñÁÉÍÓÚáéíóú#\()\s%:]+$/u'
    ];

    protected $rulesregister3 = [
        'id_grupo' => 'required',
        'sector' => 'required|min:3|max:480|regex:/^[a-zA-Z0-9-\/_.,ºÑñÁÉÍÓÚáéíóú#\()\s%:]+$/u',
        'cargo' => 'required|min:3|max:480|regex:/^[a-zA-Z0-9-\/_.,ºÑñÁÉÍÓÚáéíóú#\()\s%:]+$/u'
    ];

    protected $rules1 = [
        'descrip_grupo' => 'required|min:3|max:480|regex:/^[a-zA-Z0-9-\/_.,ºÑñÁÉÍÓÚáéíóú#\()\s]+$/u'
    ];

    protected $rules2 = [
        'nombre_grupo' => 'required|min:3|max:280|unique:App\Models\Grupo,nombre|regex:/^[a-zA-Z0-9-\/_.,ºÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'descrip_grupo' => 'required|min:3|max:480|regex:/^[a-zA-Z0-9-\/_.,ºÑñÁÉÍÓÚáéíóú#\()\s]+$/u'
    ];

    protected $message = [
        'id_grupo.required' => 'Campo Nombre es requerido.',
        'sector.max' => 'Campo Nombre no puede tener más de 480 caracteres.',
        'sector.regex' => 'Existen caracteres no permitidos.',
        'categoria.max' => 'Campo Nombre no puede tener más de 480 caracteres.',
        'categoria.regex' => 'Existen caracteres no permitidos.',
        'cargo.max' => 'Campo Nombre no puede tener más de 480 caracteres.',
        'cargo.regex' => 'Existen caracteres no permitidos.',
        'lau_min_men.numeric' => 'Solamente pueden ser caracteres numéricos.',
        'lau_min_h.numeric' => 'Solamente pueden ser caracteres numéricos.',
        'jornada_d.numeric' => 'Solamente pueden ser caracteres numéricos.',
        'jornada_h.numeric' => 'Solamente pueden ser caracteres numéricos.'
    ];

    public function cleanVars()
    {
        $this->id_grupo = null;
        $this->sector = null;
        $this->categoria = null;
        $this->cargo = null;
        $this->lau_min_men = null;
        $this->lau_min_h = null;
        $this->jornada_d = null;
        $this->jornada_h = null;
        $this->nombre_grupo = null;
    }

    //ValidateOnly
    public function updated($fields)
    {
        $message = [
            'id_grupo.required' => 'Campo Nombre es requerido.',
            'sector.max' => 'Campo Nombre no puede tener más de 480 caracteres.',
            'sector.regex' => 'Existen caracteres no permitidos.',
            'categoria.max' => 'Campo Nombre no puede tener más de 480 caracteres.',
            'categoria.regex' => 'Existen caracteres no permitidos.',
            'cargo.max' => 'Campo Nombre no puede tener más de 480 caracteres.',
            'cargo.regex' => 'Existen caracteres no permitidos.',
            'lau_min_men.numeric' => 'Solamente pueden ser caracteres numéricos.',
            'lau_min_h.numeric' => 'Solamente pueden ser caracteres numéricos.',
            'jornada_d.numeric' => 'Solamente pueden ser caracteres numéricos.',
            'jornada_h.numeric' => 'Solamente pueden ser caracteres numéricos.'
        ];
        $this->validateOnly($fields, [
            'id_grupo' => 'required',
            'sector' => 'max:480|regex:/^[a-zA-Z0-9-\/_.,ºÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
            'categoria' => 'max:480|regex:/^[a-zA-Z0-9-\/_.,ºÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
            'cargo' => 'max:480|regex:/^[a-zA-Z0-9-\/_.,ºÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
            'lau_min_men' => 'numeric',
            'lau_min_h' => 'numeric',
            'jornada_d' => 'numeric',
            'jornada_h' => 'numeric'
        ], $message);
    }

    public function mount()
    {
            $this->mostrar = 1;
            $this->id_grupo = 0;
            $this->csrfToken = csrf_token();
            $this->convenioDatos = '';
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
                if ($this->mostrar == 1) {
                    # code...
                    $data = DB::table('grupos')
                                ->join('convenios', 'grupos.id', '=', 'convenios.id_grupo')
                                ->select('*')
                                ->groupBy('nombre')
                                ->orderBy('grupos.id')
                                ->get();
                    $datag = Grupo::all();
                    $sqlgrupo = "SELECT * FROM grupos WHERE id NOT IN (SELECT id_grupo FROM convenios)";
                    $gruposelects = DB::select($sqlgrupo);
                    return view('livewire.admin-convenios-controller', ['convenios'=>$data, 'grupos'=>$datag, 'gruposs'=>$gruposelects, 'perm'=>$perm]);
                }
                elseif ($this->mostrar == 2) {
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
                    $data = DB::table('grupos')
                                ->join('convenios', 'grupos.id', '=', 'convenios.id_grupo')
                                ->where('grupos.id', $this->id_grupo)
                                ->select('*')
                                ->orderBy('grupos.id')
                                ->get();
                    $datag = Grupo::all();
                    $id_grupo = $this->id_grupo;
                    $conveniog = Grupo::where('id', $this->id_grupo)->first();
                    return view('livewire.admin-convenios-controller', ['convenios'=>$data, 'grupos'=>$datag, 'perm'=>$perm, 'conveniog'=>$conveniog, 'id'=>$id_grupo]);
                }
                else {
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
                    $this->convenioDatos = DB::table('grupos')
                                ->join('convenios', 'grupos.id', '=', 'convenios.id_grupo')
                                ->where('grupos.id', $this->id_grupo)
                                ->select('*')
                                ->orderBy('grupos.id')
                                ->get()
                                ->toArray();
                    $datag = Grupo::all();
                    $id_grupo = $this->id_grupo;
                    $conveniog = Grupo::where('id', $this->id_grupo)->first();
                    return view('livewire.admin-convenios-controller', ['grupos'=>$datag, 'perm'=>$perm, 'conveniog'=>$conveniog, 'id'=>$id_grupo]);
                }
            } else {
                # code...
                return view('error.403');
            }
        } else {
            # code...
            return view('/');
        }
    }

    //Registrar Convenio
    public function storeConvenioData()
    {
        $date = Carbon::now();
        $hoy = $date->format('Y-m-d');
        $data = [
            $this->id_grupo,
            $this->sector,
            $this->categoria,
            $this->cargo
        ];
        $this->mostrar = 1;
        try{
            DB::beginTransaction();
            if ($this->sector == '') {
                # code...
                if ($this->categoria == '') {
                    # code...
                    $this->validate($this->rulesregister1, $this->message, $data);
                } else {
                    # code...
                    $this->validate($this->rulesregister2, $this->message, $data);
                }
            } else {
                # code...
                if ($this->categoria == '') {
                    # code...
                    $this->validate($this->rulesregister3, $this->message, $data);
                } else {
                    # code...
                    $this->validate($this->rulesregister, $this->message, $data);
                }
            }
            //Registrar datos de Convenio
            Convenio::create( [
                'id_grupo' => $this->id_grupo,
                'sector' => $this->sector,
                'categoria' => $this->categoria,
                'cargo' => $this->cargo,
                'lau_min_men' => $this->lau_min_men,
                'lau_min_h' => $this->lau_min_h,
                'jornada_d' => $this->jornada_d,
                'jornada_h' => $this->jornada_h,
                'partida' => $this->partida,
            ]);
            $grupo = Grupo::where('id', $this->id_grupo)->first();
            $nombre_grupo = $grupo->nombre;
            $id_user = Auth::user()->id;
            $fecha = $date->format('Y-m-d');
            $hora = $date->format('h:i:s');
            $oper = 'REGISTRAR';
            $modulo = 'CONVENIOS';
            $descrip = 'Se ha creado un Convenios: '. mb_strtoupper($nombre_grupo) .'';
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
            Log::info('Se ha creado un Convenios: '. mb_strtoupper($nombre_grupo) .'',
            [
                'módulo' => 'CONVENIOS',
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 1: (AdminConveniosControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
            session()->flash('messaged', 'Error # 1: (AdminConveniosControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 1: (AdminConveniosControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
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
        $this->dispatchBrowserEvent('close-modal_convenios');
        return redirect()->to('/convenios');
    }

    public function crearconvenio()
    {
        $this->dispatchBrowserEvent('show-crear-convenios-modal');
    }

    public function cancelcrear()
    {
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_convenios');
        return redirect()->to('/convenios');
    }
    //Fin Registrar Convenio

    //Editar Convenio
    public function verConvenio($id)
    {
        $this->mostrar = 2;
        $this->id_grupo = $id;
    }

    public function editConvenio($id)
    {
        $this->mostrar = 3;
        $this->id_grupo = $id;
    }

    public function submit()
    {
        $date = Carbon::now();
        $hoy = $date->format('Y-m-d');
        try{
            DB::beginTransaction();
            foreach ($this->convenioDatos as $convenioDato) {
                $this->validate([
                    "convenioDatos.*.sector" => 'nullable|min:3|max:480|regex:/^[a-zA-Z0-9-\/_.,ºÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
                    "convenioDatos.*.categoria" => 'nullable|min:3|max:480|regex:/^[a-zA-Z0-9-\/_.,ºÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
                    "convenioDatos.*.cargo" => 'required|min:3|max:480|regex:/^[a-zA-Z0-9-\/_.,ºÑñÁÉÍÓÚáéíóú#\()\s:]+$/u',
                    /* "convenioDatos.*.lau_min_men" => 'nullable|regex:/^\d+(\.\d{1,2})?$/',
                    "convenioDatos.*.lau_min_h" => 'nullable|regex:/^\d+(\.\d{1,2})?$/',
                    "convenioDatos.*.jornada_d" => 'nullable|regex:/^\d+(\.\d{1,2})?$/',
                    "convenioDatos.*.jornada_h" => 'nullable|regex:/^\d+(\.\d{1,2})?$/',
                    "convenioDatos.*.partida" => 'nullable|regex:/^\d+(\.\d{1,2})?$/', */
                    "convenioDatos.*.lau_min_men" => 'nullable|max:480|regex:/^[a-zA-Z0-9-\/_.,ºÑñÁÉÍÓÚ-áéíóú#\()\s:]+$/u',
                    "convenioDatos.*.lau_min_h" => 'nullable|max:480|regex:/^[a-zA-Z0-9-\/_.,ºÑñÁÉÍÓÚáéí-óú#\()\s:]+$/u',
                    "convenioDatos.*.jornada_d" => 'nullable|max:480|regex:/^[a-zA-Z0-9-\/_.,ºÑñÁÉÍÓÚáéí-óú#\()\s:]+$/u',
                    "convenioDatos.*.jornada_h" => 'nullable|max:480|regex:/^[a-zA-Z0-9-\/_.,ºÑñÁÉÍÓÚáéí-óú#\()\s:]+$/u',
                    "convenioDatos.*.partida" => 'nullable|max:480|regex:/^[a-zA-Z0-9-\/_.,ºÑñÁÉÍÓÚáéí-óú#\()\s%:]+$/u',
                ]);
                Convenio::where('id', $convenioDato['id'])->update([
                    'sector' => $convenioDato['sector'],
                    'categoria' => $convenioDato['categoria'],
                    'cargo' => $convenioDato['cargo'],
                    'lau_min_men' => $convenioDato['lau_min_men'],
                    'lau_min_h' => $convenioDato['lau_min_h'],
                    'jornada_d' => $convenioDato['jornada_d'],
                    'jornada_h' => $convenioDato['jornada_h'],
                    'partida' => $convenioDato['partida'],
                ]);
            }
            DB::commit();
            /* Transaction successful. */
            $conv = Grupo::where('id', $this->id_grupo)->first();
            $id_user = Auth::user()->id;
            $fecha = $date->format('Y-m-d');
            $hora = $date->format('h:i:s');
            $oper = 'UPDATE';
            $modulo = 'CONVENIOS';
            $descrip = 'Se ha creado un Convenios: '. mb_strtoupper($conv->nombre) .'';
            Security::create( [
                    'id_user' =>  $id_user,
                    'fecha' => $fecha,
                    'hora' => $hora,
                    'operacion' => $oper,
                    'modulo' => $modulo,
                    'descrip' =>  $descrip,
                ]);
            Log::info('Se ha actualizado Convenio: '. mb_strtoupper($conv->nombre) .'',
            [
                'módulo' => 'CONVENIOS',
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 2: (AdminConveniosControlller). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'code' =>  $e->getCode(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('messaged', 'Error # 2: (AdminConveniosControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 2: (AdminConveniosControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage()
            );
            $emailexception = 'regis.cacerest@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
            /* Transaction failed. */
        }

        session()->flash('message', 'Se ha actualizado Convenio: '. mb_strtoupper($conv->nombre) .'');
        return redirect()->to('/convenios');
    }
    //Fin Editar

    //Borrar Convenio
    //Delete Confirmation
    public function deleteConfirmation($id)
    {
        $this->convenios_delete_id = $id; //convenio id
        $this->dispatchBrowserEvent('show-deleteconvenios-confirmation-modal');
    }

    public function delete()
    {
        $date = Carbon::now();
        $hoy = $date->format('Y-m-d');
        try{
            DB::beginTransaction();
            $convenio = DB::table('grupos')
                    ->join('convenios', 'grupos.id', '=', 'convenios.id_grupo')
                    ->where('grupos.id', '=', $this->convenios_delete_id)
                    ->select('grupos.*')
                    ->get();
            DB::table('convenios')->where('id_grupo', '=', $this->convenios_delete_id)->delete();
            Log::info('Se ha eliminado el Convenio: '. mb_strtoupper($convenio[0]->nombre) .'',
                [
                    'módulo' => 'CONVENIOS',
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);

                $this->dispatchBrowserEvent('close-modal_convenios');

            DB::commit();
            /* Transaction successful. */
            $grupo = Grupo::where('id', $this->convenios_delete_id)->first();
            $nombre_grupo = $grupo->nombre;
            $id_user = Auth::user()->id;
            $fecha = $date->format('Y-m-d');
            $hora = $date->format('h:i:s');
            $oper = 'ELIMINAR';
            $modulo = 'CONVENIOS';
            $descrip = 'Se ha eliminado Convenio: '. mb_strtoupper($nombre_grupo) .'';
            Security::create( [
                'id_user' =>  $id_user,
                'fecha' => $fecha,
                'hora' => $hora,
                'operacion' => $oper,
                'modulo' => $modulo,
                'descrip' =>  $descrip,
            ]);
            $this->convenios_delete_id = '';
            return redirect()->to('/convenios');
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 3: (AdminConveniosControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
            session()->flash('messaged', 'Error # 3: (AdminConveniosControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 3: (AdminConveniosControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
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
        $this->convenios_delete_id = '';
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_convenios');
        return redirect()->to('/convenios');
    }
}
