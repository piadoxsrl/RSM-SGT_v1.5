<?php

namespace App\Http\Controllers;

use App\Models\Empleado_standby;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Empresa;
use App\Models\Empresat;
use App\Models\Terceriza;
use App\Models\Security;
use App\Models\Control_empleado;
use App\Models\Empleado;
use App\Models\Mensaje;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Session\Session;

class CtrlController extends Controller
{
    //
    public function index(Request $request)
    {
        # code...
        try{
            DB::beginTransaction();
            //
            $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                ->where('id_userR', Auth::user()->id)
                ->where('mensajes.estado', '=', '1')
                ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                ->get();
            $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                    ->where('estado', '=', '1')
                    ->count();
            if ($request->session()->has('fecha')) {
                # code...
                $request->session()->forget('fecha');
                $request->session()->forget('id_cli_control');
                $request->session()->forget('id_ter_control');
            }
            $date = Carbon::now();
            $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
            session(['hoy' => $hoy]);
            $data = Empresa::where('tipo', 0)
                    ->wherenot('id', 0)
                    ->get();
            return view('/dash.controles',['bandejas'=>$bandeja, 'emails'=>$mailcount, 'empresas'=>$data]);
            //
            DB::commit();
        /* Transaction successful. */
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            session()->flash('messaged', 'Error # 1: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, debe notificar al Administrador del Sistema.');
            return redirect('/dashboard');
            /* Transaction failed. */
        }

    }

    public function periodo(Request $request)
    {
        try{
            DB::beginTransaction();
            //
            $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                ->where('id_userR', Auth::user()->id)
                ->where('mensajes.estado', '=', '1')
                ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                ->get();
            $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                    ->where('estado', '=', '1')
                    ->count();
            $fecha = $request->input('periodo');
            $anio = substr($fecha,3);
            $mes = substr($fecha,0,2);
            if(substr($mes,0,1)==0)
            {
                $mes = substr($mes,1);
            }
            //$user=$request->user();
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
            //
            DB::commit();
        /* Transaction successful. */
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            session()->flash('messaged', 'Error # 2: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, debe notificar al Administrador del Sistema.');
            return redirect('/dashboard');
            /* Transaction failed. */
        }
    }

    public function controlempter($id)
    {
        try{
            DB::beginTransaction();
            //
            $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                ->where('id_userR', Auth::user()->id)
                ->where('mensajes.estado', '=', '1')
                ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                ->get();
            $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                    ->where('estado', '=', '1')
                    ->count();
            session(['id_cli_control' => $id]);
            $fecha =  session()->get('fecha');
            $anio = substr($fecha,3);
            $mes = substr($fecha,0,2);
            if(substr($mes,0,1)==0)
            {
                $mes = substr($mes,1);
            }
            $sqlempter = "SELECT * FROM empresas e WHERE e.id IN (SELECT id_ter FROM tercerizas WHERE id_cli = '$id' AND anio='$anio' AND mes='$mes') AND e.deleted_at IS NULL ORDER BY razon";
            $empresas = DB::select($sqlempter);
            if (session()->has('id_cli_control')) {
                # code...
                $cliente = Empresa::find($id);
                $nom_cliente = $cliente->razon;
                return view('/dash.controlempter',['bandejas'=>$bandeja, 'emails'=>$mailcount, 'empresas'=>$empresas, 'nom_cliente'=>$nom_cliente, 'mes'=>$mes, 'anio'=>$anio]);
            }
            else {
                # code...
                return redirect('/dashboard/');
            }
            //
            DB::commit();
        /* Transaction successful. */
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            session()->flash('messaged', 'Error # 3: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos del Sistema de Seguridad, debe notificar al Administrador del Sistema.');
            return redirect('/dashboard');
            /* Transaction failed. */
        }
    }

