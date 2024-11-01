<?php

namespace App\Http\Livewire;

use App\Models\Control_empleado;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Empleado;
use App\Models\Empleado_empresa;
use App\Models\Empleado_standby;
use App\Models\Empresat;
use App\Models\Empresa;
use App\Models\Security;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Mail\MessageExceptionSystem;
use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\SentMessage;

class Adminempleados extends Component
{
    public function __construct()
    {
        set_time_limit(0);
        ini_set("memory_limit",-1);
        ini_set('max_execution_time', 0);
    }

    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public  $empleado, $edit_empleado_id, $edit_empleado_nombre, $empleado_restaurar_id, $empleado_delete_id, $ci, $nombre, $apellido, $sug_laudo, $sug_carne_salud, $sug_lic_conducir, $fecha_ingreso, $fecha_egreso, $cargo, $id_empresa;

    protected $listeners = [
        'reviewSectionRefresh' => '$refresh',
    ];

    protected $rules = [
        'ci' => 'required|min:3|max:30|unique:App\Models\Empleado,ci|regex:/^[0-9\s]+$/u',
        'nombre' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'apellido' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'cargo' => 'max:30|nullable|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'sug_laudo' => 'max:30|nullable|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'sug_carne_salud' => 'max:30|nullable|regex:/^[0-9\s]+$/u',
        'sug_lic_conducir' => 'max:30|nullable|regex:/^[[0-9\s]+$/u',
        'fecha_ingreso' => 'required',
        'id_empresa' => 'required',
    ];

    protected $rulesregister = [
        'ci' => 'required|min:3|max:30|regex:/^[0-9\s]+$/u',
        'nombre' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'apellido' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'cargo' => 'max:30|nullable|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'sug_laudo' => 'max:30|nullable|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'sug_carne_salud' => 'max:30|nullable|regex:/^[0-9\s]+$/u',
        'sug_lic_conducir' => 'max:30|nullable|regex:/^[[0-9\s]+$/u',
        'fecha_ingreso' => 'required',
        'id_empresa' => 'required',
    ];

    protected $rulesci = [
        'ci' => 'required|min:3|max:30|regex:/^[0-9\s]+$/u',
        'nombre' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'apellido' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'cargo' => 'max:30|nullable|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'sug_laudo' => 'max:30|nullable|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'sug_carne_salud' => 'max:30|nullable|regex:/^[0-9\s]+$/u',
        'sug_lic_conducir' => 'max:30|nullable|regex:/^[[0-9\s]+$/u',
        'fecha_ingreso' => 'required',
        'id_empresa' => 'required',
    ];

    protected $message = [
        'ci.required' => 'Campo Cédula Identidad es requerido.',
        'ci.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
        'ci.unique' => 'Cédula Identidad ya existe.',
        'nombre.required' => 'Campo Nombre es requerido.',
        'nombre.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
        'apellido.required' => 'Campo Apellidos es requerido.',
        'apellido.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
        'cargo.required' => 'Campo Apellidos es requerido.',
        'cargo.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
        'sug_laudo.required' => 'Campo Laudo es requerido.',
        'sug_laudo.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
        'sug_carne_salud.required' => 'Campo Carné Salud es requerido.',
        'sug_carne_salud.numeric' => 'Solamente pueden ser caracteres numéricos',
        'sug_lic_conducir.required' => 'Campo Carné Conducir es requerido.',
        'sug_lic_conducir.numeric' => 'Solamente pueden ser caracteres numéricos',
        'fecha_ingreso.required' => 'Campo Fecha Ingreso es requerido.',
        'id_empresa.required' => 'Campo Fecha Ingreso es requerido.',
    ];

    public function cleanVars()
    {
        $this->ci = null;
        $this->nombre = null;
        $this->apellido = null;
        $this->sug_laudo = null;
        $this->sug_carne_salud = null;
        $this->sug_lic_conducir = null;
        $this->fecha_ingreso = null;
        $this->cargo = null;
        $this->id_empresa = null;
    }

