<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Empresa;
use App\Models\Empresat;
use App\Models\Empleado;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\MessageRecievedContact;
use App\Mail\MessageExceptionSystem;
use Illuminate\Mail\SentMessage;
use Illuminate\Support\Facades\Log;

class DashController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }
    /**
     * FUNCIONES
     */
    public function dashboard()
    {
        if (auth()->check()) {

            try{
                $most = 0;
                DB::beginTransaction();
                $countuser = User::where('estado','=','1')->count();
                $empclientes = Empresa::where('tipo','=','0')->count();
                $emptercera = Empresat::all()->count();
                $empleados = Empleado::withTrashed()
                        ->join("empleado_empresas", "empleados.id", "=", "empleado_empresas.id_empl")
                        ->join('empresats', 'empleado_empresas.id_ter', '=', 'empresats.id')
                        ->select("empleados.id AS ID_EMPLEADO", "empleados.nombre AS NOMBRE", "empresats.deleted_at", "empleados.deleted_at", "empleados.apellido AS APELLIDO", "empleados.ci AS CI", "empresats.id AS ID_EMPRESA", "empresats.nombre AS NOMBRE_EMPRESA", "empleado_empresas.ingreso AS INGRESO", "empleado_empresas.egreso AS EGRESO")
                        ->whereNull('empresats.deleted_at')
                        ->orderby('empleado_empresas.id')
                        ->count();
                $date = Carbon::now();
                $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
                session(['hoy' => $hoy]);
                $date = $date->format('Y-m-d');
                $fecha = Carbon::parse($date);
                $anio = $fecha->year;
                $anioa = $anio - 1;
                session(['anio' => $anio]);
                session(['anioa' => $anioa]);
                /*GRÁFICO  */
                //AÑO ACTUAL
                //ENERO
                $ene = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anio. '-01-%')
                    ->where('es.accion', '-1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['ene' => $ene->user_count]);
                $ene1 = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anio. '-01-%')
                    ->where('es.accion', '1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['ene1' => $ene1->user_count]);
                //FEBRERO
                $feb = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anio. '-02-%')
                    ->where('es.accion', '-1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['feb' => $feb->user_count]);
                $feb1 = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anio. '-02-%')
                    ->where('es.accion', '1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['feb1' => $feb1->user_count]);
                //MARZO
                $mar = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anio. '-03-%')
                    ->where('es.accion', '-1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['mar' => $mar->user_count]);
                $mar1 = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anio. '-03-%')
                    ->where('es.accion', '1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['mar1' => $mar1->user_count]);
                //ABRIL
                $abr = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anio. '-04-%')
                    ->where('es.accion', '-1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['abr' => $abr->user_count]);
                $abr1 = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anio. '-04-%')
                    ->where('es.accion', '1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['abr1' => $abr1->user_count]);
                //MAYO
                $may = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anio. '-05-%')
                    ->where('es.accion', '-1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['may' => $may->user_count]);
                $may1 = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anio. '-05-%')
                    ->where('es.accion', '1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['may1' => $may1->user_count]);
                //JUNIO
                $jun = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anio. '-06-%')
                    ->where('es.accion', '-1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['jun' => $jun->user_count]);
                $jun1 = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anio. '-05-%')
                    ->where('es.accion', '1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['jun1' => $jun1->user_count]);
                //JUlIO
                $jul = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anio. '-07-%')
                    ->where('es.accion', '-1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['jul' => $jul->user_count]);
                $jul1 = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anio. '-07-%')
                    ->where('es.accion', '1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['jul1' => $jul1->user_count]);
                //AGOSTO
                $ago = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anio. '-08-%')
                    ->where('es.accion', '-1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['ago' => $ago->user_count]);
                $ago1 = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anio. '-08-%')
                    ->where('es.accion', '1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['ago1' => $ago1->user_count]);
                //SEPTIEMBRE
                $sep = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anio. '-09-%')
                    ->where('es.accion', '-1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['sep' => $sep->user_count]);
                $sep1 = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anio. '-09-%')
                    ->where('es.accion', '1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['sep1' => $sep1->user_count]);
                //OCTUBRE
                $oct = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anio. '-10-%')
                    ->where('es.accion', '-1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['oct' => $oct->user_count]);
                $oct1 = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anio. '-10-%')
                    ->where('es.accion', '1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['oct1' => $oct1->user_count]);
                //NOVIEMBRE
                $nov = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anio. '-11-%')
                    ->where('es.accion', '-1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['nov' => $nov->user_count]);
                $nov1 = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anio. '-11-%')
                    ->where('es.accion', '1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['nov1' => $nov1->user_count]);
                //DICIEMBRE
                $dic = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anio. '-12-%')
                    ->where('es.accion', '-1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['dic' => $dic->user_count]);
                $dic1 = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anio. '-12-%')
                    ->where('es.accion', '1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['dic1' => $dic1->user_count]);

                //AÑO ANTERIOR
                //ENERO
                $enea = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anioa. '-01-%')
                    ->where('es.accion', '-1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['enea' => $enea->user_count]);
                $ene1a = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anioa. '-01-%')
                    ->where('es.accion', '1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['ene1a' => $ene1a->user_count]);
                //FEBRERO
                $feba = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anioa. '-02-%')
                    ->where('es.accion', '-1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['feba' => $feba->user_count]);
                $feb1a = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anioa. '-02-%')
                    ->where('es.accion', '1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['feb1a' => $feb1a->user_count]);
                //MARZO
                $mara = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anioa. '-03-%')
                    ->where('es.accion', '-1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['mara' => $mara->user_count]);
                $mar1a = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anioa. '-03-%')
                    ->where('es.accion', '1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['mar1a' => $mar1a->user_count]);
                //ABRIL
                $abra = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anioa. '-04-%')
                    ->where('es.accion', '-1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['abra' => $abra->user_count]);
                $abr1a = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anioa. '-04-%')
                    ->where('es.accion', '1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['abr1a' => $abr1a->user_count]);
                //MAYO
                $maya = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anioa. '-05-%')
                    ->where('es.accion', '-1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['maya' => $maya->user_count]);
                $may1a = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anioa. '-05-%')
                    ->where('es.accion', '1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['may1a' => $may1a->user_count]);
                //JUNIO
                $juna = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anioa. '-06-%')
                    ->where('es.accion', '-1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['juna' => $juna->user_count]);
                $jun1a = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anioa. '-05-%')
                    ->where('es.accion', '1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['jun1a' => $jun1a->user_count]);
                //JUlIO
                $jula = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anioa. '-07-%')
                    ->where('es.accion', '-1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['jula' => $jula->user_count]);
                $jul1a = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anioa. '-07-%')
                    ->where('es.accion', '1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['jul1a' => $jul1a->user_count]);
                //AGOSTO
                $agoa = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anioa. '-08-%')
                    ->where('es.accion', '-1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['agoa' => $agoa->user_count]);
                $ago1a = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anioa. '-08-%')
                    ->where('es.accion', '1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['ago1a' => $ago1a->user_count]);
                //SEPTIEMBRE
                $sepa = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anioa. '-09-%')
                    ->where('es.accion', '-1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['sepa' => $sepa->user_count]);
                $sep1a = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anioa. '-09-%')
                    ->where('es.accion', '1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['sep1a' => $sep1a->user_count]);
                //OCTUBRE
                $octa = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anioa. '-10-%')
                    ->where('es.accion', '-1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['octa' => $octa->user_count]);
                $oct1a = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anioa. '-10-%')
                    ->where('es.accion', '1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['oct1a' => $oct1a->user_count]);
                //NOVIEMBRE
                $nova = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anioa. '-11-%')
                    ->where('es.accion', '-1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['nova' => $nova->user_count]);
                $nov1a = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anioa. '-11-%')
                    ->where('es.accion', '1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['nov1a' => $nov1a->user_count]);
                //DICIEMBRE
                $dica = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anioa. '-12-%')
                    ->where('es.accion', '-1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['dica' => $dica->user_count]);
                $dic1a = DB::table('empleado_standbies as es')
                    ->where('es.fecha', 'like', $anioa. '-12-%')
                    ->where('es.accion', '1')
                    ->select(DB::raw('count(*) as user_count'))
                    ->first();
                session(['dic1a' => $dic1a->user_count]);
                if (auth()->check())
                {
                    if (auth()->user()->hasRoleId([1, 2, 3, 4, 5])) {
                        return view("dash.dashboard", ['most'=>$most, 'users'=>$countuser, 'empclientes'=>$empclientes, 'empterceras'=>$emptercera, 'empleados'=>$empleados]);
                    }
                    elseif (auth()->user()->hasRoleId([6])){
                        $empresa = Auth::user()->id_empresa;
                        $clitercerizadas =Empresat::where('id_cli','=', $empresa)->count();
                        $empleadoter = Empleado::withTrashed()
                            ->join("empleado_empresas", "empleados.id", "=", "empleado_empresas.id_empl")
                            ->join('empresats', 'empleado_empresas.id_ter', '=', 'empresats.id')
                            ->join('empresas', 'empresas.id', '=', 'empresats.id_cli')
                            ->select("empleados.id AS ID_EMPLEADO", "empleados.nombre AS NOMBRE", "empleados.deleted_at", "empleados.apellido AS APELLIDO", "empleados.ci AS CI", "empresats.id AS ID_EMPRESA", "empresats.nombre AS NOMBRE_EMPRESA", "empresas.id as ID_CLIENTE", "empresas.id as ID_CLIENTE", "empresas.nombre AS NOMBRE_CLIENTE", "empleado_empresas.ingreso AS INGRESO", "empleado_empresas.egreso AS EGRESO")
                            ->where('empleado_empresas.id_cli', $empresa)
                            ->where('empleado_empresas.egreso', '0000-00-00')
                            ->count();
                        $egresadoter = Empleado::withTrashed()
                            ->join("empleado_empresas", "empleados.id", "=", "empleado_empresas.id_empl")
                            ->join('empresats', 'empleado_empresas.id_ter', '=', 'empresats.id')
                            ->join('empresas', 'empresas.id', '=', 'empresats.id_cli')
                            ->select("empleados.id AS ID_EMPLEADO", "empleados.nombre AS NOMBRE", "empleados.deleted_at", "empleados.apellido AS APELLIDO", "empleados.ci AS CI", "empresats.id AS ID_EMPRESA", "empresats.nombre AS NOMBRE_EMPRESA", "empresas.id as ID_CLIENTE", "empresas.id as ID_CLIENTE", "empresas.nombre AS NOMBRE_CLIENTE", "empleado_empresas.ingreso AS INGRESO", "empleado_empresas.egreso AS EGRESO")
                            ->where('empleado_empresas.id_cli', $empresa)
                            ->where('empleado_empresas.egreso', '!=', '0000-00-00')
                            ->count();
                        return view("dash.dashboard", ['most'=>$most, 'egresadoter'=>$egresadoter, 'empclientes'=>$empclientes, 'clitercerizadas'=>$clitercerizadas, 'empleadoter'=>$empleadoter]);
                    }
                    elseif (auth()->user()->hasRoleId([7])){
                        $empresa = Auth::user()->id_empresa;
                        $empresater = Empresa::find($empresa);
                        $nombre_empresater = $empresater->razon;
                        $empleadoter = Empleado::withTrashed()
                            ->join("empleado_empresas", "empleados.id", "=", "empleado_empresas.id_empl")
                            ->join('empresats', 'empleado_empresas.id_ter', '=', 'empresats.id')
                            ->join('empresas', 'empresas.id', '=', 'empresats.id_cli')
                            ->select("empleados.id AS ID_EMPLEADO", "empleados.nombre AS NOMBRE", "empleados.deleted_at", "empleados.apellido AS APELLIDO", "empleados.ci AS CI", "empresats.id AS ID_EMPRESA", "empresats.nombre AS NOMBRE_EMPRESA", "empresas.id as ID_CLIENTE", "empresas.id as ID_CLIENTE", "empresas.nombre AS NOMBRE_CLIENTE", "empleado_empresas.ingreso AS INGRESO", "empleado_empresas.egreso AS EGRESO")
                            ->where('empleado_empresas.id_ter', $empresa)
                            ->count();
                        return view("dash.dashboard", ['most'=>$most, 'nombre_empresater'=>$nombre_empresater, 'users'=>$countuser, 'empclientes'=>$empclientes, 'empterceras'=>$emptercera, 'empleados'=>$empleadoter]);
                    }
                    elseif (auth()->user()->hasRoleId([8])){
                        return view("dash.dashboard", ['most'=>$most, 'users'=>$countuser, 'empclientes'=>$empclientes, 'empterceras'=>$emptercera, 'empleados'=>$empleados]);
                    }
                    else {
                        $most = 1;
                        return view("dash.dashboard", ['most'=>$most]);
                    }
                }
                else {

                    return view("policy");
                }
                DB::commit();
                /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 1: (DashControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 1: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 1: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
        } else {

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DashController, function: dashboard()');
            return redirect()->route('inicio');
        }
    }

    public function contacto(Request $request)
    {
        if (auth()->check()) {

            try{
                DB::beginTransaction();
                $request->validate([
                    'name' => 'required|min:3|max:150|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
                    'email' => 'required|email',
                    'message' => 'required|min:3|max:150|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
                ]);
                $data = array(
                    'name'      =>  $request->input('name'),
                    'email'      =>  $request->input('email'),
                    'message'   =>   $request->input('message')
                );
                $emailatx = 'gabriel.techera@rsm.uy';
                if (Mail::to($emailatx)->send(new MessageRecievedContact($data)) instanceof SentMessage) {
                    return redirect()->to('/dashboard')->with('success', 'Mensaje enviado correctamente');
                } else {
                    return redirect()->to('/dashboard')->with('error', 'Mensaje no se ha enviado');
                }
                DB::commit();
                /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 16: (DashControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 16: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 16: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
        } else {
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DashController, function: contacto()');
            return redirect()->route('inicio');
        }
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
