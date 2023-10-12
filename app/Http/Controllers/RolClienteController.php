<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Role;
use App\Models\Empresa;
use App\Models\Empresat;
use App\Models\User;
use App\Models\Empleado;
use App\Models\Terceriza;
use App\Models\Permission;
use App\Models\Mensaje;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class RolClienteController extends Controller
{
    //Empresas Tercerizadas
    public function empresat()
    {
        if (auth()->check()) {
            # code...
            if (Auth::user()->role_id == 2) {
                # code...
                $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                    ->where('id_userR', Auth::user()->id)
                    ->where('mensajes.estado', '=', '1')
                    ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                    ->get();
                $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                    ->where('estado', '=', '1')
                    ->count();
                if (session()->has('fechainfocli')) {
                    # code...
                    session()->forget('fechainfocli');
                }
                session()->forget('key');
                $date = Carbon::now();
                $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
                session(['hoy' => $hoy]);
                $empresacli = Auth::user()->id_empresa;
                $empresas = Empresa::where('tipo', 0)
                    ->get();
                $data = Empresat::withTrashed()
                    ->join("empresas", "empresas.id", "=", "empresats.id_cli")
                    ->select("empresats.*", "empresas.id as idclie", "empresas.nombre as nombreclie")
                    ->orderby('empresats.id')
                    ->where('id_cli', $empresacli)
                    ->get();
                return view('dash.empresastcli', ['bandejas'=>$bandeja, 'emails'=>$mailcount, 'empresast'=>$data, 'empresas'=>$empresas]);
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

    //Empleados
    public function empleados(Request $request)
    {
        if (auth()->check()) {
            # code...
            if (Auth::user()->role_id == 2) {
                # code...
                $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                    ->where('id_userR', Auth::user()->id)
                    ->where('mensajes.estado', '=', '1')
                    ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                    ->get();
                $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                    ->where('estado', '=', '1')
                    ->count();
                if (session()->has('fechainfocli')) {
                    # code...
                    session()->forget('fechainfocli');
                }

                $tipo =  session()->get('tipo');
                $empresacli = Auth::user()->id_empresa;
                $idempresa =  session()->get('idempresa');

                if ($tipo == 1)
                {
                    $empres = Empresa::find($idempresa);
                    $nom_empresa = $empres->razon;
                    $data = Empleado::withTrashed()
                    ->join("empleado_empresas", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->join('empresats', 'empleado_empresas.id_ter', '=', 'empresats.id')
                    ->join('empresas', 'empresas.id', '=', 'empresats.id_cli')
                    ->select("empleados.id AS ID_EMPLEADO", "empleados.nombre AS NOMBRE", "empleados.deleted_at", "empleados.apellido AS APELLIDO", "empleados.ci AS CI", "empresats.id AS ID_EMPRESA", "empresats.nombre AS NOMBRE_EMPRESA", "empresats.razon AS RAZON_EMPRESA", "empresas.id as ID_CLIENTE", "empresas.id as ID_CLIENTE", "empresas.nombre AS NOMBRE_CLIENTE", "empleado_empresas.ingreso AS INGRESO", "empleado_empresas.egreso AS EGRESO")
                    ->where('empleado_empresas.id_ter', $idempresa)
                    ->orderby('empleado_empresas.id')
                    ->get();
                }
                else{
                    $cliente = Empresa::find($empresacli);
                    $nom_empresa = $cliente->razon;
                    $data = Empleado::withTrashed()
                    ->join("empleado_empresas", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->join('empresats', 'empleado_empresas.id_ter', '=', 'empresats.id')
                    ->join('empresas', 'empresas.id', '=', 'empresats.id_cli')
                    ->select("empleados.id AS ID_EMPLEADO", "empleados.nombre AS NOMBRE", "empleados.deleted_at", "empleados.apellido AS APELLIDO", "empleados.ci AS CI", "empresats.id AS ID_EMPRESA", "empresats.nombre AS NOMBRE_EMPRESA", "empresats.razon AS RAZON_EMPRESA", "empresas.id as ID_CLIENTE", "empresas.id as ID_CLIENTE", "empresas.nombre AS NOMBRE_CLIENTE", "empleado_empresas.ingreso AS INGRESO", "empleado_empresas.egreso AS EGRESO")
                    ->where('empleado_empresas.id_cli', $empresacli)
                    ->orderby('empleado_empresas.id')
                    ->get();
                }
                $empresas = Empresat::all();
                if ($request->session()->has('tipo')) {
                    # code...
                    $request->session()->forget('tipo');
                    $request->session()->forget('idempresa');
                }
                return view('dash.empleadoscli', ['bandejas'=>$bandeja, 'emails'=>$mailcount, 'empleados'=>$data, 'empresas'=>$empresas, 'nom_empresa'=>$nom_empresa]);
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

    public function empleadoster($idempresa)
    {
        $tipo = '1';
        session(['tipo' => $tipo]);
        session(['idempresa' => $idempresa]);
        return redirect()->to('/empleadoscli');
    }

    //Bandeja de Entrada
    public function bandejent($id)
    {
        if (auth()->check()) {
            # code...
            if (Auth::user()->role_id == 2) {
                # code...
                if (session()->has('fechainfocli')) {
                    # code...
                    session()->forget('fechainfocli');
                }
                $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                ->where('id_userR', Auth::user()->id)
                ->where('mensajes.estado', '=', '1')
                ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                ->get();
                $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                ->where('estado', '=', '1')
                ->count();
                $empresacli = Auth::user()->id_empresa;
                //$sqldoc ="SELECT t.id_transaccion, e.nombre AS nombre_empresa, u.name, u.role_id, DATE_FORMAT(t.fecha, '%Y/%m/%d %H:%i') AS fecha FROM transacciones t LEFT JOIN users u ON u.id=t.id_usuario LEFT JOIN empresas e ON u.id_empresa=e.id JOIN archivos a ON t.id_transaccion=a.id_transaccion AND a.revisado=0 WHERE e.id='$id' GROUP BY t.id_transaccion ORDER BY fecha ASC";
                $sqldoc = "SELECT t.id_transaccion, e.nombre AS nombre_empresa, e.razon AS razon_empresa, u.name, u.role_id, u.id, u.name, e.id AS IDEMPRESA, e.id_cli, DATE_FORMAT(t.fecha, '%Y/%m/%d %H:%i') AS fecha
                FROM transacciones t LEFT JOIN users u ON u.id=t.id_usuario LEFT JOIN empresats e ON u.id_empresa=e.id JOIN archivos a ON t.id_transaccion=a.id_transaccion AND a.revisado=0
                WHERE e.id_cli='$id' GROUP BY t.id_transaccion ORDER BY fecha ASC";
                $documentos = DB::select($sqldoc);
                return view('/dash.bandejaentcli',['bandejas'=>$bandeja, 'emails'=>$mailcount, 'documentos'=>$documentos]);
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

    //Ver Documento Empresa
    public function documento($id)
    {
        if (session()->has('fechainfocli')) {
            # code...
            session()->forget('fechainfocli');
        }
        $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                ->where('id_userR', Auth::user()->id)
                ->where('mensajes.estado', '=', '1')
                ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                ->get();
        $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                ->where('estado', '=', '1')
                ->count();
        $sqldoc ="SELECT a.id, a.extension, d.id_documento, a.nombre_original, a.tamano, e.nombre AS nombre_empresa, e.razon AS razon_empresa, d.subseccion, d.mes, d.anio, a.revisado, t.tipo_documento FROM archivos a LEFT JOIN documento_archivos ad ON a.id=ad.id_archivo LEFT JOIN documentos d ON ad.id_documento=d.id_documento LEFT JOIN tipo_documentos t ON d.id_tipo_doc=t.id LEFT JOIN empresas e ON d.id_ter=e.id WHERE id_transaccion='$id' AND a.revisado < '2' GROUP BY a.id";
        $documentos = DB::select($sqldoc);
        $id_user = Auth::user()->id;
        $sqlpermisos = "SELECT * FROM permisos WHERE permisos.id_usuario='$id_user'";
        $permisos = DB::select($sqlpermisos);
        return view('/dash.documentoster',['bandejas'=>$bandeja, 'emails'=>$mailcount, 'documentos'=>$documentos, 'permisos'=>$permisos]);
    }

    //Documentos Empresas
    public function documentos()
    {
        $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                ->where('id_userR', Auth::user()->id)
                ->where('mensajes.estado', '=', '1')
                ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                ->get();
        $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                ->where('estado', '=', '1')
                ->count();
        if (session()->has('fechainfocli')) {
            # code...
            session()->forget('fechainfocli');
        }
        $empresacli = Auth::user()->id_empresa;
        $sqldoc ="SELECT t.id_transaccion, e.nombre AS nombre_empresa, e.razon AS razon_empresa, u.name, u.role_id, DATE_FORMAT(t.fecha, '%Y/%m/%d %H:%i') AS fecha,
        e.id_cli
        FROM transacciones t LEFT JOIN users u ON u.id=t.id_usuario
        LEFT JOIN empresats e ON u.id_empresa=e.id JOIN archivos a ON t.id_transaccion=a.id_transaccion
        WHERE e.id_cli='$empresacli'
        GROUP BY t.id_transaccion ORDER BY fecha ASC";
        $documentos = DB::select($sqldoc);
        return view('/dash.documentoscli',['bandejas'=>$bandeja, 'emails'=>$mailcount, 'documentos'=>$documentos]);
    }

    //Empresas para ver documentos
    public function empresastdoc()
    {
        if (auth()->check()) {
            # code...
            if (Auth::user()->role_id == 2) {
                # code...
                $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                ->where('id_userR', Auth::user()->id)
                ->where('mensajes.estado', '=', '1')
                ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                ->get();
                $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                ->where('estado', '=', '1')
                ->count();
                if (session()->has('fechainfocli')) {
                    # code...
                    session()->forget('fechainfocli');
                }
                $empresacli = Auth::user()->id_empresa;
                $empresas = Empresa::where('tipo', 0)
                    ->get();
                $data = Empresat::withTrashed()
                    ->join("empresas", "empresas.id", "=", "empresats.id_cli")
                    ->select("empresats.*", "empresas.id as idclie", "empresas.nombre as nombreclie")
                    ->orderby('empresats.id')
                    ->where('id_cli', $empresacli)
                    ->get();
                return view('dash.empresastdoc', ['bandejas'=>$bandeja, 'emails'=>$mailcount, 'empresast'=>$data, 'empresas'=>$empresas]);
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

    //Empresas Informes
    public function infocliview($id)
    {
        $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                ->where('id_userR', Auth::user()->id)
                ->where('mensajes.estado', '=', '1')
                ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                ->get();
        $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                ->where('estado', '=', '1')
                ->count();
        if (!session()->has('fechainfocli'))
        {
            return view('/dash.infocliview', ['bandejas'=>$bandeja, 'emails'=>$mailcount]);
        }
        else
        {
            $cliente = Empresa::find($id);
            $nom_cliente = $cliente->razon;
            $fecha =  session()->get('fechainfocli');
            $anio = substr($fecha,3);
            $mes = substr($fecha,0,2);
            if(substr($mes,0,1)==0)
            {
                $mes = substr($mes,1);
            }
            //EMPRESAS TERCERIZADAS DEL CLIENTE
            $sqltercerizadas = "SELECT t.id_ter, t.estado as ESTADO, t.coment_emp as OBSERVACIONES, e.rut as RUT, e.nombre AS NOMBRE, e.razon AS RAZON FROM tercerizas t JOIN empresats e ON t.id_ter=e.id
            WHERE t.anio='$anio' AND t.mes='$mes' AND t.id_cli='$id'";
            $tercerizadas = DB::select($sqltercerizadas);
            //MESES ANTERIORES
            $sqlmeses = "SELECT (MONTH(DATE_SUB('$anio-$mes-01', INTERVAL 1 MONTH))) as mes_hace_1,
            (MONTH(DATE_SUB('$anio-$mes-01', INTERVAL 2 MONTH))) as mes_hace_2,
            (YEAR(DATE_SUB('$anio-$mes-01', INTERVAL 1 MONTH))) as anio_hace_1,
            (YEAR(DATE_SUB('$anio-$mes-01', INTERVAL 2 MONTH))) as anio_hace_2";
            $mesesanteriores = DB::select($sqlmeses);

            $num_mes_1 = ($mesesanteriores) ? $mesesanteriores[0]->mes_hace_1 : null;
            $num_mes_2 = ($mesesanteriores) ? $mesesanteriores[0]->mes_hace_2 : null;
            $num_anio_1 = ($mesesanteriores) ? $mesesanteriores[0]->anio_hace_1 : null;
            $num_anio_2 = ($mesesanteriores) ? $mesesanteriores[0]->anio_hace_2 : null;

            //COMPROBR PERMISOS
            $sqlpermisos = "SELECT GROUP_CONCAT(permiso) as permisos FROM permisos WHERE id_usuario='$id' GROUP BY id_usuario";
            $permisos = DB::select($sqlpermisos);
            //VER PDF
            $sqlinformespdf = "SELECT DATE_FORMAT(creacion, '%d/%m/%Y %h:%i') as creacion, nombre_archivo, id_informe
            FROM empresa_informes WHERE id_cli='$id' AND fecha='$anio-$mes-01 00:00:00'";
            $informespdf = DB::select($sqlinformespdf);
            //CANTIDAD DE EMPLEADOS AL SERVICIOS
            $sqlcantidadempleados = "SELECT *
            FROM empleado_empresas ee LEFT OUTER JOIN empleado_standbies s ON ee.id_cli=s.id_cli
            AND ee.id_ter=s.id_ter AND ee.subseccion=s.subseccion
            AND s.id_empl=ee.id_empl  AND s.fecha=(SELECT MAX(fecha)
            FROM empleado_standbies s1 WHERE s.id_empl=s1.id_empl
            AND s.id_cli=s1.id_cli AND s.id_ter=s1.id_ter
            AND s.subseccion=s1.subseccion AND fecha <= '$anio-$mes-01')
            LEFT OUTER JOIN empleados e ON  e.id=ee.id_empl
            WHERE ee.id_cli='$id'
            AND ee.subseccion='' AND  (ee.egreso = '0000-00-00' OR ee.egreso > DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH) )
            AND ee.ingreso <=DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH) AND accion='1' ORDER BY ee.id_ter";
            $cantidadempleados = DB::select($sqlcantidadempleados);
            //LISTA DE CONTROLES
            $sqlliscontrol = "SELECT etc.id_tipo_control, tc.tipo_control, tc.orden, tc.visual
            FROM empresa_tipo_controls etc JOIN tipo_controls tc on tc.id=etc.id_tipo_control
            WHERE etc.id='$id' AND tc.visual!='egresados' ORDER BY tc.orden";
            $listacontroles = DB::select($sqlliscontrol);
            //ESTADO DE LAS EMPRESAS
            $sqlestadoempresas = "SELECT e.id, rut, razon, t.estado, coment_emp as observacion, id_tercerizacion,
            (SELECT MAX(estado) FROM tercerizas tr1 WHERE e.id=t.id_ter AND tr1.id_cli='$id'
            AND t.id_ter=tr1.id_ter AND t.subseccion=tr1.subseccion AND mes='$num_mes_1' AND anio='$num_anio_1') AS hace_1,
            (SELECT MAX(estado) FROM tercerizas tr2 WHERE e.id=t.id_ter AND tr2.id_cli='$id'
            AND t.id_ter=tr2.id_ter AND t.subseccion=tr2.subseccion AND mes='$num_mes_2' AND anio='$num_anio_2') AS hace_2,
                    (SELECT COUNT(es.accion) FROM empleado_standbies es WHERE es.accion='1'
                    AND es.fecha='$anio-$mes-01' AND es.id_cli='$id'
                    AND es.id_cli=t.id_cli
                    AND es.id_ter=t.id_ter) AS accion
            FROM empresas e, tercerizas t
            WHERE e.id=t.id_ter
            AND t.id_cli='$id'
            AND mes='$mes'
            AND anio='$anio'
            ORDER BY razon";
            $estadoempresas = DB::select($sqlestadoempresas);
            //DOCUMENTOS
            $sqldocumentos = "SELECT
            td.id, td.tipo_documento, d.id as id_doc, d.valor, d.id_cli, d.id_ter, d.mes, d.anio, GROUP_CONCAT(dar.id_archivo) AS ARCHIVO, a.revisado
            FROM tipo_documentos td
            LEFT OUTER JOIN documentos d ON td.id=d.id_tipo_doc AND d.id_cli='$id'
            LEFT JOIN documento_archivos dar ON d.id_documento=dar.id_documento
            LEFT JOIN archivos a ON dar.id_archivo=a.id
            WHERE d.mes='$mes' AND d.anio='$anio'
            GROUP BY td.id, d.id_ter";
            $documentos = DB::select($sqldocumentos);
            //EMPLEADOS ACTIVOS
            $sqlempleadosactivos1 = "SELECT e.id, CONCAT (e.apellido,', ',e.nombre) as nombre, e.ci,
            ee.ingreso, cargo, DATE_FORMAT('%d/%m/%Y', fecha) AS fecha";
            $sqlempleadosactivos2 = "";

            foreach ($listacontroles as $listacontrol) {
                # code...
                $sqlempleadosactivos2.=", (SELECT MAX(valor) FROM control_empleados ce
                    WHERE ce.id_cli=ee.id_cli
                    AND ce.id_ter=ee.id_ter
                    AND ce.subseccion=ee.subseccion
                    AND ce.id_empl=ee.id_empl
                    AND id_tipo_control='".$listacontrol->id_tipo_control."'
                    AND mes='$mes'
                    AND anio='$anio'
                    AND ee.id_cli='$id'
                    AND ee.subseccion='' ) AS '".$listacontrol->id_tipo_control."'";
            }
            $sqlempleadosactivos3 = ",
            ee.id_ter, accion
            FROM empleado_empresas ee LEFT OUTER JOIN empleado_standbies s ON ee.id_cli=s.id_cli
            AND ee.id_ter=s.id_ter AND ee.subseccion=s.subseccion
            AND s.id_empl=ee.id_empl  AND s.fecha=(SELECT MAX(fecha)
            FROM empleado_standbies s1 WHERE s.id_empl=s1.id_empl
            AND s.id_cli=s1.id_cli AND s.id_ter=s1.id_ter
            AND s.subseccion=s1.subseccion AND fecha <= '$anio-$mes-01')
            LEFT OUTER JOIN empleados e ON  e.id=ee.id_empl
            WHERE ee.id_cli='$id'
            AND ee.subseccion='' AND  (ee.egreso = '0000-00-00' OR ee.egreso > DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH) )
            AND ee.ingreso <=DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH) AND accion='1' ORDER BY ee.id_ter, nombre";
            $sqlempleadosactivos = $sqlempleadosactivos1.''.$sqlempleadosactivos2.''.$sqlempleadosactivos3;
            $empleadosactivos = DB::select($sqlempleadosactivos);
            $countempleadosactivos = sizeof($empleadosactivos);
            //EMPLEADOS EGRESADOS
            $sqlempleadosegresados = "SELECT CONCAT (e.apellido,', ',e.nombre) as nombre, e.id, e.ci, ee.ingreso, ee.id_ter,
            (SELECT valor FROM control_empleados ce WHERE ce.id_empl=e.id
                AND ce.id_tipo_control='220'
                AND ce.mes='$mes'
                AND ce.anio='$anio'
                AND ce.id_cli='$id'
                AND ce.subseccion='') AS BAJA,
            cargo, egreso, fecha, accion
                    FROM empleado_empresas ee
                    LEFT OUTER JOIN empleado_standbies s
                    ON ee.id_cli=s.id_cli
                        AND ee.id_ter=s.id_ter
                        AND ee.subseccion=s.subseccion
                        AND s.id_empl=ee.id_empl  AND s.fecha=(SELECT MAX(fecha) FROM empleado_standbies s1 WHERE s.id_empl=s1.id_empl
                        AND s.id_cli=s1.id_cli
                        AND s.id_ter=s1.id_ter
                        AND s.subseccion=s1.subseccion
                        AND fecha <= '$anio-$mes-01')
                    LEFT OUTER JOIN empleados e
                        ON  e.id=ee.id_empl
                    WHERE ee.id_cli='$id'
                        AND ee.subseccion = ''
                        AND (ee.egreso != '0000-00-00' AND  ee.egreso <= DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH))
                        AND ee.ingreso <= DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH)
                        AND accion='1'
                    ORDER BY nombre";
            $empleadosegresados = DB::select($sqlempleadosegresados);
                $empleadosactivos = DB::select($sqlempleadosactivos);
                //EMPLEADOS EGRESADOS
                $sqlempleadosegresados = "SELECT CONCAT (e.apellido,', ',e.nombre) as nombre, e.id, e.ci, ee.ingreso, ee.id_ter,
                (SELECT valor FROM control_empleados ce WHERE ce.id_empl=e.id
                    AND ce.id_tipo_control='220'
                    AND ce.mes='$mes'
                    AND ce.anio='$anio'
                    AND ce.id_cli='$id'
                    AND ce.subseccion='') AS BAJA,
                cargo, egreso, fecha, accion
                        FROM empleado_empresas ee
                        LEFT OUTER JOIN empleado_standbies s
                        ON ee.id_cli=s.id_cli
                            AND ee.id_ter=s.id_ter
                            AND ee.subseccion=s.subseccion
                            AND s.id_empl=ee.id_empl  AND s.fecha=(SELECT MAX(fecha) FROM empleado_standbies s1 WHERE s.id_empl=s1.id_empl
                            AND s.id_cli=s1.id_cli
                            AND s.id_ter=s1.id_ter
                            AND s.subseccion=s1.subseccion
                            AND fecha <= '$anio-$mes-01')
                        LEFT OUTER JOIN empleados e
                            ON  e.id=ee.id_empl
                        WHERE ee.id_cli='$id'
                            AND ee.subseccion = ''
                            AND (ee.egreso != '0000-00-00' AND  ee.egreso <= DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH))
                            AND ee.ingreso <= DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH)
                            AND accion='1'
                        ORDER BY nombre";
            $empleadosegresados = DB::select($sqlempleadosegresados);
            $id_user = Auth::user()->id;
            $sqlpermisos = "SELECT * FROM permisos WHERE permisos.id_usuario='$id_user'";
            $permisos = DB::select($sqlpermisos);
            return view('/dash.infocliview', ['bandejas'=>$bandeja, 'emails'=>$mailcount, 'informespdf'=>$informespdf, 'tercerizadas'=>$tercerizadas, 'documentos'=>$documentos, 'nom_cliente'=>$nom_cliente, 'num_mes_1'=>$num_mes_1, 'num_mes_2'=>$num_mes_2, 'mes'=>$mes, 'anio'=>$anio, 'listacontroles'=>$listacontroles, 'estadoempresas'=>$estadoempresas, 'empleadosactivos'=>$empleadosactivos, 'empleadosegresados'=>$empleadosegresados, 'permisos'=>$permisos, 'cantidadempleados'=>$cantidadempleados]);

        }
    }

    public function periodoinfocli(Request $request)
    {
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
        $id_cli = Auth::user()->id_empresa;
        $tercerizacion = Terceriza::where('id_cli', $id_cli)
            ->where('anio',$anio)
            ->where('mes',$mes)
            ->first();
        if($tercerizacion)
        {
            session(['fechainfocli' => $fecha]);
            return redirect()->to('/infocliview/'. $id_cli);
        }
        session()->flash('messaged', 'Este Período no tiene informes para mostrar');
        return view('/dash.infocliview', ['bandejas'=>$bandeja, 'emails'=>$mailcount]);
        //return redirect('/infocliview/'. $id_cli)->with('error', 'Este Período no tiene informes para mostrar');

    }

    public function controlemptercli()
    {
        $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                ->where('id_userR', Auth::user()->id)
                ->where('mensajes.estado', '=', '1')
                ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                ->get();
        $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                ->where('estado', '=', '1')
                ->count();
        $id = Auth::user()->id_empresa;
        $fecha =  session()->get('fechacli');
        $anio = substr($fecha,3);
        $mes = substr($fecha,0,2);
        if(substr($mes,0,1)==0)
        {
            $mes = substr($mes,1);
        }
        $sqlempter = "SELECT * FROM empresas e WHERE id IN (SELECT id_ter FROM tercerizas WHERE id_cli = '$id' AND anio='$anio' AND mes='$mes') ORDER BY razon";
        $empresas = DB::select($sqlempter);
        $cliente = Empresa::find($id);
        $nom_cliente = $cliente->razon;
        return view('/dash.controlemptercli',['bandejas'=>$bandeja, 'emails'=>$mailcount, 'empresas'=>$empresas, 'nom_cliente'=>$nom_cliente, 'mes'=>$mes, 'anio'=>$anio]);
    }

    public function periodo(Request $request)
    {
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

        $id_cli = Auth::user()->id_empresa;
        $tercerizacion = Terceriza::where('id_cli', $id_cli)
            ->where('anio',$anio)
            ->where('mes',$mes)
            ->first();
        if($tercerizacion)
        {
            session(['fechacli' => $fecha]);
            return redirect()->to('/controlemptercli');
        }
        return redirect('/controlemptercli')->with('error', 'No hay trabajo planificado para ese Período');
    }

    public function tercemplcli($id_ter)
    {
        $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                ->where('id_userR', Auth::user()->id)
                ->where('mensajes.estado', '=', '1')
                ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                ->get();
        $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                ->where('estado', '=', '1')
                ->count();
        session(['id_ter_control_cli' => $id_ter]);
        $fecha =  session()->get('fechacli');
        $anio = substr($fecha,3);
        $mes = substr($fecha,0,2);
        if(substr($mes,0,1)==0)
        {
            $mes = substr($mes,1);
        }
        $id_cli = Auth::user()->id_empresa;
        $cliente = Empresa::find($id_cli);
        $nom_cliente = $cliente->razon;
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
        WHERE (ee.egreso = '0000-00-00' OR ee.egreso > DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH))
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
        WHERE (ee.egreso != '0000-00-00' OR ee.egreso > DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH))
        AND ee.ingreso <= DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH)
        AND ee.id_cli='$id_cli'
        AND ee.id_ter='$id_ter'
        AND (ee.subseccion='' OR ee.subseccion=NULL)
        ORDER BY nombre, e.ci";
        $empleadosegre = DB::select($sqlempledosegre);
        return view('/dash.tercemplcli', ['bandejas'=>$bandeja, 'emails'=>$mailcount, 'tercerempleados'=>$terempl, 'nom_cliente'=>$nom_cliente, 'empleados'=>$empleados, 'empleadosegre'=>$empleadosegre]);
    }

    public function infodocumento($id_ter, $id_documento, $mes, $anio)
    {
        # code...
        $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                ->where('id_userR', Auth::user()->id)
                ->where('mensajes.estado', '=', '1')
                ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                ->get();
        $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                ->where('estado', '=', '1')
                ->count();
        $id_cli = Auth::user()->id_empresa;
        $sqldocter = "SELECT * from tipo_documentos t LEFT JOIN documentos d ON t.id=d.id_tipo_doc
        LEFT JOIN documento_archivos da ON d.id_documento=da.id_documento
        LEFT JOIN archivos a ON da.id_archivo=a.id
        WHERE d.id_cli='$id_cli' AND d.id_ter='$id_ter' AND t.id='$id_documento' AND d.mes='$mes' AND d.anio='$anio' AND a.revisado = '1'";
        $doctercerizadas = DB::select($sqldocter);
        return view('/dash.doctercerview', ['bandejas'=>$bandeja, 'emails'=>$mailcount, 'doctercerizadas'=>$doctercerizadas]);
    }
}