    //ValidateOnly
    public function updated($fields)
    {
        $message = [
            'ci.required' => 'Campo Cédula Identidad es requerido.',
            'ci.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
            'ci.unique' => 'Cédula Identidad ya existe.',
            'nombre.required' => 'Campo Nombre es requerido.',
            'nombre.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
            'apellido.required' => 'Campo Apellidos es requerido.',
            'apellido.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
            'cargo.required' => 'Campo Apellidos es requerido.',
            'cargo.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
            'sug_laudo.required' => 'Campo Laudo es requerido.',
            'sug_laudo.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
            'sug_carne_salud.required' => 'Campo Carné Salud es requerido.',
            'sug_carne_salud.numeric' => 'Solamente pueden ser caracteres numéricos',
            'sug_lic_conducir.required' => 'Campo Carné Conducir es requerido.',
            'sug_lic_conducir.numeric' => 'Solamente pueden ser caracteres numéricos',
            'fecha_ingreso.required' => 'Campo Fecha Ingreso es requerido.',
            'id_empresa.required' => 'Campo Fecha Ingreso es requerido.',
        ];
        $this->validateOnly($fields, [
            'ci' => 'required|min:3|max:30|regex:/^[0-9\s]+$/u',
            'nombre' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
            'apellido' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
            'cargo' => 'max:30|nullable|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
            'sug_laudo' => 'max:30|nullable|regex:/^[a-zA-Z0-9-\/ÑñÁÉÍÓÚáéíóú\s]+$/u',
            'sug_carne_salud' => 'max:30|nullable|regex:/^[0-9\s]+$/u',
            'sug_lic_conducir' => 'max:30|nullable|regex:/^[[0-9\s]+$/u',
            'fecha_ingreso' => 'required',
            'id_empresa' => 'required',
        ], $message);
    }

    //Render
    public function render()
    {
        try{
            if (auth()->check()) {
                # code...
                if (Auth::user()->role_id == 0) {
                    # code...
                    $date = Carbon::now();
                    $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
                    session(['hoy' => $hoy]);
                    if (session()->has('idempresa')) {
                        # code...
                        $tipo =  session()->get('tipo');
                        $idempresa =  session()->get('idempresa');
                        if ($tipo == 1) {
                            # code...
                            $cliente = Empresa::withTrashed()->find($idempresa);
                            $nom_empresa = $cliente->nombre;
                            $raz_empresa = $cliente->razon;
                            $empresas = DB::table('empresats')->where('id_cli', '=', $idempresa)
                                                            ->where('tipo', '>=', 1)
                                                            ->where('tipo', '!=', 3)
                                                            ->whereNull('deleted_at')->get();
                            $data = Empleado::withTrashed()
                            ->join("empleado_empresas", "empleados.id", "=", "empleado_empresas.id_empl")
                            ->join('empresats', 'empleado_empresas.id_ter', '=', 'empresats.id')
                            ->select("empleados.id AS ID_EMPLEADO", "empleados.nombre AS NOMBRE", "empresats.deleted_at", "empleados.deleted_at", "empleados.apellido AS APELLIDO", "empleados.ci AS CI", "empresats.id AS ID_EMPRESA", "empresats.id_cli AS ID_CLI", "empresats.nombre AS NOMBRE_EMPRESA", "empresats.razon AS RAZON_EMPRESA", "empleado_empresas.ingreso AS INGRESO", "empleado_empresas.egreso AS EGRESO")
                            ->whereNull('empresats.deleted_at')
                            ->where('empresats.id_cli', $idempresa)
                            ->orderby('empleado_empresas.id')
                            ->get();
                        } else {
                            # code...
                            $tercerizada = Empresat::withTrashed()->find($idempresa);
                            $nom_empresa = $tercerizada->nombre;
                            $raz_empresa = $tercerizada->razon;
                            $empresas = DB::table('empresats')->where('id', '=', $tercerizada->id)
                                                            ->where('tipo', '>=', 1)
                                                            ->where('tipo', '!=', 3)
                                                            ->whereNull('deleted_at')->get();
                            $data = Empleado::withTrashed()
                            ->join("empleado_empresas", "empleados.id", "=", "empleado_empresas.id_empl")
                            ->join('empresats', 'empleado_empresas.id_ter', '=', 'empresats.id')
                            ->select("empleados.id AS ID_EMPLEADO", "empleados.nombre AS NOMBRE", "empresats.deleted_at", "empleados.deleted_at", "empleados.apellido AS APELLIDO", "empleados.ci AS CI", "empresats.id AS ID_EMPRESA", "empresats.id_cli AS ID_CLI", "empresats.nombre AS NOMBRE_EMPRESA", "empresats.razon AS RAZON_EMPRESA", "empleado_empresas.ingreso AS INGRESO", "empleado_empresas.egreso AS EGRESO")
                            ->whereNull('empresats.deleted_at')
                            ->where('empresats.id', $tercerizada->id)
                            ->orderby('empleado_empresas.id')
                            ->get();
                        }
                        return view('livewire.adminempleados', ['empleados'=>$data, 'empresas'=>$empresas, 'nom_empresa'=>$nom_empresa, 'raz_empresa'=>$raz_empresa])->layout('livewire.layouts.base');
                    }
                    else {
                        # code...¨
                        $date = Carbon::now();
                        $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
                        session(['hoy' => $hoy]);
                        $data = Empresa::where('tipo', 0)
                                ->wherenot('id', 0)
                                ->get();
                        return view('/dash.empleadosadcli',['empresas'=>$data])->layout('theme.appdash');
                    }
                }
                else {
                    # code...
                    Log::warning('Error 403. '. Auth::user()->role_id.' No es Administrador.');
                    return view('error.403');
                }
            }
            else {
                # code...
                Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador Adminempresast.');
                return view('/');
            }
        }
        catch (\Exception $e) {
            // Maneja la excepción
            // Puedes registrar el error o devolver una vista de error
            Log::error('Error en el render: ' . $e->getMessage());

            // Opcionalmente, puedes devolver una vista de error
            //return view('dash.dash'); // Asegúrate de tener esta vista
            return redirect('/dashboard');
        }
    }

