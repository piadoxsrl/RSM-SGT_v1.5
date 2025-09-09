<?php

namespace App\Http\Controllers;

use App\Mail\MessageExceptionSystem;
use App\Models\Empleado_standby;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Empresa;
use App\Models\Empresat;
use App\Models\Terceriza;
use App\Models\Security;
use App\Models\Control_empleado;
use App\Models\Empleado;
use App\Models\Empleado_control_subcontrol;
use App\Models\Empleado_empresa;
use App\Models\Relacion_control_subcontrol;
use App\Models\Tipo_control;
use Illuminate\Mail\SentMessage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class CtrlController extends Controller
{
    public function __construct()
    {
        set_time_limit(0);
        ini_set("memory_limit",-1);
        ini_set('max_execution_time', 0);
    }

    public function index(Request $request)
    {

        if (auth()->check()) {
            if ($request->session()->has('fecha')) {
                $request->session()->forget('fecha');
                $request->session()->forget('id_cli_control');
                $request->session()->forget('id_ter_control');
            }
            $date = Carbon::now();
            $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
            session(['hoy' => $hoy]);
            try{
                DB::beginTransaction();
                $data = Empresa::where('tipo', 0)
                            ->wherenot('id', 0)
                            ->get();
                DB::commit();
                /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 1: (CtrlController). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 1: (CtrlController). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 1: (CtrlController). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
            return view('dash.controles',['empresas'=>$data]);
        } else {

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador CtrlController, function: index()');
            return redirect()->route('inicio');
        }
    }

    public function periodo(Request $request)
    {
        $fecha = $request->input('periodo');
        $anio = substr($fecha,3);
        $mes = substr($fecha,0,2);
        if(substr($mes,0,1)==0)
        {
            $mes = substr($mes,1);
        }
        $id_cli = $request->session()->get('id_cli_control');
        $tercerizacion = Terceriza::where('id_cli', $id_cli)
                ->where('anio',$anio)
                ->where('mes',$mes)
                ->first();
        if($tercerizacion)
        {
            session(['fecha' => $fecha]);
            return redirect()->to('/controlempter/'. $id_cli);
        }
        return redirect('/controlempter/'. $id_cli)->with('error', 'No hay trabajo planificado para ese Período');
    }

    public function controlempter($id)
    {
        if (auth()->check()) {

            session(['id_cli_control' => $id]);
            $fecha =  session()->get('fecha');
            $anio = substr($fecha,3);
            $mes = substr($fecha,0,2);
            if(substr($mes,0,1)==0)
            {
                $mes = substr($mes,1);
            }
            try{
                DB::beginTransaction();
                $sqlempter = "SELECT * FROM empresas e WHERE e.id IN (SELECT id_ter FROM tercerizas WHERE id_cli = '$id' AND anio='$anio' AND mes='$mes') AND e.deleted_at IS NULL ORDER BY razon";
                $empresas = DB::select($sqlempter);
                DB::commit();
                /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 2: (CtrlController). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 2: (CtrlControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 2: (CtrlControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
            if (session()->has('id_cli_control')) {

                try {

                    DB::beginTransaction();
                    $cliente = Empresa::find($id);
                    $nom_cliente = $cliente->razon;
                    DB::commit();
                    return view('dash.controlempter',['empresas'=>$empresas, 'nom_cliente'=>$nom_cliente, 'mes'=>$mes, 'anio'=>$anio]);
                }
                catch(\Illuminate\Database\QueryException $e)
                {
                    DB::rollback();
                    Log::error('Error # 3: (CtrlController). Ha ocurrido un error inesperado.',
                    [
                        'error' => $e->getMessage(),
                        'code' =>  $e->getCode(),
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
                    session()->flash('messaged', 'Error # 3: (CtrlControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                    $dataexception = array(
                        'code'      =>  $e->getCode(),
                        'error'      =>  'Error # 3: (CtrlControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                        'message'   =>   $e->getMessage()
                    );
                    $emailexception = 'regis.cacerest@gmail.com';
                    Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                    return redirect('/dashboard');
                    /* Transaction failed. */
                }
            }
            else {

                Log::error('Error # 4: (CtrlController). Ha ocurrido un error inesperado.',
                [
                    'error' => 'Variable session->id_cli_control no existe, session de usuario ha caducado.',
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 4. (CtrlController). Ha ocurrido un error inesperado, la session de usuario ha caducado.');
                return redirect('/dashboard/');
            }
        } else {

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador CtrlController, function: controlempter()');
            return redirect()->route('inicio');
        }

    }

    public function tercempl($id_ter)
    {
        if (auth()->check()) {

            session(['id_ter_control' => $id_ter]);
            $fecha = session()->get('fecha');
            session(['fechadocum' => $fecha]);
            $anio = substr($fecha,3);
            $mes = substr($fecha,0,2);
            if(substr($mes,0,1)==0)
            {
                $mes = substr($mes,1);
            }
            if (session()->has('id_cli_control')) {
                try{
                    DB::beginTransaction();
                    $id_cli = session()->get('id_cli_control');
                    session(['id_cli_docum' => $id_cli]);
                    $cliente = Empresa::find($id_cli);
                    $nom_cliente = $cliente->razon;
                    $tercerizada = Empresat::where('id', $id_ter)->first();
                    $nom_ter = $tercerizada->razon;
                    $sqlter = "SELECT e.id AS id, rut, razon, nombre, usuario, clave, tipo, t.estado, subseccion,
                        coment_emp, nro_poliza, cc.valor, cc.estado as categ, cc.color
                        FROM empresas e, tercerizas t
                        LEFT JOIN relacion_cliente_categorias rcc ON rcc.id_estado=t.estado AND rcc.mes=t.mes AND rcc.anio=t.anio and rcc.id_cliente=t.id_cli
                        LEFT JOIN categoria_clientes cc ON rcc.id_estado=cc.valor
                        WHERE e.id='$id_ter' AND e.id=t.id_ter AND t.id_cli='$id_cli'
                        AND subseccion='' AND t.mes='$mes' AND t.anio='$anio'";
                    $terempl = DB::select($sqlter);
                    $sqlempledos = "SELECT e.id, e.ci, CONCAT (apellido,', ' ,nombre) AS nombre, ee.ingreso, ee.fecha_didentidad, ee.fecha_csalud, cargo, fecha, accion
                        FROM empleado_empresas ee
                        LEFT OUTER JOIN empleado_standbies s
                        ON ee.id_cli=s.id_cli AND ee.id_ter=s.id_ter
                        AND ee.subseccion=s.subseccion AND s.id_empl=ee.id_empl
                        AND s.ingreso=ee.ingreso AND s.fecha=(SELECT MAX(fecha)
                        FROM empleado_standbies s1 WHERE s.id_empl=s1.id_empl
                        AND s.id_cli=s1.id_cli AND s.id_ter=s1.id_ter
                        AND s.subseccion=s1.subseccion
                        AND fecha <= '$anio-$mes-01')
                        LEFT OUTER JOIN empleados e
                        ON e.id=ee.id_empl
                        WHERE ISNULL(e.deleted_at) AND (ee.egreso = '0000-00-00' OR ee.egreso >= DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH))
                        AND ee.ingreso <= DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH)
                        AND ee.id_cli='$id_cli'
                        AND ee.id_ter='$id_ter'
                        AND (ee.subseccion='' OR ee.subseccion=NULL)
                        ORDER BY nombre, e.ci";
                    $empleados = DB::select($sqlempledos);
                    $sqlempledosegre = "SELECT e.id, e.ci, CONCAT (apellido,', ' ,nombre) AS nombre, ee.ingreso, ee.egreso, ee.fecha_didentidad, ee.fecha_csalud, cargo, fecha, accion
                        FROM empleado_empresas ee
                        LEFT OUTER JOIN empleado_standbies s
                        ON ee.id_cli=s.id_cli AND ee.id_ter=s.id_ter
                        AND ee.subseccion=s.subseccion AND s.id_empl=ee.id_empl
                        AND s.ingreso=ee.ingreso AND s.fecha=(SELECT MAX(fecha)
                        FROM empleado_standbies s1 WHERE s.id_empl=s1.id_empl
                        AND s.id_cli=s1.id_cli AND s.id_ter=s1.id_ter
                        AND s.subseccion=s1.subseccion
                        AND fecha <= '$anio-$mes-01')
                        LEFT OUTER JOIN empleados e
                        ON e.id=ee.id_empl
                        WHERE ISNULL(e.deleted_at) AND ee.egreso != '0000-00-00' and ee.egreso <= LAST_DAY('$anio-$mes-01')/* (ee.egreso != '0000-00-00' OR ee.egreso < DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH)) */
                        AND ee.ingreso <= DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH)
                        AND ee.id_cli='$id_cli'
                        AND ee.id_ter='$id_ter'
                        AND (ee.subseccion='' OR ee.subseccion=NULL)
                        ORDER BY nombre, e.ci";
                    $empleadosegre = DB::select($sqlempledosegre);
                    $sqldocumentos = "SELECT
                        td.id, td.tipo_documento, td.prioridad, d.id as id_doc, d.valor, d.id_cli, d.id_ter, d.mes, d.anio, GROUP_CONCAT(dar.id_archivo) AS ARCHIVO, a.revisado, d.estado
                        FROM tipo_documentos td
                        LEFT OUTER JOIN documentos d ON td.id=d.id_tipo_doc AND d.id_cli='$id_cli' AND d.id_ter='$id_ter'
                        LEFT JOIN documento_archivos dar ON d.id_documento=dar.id_documento
                        LEFT JOIN archivos a ON dar.id_archivo=a.id
                        WHERE d.mes='$mes' AND d.anio='$anio'
                        GROUP BY td.id, d.id_ter ORDER BY td.prioridad";
                    $documentosmes = DB::select($sqldocumentos);
                    //COMPROBR PERMISOS
                    $id_user = Auth::user()->id;
                    $sqldocumentosper = "SELECT id_tipo_doc FROM empresa_tipo_documentos etd WHERE etd.id='$id_cli' AND etd.mes='$mes' AND etd.anio='$anio'";
                    $documentosper = DB::select($sqldocumentosper);
                    $accion = 1;
                    $fechaanalisis = $anio.'-'.$mes.'-01';
                    $fechadocum = date("Y-m-t", strtotime("$anio-$mes-01"));
                    $estados = DB::table('relacion_cliente_categorias')
                                    ->leftJoin('categoria_clientes', 'categoria_clientes.valor', '=', 'relacion_cliente_categorias.id_estado')
                                    ->select('relacion_cliente_categorias.*', 'categoria_clientes.estado', 'categoria_clientes.valor')
                                    ->where('relacion_cliente_categorias.mes', '=', $mes)
                                    ->where('relacion_cliente_categorias.anio', '=', $anio)
                                    ->where('relacion_cliente_categorias.id_cliente', '=', $id_cli)
                                    ->get();
                    //CALCULO de TOTALES
                    $datafalta229 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                            ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                            ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                            ->where('empleado_empresas.id_cli', $id_cli)
                            ->where('empleado_empresas.id_ter', $id_ter)
                            ->where('fecha_altabps', null)
                            ->where('empleados.deleted_at', null)
                            ->where('s.accion', $accion)
                            ->groupBy("empleado_empresas.id_empl")
                            ->orderBy('empleados.id')
                            ->get()
                            ->count();
                    $datavigente229 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                            ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                            ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                            ->where('empleado_empresas.id_cli', $id_cli)
                            ->where('empleado_empresas.id_ter', $id_ter)
                            ->where('fecha_altabps', '>', $fechadocum)
                            ->where('empleados.deleted_at', null)
                            ->where('s.accion', $accion)
                            ->groupBy("empleado_empresas.id_empl")
                            ->orderBy('empleados.id')
                            ->get()
                            ->count();
                    $datavencido229 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                            ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                            ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                            ->where('empleado_empresas.id_cli', $id_cli)
                            ->where('empleado_empresas.id_ter', $id_ter)
                            ->where('fecha_altabps', '<', $fechadocum)
                            ->where('empleados.deleted_at', null)
                            ->where('s.accion', $accion)
                            ->groupBy("empleado_empresas.id_empl")
                            ->orderBy('empleados.id')
                            ->get()
                            ->count();
                    $datafalta230 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                            ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                            ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                                    ->where('empleado_empresas.id_cli',$id_cli)
                                    ->where('empleado_empresas.id_ter',$id_ter)
                                    ->where('fecha_bajabps', null)
                                    ->where('empleados.deleted_at', null)
                                    ->where('s.accion', $accion)
                                    ->groupBy("empleado_empresas.id_empl")
                                    ->orderby('empleados.id')
                                    ->get()
                                    ->count();
                    $datavigente230 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                            ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                                    ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                                    ->where('empleado_empresas.id_cli',$id_cli)
                                    ->where('empleado_empresas.id_ter',$id_ter)
                                    ->where('fecha_bajabps', '>', $fechadocum)
                                    ->where('empleados.deleted_at', null)
                                    ->where('s.accion', $accion)
                                    ->groupBy("empleado_empresas.id_empl")
                                    ->orderby('empleados.id')
                                    ->get()
                                    ->count();
                    $datavencido230 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                            ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                                    ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                                    ->where('empleado_empresas.id_cli',$id_cli)
                                    ->where('empleado_empresas.id_ter',$id_ter)
                                    ->where('fecha_bajabps', '<', $fechadocum)
                                    ->where('empleados.deleted_at', null)
                                    ->where('s.accion', $accion)
                                    ->groupBy("empleado_empresas.id_empl")
                                    ->orderby('empleados.id')
                                    ->get()
                                    ->count();

                    $datafalta232 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                            ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                            ->where('empleado_empresas.id_cli',$id_cli)
                            ->where('empleado_empresas.id_ter',$id_ter)
                            ->where('fecha_csalud', null)
                            ->where('empleados.deleted_at', null)
                            ->where('s.accion', $accion)
                            ->groupBy("empleado_empresas.id_empl")
                            ->orderby('empleados.id')
                            ->get()
                            ->count();
                    $datavigente232 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                            ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                            ->where('empleado_empresas.id_cli',$id_cli)
                            ->where('empleado_empresas.id_ter',$id_ter)
                            ->where('fecha_csalud', '>', $fechadocum)
                            ->where('empleados.deleted_at', null)
                            ->where('s.accion', $accion)
                            ->groupBy("empleado_empresas.id_empl")
                            ->orderby('empleados.id')
                            ->get()
                            ->count();
                    $datavencido232 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                            ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                            ->where('empleado_empresas.id_cli',$id_cli)
                            ->where('empleado_empresas.id_ter',$id_ter)
                            ->where('fecha_csalud', '<', $fechadocum)
                            ->where('empleados.deleted_at', null)
                            ->where('s.accion', $accion)
                            ->groupBy("empleado_empresas.id_empl")
                            ->orderby('empleados.id')
                            ->get()
                            ->count();

                    $datafalta233 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                            ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                            ->where('empleado_empresas.id_cli',$id_cli)
                            ->where('empleado_empresas.id_ter',$id_ter)
                            ->where('fecha_didentidad', null)
                            ->where('empleados.deleted_at', null)
                            ->where('s.accion', $accion)
                            ->groupBy("empleado_empresas.id_empl")
                            ->orderby('empleados.id')
                            ->get()
                            ->count();
                    $datavigente233 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                            ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                            ->where('empleado_empresas.id_cli',$id_cli)
                            ->where('empleado_empresas.id_ter',$id_ter)
                            ->where('fecha_didentidad', '>', $fechadocum)
                            ->where('empleados.deleted_at', null)
                            ->where('s.accion', $accion)
                            ->groupBy("empleado_empresas.id_empl")
                            ->orderby('empleados.id')
                            ->get()
                            ->count();
                    $datavencido233 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                            ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                            ->where('empleado_empresas.id_cli',$id_cli)
                            ->where('empleado_empresas.id_ter',$id_ter)
                            ->where('fecha_didentidad', '<', $fechadocum)
                            ->where('empleados.deleted_at', null)
                            ->where('s.accion', $accion)
                            ->groupBy("empleado_empresas.id_empl")
                            ->orderby('empleados.id')
                            ->get()
                            ->count();

                    $datafalta236 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                            ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                            ->where('empleado_empresas.id_cli',$id_cli)
                            ->where('empleado_empresas.id_ter',$id_ter)
                            ->where('fecha_cbconducta', null)
                            ->where('empleados.deleted_at', null)
                            ->where('s.accion', $accion)
                            ->groupBy("empleado_empresas.id_empl")
                            ->orderby('empleados.id')
                            ->get()
                            ->count();
                    $datavigente236 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                            ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                            ->where('empleado_empresas.id_cli',$id_cli)
                            ->where('empleado_empresas.id_ter',$id_ter)
                            ->where('fecha_cbconducta', '>', $fechadocum)
                            ->where('empleados.deleted_at', null)
                            ->where('s.accion', $accion)
                            ->groupBy("empleado_empresas.id_empl")
                            ->orderby('empleados.id')
                            ->get()
                            ->count();
                    $datavencido236 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                            ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                            ->where('empleado_empresas.id_cli',$id_cli)
                            ->where('empleado_empresas.id_ter',$id_ter)
                            ->where('fecha_cbconducta', '<', $fechadocum)
                            ->where('empleados.deleted_at', null)
                            ->where('s.accion', $accion)
                            ->groupBy("empleado_empresas.id_empl")
                            ->orderby('empleados.id')
                            ->get()
                            ->count();

                    $datafalta245 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                            ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                            ->where('empleado_empresas.id_cli',$id_cli)
                            ->where('empleado_empresas.id_ter',$id_ter)
                            ->where('fecha_lconducir', null)
                            ->where('empleados.deleted_at', null)
                            ->where('s.accion', $accion)
                            ->groupBy("empleado_empresas.id_empl")
                            ->orderby('empleados.id')
                            ->get()
                            ->count();
                    $datavigente245 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                            ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                            ->where('empleado_empresas.id_cli',$id_cli)
                            ->where('empleado_empresas.id_ter',$id_ter)
                            ->where('fecha_lconducir', '>', $fechadocum)
                            ->where('empleados.deleted_at', null)
                            ->where('s.accion', $accion)
                            ->groupBy("empleado_empresas.id_empl")
                            ->orderby('empleados.id')
                            ->get()
                            ->count();
                    $datavencido245 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                            ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                            ->where('empleado_empresas.id_cli',$id_cli)
                            ->where('empleado_empresas.id_ter',$id_ter)
                            ->where('fecha_lconducir', '<', $fechadocum)
                            ->where('empleados.deleted_at', null)
                            ->where('s.accion', $accion)
                            ->groupBy("empleado_empresas.id_empl")
                            ->orderby('empleados.id')
                            ->get()
                            ->count();

                    $datafalta246 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                            ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                            ->where('empleado_empresas.id_cli',$id_cli)
                            ->where('empleado_empresas.id_ter',$id_ter)
                            ->where('fecha_dparentesco', null)
                            ->where('empleados.deleted_at', null)
                            ->where('s.accion', $accion)
                            ->groupBy("empleado_empresas.id_empl")
                            ->orderby('empleados.id')
                            ->get()
                            ->count();
                    $datavigente246 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                            ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                            ->where('empleado_empresas.id_cli',$id_cli)
                            ->where('empleado_empresas.id_ter',$id_ter)
                            ->where('fecha_dparentesco', '>', $fechadocum)
                            ->where('empleados.deleted_at', null)
                            ->where('s.accion', $accion)
                            ->groupBy("empleado_empresas.id_empl")
                            ->orderby('empleados.id')
                            ->get()
                            ->count();
                    $datavencido246 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                            ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                            ->where('empleado_empresas.id_cli',$id_cli)
                            ->where('empleado_empresas.id_ter',$id_ter)
                            ->where('fecha_dparentesco', '<', $fechadocum)
                            ->where('empleados.deleted_at', null)
                            ->where('s.accion', $accion)
                            ->groupBy("empleado_empresas.id_empl")
                            ->orderby('empleados.id')
                            ->get()
                            ->count();

                    $datafalta247 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                            ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                            ->where('empleado_empresas.id_cli',$id_cli)
                            ->where('empleado_empresas.id_ter',$id_ter)
                            ->where('fecha_fingreso', null)
                            ->where('empleados.deleted_at', null)
                            ->where('s.accion', $accion)
                            ->groupBy("empleado_empresas.id_empl")
                            ->orderby('empleados.id')
                            ->get()
                            ->count();
                    $datavigente247 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                            ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                            ->where('empleado_empresas.id_cli',$id_cli)
                            ->where('empleado_empresas.id_ter',$id_ter)
                            ->where('fecha_fingreso', '>', $fechadocum)
                            ->where('empleados.deleted_at', null)
                            ->where('s.accion', $accion)
                            ->groupBy("empleado_empresas.id_empl")
                            ->orderby('empleados.id')
                            ->get()
                            ->count();
                    $datavencido247 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                            ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                            ->where('empleado_empresas.id_cli',$id_cli)
                            ->where('empleado_empresas.id_ter',$id_ter)
                            ->where('fecha_fingreso', '<', $fechadocum)
                            ->where('empleados.deleted_at', null)
                            ->where('s.accion', $accion)
                            ->groupBy("empleado_empresas.id_empl")
                            ->orderby('empleados.id')
                            ->get()
                            ->count();

                    $datafalta248 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                            ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                            ->where('empleado_empresas.id_cli',$id_cli)
                            ->where('empleado_empresas.id_ter',$id_ter)
                            ->where('fecha_cmanipulacion', null)
                            ->where('empleados.deleted_at', null)
                            ->where('s.accion', $accion)
                            ->groupBy("empleado_empresas.id_empl")
                            ->orderby('empleados.id')
                            ->get()
                            ->count();
                    $datavigente248 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                            ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                            ->where('empleado_empresas.id_cli',$id_cli)
                            ->where('empleado_empresas.id_ter',$id_ter)
                            ->where('fecha_cmanipulacion', '>', $fechadocum)
                            ->where('empleados.deleted_at', null)
                            ->where('s.accion', $accion)
                            ->groupBy("empleado_empresas.id_empl")
                            ->orderby('empleados.id')
                            ->get()
                            ->count();
                    $datavencido248 = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->leftJoin("empleado_standbies as s", function ($join) use ($fechaanalisis) {
                                $join->on("empleado_empresas.id_cli", "=", "s.id_cli")
                                    ->on("empleado_empresas.id_ter", "=", "s.id_ter")
                                    ->on("s.id_empl", "=", "empleado_empresas.id_empl")
                                    ->on("s.ingreso", "=", "empleado_empresas.ingreso")
                                    ->whereRaw("s.fecha = (
                                        SELECT MAX(s1.fecha)
                                        FROM empleado_standbies s1
                                        WHERE s.id_empl = s1.id_empl
                                        AND s.id_cli = s1.id_cli
                                        AND s.id_ter = s1.id_ter
                                        AND s1.fecha <= ?
                                    )", [$fechaanalisis]); // param bind seguro
                            })
                            ->select("empleado_empresas.*", "empleados.*", "s.fecha", "s.accion")
                            ->where('empleado_empresas.id_cli',$id_cli)
                            ->where('empleado_empresas.id_ter',$id_ter)
                            ->where('fecha_cmanipulacion', '<', $fechadocum)
                            ->where('empleados.deleted_at', null)
                            ->where('s.accion', $accion)
                            ->groupBy("empleado_empresas.id_empl")
                            ->orderby('empleados.id')
                            ->get()
                            ->count();

                    //
                    DB::commit();
                    /* Transaction successful. */
                    $modoSoloLectura = false;
                    return view('dash.tercempl', [
                        'id_ter'=>$id_ter,
                        'documentosmes'=>$documentosmes,
                        'tercerempleados'=>$terempl,
                        'nom_cliente'=>$nom_cliente,
                        'nom_ter'=>$nom_ter,
                        'empleados'=>$empleados,
                        'empleadosegre'=>$empleadosegre,
                        'estados'=>$estados,
                        'documentosper'=>$documentosper,
                        'datafalta229'=>$datafalta229,
                        'datavigente229'=>$datavigente229,
                        'datavencido229'=>$datavencido229,
                        'datafalta230'=>$datafalta230,
                        'datavigente230'=>$datavigente230,
                        'datavencido230'=>$datavencido230,
                        'datafalta232'=>$datafalta232,
                        'datavigente232'=>$datavigente232,
                        'datavencido232'=>$datavencido232,
                        'datafalta233'=>$datafalta233,
                        'datavigente233'=>$datavigente233,
                        'datavencido233'=>$datavencido233,
                        'datafalta236'=>$datafalta236,
                        'datavigente236'=>$datavigente236,
                        'datavencido236'=>$datavencido236,
                        'datafalta245'=>$datafalta245,
                        'datavigente245'=>$datavigente245,
                        'datavencido245'=>$datavencido245,
                        'datafalta246'=>$datafalta246,
                        'datavigente246'=>$datavigente246,
                        'datavencido246'=>$datavencido246,
                        'datafalta247'=>$datafalta247,
                        'datavigente247'=>$datavigente247,
                        'datavencido247'=>$datavencido247,
                        'datafalta248'=>$datafalta248,
                        'datavigente248'=>$datavigente248,
                        'datavencido248'=>$datavencido248,
                        'modoSoloLectura'  => $modoSoloLectura
                    ]);
                }
                catch(\Illuminate\Database\QueryException $e)
                {
                    DB::rollback();
                    Log::error('Error # 6: (CrtlControlller). Ha ocurrido un error inesperado.',
                    [
                        'error' => $e->getMessage(),
                        'code' =>  $e->getCode(),
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
                    session()->flash('messaged', 'Error # 6: (CrtlControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                    $dataexception = array(
                        'code'      =>  $e->getCode(),
                        'error'      =>  'Error # 6: (CrtlControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                        'message'   =>   $e->getMessage(),
                        'user_name' => Auth::user()->name
                    );
                    $emailexception = 'regis.cacerest@gmail.com';
                    Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                    return redirect('/dashboard');
                    /* Transaction failed. */
                }
            }
            else {

                Log::error('Error # 5: (CrtlControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => 'Variable session->id_cli_control no existe, session de usuario ha caducado.',
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 5. (CtrlController). Ha ocurrido un error inesperado, la session de usuario ha caducado.');
                return redirect('/dashboard/');
            }
        } else {

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador CtrlController, function: tercempl()');
            return redirect()->route('inicio');
        }
    }

    //FORMULARIOS
    public function storeformhab(Request $request)
    {
        if (session()->get('fecha')) {
            # code...
            $input = $request->all();
            $id = $request->id;
            $ci = $request->ci;
            $fecha = $request->fecha;
            $ingreso = $request->ingreso;
            $hab = $request->accion;
            $fechacon =  session()->get('fecha');
            $anio = substr($fechacon,3);
            $mes = substr($fechacon,0,2);
            if(substr($mes,0,1)==0)
            {
                $mes = substr($mes,1);
            }
            $fechacontrol=$anio.'-'.str_pad($mes, 2, "0", STR_PAD_LEFT).'-01';

            if ($hab == 0) {

                $hab = -1;
            }
            $id_cli = session()->get('id_cli_control');
            $id_ter = session()->get('id_ter_control');

            $empleado_stb = Empleado_standby::where('id_cli', $id_cli)
                ->where('id_ter',$id_ter)
                ->where('id_empl',$id)
                ->where('ingreso',$ingreso)
                ->where('fecha',$fechacontrol)
                ->first();

            if (is_null($empleado_stb) || $empleado_stb->accion == '') {
                Empleado_standby::create( [
                    'id_cli' => $id_cli,
                    'id_ter' => $id_ter,
                    'id_empl' => $id,
                    'subseccion' => '',
                    'ingreso' => $ingreso,
                    'fecha' => $fechacontrol,
                    'accion' => $hab,
                    ]);
            }
            else {

                if ($empleado_stb['fecha'] == $fechacontrol) {

                    Empleado_standby::where('id_cli', $id_cli)
                        ->where('id_ter', $id_ter)
                        ->where('id_empl', $id)
                        ->where('ingreso', $ingreso)
                        ->where('fecha', $fechacontrol)
                        ->update([
                            'accion' => $hab
                        ]);
                }
                else {

                    Empleado_standby::create( [
                        'id_cli' => $id_cli,
                        'id_ter' => $id_ter,
                        'id_empl' => $id,
                        'subseccion' => '',
                        'ingreso' => $ingreso,
                        'fecha' => $fechacontrol,
                        'accion' => $hab,
                    ]);
                }
            }
            return redirect('/tercempl/'. $id_ter);
        }
        else {

                Log::error('Error # 13: (CrtlControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => 'Variable session->fecha no existe, session de usuario ha caducado.',
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 13. (CtrlController). Ha ocurrido un error inesperado, la session de usuario ha caducado.');
                return redirect('/dashboard/');
        }
    }

    public function storeformhaball()
    {
        if (session()->get('fecha')) {
            # code...
            $fechacon =  session()->get('fecha');
            $anio = substr($fechacon,3);
            $mes = substr($fechacon,0,2);
            if(substr($mes,0,1)==0)
            {
                $mes = substr($mes,1);
            }
            $fechacontrol=$anio.'-'.str_pad($mes, 2, "0", STR_PAD_LEFT).'-01';

            $id_cli = session()->get('id_cli_control');
            $id_ter = session()->get('id_ter_control');
            $hab = 1;

            $sqlempleados_st = "SELECT s.id_cli as id_cli, s.id_ter as id_ter, s.id_empl as id_empl, s.fecha as fecha, s.ingreso as ingreso, e.nombre, e.apellido FROM empleado_standbies AS s
                INNER JOIN empleado_empresas AS ee ON s.id_cli=ee.id_cli AND s.id_ter=ee.id_ter
                AND s.subseccion=ee.subseccion AND s.id_empl=ee.id_empl AND s.ingreso=ee.ingreso
                AND s.fecha=(SELECT MAX(fecha) FROM empleado_standbies AS s1
                WHERE s.id_empl=s1.id_empl AND s.id_cli=s1.id_cli AND s.id_ter=s1.id_ter AND
                s.subseccion=s1.subseccion AND fecha <= '$fechacontrol')
                INNER JOIN empleados AS e ON e.id=ee.id_empl
                WHERE (ee.egreso = '0000-00-00' OR ee.egreso >= DATE_ADD('$fechacontrol', INTERVAL 1 MONTH))
                AND ee.ingreso <= DATE_ADD('$fechacontrol', INTERVAL 1 MONTH)
                AND ee.id_cli='$id_cli' AND ee.id_ter='$id_ter' AND (ee.subseccion='' OR ee.subseccion=NULL)";
            $empleados_st = DB::select($sqlempleados_st);
            foreach ($empleados_st as $empleado_st) {

                $empleado_stb = Empleado_standby::where('id_cli', $id_cli)
                                    ->where('id_ter',$id_ter)
                                    ->where('id_empl',$empleado_st->id_empl)
                                    ->where('ingreso',$empleado_st->ingreso)
                                    ->where('fecha',$fechacontrol)
                                    ->first();
                if (is_null($empleado_stb) || $empleado_stb->accion == '') {
                    Empleado_standby::create( [
                        'id_cli' => $id_cli,
                        'id_ter' => $id_ter,
                        'id_empl' => $empleado_st->id_empl,
                        'subseccion' => '',
                        'ingreso' => $empleado_st->ingreso,
                        'fecha' => $fechacontrol,
                        'accion' => $hab,
                    ]);
                }
                else {

                    if ($empleado_stb['fecha'] == $fechacontrol) {

                        Empleado_standby::where('id_cli', $id_cli)
                                        ->where('id_ter', $id_ter)
                                        ->where('id_empl', $empleado_st->id_empl)
                                        ->where('ingreso', $empleado_st->ingreso)
                                        ->where('fecha', $fechacontrol)
                                        ->update([
                                            'accion' => $hab
                                        ]);
                    }
                    else {

                        Empleado_standby::create( [
                            'id_cli' => $id_cli,
                            'id_ter' => $id_ter,
                            'id_empl' => $empleado_st->id_empl,
                            'subseccion' => '',
                            'ingreso' => $empleado_st->ingreso,
                            'fecha' => $fechacontrol,
                            'accion' => $hab,
                        ]);
                    }

                }
            }
            return redirect('/tercempl/'. $id_ter);

        }
        else {

                Log::error('Error # 14: (CrtlControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => 'Variable session->fecha no existe, session de usuario ha caducado.',
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 14. (CtrlController). Ha ocurrido un error inesperado, la session de usuario ha caducado.');
                return redirect('/dashboard/');
        }
    }

    public function storeformhabnot()
    {
        if (session()->get('fecha')) {
            # code...
            $fechacon =  session()->get('fecha');
            $anio = substr($fechacon,3);
            $mes = substr($fechacon,0,2);
            if(substr($mes,0,1)==0)
            {
                $mes = substr($mes,1);
            }
            $fechacontrol=$anio.'-'.str_pad($mes, 2, "0", STR_PAD_LEFT).'-01';


            $id_cli = session()->get('id_cli_control');
            $id_ter = session()->get('id_ter_control');

            $hab = -1;
            //Empleados que trabajan
            $sqlempleados_st = "SELECT s.id_cli as id_cli, s.id_ter as id_ter, s.id_empl as id_empl, s.fecha as fecha, s.ingreso as ingreso, e.nombre, e.apellido FROM empleado_standbies AS s
                INNER JOIN empleado_empresas AS ee ON s.id_cli=ee.id_cli AND s.id_ter=ee.id_ter
                AND s.subseccion=ee.subseccion AND s.id_empl=ee.id_empl AND s.ingreso=ee.ingreso
                AND s.fecha=(SELECT MAX(fecha) FROM empleado_standbies AS s1
                WHERE s.id_empl=s1.id_empl AND s.id_cli=s1.id_cli AND s.id_ter=s1.id_ter AND
                s.subseccion=s1.subseccion AND fecha <= '$fechacontrol')
                INNER JOIN empleados AS e ON e.id=ee.id_empl
                WHERE (ee.egreso = '0000-00-00' OR ee.egreso >= DATE_ADD('$fechacontrol', INTERVAL 1 MONTH))
                AND ee.ingreso <= DATE_ADD('$fechacontrol', INTERVAL 1 MONTH)
                AND ee.id_cli='$id_cli' AND ee.id_ter='$id_ter' AND (ee.subseccion='' OR ee.subseccion=NULL)";
            $empleados_st = DB::select($sqlempleados_st);
            foreach ($empleados_st as $empleado_st) {

                $empleado_stb = Empleado_standby::where('id_cli', $id_cli)
                                    ->where('id_ter',$id_ter)
                                    ->where('id_empl',$empleado_st->id_empl)
                                    ->where('ingreso',$empleado_st->ingreso)
                                    ->where('fecha',$fechacontrol)
                                    ->first();
                if (is_null($empleado_stb) || $empleado_stb->accion == '') {
                    Empleado_standby::create( [
                        'id_cli' => $id_cli,
                        'id_ter' => $id_ter,
                        'id_empl' => $empleado_st->id_empl,
                        'subseccion' => '',
                        'ingreso' => $empleado_st->ingreso,
                        'fecha' => $fechacontrol,
                        'accion' => $hab,
                        ]);
                }
                else {

                    if ($empleado_stb['fecha'] == $fechacontrol) {
                        Empleado_standby::where('id_cli', $id_cli)
                                        ->where('id_ter', $id_ter)
                                        ->where('id_empl', $empleado_st->id_empl)
                                        ->where('ingreso', $empleado_st->ingreso)
                                        ->where('fecha', $fechacontrol)
                                        ->update([
                                            'accion' => $hab
                                        ]);
                    }
                    else {

                        Empleado_standby::create( [
                            'id_cli' => $id_cli,
                            'id_ter' => $id_ter,
                            'id_empl' => $empleado_st->id_empl,
                            'subseccion' => '',
                            'ingreso' => $empleado_st->ingreso,
                            'fecha' => $fechacontrol,
                            'accion' => $hab,
                            ]);
                    }

                }
            }
            //FIN
            //Empelados que trabajaron
            $sqlempleados_ste = "SELECT s.id_cli as id_cli, s.id_ter as id_ter, s.id_empl as id_empl, s.fecha as fecha, s.ingreso as ingreso, e.nombre, e.apellido FROM empleado_standbies AS s
                INNER JOIN empleado_empresas AS ee ON s.id_cli=ee.id_cli AND s.id_ter=ee.id_ter
                AND s.subseccion=ee.subseccion AND s.id_empl=ee.id_empl AND s.ingreso=ee.ingreso
                AND s.fecha=(SELECT MAX(fecha) FROM empleado_standbies AS s1
                WHERE s.id_empl=s1.id_empl AND s.id_cli=s1.id_cli AND s.id_ter=s1.id_ter AND
                s.subseccion=s1.subseccion AND fecha <= '$fechacontrol')
                INNER JOIN empleados AS e ON e.id=ee.id_empl
                WHERE ee.egreso != '0000-00-00' and ee.egreso <= LAST_DAY('$anio-$mes-01')/* (ee.egreso != '0000-00-00' OR ee.egreso > DATE_ADD('$fechacontrol', INTERVAL 1 MONTH)) */
                AND ee.ingreso <= DATE_ADD('$fechacontrol', INTERVAL 1 MONTH)
                AND ee.id_cli='$id_cli' AND ee.id_ter='$id_ter' AND (ee.subseccion='' OR ee.subseccion=NULL)";
            $empleados_ste = DB::select($sqlempleados_ste);
            foreach ($empleados_ste as $empleado_ste) {

                $empleado_stbe = Empleado_standby::where('id_cli', $id_cli)
                                    ->where('id_ter',$id_ter)
                                    ->where('id_empl',$empleado_ste->id_empl)
                                    ->where('ingreso',$empleado_ste->ingreso)
                                    ->where('fecha',$fechacontrol)
                                    ->first();
                if (is_null($empleado_stbe) || $empleado_stbe->accion == '') {
                    Empleado_standby::create( [
                        'id_cli' => $id_cli,
                        'id_ter' => $id_ter,
                        'id_empl' => $empleado_ste->id_empl,
                        'subseccion' => '',
                        'ingreso' => $empleado_ste->ingreso,
                        'fecha' => $fechacontrol,
                        'accion' => $hab,
                    ]);
                }
                else {

                    if ($empleado_stbe['fecha'] == $fechacontrol) {

                        Empleado_standby::where('id_cli', $id_cli)
                                ->where('id_ter', $id_ter)
                                ->where('id_empl', $empleado_ste->id_empl)
                                ->where('ingreso', $empleado_ste->ingreso)
                                ->where('fecha', $fechacontrol)
                                ->update([
                                    'accion' => $hab
                            ]);
                    }
                    else {

                        Empleado_standby::create( [
                            'id_cli' => $id_cli,
                            'id_ter' => $id_ter,
                            'id_empl' => $empleado_ste->id_empl,
                            'subseccion' => '',
                            'ingreso' => $empleado_ste->ingreso,
                            'fecha' => $fechacontrol,
                            'accion' => $hab,
                        ]);
                    }

                }
            }
            //FIN
            return redirect('/tercempl/'. $id_ter);

        }
        else {

                Log::error('Error # 15: (CrtlControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => 'Variable session->fecha no existe, session de usuario ha caducado.',
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 15. (CtrlController). Ha ocurrido un error inesperado, la session de usuario ha caducado.');
                return redirect('/dashboard/');
        }
    }

    public function storeformhabe1(Request $request)
    {
        $input = $request->all();
        $id = $request->id;
        $ci = $request->ci;
        $fecha = $request->fecha;
        $hab = $request->accion;
        if ($hab == 0) {

            $hab = -1;
        }
        $id_cli = session()->get('id_cli_control');
        $id_ter = session()->get('id_ter_control');
        Empleado_standby::where('id_cli', $id_cli)
                ->where('id_ter', $id_ter)
                ->where('id_empl', $id)
                ->where('fecha', $fecha)
                ->update([
                    'accion' => $hab
            ]);
        return redirect('/tercempl/'. $id_ter);
    }

    public function storeformhabe(Request $request)
    {
        if (session()->get('fecha')) {
            # code...
            $input = $request->all();
            $id = $request->id;
            $ci = $request->ci;
            $fecha = $request->fecha;
            $ingreso = $request->ingreso;
            $egreso = $request->egreso;
            $hab = $request->accion;
            $fechacon =  session()->get('fecha');
            $anio = substr($fechacon,3);
            $mes = substr($fechacon,0,2);
            if(substr($mes,0,1)==0)
            {
                $mes = substr($mes,1);
            }
            $fechacontrol=$anio.'-'.str_pad($mes, 2, "0", STR_PAD_LEFT).'-01';
            if ($hab == 0) {

                $hab = -1;
            }
            $id_cli = session()->get('id_cli_control');
            $id_ter = session()->get('id_ter_control');

            $empleado_ste = Empleado_standby::where('id_cli', $id_cli)
                                ->where('id_ter',$id_ter)
                                ->where('id_empl',$id)
                                ->where('ingreso',$ingreso)
                                ->where('fecha',$fechacontrol)
                                ->first();
            if (is_null($empleado_ste) || $empleado_ste->accion == '') {
                    Empleado_standby::create( [
                        'id_cli' => $id_cli,
                        'id_ter' => $id_ter,
                        'id_empl' => $id,
                        'subseccion' => '',
                        'ingreso' => $ingreso,
                        'fecha' => $fechacontrol,
                        'accion' => $hab,
                    ]);
                }
                else {

                    if ($empleado_ste['fecha'] == $fechacontrol) {

                        Empleado_standby::where('id_cli', $id_cli)
                                ->where('id_ter', $id_ter)
                                ->where('id_empl', $id)
                                ->where('ingreso', $ingreso)
                                ->where('fecha', $fechacontrol)
                                ->update([
                                    'accion' => $hab
                            ]);
                    }
                    else {

                        Empleado_standby::create( [
                            'id_cli' => $id_cli,
                            'id_ter' => $id_ter,
                            'id_empl' => $id,
                            'subseccion' => '',
                            'ingreso' => $ingreso,
                            'fecha' => $fechacontrol,
                            'accion' => $hab,
                        ]);
                    }
                }
            return redirect('/tercempl/'. $id_ter);

        }
        else {

                Log::error('Error # 16: (CrtlControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => 'Variable session->fecha no existe, session de usuario ha caducado.',
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 16. (CtrlController). Ha ocurrido un error inesperado, la session de usuario ha caducado.');
                return redirect('/dashboard/');
        }
    }

    public function storeformempcont(Request $request)
    {
        $validatedData = $request->validate([
            'id_empl' => 'required|integer|exists:empleados,id', // Asegura que el empleado exista
            'mes' => 'required|integer|between:1,12',
            'anio' => 'required|integer|min:2000', // O el año mínimo relevante
            'id_cli' => 'required|integer|exists:empresas,id', // Asume tabla clientes
            'id_ter' => 'required|integer|exists:empresats,id', // Asume tabla terceros
            'controles' => 'sometimes|array', // 'controles' puede o no estar presente, pero si está, debe ser un array
            'controles.*.comentario' => 'required|string|max:255', // Comentario es requerido para cada control enviado
            'controles.*.subcontroles' => 'sometimes|array', // Subcontroles son opcionales
            'controles.*.subcontroles.*.nota' => 'nullable|string|max:255', // Nota es opcional y string
        ]);

        // 2. Obtener datos de contexto
        $id_empl = $validatedData['id_empl'];
        $mes = $validatedData['mes'];
        $anio = $validatedData['anio'];
        $id_cli = $validatedData['id_cli'];
        $id_ter = $validatedData['id_ter'];
        $empleado = Empleado::find($id_empl); // Más corto que ->where()->first() si buscas por ID

        // Verifica si se encontró el empleado (aunque la validación 'exists' debería cubrirlo)
        if (!$empleado) {
             session()->flash('error', 'Empleado no encontrado.'); // O un mensaje de error adecuado
             return redirect()->back(); // Redirige atrás si hay error
        }

        // 3. Procesar los datos de controles dentro de una transacción
        try {
            DB::transaction(function () use ($validatedData, $id_empl, $mes, $anio, $id_cli, $id_ter) {

                // Obtiene el array 'controles', o un array vacío si no se envió nada
                $controlesData = $validatedData['controles'] ?? [];

                // 4. Iterar sobre los controles principales enviados
                foreach ($controlesData as $mainControlId => $controlData) {

                    // Asegúrate de que el comentario existe antes de usarlo
                    $comentarioPrincipal = $controlData['comentario'] ?? null;

                    // 5. Crear o actualizar el registro del control principal
                    // Usamos updateOrCreate para manejar tanto creación como actualización del comentario si ya existe
                    $controlEmpleado = Control_empleado::updateOrCreate(
                        [
                            // Columnas para buscar el registro existente
                            'id_empl' => $id_empl,
                            'id_tipo_control' => $mainControlId, // Clave del array es el ID del tipo de control
                            'mes' => $mes,
                            'anio' => $anio,
                            'id_cli' => $id_cli,
                            'id_ter' => $id_ter
                        ],
                        [
                            // Valores para crear o actualizar
                            'valor' => $comentarioPrincipal,
                            'estado' => '0',       // O el estado que corresponda
                            'dir_img' => '',       // O el valor por defecto
                            'subseccion' => ''     // O el valor por defecto
                        ]
                    );

                    // 6. Procesar los subcontroles si existen para este control principal
                    if (isset($controlData['subcontroles']) && is_array($controlData['subcontroles'])) {
                        foreach ($controlData['subcontroles'] as $subControlId => $subControlData) {

                            // Asegúrate que la nota existe, usa null o '' si no.
                            $notaSubcontrol = $subControlData['nota'] ?? null;

                            // 7. Crear o actualizar el registro del subcontrol
                            Empleado_control_subcontrol::updateOrCreate(
                                [
                                    // Columnas para buscar
                                    'id_empl' => $id_empl,
                                    'id_tipo_control' => $mainControlId,
                                    'id_tipo_subcontrol' => $subControlId, // Clave del array anidado
                                    'mes' => $mes,
                                    'anio' => $anio
                                    // No incluimos id_cli, id_ter aquí a menos que sean parte de la clave única de esta tabla
                                ],
                                [
                                    // Valor a crear o actualizar
                                    'nota' => $notaSubcontrol
                                ]
                            );
                        }
                    }
                } // Fin del bucle foreach de controles principales

            }); // Fin de la transacción DB::transaction

        } catch (\Exception $e) {
            // 8. Manejo de errores de la transacción
            Log::error('Error al guardar controles de empleado: ' . $e->getMessage(), [
                'user_id' => Auth::id(), // Obtener ID directamente
                'request_data' => $request->except(['_token']) // Loguea datos sin el token
            ]);
            session()->flash('error', 'Ocurrió un error al guardar los datos. Por favor, inténtelo de nuevo.');
            return redirect()->back()->withInput(); // Redirige atrás con los datos viejos
        }

        // 9. Registrar la operación (fuera de la transacción si es una tabla separada)
        $user = Auth::user(); // Obtener usuario una vez
        $now = Carbon::now();

        try {
             Security::create([
                 'id_user' => $user->id,
                 'fecha' => $now->toDateString(), // Formato YYYY-MM-DD
                 'hora' => $now->toTimeString(),   // Formato HH:MM:SS
                 'operacion' => 'REGISTRAR/ACTUALIZAR', // Es más preciso ahora
                 'modulo' => 'CONTROLES',
                 'descrip' => 'Se han introducido/actualizado Controles para el Empleado ' . $empleado->nombre . ' ' . $empleado->apellido . ' (ID: ' . $id_empl . ') para ' . $mes . '/' . $anio,
             ]);

             Log::info('Se han introducido/actualizado Controles de Empleado ' . $empleado->nombre . ' ' . $empleado->apellido, [
                 'módulo' => 'CONTROLES',
                 'user_id' => $user->id,
                 'user_name' => $user->name,
                 'empleado_id' => $id_empl,
                 'periodo' => $mes . '/' . $anio
             ]);
        } catch (\Exception $e) {
             // Loguea el error si falla el registro de seguridad/log, pero no detengas al usuario
            Log::error('Error al registrar la operación de seguridad/log para controles de empleado: ' . $e->getMessage(), [
                 'user_id' => $user->id,
                 'empleado_id' => $id_empl
             ]);
        }


        // 10. Mensaje de éxito y redirección
        session()->flash('messagecont', 'Se han guardado los Controles del Empleado correctamente.');
        return redirect('/empleadocont/' . $id_empl); // Redirige a la página deseada

    } // Fin de la función storeformempcont

    public function storeformempconting(Request $request)
    {
        $input = $request->all();
        $id_empl = $request->id_empl;
        $empleado = Empleado::where('id', $id_empl)->first();
        $mes = $request->mes;
        $anio = $request->anio;
        $id_cli = $request->id_cli;
        $id_ter = $request->id_ter;
        $input['comentario'] = $request->input('comentario');
        $input['id'] = $request->input('id');
        $input['nota'] = $request->input('nota');
        $input['id_tiposubcontrol'] = $request->input('id_tiposubcontrol');
        $input['id_sub'] = $request->input('id_sub');
        //Insertar documento de Empresa
        $comentarios=$request->input('comentario');
        $id_tipos=$request->input('id');
        $nota=$request->input('nota');
        $id_tiposc=$request->input('id_tiposubcontrol');
        $id_sub=$request->input('id_sub');
        $count = count($id_tipos);

        for ($i=0; $i < count($id_tipos); $i++) {
            Control_empleado::where('id_tipo_control', $id_tipos[$i])
                ->where('id_empl', $id_empl)
                ->where('id_cli', $id_cli)
                ->where('id_ter', $id_ter)
                ->where('mes', $mes)
                ->where('anio', $anio)
                ->update(['valor' => $comentarios[$i]]);
            if (!is_null($id_tiposc)) {

                $count1 = count($id_tiposc);
                for ($j=0; $j < count($id_tiposc); $j++){
                    $affected = DB::table('empleado_control_subcontrols')
                            ->where('id', $id_sub[$j])
                            ->where('id_tipo_control', $id_tipos[$i])
                            ->where('id_empl', $id_empl)
                            ->where('id_tipo_subcontrol', $id_tiposc[$j])
                            ->where('mes', $mes)
                            ->where('anio', $anio)
                            ->update(['nota' => $nota[$j]]);
                }
            }
        }
        $date = Carbon::now();
        $id_user = Auth::user()->id;
        $fecha = $date->format('Y-m-d');
        $hora = $date->format('h:i:s');
        $oper = 'UPDATE';
        $modulo = 'CONTROLES';
        $descrip = 'Se ha actualizado Controles de Empleado '.$empleado->nombre.' '.$empleado->apellido;
        Security::create( [
            'id_user' =>  $id_user,
            'fecha' => $fecha,
            'hora' => $hora,
            'operacion' => $oper,
            'modulo' => $modulo,
            'descrip' =>  $descrip,
        ]);
        Log::info('Se ha actualizado Controles de Empleado '.$empleado->nombre.' '.$empleado->apellido,
        [
            'módulo' => 'CONTROLES',
            'user_id' => Auth::user()->id,
            'user_name' => Auth::user()->name
        ]);
        session()->flash('messageconti', 'Se ha actualizado Controles del Empleado');
        return redirect('/empleadocont/'. $id_empl);
    }

    public function storeformcomentestad(Request $request)
    {
        if (session()->get('fecha')) {
            # code...
            $input = $request->all();
            $estado = $request->estado;
            $comentarios_estado = $request->comentarios_estado;
            //dd($comentarios_estado);
            $id_cli = session()->get('id_cli_control');
            $id_ter = session()->get('id_ter_control');
            $fecha =  session()->get('fecha');
            $anio = substr($fecha,3);
            $mes = substr($fecha,0,2);
            if(substr($mes,0,1)==0)
            {
                $mes = substr($mes,1);
            }
            Terceriza::where('id_cli', $id_cli)
                    ->where('id_ter', $id_ter)
                    ->where('mes', $mes)
                    ->where('anio', $anio)
                    ->update([
                        'estado' => $estado,
                        'coment_emp' => $comentarios_estado
                ]);
            $empresa = Empresat::where('id', $id_ter)->first();
            $date = Carbon::now();
            $id_user = Auth::user()->id;
            $fecha = $date->format('Y-m-d');
            $hora = $date->format('h:i:s');
            $oper = 'UPDATE';
            $modulo = 'CONTROLES';
            $descrip = 'Se ha actualizado Estado y Comentarios del Informe de la Empresa '.$empresa->razon;
            Security::create( [
                'id_user' =>  $id_user,
                'fecha' => $fecha,
                'hora' => $hora,
                'operacion' => $oper,
                'modulo' => $modulo,
                'descrip' =>  $descrip,
            ]);
            Log::info('Se ha actualizado Estado y Comentarios del Informe de la Empresa '.$empresa->razon,
            [
                'módulo' => 'CONTROLES',
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            return redirect('/tercempl/'. $id_ter);

        }
        else {

                Log::error('Error # 17: (CrtlControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => 'Variable session->fecha no existe, session de usuario ha caducado.',
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 17. (CtrlController). Ha ocurrido un error inesperado, la session de usuario ha caducado.');
                return redirect('/dashboard/');
        }

    }
    //FIN FORMULARIO
    public function empleadocont($id_empl)
    {
        if (auth()->check()) {

            $id_cli = session()->get('id_cli_control');
            $id_ter = session()->get('id_ter_control');
            $fecha =  session()->get('fecha');
            $anio = substr($fecha,3);
            $mes = substr($fecha,0,2);
            if(substr($mes,0,1)==0)
            {
                $mes = substr($mes,1);
            }
            if (session()->has('id_cli_control')) {

                try {

                    DB::beginTransaction();
                    $sqldocumentosmes = "SELECT a.id, a.extension, d.id_documento, a.nombre_original, a.tamano,
                        e.nombre AS nombre_empresa, e.razon AS razon_empresa, d.subseccion, d.mes, d.anio,
                        a.revisado, t.tipo_documento
                        FROM archivos a LEFT JOIN documento_archivos ad ON a.id=ad.id_archivo
                        LEFT JOIN documentos d ON ad.id_documento=d.id_documento
                        LEFT JOIN tipo_documentos t ON d.id_tipo_doc=t.id
                        LEFT JOIN empresas e ON d.id_cli=e.id
                        WHERE d.id_ter='$id_ter' AND d.mes='$mes' AND d.anio='$anio' AND a.revisado='1'";
                    $documentosmes = DB::select($sqldocumentosmes);
                    $sqlcontempl = "SELECT id, tipo_control, orden
                        FROM tipo_controls
                        WHERE id
                        NOT IN (SELECT id_tipo_control FROM control_empleados
                            WHERE id_empl='$id_empl'
                            AND mes='$mes'
                            AND anio='$anio'
                            AND id_cli='$id_cli'
                            AND id_ter='$id_ter')
                        AND id
                        IN (SELECT id_tipo_control
                            FROM empresa_tipo_controls
                            WHERE id = '$id_cli' and mes='$mes' and anio='$anio')
                        ORDER BY id";
                    $sqlcontempling = "SELECT c.id_tipo_control, t.orden, tipo_control, dir_img, valor FROM empresa_tipo_controls etc, tipo_controls t, control_empleados c, empleado_empresas ee
                        WHERE etc.id_tipo_control=t.id AND c.mes=etc.mes AND c.anio=etc.anio
                        AND c.id_cli=ee.id_cli
                        AND c.id_ter=ee.id_ter
                        AND c.subseccion=ee.subseccion
                        AND  c.id_empl='$id_empl'
                        AND c.id_tipo_control = t.id
                        AND ee.id_empl=c.id_empl
                        AND etc.mes='$mes'
                        AND etc.anio='$anio'
                        AND etc.id='$id_cli'
                        AND ee.id_ter='$id_ter'
                        ORDER BY c.id_tipo_control";
                    $contempleados = DB::select($sqlcontempl);
                    $contemplingresados = DB::select($sqlcontempling);
                    $countempleados = sizeof($contempleados);
                    $countemplingresados = sizeof($contemplingresados);
                    $cliente = Empresa::find($id_cli);
                    $nom_cliente = $cliente->nombre;
                    $empleado = Empleado::find($id_empl);
                    $nombre_empleado = $empleado->nombre;
                    $apellido_empleado = $empleado->apellido;
                    $tercerizada = Empresat::find($id_ter);
                    $nom_ter = $tercerizada->nombre;
                    $relaciones = DB::table('relacion_control_subcontrols')
                                    ->select('*')
                                    ->where('mes', '=', $mes)
                                    ->where('anio', '=', $anio)
                                    ->get();
                    for ($i=0; $i < count($relaciones); $i++) {

                        $empleadorel = Empleado_control_subcontrol::where('id_empl', $id_empl)
                                            ->where('id_tipo_control', $relaciones[$i]->id_tipo_control,)
                                            ->where('id_tipo_subcontrol', $relaciones[$i]->id_tipo_subcontrol,)
                                            ->where('mes', $relaciones[$i]->mes)
                                            ->where('anio', $relaciones[$i]->anio)
                                            ->first();
                        if (is_null($empleadorel)) {

                            Empleado_control_subcontrol::create([
                                'id_empl' => $id_empl,
                                'id_tipo_control' => $relaciones[$i]->id_tipo_control,
                                'id_tipo_subcontrol' => $relaciones[$i]->id_tipo_subcontrol,
                                'mes' => $relaciones[$i]->mes,
                                'anio' => $relaciones[$i]->anio,
                            ]);
                        }
                    }
                    $sqlcontrol_subcontroles = "select * from tipo_subcontrols ts left join relacion_control_subcontrols rcs on
                                ts.id=rcs.id_tipo_subcontrol left join empleado_control_subcontrols ecs on
                                rcs.id_tipo_control=ecs.id_tipo_control and rcs.id_tipo_subcontrol=ecs.id_tipo_subcontrol
                                and rcs.mes=ecs.mes and rcs.anio=ecs.anio where id_empl='$id_empl' and ecs.mes='$mes' and
                                ecs.anio='$anio'";
                    $control_subcontroles = DB::select($sqlcontrol_subcontroles);
                    $fechacont = $anio.'-'.str_pad($mes, 2, "0", STR_PAD_LEFT).'-28';

                    $fecempresa = Empleado_empresa::where('id_empl', $id_empl)
                                    ->where('id_cli', $id_cli,)
                                    ->where('id_ter', $id_ter,)
                                    ->first();
                    $fecha_didentidad = $fecempresa->fecha_didentidad;
                    $fecha_csalud = $fecempresa->fecha_csalud;
                    DB::commit();
                    /* Transaction successful. */
                    return view('dash.contempleado', ['fechacont'=>$fechacont, 'fecha_didentidad'=>$fecha_didentidad, 'fecha_csalud'=>$fecha_csalud, 'documentosmes'=>$documentosmes, 'nombre_empleado'=>$nombre_empleado, 'apellido_empleado'=>$apellido_empleado, 'contempleados'=>$contempleados, 'nom_cliente'=>$nom_cliente, 'nom_ter'=>$nom_ter, 'id_ter'=>$id_ter, 'id_cli'=>$id_cli, 'mes'=>$mes, 'anio'=>$anio, 'id_empl'=>$id_empl, 'contemplingresados'=>$contemplingresados, 'countempleados'=>$countempleados, 'countemplingresados'=>$countemplingresados, 'control_subcontroles'=>$control_subcontroles]);
                }
                catch(\Illuminate\Database\QueryException $e)
                {
                    DB::rollback();
                    Log::error('Error # 8: (CrtlControlller). Ha ocurrido un error inesperado.',
                    [
                        'error' => $e->getMessage(),
                        'code' =>  $e->getCode(),
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
                    session()->flash('messaged', 'Error # 8: (CrtlControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                    $dataexception = array(
                        'code'      =>  $e->getCode(),
                        'error'      =>  'Error # 8: (CrtlControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                        'message'   =>   $e->getMessage()
                    );
                    $emailexception = 'regis.cacerest@gmail.com';
                    Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                    return redirect('/dashboard');
                    /* Transaction failed. */
                }
            }
            else {

                Log::error('Error # 7: (CtrlController). Ha ocurrido un error inesperado.',
                [
                    'error' => 'Variable session->id_cli_control no existe, session de usuario ha caducado.',
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 7. (CtrlController). Ha ocurrido un error inesperado, la session de usuario ha caducado.');
                return redirect('/dashboard/');
            }
        } else {

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador CtrlController, function: empleadocont()');
            return redirect()->route('inicio');
        }

    }

    //Subcontroles
    public function subcontrol()
    {
        if (auth()->check()) {

            return view('dash.subcontroles');
        } else {

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador CtrlController, function: subcontrol()');
            return redirect()->route('inicio');
        }
    }

    //Configurar subcontroles
    public function configcontrol($id_control)
    {
        if (auth()->check()) {

            try {

                DB::beginTransaction();
                $date = Carbon::now();
                $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
                session(['hoy' => $hoy]);
                $control = Tipo_control::find($id_control);
                $anio = Relacion_control_subcontrol::where('id_tipo_control', $id_control)
                    ->max('anio');
                $mes = Relacion_control_subcontrol::where('id_tipo_control', $id_control)
                    ->where('anio', $anio)
                    ->max('mes');
                $sqlsubcontroles = "SELECT distinct t.id id, e.id_tipo_control selec, t.tipo_subcontrol FROM tipo_subcontrols t
                                LEFT JOIN relacion_control_subcontrols e ON t.id=e.id_tipo_subcontrol AND e.id_tipo_control='$id_control' and e.mes='$mes'
                                and e.anio='$anio' WHERE t.deleted_at IS NULL order by t.id ASC";
                $subcontroles = DB::select($sqlsubcontroles);
                DB::commit();
                return view('dash.configcontrol',['subcontroles'=>$subcontroles, 'control'=>$control, 'mes'=>$mes, 'anio'=>$anio]);
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 9: (CtrlController). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 9: (CtrlControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 9: (CtrlControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }

        } else {

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador CtrlController, function: configcontrol()');
            return redirect()->route('inicio');
        }

    }

    //Guardar relaciones Control - Subcontroles
    public function storeformcontrol(Request $request)
    {
        $input = $request->all();
        $id_control = $request->control;
        $input['subcontrol'] = $request->input('subcontrol');
        $fecha = $request->input('periodo');
        $anio = substr($fecha,3);
        $mes = substr($fecha,0,2);
        //Borrar datos de control
        try{
            DB::beginTransaction();
            //
            DB::table('relacion_control_subcontrols')
                ->where([['id_tipo_control', $id_control]])
                ->where([['mes', $mes]])
                ->where([['anio', $anio]])
                ->delete();
            //
            DB::commit();
           /* Transaction successful. */
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 10: (CtrlController). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'code' =>  $e->getCode(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('messaged', 'Error # 10: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han eliminados los datos, debe notificar al Administrador del Sistema.');
            return redirect('/dashboard');
            /* Transaction failed. */
        }

        //Insertar documento de Empresa
        $subcontroles=$request->input('subcontrol');

        if (empty($subcontroles)) {

        }
        else {

            try{
                DB::beginTransaction();
                foreach($subcontroles as $subcontrol){

                        $ids=new Relacion_control_subcontrol();
                        $ids->id_tipo_control=$id_control;
                        $ids->id_tipo_subcontrol=$subcontrol;
                        $ids->mes=$mes;
                        $ids->anio=$anio;
                        $ids->save();
                }
                //
                DB::commit();
               /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 11: (CtrlController). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 11: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                return redirect('/dashboard');
                /* Transaction failed. */
            }
        }

        $control = Tipo_control::find($id_control);
        $date = Carbon::now();
        $id_user = Auth::user()->id;
        $fecha = $date->format('Y-m-d');
        $hora = $date->format('h:i:s');
        $oper = 'UPDATE';
        $modulo = 'CONTROLES';
        $descrip = 'Se ha configurado el Tipo de Control: '. $control->tipo_control;
        try{
            DB::beginTransaction();
            //
            Security::create( [
                'id_user' =>  $id_user,
                'fecha' => $fecha,
                'hora' => $hora,
                'operacion' => $oper,
                'modulo' => $modulo,
                'descrip' =>  $descrip,
            ]);
            //
            DB::commit();
           /* Transaction successful. */
            Log::info('Se ha configurado el Tipo de Control: '. $control->tipo_control,
            [
                'módulo' => 'CONTROLES',
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 12: (CtrlController). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'code' =>  $e->getCode(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('messaged', 'Error # 12: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos de Sistema de Seguridad, debe notificar al Administrador del Sistema.');
            return redirect('/dashboard');
            /* Transaction failed. */
        }
        session()->flash('message', 'Se ha configurado los Tipos de Controles: '. $control->tipo_control);
        return redirect()->to('/configcontrol/'. $id_control);
    }

    public function categorias()
    {
        if (auth()->check()) {
            return view('dash.categorias');
        } else {

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador CtrlController, function: categorias()');
            return redirect()->route('inicio');
        }
    }
}