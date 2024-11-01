<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Empresa;
use App\Models\Empresat;
use App\Models\Empleado;
use App\Models\Empleado_standby;
use App\Models\Mensaje;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\MessageRecievedContact;
use App\Mail\MessageRecievedNotification;
use App\Mail\MessageExceptionSystem;
use Illuminate\Mail\SentMessage;
use Illuminate\Support\Facades\Log;
use PhpParser\Node\Stmt\TryCatch;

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
            # code...
            try{
                DB::beginTransaction();
                //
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
                /*MENSAJES*/
                $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                            ->where('id_userR', Auth::user()->id)
                            ->where('mensajes.estado', '=', '1')
                            ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                            ->get();
                $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                            ->where('estado', '=', '1')
                            ->count();
                if (auth()->check())
                {
                    if(Auth::user()->role_id == 0){
                        # code...Admin
                        $rolcode = 0;
                        return view("dash/dashboard", ['bandejas'=>$bandeja, 'emails'=>$mailcount, 'users'=>$countuser, 'empclientes'=>$empclientes, 'empterceras'=>$emptercera, 'empleados'=>$empleados, 'rolcode'=>$rolcode]);
                    }
                    elseif (Auth::user()->role_id == 1) {
                        # code...User
                        $rolcode = 1;
                        return view("dash/dashboard", ['bandejas'=>$bandeja, 'emails'=>$mailcount, 'users'=>$countuser, 'empclientes'=>$empclientes, 'empterceras'=>$emptercera, 'empleados'=>$empleados, 'rolcode'=>$rolcode]);
                    }
                    elseif (Auth::user()->role_id == 2) {
                        # code...Cliente
                        $rolcode = 2;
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
                        return view("dash/dashboard", ['bandejas'=>$bandeja, 'emails'=>$mailcount, 'egresadoter'=>$egresadoter, 'empclientes'=>$empclientes, 'clitercerizadas'=>$clitercerizadas, 'empleadoter'=>$empleadoter, 'rolcode'=>$rolcode]);
                    }
                    elseif (Auth::user()->role_id == 3) {
                        # code...Tercerizado
                        $rolcode = 3;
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
                        return view("dash/dashboard", ['bandejas'=>$bandeja, 'emails'=>$mailcount, 'nombre_empresater'=>$nombre_empresater, 'users'=>$countuser, 'empclientes'=>$empclientes, 'empterceras'=>$emptercera, 'empleados'=>$empleadoter, 'rolcode'=>$rolcode]);
                    }
                }
                else {
                    # code...
                    return view("policy");
                }
                //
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
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DashController, function: dashboard()');
            return view('/');
        }
    }


    /**
     * MAIL BANDEJA DE CORREO
     */
    public function mail()
    {
        if (auth()->check()) {
            # code...
            try {
                //code...
                DB::beginTransaction();
                $bandejaentrada = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                        ->where('id_userR', Auth::user()->id)
                        ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                        ->get();
                $banentcount = Mensaje::where('id_userR', Auth::user()->id)
                            ->where('estado', '=', '1')
                            ->count();
                $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                            ->where('id_userR', Auth::user()->id)
                            ->where('mensajes.estado', '=', '1')
                            ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                            ->get();
                $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                            ->where('estado', '=', '1')
                            ->count();
                return view('/dash.mailadm', ['bandejas'=>$bandeja, 'emails'=>$mailcount, 'bentmensajes'=>$bandejaentrada, 'banentcount'=>$banentcount]);
                DB::commit();
                /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 2: (DashControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 2: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 2: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DashController, function: mail()');
            return view('/');
        }
    }

    public function redactar()
    {
        if (auth()->check()) {
            # code...
            try {
                //code...
                DB::beginTransaction();
                $banentcount = Mensaje::where('id_userR', Auth::user()->id)
                        ->where('estado', '=', '1')
                        ->count();
                $destinatarios = User::all()
                                    ->where('id', '!=', Auth::user()->id);
                $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                            ->where('id_userR', Auth::user()->id)
                            ->where('mensajes.estado', '=', '1')
                            ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                            ->get();
                $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                            ->where('estado', '=', '1')
                            ->count();
                return view('/dash.redactar', ['bandejas'=>$bandeja, 'emails'=>$mailcount, 'destinatarios'=>$destinatarios, 'banentcount'=>$banentcount]);
                DB::commit();
                /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 3: (DashControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 3: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 3: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DashController, function: redactar()');
            return view('/');
        }
    }

    public function reenviar($id_destinatario, $subject)
    {
        if (auth()->check()) {
            # code...
            try {
                //code...
                DB::beginTransaction();
                $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                        ->where('id_userR', Auth::user()->id)
                        ->where('mensajes.estado', '=', '1')
                        ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                        ->get();
                $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                            ->where('estado', '=', '1')
                            ->count();
                $banentcount = Mensaje::where('id_userR', Auth::user()->id)
                            ->where('estado', '=', '1')
                            ->count();
                $destinatario = User::where('id', $id_destinatario)->first();
                return view('/dash.reenviar', ['bandejas'=>$bandeja, 'emails'=>$mailcount, 'destinatario'=>$destinatario, 'banentcount'=>$banentcount, 'subject'=>$subject]);
                DB::commit();
                /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 4: (DashControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 4: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 4: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
            catch (\Illuminate\Database\QueryException $e) {
                DB::rollback();
                Log::error('Error # 5: (DashControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 5: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 5: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DashController, function: reenviar()');
            return view('/');
        }
    }

    public function basuramail($id_mensaje)
    {
        if (auth()->check()) {
            # code...
            $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                        ->where('id_userR', Auth::user()->id)
                        ->where('mensajes.estado', '=', '1')
                        ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                        ->get();
            $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                        ->where('estado', '=', '1')
                        ->count();
            try{
                DB::beginTransaction();
                $mensaje = Mensaje::where('id', $id_mensaje)->first();
                $mensaje->delete();
                DB::commit();
            /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 6: (DashControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 6: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 6: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
            if ($mensaje) {
                # code...
                session()->flash('message', 'Mensaje pasado a Basura Correctamente.');
            }
            else {
                # code...
                session()->flash('messaged', 'Mensaje no ha pasado a Basura Correctamente.');
            }
            return redirect()->to('/mailadm/');
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DashController, function: basuramail()');
            return view('/');
        }
    }

    public function restoremail($id_mensaje)
    {
        if (auth()->check()) {
            # code...
            $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                        ->where('id_userR', Auth::user()->id)
                        ->where('mensajes.estado', '=', '1')
                        ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                        ->get();
            $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                        ->where('estado', '=', '1')
                        ->count();
            try{
                DB::beginTransaction();
                $mensaje = Mensaje::withTrashed()->where('id', $id_mensaje)->first();
                $mensaje->restore();
                DB::commit();
            /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 7: (DashControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 7: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 7: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
            if ($mensaje) {
                # code...
                session()->flash('message', 'Mensaje restaurado Correctamente.');
            }
            else {
                # code...
                session()->flash('messaged', 'Mensaje no ha sido restaurado Correctamente.');
            }
            return redirect()->to('/mailadm/');
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DashController, function: restoremail()');
            return view('/');
        }
    }

    public function destruir($id_mensaje)
    {
        if (auth()->check()) {
            # code...
            $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                        ->where('id_userR', Auth::user()->id)
                        ->where('mensajes.estado', '=', '1')
                        ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                        ->get();
            $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                        ->where('estado', '=', '1')
                        ->count();
            try{
                DB::beginTransaction();
                $mensaje = Mensaje::withTrashed()->where('id', $id_mensaje)->first();
                $mensaje->forceDelete();
                DB::commit();
            /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 8: (DashControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 8: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 8: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
            if ($mensaje) {
                # code...
                session()->flash('message', 'Mensaje ha sido borrado Correctamente.');
            }
            else {
                # code...
                session()->flash('messaged', 'Mensaje no ha sido borrado Correctamente.');
            }
            return redirect()->to('/basura/');
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DashController, function: destruir()');
            return view('/');
        }
    }

    protected $rulesmensajeenv = [
        'destinatario' => 'required',
        'subject' => 'required|min:3|max:100|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'body' => 'required|min:3|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
    ];

    protected $message = [
        'destinatario.required' => 'Campo Para es requerido.',
        'subject.required' => 'Campo Nombre es requerido.',
        'subject.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos.',
        'subject.min' => 'No puede tener menos de 3 caracteres.',
        'subject.max' => 'No puede tener más de 100 caracteres.',
        'body.required' => 'Campo Nombre es requerido.',
        'body.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos.',
        'body.min' => 'No puede tener menos de 3 caracteres.',
        'body.max' => 'No puede tener más de 100 caracteres.',
    ];

    public function storemensaje(Request $request)
    {
        if (auth()->check()) {
            # code...
            $input = $request->all();
            $id_userE = Auth::user()->id;
            $input['destinatario'] = $request->input('destinatario');
            $destinatario=$request->input('destinatario');
            $count = count($destinatario);
            $fecha_env = Carbon::now();
            $fecha_rec = Carbon::now();
            $subject = $request->subject;
            $body = $request->body;
            $estado = '1';
            $request->validate([
                'subject' => 'required|min:3|max:100|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
                'body' => 'required|min:3|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
            ]);
            try{
                DB::beginTransaction();
                //
                for ($i=0; $i < count($destinatario); $i++) {
                    # code...
                    $enviado = Mensaje::create( [
                        'id_userE' => $id_userE,
                        'id_userR' => $destinatario[$i],
                        'fecha_env' => $fecha_env,
                        'fecha_rec' => $fecha_rec,
                        'subject' => $subject,
                        'body' => $body,
                        'estado' => $estado,
                        ]);
                        if ($enviado) {
                            # code...
                            session()->flash('messages', 'Mensaje enviado correctamente.');
                        }
                        else {
                            # code...
                            session()->flash('messaged', 'Mensaje no se ha enviado correctamente.');
                            $i = count($destinatario);
                        }
                        //Destinatario
                        $userR = User::where('id', $destinatario[$i])->first();
                        //Remitente
                        $userE = User::where('id', $id_userE)->first();

                        //Enviar mensaje
                        $data = array(
                            'name'      =>  $userE->name,
                            'email'      =>  $userE->email,
                            'message'   =>   'Ha recibido una notificacion de mensaje en el Sistema SGT-RSM Uruguay.'
                        );
                        $emailatx = $userR->email;
                        Mail::to($emailatx)->send(new MessageRecievedNotification($data));
                }
                //
                DB::commit();
            /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 9: (DashControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 9: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 9: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }

            return redirect('/redactar');
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DashController, function: storemensaje()');
            return view('/');
        }
    }

    public function storemensajer(Request $request)
    {
        if (auth()->check()) {
            # code...
            $input = $request->all();
            $id_userE = Auth::user()->id;
            $id_userR = $request->id_destinatario;
            $fecha_env = Carbon::now();
            $fecha_rec = Carbon::now();
            $subject = $request->subject;
            $body = $request->body;
            $estado = '1';
            $request->validate([
                'subject' => 'required|min:3|max:100|regex:/^[a-zA-Z0-9-_.:ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
                'body' => 'required|min:3|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
            ]);
            try{
                DB::beginTransaction();
                $enviado = Mensaje::create( [
                    'id_userE' => $id_userE,
                    'id_userR' => $id_userR,
                    'fecha_env' => $fecha_env,
                    'fecha_rec' => $fecha_rec,
                    'subject' => $subject,
                    'body' => $body,
                    'estado' => $estado,
                ]);
                DB::commit();
            /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 10: (DashControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 10: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 10: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
            if ($enviado) {
                # code...
                session()->flash('messages', 'Mensaje re-enviado correctamente.');
            }
            else {
                # code...
                session()->flash('messaged', 'Mensaje no se ha re-enviado correctamente.');
            }
            return redirect('/enviados');
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DashController, function: storemensajer()');
            return view('/');
        }
    }

    public function destacados()
    {
        if (auth()->check()) {
            # code...
            try {
                //code...
                DB::beginTransaction();
                $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                        ->where('id_userR', Auth::user()->id)
                        ->where('mensajes.estado', '=', '1')
                        ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                        ->get();
                $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                            ->where('estado', '=', '1')
                            ->count();
                $bandejadestacados = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                            ->where('id_userR', Auth::user()->id)
                            ->where('destacado', '=', '0')
                            ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                            ->get();
                $banentcount = Mensaje::where('id_userR', Auth::user()->id)
                            ->where('estado', '=', '1')
                            ->count();
                return view('/dash.destacados', ['bandejas'=>$bandeja, 'emails'=>$mailcount, 'bentmensajes'=>$bandejadestacados, 'banentcount'=>$banentcount]);
                DB::commit();
                /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 11: (DashControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 11: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 11: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DashController, function: destacados()');
            return view('/');
        }
    }

    public function destacado($id_men, $destacado)
    {
        if (auth()->check()) {
            # code...
            try{
                DB::beginTransaction();
                Mensaje::where('id', $id_men)
                    ->update(['destacado' => $destacado]);
                return redirect()->to('/mailadm/');
                DB::commit();
            /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 12: (DashControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 12: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 12: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DashController, function: destacado()');
            return view('/');
        }
    }

    public function enviados()
    {
        if (auth()->check()) {
            # code...
            try{
                DB::beginTransaction();
                $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                    ->where('id_userR', Auth::user()->id)
                    ->where('mensajes.estado', '=', '1')
                    ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                    ->get();
                $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                        ->where('estado', '=', '1')
                        ->count();
                $bandejadestacados = Mensaje::join("users", "mensajes.id_userR", "=", "users.id")
                        ->where('id_userE', Auth::user()->id)
                        ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                        ->get();
                $banentcount = Mensaje::where('id_userR', Auth::user()->id)
                        ->where('estado', '=', '1')
                        ->count();
                return view('/dash.enviados', ['bandejas'=>$bandeja, 'emails'=>$mailcount, 'bentmensajes'=>$bandejadestacados, 'banentcount'=>$banentcount]);
                DB::commit();
                /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 13: (DashControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 13: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 13: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DashController, function: enviados()');
            return view('/');
        }
    }

    public function basura()
    {
        if (auth()->check()) {
            # code...
            try{
                DB::beginTransaction();
                $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                        ->where('id_userR', Auth::user()->id)
                        ->where('mensajes.estado', '=', '1')
                        ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                        ->get();
                $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                            ->where('estado', '=', '1')
                            ->count();
                $banentcount = Mensaje::where('id_userR', Auth::user()->id)
                            ->where('estado', '=', '1')
                            ->count();
                $basuramensajes = Mensaje::onlyTrashed()
                            ->join("users", "mensajes.id_userE", "=", "users.id")
                            ->where('id_userR', Auth::user()->id)
                            ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                            ->get();
                return view('/dash.basura', ['bandejas'=>$bandeja, 'emails'=>$mailcount, 'basuramensajes'=>$basuramensajes, 'banentcount'=>$banentcount]);
                DB::commit();
                /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 14: (DashControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 14: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 14: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DashController, function: basura()');
            return view('/');
        }
    }

    public function leermensaje($id_mensaje)
    {
        if (auth()->check()) {
            # code...
            try{
                DB::beginTransaction();
                $estado = 0;
                $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                            ->where('id_userR', Auth::user()->id)
                            ->where('mensajes.estado', '=', '1')
                            ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                            ->get();
                $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                            ->where('estado', '=', '1')
                            ->count();
                Mensaje::where('id', $id_mensaje)
                        ->update(['estado' => $estado]);
                $banentcount = Mensaje::where('id_userR', Auth::user()->id)
                        ->where('estado', '=', '1')
                        ->count();
                $leermensaje = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                            ->where('mensajes.id', $id_mensaje)
                            ->where('id_userR', Auth::user()->id)
                            ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre", "users.email")
                            ->first();
                return view('/dash.leermensaje', ['bandejas'=>$bandeja, 'emails'=>$mailcount, 'mensaje'=>$leermensaje, 'banentcount'=>$banentcount]);
                DB::commit();
                /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 15: (DashControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 15: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 15: (DashControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DashController, function: leermensaje()');
            return view('/');
        }
    }

    /**
     * Enviar Mail Contacto
     *
     *
     */
    public function contacto(Request $request)
    {
        if (auth()->check()) {
            # code...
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
                    // mail sent OK
                    return redirect()->to('/dashboard')->with('success', 'Mensaje enviado correctamente');
                } else {
                    // fail to send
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
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DashController, function: contacto()');
            return view('/');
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