    public function tercempl($id_ter)
    {
        try{
            DB::beginTransaction();
            //
            $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                ->where('id_userR', Auth::user()->id)
                ->where('mensajes.estado', '=', '1')
                ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                ->get();
            $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                    ->where('estado', '=', '1')
                    ->count();
            session(['id_ter_control' => $id_ter]);
            $fecha =  session()->get('fecha');
            $anio = substr($fecha,3);
            $mes = substr($fecha,0,2);
            if(substr($mes,0,1)==0)
            {
                $mes = substr($mes,1);
            }
            if (session()->has('id_cli_control')) {
                # code...
                $id_cli = session()->get('id_cli_control');
                $cliente = Empresa::find($id_cli);
                $nom_cliente = $cliente->razon;
                $tercerizada = Empresat::where('id', $id_ter)->first();
                $nom_ter = $tercerizada->razon;
                $sqlter = "SELECT e.id AS id, rut, razon, nombre, usuario, clave, tipo, t.estado, subseccion, coment_emp, nro_poliza FROM empresas e, tercerizas t WHERE e.id='$id_ter' AND e.id=t.id_ter AND t.id_cli='$id_cli' AND subseccion='' AND mes='$mes' AND anio='$anio'";
                $terempl = DB::select($sqlter);
                $sqlempledos = "SELECT e.id, e.ci, CONCAT (apellido,', ' ,nombre) AS nombre, ee.ingreso, cargo, fecha, accion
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
                WHERE ISNULL(e.deleted_at) AND (ee.egreso = '0000-00-00' OR ee.egreso > DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH))
                AND ee.ingreso <= DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH)
                AND ee.id_cli='$id_cli'
                AND ee.id_ter='$id_ter'
                AND (ee.subseccion='' OR ee.subseccion=NULL)
                ORDER BY nombre, e.ci";
                $empleados = DB::select($sqlempledos);
                $sqlempledosegre = "SELECT e.id, e.ci, CONCAT (apellido,', ' ,nombre) AS nombre, ee.ingreso, ee.egreso, cargo, fecha, accion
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
                WHERE ISNULL(e.deleted_at) AND (ee.egreso != '0000-00-00' OR ee.egreso > DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH))
                AND ee.ingreso <= DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH)
                AND ee.id_cli='$id_cli'
                AND ee.id_ter='$id_ter'
                AND (ee.subseccion='' OR ee.subseccion=NULL)
                ORDER BY nombre, e.ci";
                $empleadosegre = DB::select($sqlempledosegre);
                $sqldocumentos = "SELECT
                td.id, td.tipo_documento, d.id as id_doc, d.valor, d.id_cli, d.id_ter, d.mes, d.anio, GROUP_CONCAT(dar.id_archivo) AS ARCHIVO, a.revisado
                FROM tipo_documentos td
                LEFT OUTER JOIN documentos d ON td.id=d.id_tipo_doc AND d.id_cli='$id_cli' AND d.id_ter='$id_ter'
                LEFT JOIN documento_archivos dar ON d.id_documento=dar.id_documento
                LEFT JOIN archivos a ON dar.id_archivo=a.id
                WHERE d.mes='$mes' AND d.anio='$anio'
                GROUP BY td.id, d.id_ter";
                $documentosmes = DB::select($sqldocumentos);
                //COMPROBR PERMISOS
                $id_user = Auth::user()->id;
                $sqlpermisos = "SELECT permiso FROM permisos WHERE id_usuario='$id_user'";
                $permisos = DB::select($sqlpermisos);
                return view('/dash.tercempl', ['bandejas'=>$bandeja, 'permisos'=>$permisos, 'documentosmes'=>$documentosmes, 'emails'=>$mailcount, 'tercerempleados'=>$terempl, 'nom_cliente'=>$nom_cliente, 'nom_ter'=>$nom_ter, 'empleados'=>$empleados, 'empleadosegre'=>$empleadosegre]);
            }
            else {
                # code...
                return redirect('/dashboard/');
            }
            //
                DB::commit();
            /* Transaction successful. */
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            session()->flash('messaged', 'Error # 5: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, debe notificar al Administrador del Sistema.');
            return redirect('/dashboard');
            /* Transaction failed. */
        }
    }

    public function storeformhab(Request $request)
    {
        $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                ->where('id_userR', Auth::user()->id)
                ->where('mensajes.estado', '=', '1')
                ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                ->get();
        $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                ->where('estado', '=', '1')
                ->count();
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
            # code...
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
            try{
                DB::beginTransaction();
                //
                Empleado_standby::create( [
                    'id_cli' => $id_cli,
                    'id_ter' => $id_ter,
                    'id_empl' => $id,
                    'subseccion' => '',
                    'ingreso' => $ingreso,
                    'fecha' => $fechacontrol,
                    'accion' => $hab,
                    ]);
                //
                DB::commit();
               /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                session()->flash('messaged', 'Error # 6: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                return redirect('/dashboard');
                /* Transaction failed. */
            }
        }
        else {
            # code...
            if ($empleado_stb['fecha'] == $fechacontrol) {
                # code...
                try{
                    DB::beginTransaction();
                    //
                    Empleado_standby::where('id_cli', $id_cli)
                    ->where('id_ter', $id_ter)
                    ->where('id_empl', $id)
                    ->where('ingreso', $ingreso)
                    ->where('fecha', $fechacontrol)
                    ->update([
                        'accion' => $hab
                    ]);
                    //
                    DB::commit();
                   /* Transaction successful. */
                }
                catch(\Illuminate\Database\QueryException $e)
                {
                    DB::rollback();
                    session()->flash('messaged', 'Error # 7: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                    return redirect('/dashboard');
                    /* Transaction failed. */
                }
            }
            else {
                # code...
                try{
                    DB::beginTransaction();
                    //

                    Empleado_standby::create( [
                        'id_cli' => $id_cli,
                        'id_ter' => $id_ter,
                        'id_empl' => $id,
                        'subseccion' => '',
                        'ingreso' => $ingreso,
                        'fecha' => $fechacontrol,
                        'accion' => $hab,
                    ]);
                    //
                    DB::commit();
                   /* Transaction successful. */
                }
                catch(\Illuminate\Database\QueryException $e)
                {
                    DB::rollback();
                    session()->flash('messaged', 'Error # 8: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                    return redirect('/dashboard');
                    /* Transaction failed. */
                }
            }
        }

        return redirect('/tercempl/'. $id_ter);
    }

    public function storeformhaball()
    {
        $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                ->where('id_userR', Auth::user()->id)
                ->where('mensajes.estado', '=', '1')
                ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                ->get();
        $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                ->where('estado', '=', '1')
                ->count();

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
        # code...
        $sqlempleados_st = "SELECT s.id_cli as id_cli, s.id_ter as id_ter, s.id_empl as id_empl, s.fecha as fecha, s.ingreso as ingreso, e.nombre, e.apellido FROM empleado_standbies AS s
            INNER JOIN empleado_empresas AS ee ON s.id_cli=ee.id_cli AND s.id_ter=ee.id_ter
            AND s.subseccion=ee.subseccion AND s.id_empl=ee.id_empl AND s.ingreso=ee.ingreso
            AND s.fecha=(SELECT MAX(fecha) FROM empleado_standbies AS s1
            WHERE s.id_empl=s1.id_empl AND s.id_cli=s1.id_cli AND s.id_ter=s1.id_ter AND
            s.subseccion=s1.subseccion AND fecha <= '$fechacontrol')
            INNER JOIN empleados AS e ON e.id=ee.id_empl
            WHERE (ee.egreso = '0000-00-00' OR ee.egreso > DATE_ADD('$fechacontrol', INTERVAL 1 MONTH))
            AND ee.ingreso <= DATE_ADD('$fechacontrol', INTERVAL 1 MONTH)
            AND ee.id_cli='$id_cli' AND ee.id_ter='$id_ter' AND (ee.subseccion='' OR ee.subseccion=NULL)";
        $empleados_st = DB::select($sqlempleados_st);
        foreach ($empleados_st as $empleado_st) {
            # code...
            $empleado_stb = Empleado_standby::where('id_cli', $id_cli)
            ->where('id_ter',$id_ter)
            ->where('id_empl',$empleado_st->id_empl)
            ->where('ingreso',$empleado_st->ingreso)
            ->where('fecha',$fechacontrol)
            ->first();
            if (is_null($empleado_stb) || $empleado_stb->accion == '') {
                try{
                    DB::beginTransaction();
                    //
                    Empleado_standby::create( [
                        'id_cli' => $id_cli,
                        'id_ter' => $id_ter,
                        'id_empl' => $empleado_st->id_empl,
                        'subseccion' => '',
                        'ingreso' => $empleado_st->ingreso,
                        'fecha' => $fechacontrol,
                        'accion' => $hab,
                    ]);
                    //
                    DB::commit();
                   /* Transaction successful. */
                }
                catch(\Illuminate\Database\QueryException $e)
                {
                    DB::rollback();
                    session()->flash('messaged', 'Error # 8: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                    return redirect('/dashboard');
                    /* Transaction failed. */
                }
            }
            else {
                # code...
                if ($empleado_stb['fecha'] == $fechacontrol) {
                    # code...
                    try{
                        DB::beginTransaction();
                        //
                        Empleado_standby::where('id_cli', $id_cli)
                            ->where('id_ter', $id_ter)
                            ->where('id_empl', $empleado_st->id_empl)
                            ->where('ingreso', $empleado_st->ingreso)
                            ->where('fecha', $fechacontrol)
                            ->update([
                                'accion' => $hab
                        ]);
                        //
                        DB::commit();
                       /* Transaction successful. */
                    }
                    catch(\Illuminate\Database\QueryException $e)
                    {
                        DB::rollback();
                        session()->flash('messaged', 'Error # 9: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                        return redirect('/dashboard');
                        /* Transaction failed. */
                    }
                }
                else {
                    # code...
                    try{
                        DB::beginTransaction();
                        //
                        Empleado_standby::create( [
                            'id_cli' => $id_cli,
                            'id_ter' => $id_ter,
                            'id_empl' => $empleado_st->id_empl,
                            'subseccion' => '',
                            'ingreso' => $empleado_st->ingreso,
                            'fecha' => $fechacontrol,
                            'accion' => $hab,
                        ]);
                        //
                        DB::commit();
                       /* Transaction successful. */
                    }
                    catch(\Illuminate\Database\QueryException $e)
                    {
                        DB::rollback();
                        session()->flash('messaged', 'Error # 10: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                        return redirect('/dashboard');
                        /* Transaction failed. */
                    }
                }

            }
        }
        return redirect('/tercempl/'. $id_ter);
    }


    public function storeformhabnot()
    {
        $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                ->where('id_userR', Auth::user()->id)
                ->where('mensajes.estado', '=', '1')
                ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                ->get();
        $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                ->where('estado', '=', '1')
                ->count();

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
        # code...
        $hab = -1;
        //Empleados que trabajan
        $sqlempleados_st = "SELECT s.id_cli as id_cli, s.id_ter as id_ter, s.id_empl as id_empl, s.fecha as fecha, s.ingreso as ingreso, e.nombre, e.apellido FROM empleado_standbies AS s
            INNER JOIN empleado_empresas AS ee ON s.id_cli=ee.id_cli AND s.id_ter=ee.id_ter
            AND s.subseccion=ee.subseccion AND s.id_empl=ee.id_empl AND s.ingreso=ee.ingreso
            AND s.fecha=(SELECT MAX(fecha) FROM empleado_standbies AS s1
            WHERE s.id_empl=s1.id_empl AND s.id_cli=s1.id_cli AND s.id_ter=s1.id_ter AND
            s.subseccion=s1.subseccion AND fecha <= '$fechacontrol')
            INNER JOIN empleados AS e ON e.id=ee.id_empl
            WHERE (ee.egreso = '0000-00-00' OR ee.egreso > DATE_ADD('$fechacontrol', INTERVAL 1 MONTH))
            AND ee.ingreso <= DATE_ADD('$fechacontrol', INTERVAL 1 MONTH)
            AND ee.id_cli='$id_cli' AND ee.id_ter='$id_ter' AND (ee.subseccion='' OR ee.subseccion=NULL)";
        $empleados_st = DB::select($sqlempleados_st);
        foreach ($empleados_st as $empleado_st) {
            # code...
            $empleado_stb = Empleado_standby::where('id_cli', $id_cli)
            ->where('id_ter',$id_ter)
            ->where('id_empl',$empleado_st->id_empl)
            ->where('ingreso',$empleado_st->ingreso)
            ->where('fecha',$fechacontrol)
            ->first();
            if (is_null($empleado_stb) || $empleado_stb->accion == '') {
                //INSERT INTO empleado_standby (id_cli, id_ter, subseccion, id_empl, fecha, accion, ingreso)
                    //VALUES($id_cli, $id_ter, $insert_subseccion, $id_empl, '$fecha', -1, '$ingreso')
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
                # code...
                if ($empleado_stb['fecha'] == $fechacontrol) {
                    # code... UPDATE empleado_standby SET accion= $valor WHERE  id_cli=$id_cli AND id_ter=$id_ter AND $comp_subseccion AND id_empl=$id_empl AND fecha='".$resultado['fecha']."' AND ingreso='$ingreso'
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
                    # code...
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
            WHERE (ee.egreso != '0000-00-00' OR ee.egreso > DATE_ADD('$fechacontrol', INTERVAL 1 MONTH))
            AND ee.ingreso <= DATE_ADD('$fechacontrol', INTERVAL 1 MONTH)
            AND ee.id_cli='$id_cli' AND ee.id_ter='$id_ter' AND (ee.subseccion='' OR ee.subseccion=NULL)";
        $empleados_ste = DB::select($sqlempleados_ste);
        foreach ($empleados_ste as $empleado_ste) {
            # code...
            $empleado_stbe = Empleado_standby::where('id_cli', $id_cli)
            ->where('id_ter',$id_ter)
            ->where('id_empl',$empleado_ste->id_empl)
            ->where('ingreso',$empleado_ste->ingreso)
            ->where('fecha',$fechacontrol)
            ->first();
            if (is_null($empleado_stbe) || $empleado_stbe->accion == '') {
                try{
                    DB::beginTransaction();
                    //
                    Empleado_standby::create( [
                        'id_cli' => $id_cli,
                        'id_ter' => $id_ter,
                        'id_empl' => $empleado_ste->id_empl,
                        'subseccion' => '',
                        'ingreso' => $empleado_ste->ingreso,
                        'fecha' => $fechacontrol,
                        'accion' => $hab,
                    ]);
                    //
                    DB::commit();
                   /* Transaction successful. */
                }
                catch(\Illuminate\Database\QueryException $e)
                {
                    DB::rollback();
                    session()->flash('messaged', 'Error # 11: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                    return redirect('/dashboard');
                    /* Transaction failed. */
                }
            }
            else {
                # code...
                if ($empleado_stbe['fecha'] == $fechacontrol) {
                    # code...
                    try{
                        DB::beginTransaction();
                        //
                        Empleado_standby::where('id_cli', $id_cli)
                            ->where('id_ter', $id_ter)
                            ->where('id_empl', $empleado_ste->id_empl)
                            ->where('ingreso', $empleado_ste->ingreso)
                            ->where('fecha', $fechacontrol)
                            ->update([
                                'accion' => $hab
                        ]);
                        //
                        DB::commit();
                       /* Transaction successful. */
                    }
                    catch(\Illuminate\Database\QueryException $e)
                    {
                        DB::rollback();
                        session()->flash('messaged', 'Error # 12: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                        return redirect('/dashboard');
                        /* Transaction failed. */
                    }
                }
                else {
                    # code...
                    try{
                        DB::beginTransaction();
                        //
                        Empleado_standby::create( [
                            'id_cli' => $id_cli,
                            'id_ter' => $id_ter,
                            'id_empl' => $empleado_ste->id_empl,
                            'subseccion' => '',
                            'ingreso' => $empleado_ste->ingreso,
                            'fecha' => $fechacontrol,
                            'accion' => $hab,
                        ]);
                        //
                        DB::commit();
                       /* Transaction successful. */
                    }
                    catch(\Illuminate\Database\QueryException $e)
                    {
                        DB::rollback();
                        session()->flash('messaged', 'Error # 13: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                        return redirect('/dashboard');
                        /* Transaction failed. */
                    }
                }

            }
        }
        //FIN
        return redirect('/tercempl/'. $id_ter);
    }

    public function storeformhabe1(Request $request)
    {
        $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                ->where('id_userR', Auth::user()->id)
                ->where('mensajes.estado', '=', '1')
                ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                ->get();
        $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                ->where('estado', '=', '1')
                ->count();
        $input = $request->all();
        $id = $request->id;
        $ci = $request->ci;
        $fecha = $request->fecha;
        $hab = $request->accion;
        if ($hab == 0) {
            # code...
            $hab = -1;
        }
        $id_cli = session()->get('id_cli_control');
        $id_ter = session()->get('id_ter_control');
        try{
            DB::beginTransaction();
            //

            Empleado_standby::where('id_cli', $id_cli)
                ->where('id_ter', $id_ter)
                ->where('id_empl', $id)
                ->where('fecha', $fecha)
                ->update([
                    'accion' => $hab
            ]);
            //
            DB::commit();
           /* Transaction successful. */
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            session()->flash('messaged', 'Error # 14: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            return redirect('/dashboard');
            /* Transaction failed. */
        }
        return redirect('/tercempl/'. $id_ter);
    }

    public function storeformhabe(Request $request)
    {
        $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                ->where('id_userR', Auth::user()->id)
                ->where('mensajes.estado', '=', '1')
                ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                ->get();
        $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                ->where('estado', '=', '1')
                ->count();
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
            # code...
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
                try{
                    DB::beginTransaction();
                    //
                    Empleado_standby::create( [
                        'id_cli' => $id_cli,
                        'id_ter' => $id_ter,
                        'id_empl' => $id,
                        'subseccion' => '',
                        'ingreso' => $ingreso,
                        'fecha' => $fechacontrol,
                        'accion' => $hab,
                    ]);
                    //
                    DB::commit();
                /* Transaction successful. */
                }
                catch(\Illuminate\Database\QueryException $e)
                {
                    DB::rollback();
                    session()->flash('messaged', 'Error # 15: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                    return redirect('/dashboard');
                    /* Transaction failed. */
                }
            }
            else {
                # code...
                if ($empleado_ste['fecha'] == $fechacontrol) {
                    # code...
                    try{
                        DB::beginTransaction();
                        //
                        Empleado_standby::where('id_cli', $id_cli)
                            ->where('id_ter', $id_ter)
                            ->where('id_empl', $id)
                            ->where('ingreso', $ingreso)
                            ->where('fecha', $fechacontrol)
                            ->update([
                                'accion' => $hab
                        ]);
                        //
                        DB::commit();
                    /* Transaction successful. */
                    }
                    catch(\Illuminate\Database\QueryException $e)
                    {
                        DB::rollback();
                        session()->flash('messaged', 'Error # 16: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                        return redirect('/dashboard');
                        /* Transaction failed. */
                    }
                }
                else {
                    # code...
                    try{
                        DB::beginTransaction();
                        //
                        Empleado_standby::create( [
                            'id_cli' => $id_cli,
                            'id_ter' => $id_ter,
                            'id_empl' => $id,
                            'subseccion' => '',
                            'ingreso' => $ingreso,
                            'fecha' => $fechacontrol,
                            'accion' => $hab,
                        ]);
                        //
                        DB::commit();
                    /* Transaction successful. */
                    }
                    catch(\Illuminate\Database\QueryException $e)
                    {
                        DB::rollback();
                        session()->flash('messaged', 'Error # 17: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                        return redirect('/dashboard');
                        /* Transaction failed. */
                    }
                }
            }
        return redirect('/tercempl/'. $id_ter);
    }

    public function empleadocont($id_empl)
    {
        try{
            DB::beginTransaction();
            //
            $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                ->where('id_userR', Auth::user()->id)
                ->where('mensajes.estado', '=', '1')
                ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                ->get();
            $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                    ->where('estado', '=', '1')
                    ->count();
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
                # code...
                $sqldocumentosmes = "SELECT a.id, a.extension, d.id_documento, a.nombre_original, a.tamano,
                e.nombre AS nombre_empresa, e.razon AS razon_empresa, d.subseccion, d.mes, d.anio,
                a.revisado, t.tipo_documento
                FROM archivos a LEFT JOIN documento_archivos ad ON a.id=ad.id_archivo
                LEFT JOIN documentos d ON ad.id_documento=d.id_documento
                LEFT JOIN tipo_documentos t ON d.id_tipo_doc=t.id
                LEFT JOIN empresas e ON d.id_cli=e.id
                    WHERE d.id_ter='$id_ter' AND d.mes='$mes' AND d.anio='$anio' AND a.revisado='1'";
                $documentosmes = DB::select($sqldocumentosmes);
                $sqlcontempl = "SELECT id, tipo_control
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
                    WHERE id = '$id_cli')
                ORDER BY id";
                $sqlcontempling ="SELECT c.id_tipo_control, tipo_control, dir_img, valor
                FROM control_empleados c, tipo_controls t , empleado_empresas ee
                WHERE c.id_cli=ee.id_cli
                AND c.id_ter=ee.id_ter
                AND c.subseccion=ee.subseccion
                AND  c.id_empl='$id_empl'
                AND c.id_tipo_control = t.id
                AND ee.id_empl=c.id_empl
                AND mes='$mes'
                AND anio='$anio'
                AND ee.id_cli='$id_cli'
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
                return view('/dash.contempleado', ['bandejas'=>$bandeja, 'documentosmes'=>$documentosmes, 'nombre_empleado'=>$nombre_empleado, 'apellido_empleado'=>$apellido_empleado, 'emails'=>$mailcount, 'contempleados'=>$contempleados, 'nom_cliente'=>$nom_cliente, 'nom_ter'=>$nom_ter, 'id_ter'=>$id_ter, 'id_cli'=>$id_cli, 'mes'=>$mes, 'anio'=>$anio, 'id_empl'=>$id_empl, 'contemplingresados'=>$contemplingresados, 'countempleados'=>$countempleados, 'countemplingresados'=>$countemplingresados]);

            }
            else {
                # code...
                return redirect('/dashboard/');
            }
            //
                DB::commit();
            /* Transaction successful. */
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            session()->flash('messaged', 'Error # 18: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, debe notificar al Administrador del Sistema.');
            return redirect('/dashboard');
            /* Transaction failed. */
        }
    }

    public function storeformempcont(Request $request)
    {
        # code...
        $input = $request->all();
        $id_empl = $request->id_empl;
        $empleado = Empleado::where('id', $id_empl)->first();
        $mes = $request->mes;
        $anio = $request->anio;
        $id_cli = $request->id_cli;
        $id_ter = $request->id_ter;
        $input['comentario'] = $request->input('comentario');
        $input['id'] = $request->input('id');

        //Insertar documento de Empresa
        $comentarios=$request->input('comentario');
        $id_tipos=$request->input('id');
        $count = count($id_tipos);
        try{
            DB::beginTransaction();
            //
            for ($i=0; $i < count($id_tipos); $i++) {
                $ids=new Control_empleado();
                $ids->id_empl=$id_empl;
                $ids->id_tipo_control=$id_tipos[$i];
                $ids->estado='0';
                $ids->dir_img='';
                $ids->valor=$comentarios[$i];
                $ids->mes=$mes;
                $ids->anio=$anio;
                $ids->id_cli=$id_cli;
                $ids->id_ter=$id_ter;
                $ids->subseccion='';
                $ids->save();
            }
            //
            DB::commit();
        /* Transaction successful. */
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            session()->flash('messaged', 'Error # 19: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            return redirect('/dashboard');
            /* Transaction failed. */
        }
        $date = Carbon::now();
        $id_user = Auth::user()->id;
        $fecha = $date->format('Y-m-d');
        $hora = $date->format('h:i:s');
        $oper = 'REGISTRAR';
        $modulo = 'CONTROLES';
        $descrip = 'Se ha introducido Controles de Empleado '.$empleado->nombre.' '.$empleado->apellido;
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
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            session()->flash('messaged', 'Error # 20: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos en el Sistema de Seguridad, debe notificar al Administrador del Sistema.');
            return redirect('/dashboard');
            /* Transaction failed. */
        }
        session()->flash('messagecont', 'Se ha introducido Controles del Empleado');
        return redirect('/empleadocont/'. $id_empl);

    }

    public function storeformempconting(Request $request)
    {
        # code...
        $input = $request->all();
        $id_empl = $request->id_empl;
        $empleado = Empleado::where('id', $id_empl)->first();
        $mes = $request->mes;
        $anio = $request->anio;
        $id_cli = $request->id_cli;
        $id_ter = $request->id_ter;
        $input['comentario'] = $request->input('comentario');
        $input['id'] = $request->input('id');

        //Insertar documento de Empresa
        $comentarios=$request->input('comentario');
        $id_tipos=$request->input('id');
        $count = count($id_tipos);
        try{
            DB::beginTransaction();
            //
            for ($i=0; $i < count($id_tipos); $i++) {
                Control_empleado::where('id_tipo_control', $id_tipos[$i])
                    ->where('id_empl', $id_empl)
                    ->where('id_cli', $id_cli)
                    ->where('id_ter', $id_ter)
                    ->where('mes', $mes)
                    ->where('anio', $anio)
                    ->update(['valor' => $comentarios[$i]]);
            }
            //
            DB::commit();
        /* Transaction successful. */
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            session()->flash('messaged', 'Error # 21: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            return redirect('/dashboard');
            /* Transaction failed. */
        }
        $date = Carbon::now();
        $id_user = Auth::user()->id;
        $fecha = $date->format('Y-m-d');
        $hora = $date->format('h:i:s');
        $oper = 'UPDATE';
        $modulo = 'CONTROLES';
        $descrip = 'Se ha actualizado Controles de Empleado '.$empleado->nombre.' '.$empleado->apellido;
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
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            session()->flash('messaged', 'Error # 22: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos del Sistema de Seguridad, debe notificar al Administrador del Sistema.');
            return redirect('/dashboard');
            /* Transaction failed. */
        }
        session()->flash('messageconti', 'Se ha actualizado Controles del Empleado');
        return redirect('/empleadocont/'. $id_empl);

    }

    public function storeformcomentestad(Request $request)
    {
        $input = $request->all();
        $estado = $request->estado;
        $comentarios_estado = $request->comentarios_estado;
        $id_cli = session()->get('id_cli_control');
        $id_ter = session()->get('id_ter_control');
        $fecha =  session()->get('fecha');
        $anio = substr($fecha,3);
        $mes = substr($fecha,0,2);
        if(substr($mes,0,1)==0)
        {
            $mes = substr($mes,1);
        }
        try{
            DB::beginTransaction();
            //
            Terceriza::where('id_cli', $id_cli)
                ->where('id_ter', $id_ter)
                ->where('mes', $mes)
                ->where('anio', $anio)
                ->update([
                    'estado' => $estado,
                    'coment_emp' => $comentarios_estado
            ]);
            //
            DB::commit();
        /* Transaction successful. */
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            session()->flash('messaged', 'Error # 23: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            return redirect('/dashboard');
            /* Transaction failed. */
        }
        $empresa = Empresat::where('id', $id_ter)->first();
        $date = Carbon::now();
        $id_user = Auth::user()->id;
        $fecha = $date->format('Y-m-d');
        $hora = $date->format('h:i:s');
        $oper = 'UPDATE';
        $modulo = 'CONTROLES';
        $descrip = 'Se ha actualizado Estado y Comentarios del Informe de la Empresa '.$empresa->razon;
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
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            session()->flash('messaged', 'Error # 24: (CtrlControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos del Sistema de Seguridad, debe notificar al Administrador del Sistema.');
            return redirect('/dashboard');
            /* Transaction failed. */
        }
        return redirect('/tercempl/'. $id_ter);
    }
}