    //Registrar Empleado
    public function storeEmpleadoData()
    {
        $fecha = Carbon::parse($this->fecha_ingreso);
        $fechaing = $fecha->format('Y-m-d');
        $date = Carbon::now();
        $hoy = $date->format('Y-m-d');
        $data = [
            $this->ci,
            $this->nombre,
            $this->apellido,
            $this->sug_laudo,
            $this->sug_carne_salud,
            $this->sug_lic_conducir,
            $this->cargo,
            $this->fecha_ingreso = $fechaing,
            $this->id_empresa
        ];
        $this->validate($this->rulesregister, $this->message, $data);
        $empresacliente = Empresat::where('id', $this->id_empresa)->first();
        //Registrar datos de Empleado
        try{
            DB::beginTransaction();
            $save_empleado = Empleado::firstOrCreate(
                [
                    'ci' => $this->ci
                ],
                [
                    'nombre' => mb_strtoupper($this->nombre),
                    'apellido' => mb_strtoupper($this->apellido),
                    'sug_laudo' => mb_strtoupper($this->sug_laudo),
                    'sug_carne_salud' => mb_strtoupper($this->sug_carne_salud),
                    'sug_lic_conducir' => mb_strtoupper($this->sug_lic_conducir),
                ]
            );
            $empleado = Empleado::where('ci', $this->ci)->first();
            //Registrar Empleado a Empleado_empresa
            $empl_empresa = Empleado_empresa::where('id_empl', $empleado->id)
                ->where('id_cli', $empresacliente->id_cli)
                ->where('id_ter', $this->id_empresa)
                ->first();
            if (is_null($empl_empresa)) {
                # code... Registrar Empleado a Empleado_empresa
                Empleado_empresa::create( [
                    'cargo' => mb_strtoupper($this->cargo),
                    'ingreso' => $this->fecha_ingreso,
                    'egreso' => '0000-00-00',
                    'id_cli' => $empresacliente->id_cli,
                    'id_ter' => $this->id_empresa,
                    'id_empl' => $empleado->id,
                ]);
                #code ... Registrar Empleado a Empleado_standby
                Empleado_standby::create( [
                    'id_cli' => $empresacliente->id_cli,
                    'id_ter' => $this->id_empresa,
                    'id_empl' => $empleado->id,
                    'subseccion' => '',
                    'ingreso' => $this->fecha_ingreso,
                    'fecha' => $this->fecha_ingreso,
                    'accion' => '-1',
                ]);
                $date = Carbon::now();
                $id_user = Auth::user()->id;
                $fecha = $date->format('Y-m-d');
                $hora = $date->format('h:i:s');
                $oper = 'REGISTRAR';
                $modulo = 'EMPLEADOS';
                $descrip = 'Se ha creado el Empleado: '. mb_strtoupper($this->nombre) .' '. mb_strtoupper($this->apellido) .'';
                Security::create( [
                    'id_user' =>  $id_user,
                    'fecha' => $fecha,
                    'hora' => $hora,
                    'operacion' => $oper,
                    'modulo' => $modulo,
                    'descrip' =>  $descrip,
                ]);
                session()->flash('message', 'Nuevo Empleado ha sido registrado correctamente !!!');
                Log::info(''. $descrip .'',
                [
                    'módulo' => 'EMPLEADOS',
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
            }
            else {
                # code...
                session()->flash('messaged', 'Este Empleado ya trabaja en la Empresa '. $empresacliente->nombre);
            }
            DB::commit();

        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 1: (Adminempleados). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'code' =>  $e->getCode(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('messaged', 'Error # 1: (Adminempleados). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 1: (Adminempleados). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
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
        $this->dispatchBrowserEvent('close-modal-empleado');
        return redirect()->to('/admempleados');
    }

    public function crearempleado()
    {

        $this->dispatchBrowserEvent('show-crear-empleado-modal');
    }

    public function cancelcrear()
    {
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal-empleado');
        return redirect()->to('/admempleados');
    }
    //Fin Registrar Empleado

    //Editar Empleado
    public function editEmpleado($id, $id_ter, $id_cli)
    {
        session(['id_ter' => $id_ter]);
        session(['id_cli' => $id_cli]);
        $sqlempleado = "SELECT e.id, e.ci, e.nombre, e.apellido, e.sug_laudo, e.sug_carne_salud, e.sug_lic_conducir, ee.cargo, ee.egreso, ee.ingreso, ee.id_ter
        FROM empleados e INNER JOIN empleado_empresas ee ON e.id=ee.id_empl
        INNER JOIN empresas em ON ee.id_cli=em.id
        WHERE e.id='$id' AND ee.id_ter='$id_ter'";
        $empleado = DB::select($sqlempleado);
        $this->edit_empleado_id = $empleado[0]->id;
        $this->edit_empleado_nombre = $empleado[0]->nombre;
        $this->ci =  $empleado[0]->ci;
        $this->nombre = mb_strtoupper($empleado[0]->nombre);
        $this->apellido =  mb_strtoupper($empleado[0]->apellido);
        $this->sug_laudo =  mb_strtoupper($empleado[0]->sug_laudo);
        $this->sug_carne_salud =  mb_strtoupper($empleado[0]->sug_carne_salud);
        $this->sug_lic_conducir = mb_strtoupper($empleado[0]->sug_lic_conducir);
        //
        $this->cargo = mb_strtoupper($empleado[0]->cargo);
        $this->fecha_ingreso = $empleado[0]->ingreso;
        $this->fecha_egreso = $empleado[0]->egreso;
        $this->id_empresa = $empleado[0]->id_ter;
        //

        $this->dispatchBrowserEvent('show-edit-empleado-modal');
    }

    public function editEmpleadoData()
    {
        $id_cli =  session()->get('id_cli');
        $id_ter =  session()->get('id_ter');
        $empleado = Empleado::where('id', $this->edit_empleado_id)->first();

        $empleado_emp = Empleado_empresa::where('id_empl', $this->edit_empleado_id)
                ->where('id_cli', $id_cli)
                ->where('id_ter', $id_ter)
                ->first();
        $empresater = Empresat::where('id', $empleado_emp->id_ter)->first();
        $empresatera = Empresat::where('id', $this->id_empresa)->first();
        $empleadostb = Empleado_standby::where('id_empl', $this->edit_empleado_id)
                ->where('id_cli', $id_cli)
                ->where('id_ter', $id_ter)
                ->first();
        $date = Carbon::now();
        $id_user = Auth::user()->id;
        $fecha = $date->format('Y-m-d');
        $hora = $date->format('h:i:s');
        $oper = 'UPDATE';
        $modulo = 'EMPLEADOS';
        $ci = 'ACTUALIZADO, C.I.: '. $empleado->ci .' -> '. $this->ci .' - ';
        $nombre = ' Nombre: '.  mb_strtoupper($empleado->nombre) .' -> '.  mb_strtoupper($this->nombre) .' - ';
        $apellidos = ' Apellidos: '.  mb_strtoupper($empleado->apellido) .' -> '.  mb_strtoupper($this->apellido) .' - ';
        $cargo = ' Cargo: '.  mb_strtoupper($empleado_emp->cargo) .' -> '.  mb_strtoupper($this->cargo) .' - ';
        $laudo = ' Laudo: '. $empleado->sug_laudo .' -> '. $this->sug_laudo .' - ';
        $csalud = ' C. Salud: '. $empleado->sug_carne_salud .' -> '. $empleado->sug_carne_salud .' - ';
        $cconducir = ' C. Conducir: '. $empleado->sug_lic_conducir .' -> '. $this->sug_lic_conducir .' - ';
        $empresa = ' Empresa: '. $empresater->razon .' -> '. $empresatera->razon .' - ';
        $fechain = ' Fecha Ingreso: '. $empleado_emp->ingreso .' -> '. $this->fecha_ingreso .' - ';
        $fechaeg = ' Fecha Egreso: '. $empleado_emp->egreso .' -> '. $this->fecha_egreso .'';
        $descrip = $ci.''.$nombre.' '.$apellidos.''.$cargo.''.$laudo.''.$csalud.''.$cconducir.''.$empresa.''.$fechain.''.$fechaeg.'';

        if ($empleado->ci === $this->ci) {
            # code...
            $this->validate($this->rulesci, $this->message);
            $empleado->ci = $this->ci;
            $empleado->nombre =  mb_strtoupper($this->nombre);
            $empleado->apellido =  mb_strtoupper($this->apellido);
            $empleado->sug_laudo = $this->sug_laudo;
            $empleado->sug_carne_salud = $this->sug_carne_salud;
            $empleado->sug_lic_conducir = $this->sug_lic_conducir;
        }
        else {
            # code...
            $this->validate($this->rules, $this->message);
            $empleado->ci = $this->ci;
            $empleado->nombre =  mb_strtoupper($this->nombre);
            $empleado->apellido =  mb_strtoupper($this->apellido);
            $empleado->sug_laudo = $this->sug_laudo;
            $empleado->sug_carne_salud = $this->sug_carne_salud;
            $empleado->sug_lic_conducir = $this->sug_lic_conducir;
        }

        if ($id_ter === $this->id_empresa) {
            # code...
            $empleado_emp = Empleado_empresa::where('id_empl', $this->edit_empleado_id)
                ->where('id_cli', $id_cli)
                ->where('id_ter', $this->id_empresa)
                ->first();
            $empleado_emp->cargo =  mb_strtoupper($this->cargo);
            $empleado_emp->ingreso = $this->fecha_ingreso;
            $empleado_emp->egreso = $this->fecha_egreso;
            $empleado_emp->id_ter = $this->id_empresa;
            $empresacliente = Empresat::where('id', $this->id_empresa)->first();
            $empleado_emp->id_cli = $empresacliente->id_cli;
            $empleadostb = Empleado_standby::where('id_empl', $this->edit_empleado_id)
                ->where('id_cli', $id_cli)
                ->where('id_ter', $this->id_empresa)
                ->first();
            $empleadostb->id_cli = $empresacliente->id_cli;
            $empleadostb->id_ter = $this->id_empresa;
            $empleadostb->ingreso = $this->fecha_ingreso;

            $empleado->save();
            $empleado_emp->save();
            $empleadostb->save();
            Security::create( [
                'id_user' =>  $id_user,
                'fecha' => $fecha,
                'hora' => $hora,
                'operacion' => $oper,
                'modulo' => $modulo,
                'descrip' =>  $descrip,
            ]);
            session()->flash('message', '1 - Se ha actualizado correctamente datos del Empleado!!!');
        }
        else {
            # code...
            $empleado_emp = Empleado_empresa::where('id_empl', $empleado->id)
            ->where('id_cli', $id_cli)
            ->where('id_ter', $this->id_empresa)
            ->first();
            if (is_null($empleado_emp)) {
                # code...
                $empleado_emp = Empleado_empresa::where('id_empl', $this->edit_empleado_id)
                    ->where('id_cli', $id_cli)
                    ->where('id_ter', $id_ter)
                    ->first();
                $empleado_emp->cargo =  mb_strtoupper($this->cargo);
                $empleado_emp->ingreso = $this->fecha_ingreso;
                $empleado_emp->egreso = $this->fecha_egreso;
                $empleado_emp->id_ter = $this->id_empresa;
                $empresacliente = Empresat::where('id', $this->id_empresa)->first();
                $empleado_emp->id_cli = $empresacliente->id_cli;
                $empleadostb = Empleado_standby::where('id_empl', $this->edit_empleado_id)
                    ->where('id_cli', $id_cli)
                    ->where('id_ter', $id_ter)
                    ->first();
                $empleadostb->id_cli = $empresacliente->id_cli;
                $empleadostb->id_ter = $this->id_empresa;
                $empleadostb->ingreso = $this->fecha_ingreso;

                $empleado->save();
                $empleado_emp->save();
                $empleadostb->save();
                Security::create( [
                    'id_user' =>  $id_user,
                    'fecha' => $fecha,
                    'hora' => $hora,
                    'operacion' => $oper,
                    'modulo' => $modulo,
                    'descrip' =>  $descrip,
                ]);
                session()->flash('message', '2 - Se ha actualizado correctamente datos del Empleado!!!');
            }
            else {
                # code...
                $empresacliente = Empresat::where('id', $this->id_empresa)->first();
                session()->flash('messaged', 'Este Empleado ya trabaja en la Empresa '. $empresacliente->nombre);
            }
        }

        //Limpiar
        $this->resetInputs();
        //Para ocultar la modal
        $this->dispatchBrowserEvent('close-modal_empleado');
        return redirect()->to('/admempleados');
    }

    //Cerrar Modal
    public function close_edit_empleado()
    {
        $this->resetValidation();
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_empleado');
        $this->emit('reviewSectionRefresh');
        return redirect()->to('/admempleados');
    }

    //Reset inputs
    public function resetInputs()
    {
        $this->ci = '';
        $this->nombre = '';
        $this->apellido = '';
        $this->sug_laudo = '';
        $this->sug_carne_salud = '';
        $this->sug_lic_conducir = '';
        $this->cargo = '';
        $this->fecha_ingreso = '';
        $this->fecha_egreso = '';
        $this->id_empresa = '';
    }
    //Fin Editar

    //Borrar Empleado
    //Delete Confirmation
    public function deleteConfirmation($id)
    {
        $this->empleado_delete_id = $id; //empleado id
        $this->dispatchBrowserEvent('show-deleteempleado-confirmation-modal');
    }

    public function delete()
    {
        $empleado = Empleado::where('id', $this->empleado_delete_id)->first();
        $empleadoact = Control_empleado::where('id_empl', $empleado->id)->first();
        $empleado->delete();
        $date = Carbon::now();
        $id_user = Auth::user()->id;
        $fecha = $date->format('Y-m-d');
        $hora = $date->format('h:i:s');
        $oper = 'DELETE';
        $modulo = 'EMPLEADOS';
        $descrip = 'Se ha borrado Empleado: '. $empleado->nombre .' '. $empleado->apellido .'';
        Security::create( [
            'id_user' =>  $id_user,
            'fecha' => $fecha,
            'hora' => $hora,
            'operacion' => $oper,
            'modulo' => $modulo,
            'descrip' =>  $descrip,
        ]);
        session()->flash('message', 'Empleado Borrado Correctamente.');
        $this->dispatchBrowserEvent('close-modal_empleado');
        $this->empleado_delete_id = '';
        return redirect()->to('/admempleados');
    }

    public function cancel()
    {
        $this->empleado_delete_id = '';
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_empleado');
        return redirect()->to('/admempleados');
    }
    //
    //Restaurar Empleado
    public function restaurarConfirmation($id)
    {
        $this->empleado_restaurar_id = $id; //usuario id
        $this->dispatchBrowserEvent('show-restaurarempleado-confirmation-modal');
    }

    public function restaurar()
    {
        $empleado = Empleado::withTrashed()
            ->where('id', $this->empleado_restaurar_id)->first();

        $empleado->restore();
        $date = Carbon::now();
        $id_user = Auth::user()->id;
        $fecha = $date->format('Y-m-d');
        $hora = $date->format('h:i:s');
        $oper = 'RESTORE';
        $modulo = 'EMPLEADOS';
        $descrip = 'Se ha restaurado Empleado: '. $empleado->nombre .' '. $empleado->apellido .'';
        Security::create( [
                'id_user' =>  $id_user,
                'fecha' => $fecha,
                'hora' => $hora,
                'operacion' => $oper,
                'modulo' => $modulo,
                'descrip' =>  $descrip,
            ]);
        session()->flash('message', 'Empleado Restaurado Correctamente.');

        $this->dispatchBrowserEvent('close-modal_empleado');
        $this->empleado_restaurar_id = '';
        return redirect()->to('/admempleados');
    }

    public function canceli()
    {
        $this->empleado_restaurar_id = '';
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_empleado');
        return redirect()->to('/admempleados');
    }
}
