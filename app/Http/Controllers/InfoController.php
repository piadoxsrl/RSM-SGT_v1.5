<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Security;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Empresa;
use App\Models\Terceriza;
use App\Models\Empresa_informe;
use Barryvdh\DomPDF\Facade\Pdf;
use Faker\Factory;
use Illuminate\Support\Facades\Log;

class InfoController extends Controller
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
            # code...
            if ($request->session()->has('fechainfo')) {
                # code...
                $request->session()->forget('fechainfo');
                $request->session()->forget('id_cli_info');
            }
            $date = Carbon::now();
            $date = $date->format('Y-m-d');
            $fecha = Carbon::parse($date);
            $date1 = Carbon::now();
            $hoy = $date1->isoFormat('dddd D \d\e MMMM \d\e\l Y');
            session(['hoy' => $hoy]);
            $mes = $fecha->month;
            $dia = $fecha->day;
            $anio = $fecha->year;
            $fechaant = $fecha->subYear();
            $mes_ant = $fechaant->month;
            $dia_ant = $fechaant->day;
            $anio_ant = $fechaant->year;
            $data = Empresa::where('tipo', 0)
                    ->wherenot('id', 0)
                    ->get();
            $sqlinformespdf = "SELECT * FROM empresas e LEFT JOIN empresa_informes ei ON e.id=ei.id_cli
            WHERE ei.creacion BETWEEN '$anio-1-01' AND '$anio-12-31'";
            $informespdf = DB::select($sqlinformespdf);
            $sqlinformespdfa = "SELECT * FROM empresas e LEFT JOIN empresa_informes ei ON e.id=ei.id_cli
            WHERE ei.creacion BETWEEN '$anio_ant-1-01' AND '$anio_ant-12-31'";
            $informespdfa = DB::select($sqlinformespdfa);
            return view('dash.admininfo',['empresas'=>$data, 'informespdf'=>$informespdf, 'informespdfa'=>$informespdfa, 'afecha'=>$anio, 'aafecha'=>$anio_ant]);
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador InfoController, function: index()');
            return redirect()->route('inicio');
        }
    }

    public function newinfo(Request $request)
    {
        if (auth()->check()) {
            # code...
            if ($request->session()->has('fechanewinfo')) {
                # code...
                $request->session()->forget('fechanewinfo');
                $request->session()->forget('id_cli_newinfo');
            }
            $data = Empresa::where('tipo', 0)
                    ->get();
            $emp = '1';
            $nom_cliente = '';
            return view('dash.newinfo',[ 'empresas'=>$data, 'emp'=>$emp, 'nom_cliente'=>$nom_cliente]);
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador InfoController, function: newinfo()');
            return redirect()->route('inicio');
        }
    }

    public function infoempresa($id)
    {
        if (auth()->check()) {
            # code...
            session(['id_cli_newinfo' => $id]);
            $cliente = Empresa::find($id);
            $nom_cliente = $cliente->nombre;
            $emp = '2';
            return view('dash.newinfo', [ 'emp'=>$emp, 'nom_cliente'=>$nom_cliente]);
        } else {
            # code...
        }

    }

    public function mensajeper($id)
    {
        $emp = '2';
        $cliente = Empresa::find($id);
        $nom_cliente = $cliente->nombre;
        return view('dash.newinfo', [ 'emp'=>$emp, 'nom_cliente'=>$nom_cliente]);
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
        if (session()->has('id_cli_info')) {
            # code...
            $id_cli = $request->session()->get('id_cli_info');
            $tercerizacion = Terceriza::where('id_cli', $id_cli)
                ->where('anio',$anio)
                ->where('mes',$mes)
                ->first();

            if (empty($tercerizacion)) {
                # code...
                $fecha1 =  session()->get('fechainfo');

                session()->flash('messaged', 'Este Período no tiene informes para mostrar');
                return redirect('/infoper/'. $id_cli);
            }
            else {
                # code...
                session(['fechainfo' => $fecha]);
                $fecha1 =  session()->get('fechainfo');
                session(['fecha' => $fecha]);
                session(['id_cli_control' => $id_cli]);
                return redirect()->to('/infoview/'. $id_cli);
            }

	    }
        else {
            # code...
            session()->flash('messaged', 'Error # 1. (CtrlController). Ha ocurrido un error inesperado, la session de usuario ha caducado.');
            return redirect('/dashboard/');
        }
    }

    public function periodoinfo(Request $request)
    {
        $fecha = $request->input('periodo');
        $anio = substr($fecha,3);
        $mes = substr($fecha,0,2);
        if(substr($mes,0,1)==0)
        {
            $mes = substr($mes,1);
        }
        if (session()->has('id_cli_newinfo')) {
            # code...
            $id_cli = $request->session()->get('id_cli_newinfo');
            $cliente = Empresa::find($id_cli);
            $nom_cliente = $cliente->nombre;
            $tercerizacion = Terceriza::where('id_cli', $id_cli)
                ->where('anio',$anio)
                ->where('mes',$mes)
                ->first();
            if($tercerizacion)
            {
                session(['fechanewinfo' => $fecha]);
                $emp = '3';
                $images = Storage::files('public/images');
                return view('dash.newinfo', [ 'id_cli'=>$id_cli, 'emp'=>$emp, 'imagenes'=> $images, 'nom_cliente'=>$nom_cliente]);
            }

            return redirect('/mensajeper/'. $id_cli)->with('error', 'No hay trabajo planificado para ese Período');

	    }
        else {
            # code...
            session()->flash('messaged', 'Error # 2. (CtrlController). Ha ocurrido un error inesperado, la session de usuario ha caducado.');
            return redirect('/dashboard/');
        }

    }

    public function infoper($id)
    {
        if (auth()->check()) {
            # code...
            session(['id_cli_info' => $id]);
            session(['id_cli_control' => $id]);
            $cliente = Empresa::find($id);
            $nom_cliente = $cliente->nombre;
            $fecha =  session()->get('fechainfo');

            $anio = substr($fecha,3);
            $mes = substr($fecha,0,2);
            if(substr($mes,0,1)==0)
            {
                $mes = substr($mes,1);
            }
            return view('dash.infoviewadp', [ 'nom_cliente'=>$nom_cliente]);
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador InfoController, function: infoper()');
            return redirect()->route('inicio');
        }
    }

    public function infoview($id)
    {
        if (auth()->check()) {
            # code...
            $cliente = Empresa::find($id);
            $nom_cliente = $cliente->nombre;
            $fecha =  session()->get('fechainfo');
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

            //VER PDF
            $sqlinformespdf = "SELECT DATE_FORMAT(creacion, '%d/%m/%Y %h:%i') as creacion, nombre_archivo, id_informe, nombre
            FROM empresa_informes WHERE id_cli='$id' AND fecha='$anio-$mes-01'";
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
            LEFT OUTER JOIN empresats em ON em.id=ee.id_ter
            LEFT OUTER JOIN tercerizas t ON t.id_cli=em.id_cli AND t.id_ter=em.id
            WHERE ee.id_cli='$id' AND t.mes='$mes' AND t.anio='$anio' AND ISNULL(e.deleted_at) AND ISNULL(em.deleted_at)
            AND ee.subseccion='' AND  (ee.egreso = '0000-00-00' OR ee.egreso >= DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH) )
            AND ee.ingreso <=DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH) AND accion='1' ORDER BY ee.id_ter";
            $cantidadempleados = DB::select($sqlcantidadempleados);
            //CANTIDAD DE EMPLEADOS EGRESADOS
            $sqlcantidadempleadosegre = "SELECT *
            FROM empleado_empresas ee LEFT OUTER JOIN empleado_standbies s ON ee.id_cli=s.id_cli
            AND ee.id_ter=s.id_ter AND ee.subseccion=s.subseccion
            AND s.id_empl=ee.id_empl  AND s.fecha=(SELECT MAX(fecha)
            FROM empleado_standbies s1 WHERE s.id_empl=s1.id_empl
            AND s.id_cli=s1.id_cli AND s.id_ter=s1.id_ter
            AND s.subseccion=s1.subseccion AND fecha <= '$anio-$mes-01')
            LEFT OUTER JOIN empleados e ON  e.id=ee.id_empl
            LEFT OUTER JOIN empresats em ON em.id=ee.id_ter
            LEFT OUTER JOIN tercerizas t ON t.id_cli=em.id_cli AND t.id_ter=em.id
            WHERE ee.id_cli='$id' AND t.mes='$mes' AND t.anio='$anio' AND ISNULL(e.deleted_at) AND ISNULL(em.deleted_at)
            AND ee.subseccion='' AND ee.egreso != '0000-00-00' and ee.egreso <= LAST_DAY('$anio-$mes-01') /* (ee.egreso != '0000-00-00' OR ee.egreso > DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH) ) */
            AND ee.ingreso <=DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH) AND accion='1' ORDER BY ee.id_ter";
            $cantidadempleadosegre = DB::select($sqlcantidadempleadosegre);
            //LISTA DE CONTROLES
            $sqlliscontrol = "SELECT etc.id_tipo_control, tc.tipo_control, tc.orden, tc.visual
            FROM empresa_tipo_controls etc JOIN tipo_controls tc on tc.id=etc.id_tipo_control
            WHERE etc.id='$id' AND tc.visual!='egresados' and etc.mes='$mes' and etc.anio='$anio' ORDER BY tc.orden";
            $listacontroles = DB::select($sqlliscontrol);
            //LISTA DE CONTROELS EGRESADOS
            $sqlliscontrole = "SELECT etc.id_tipo_control, tc.tipo_control, tc.orden, tc.visual
            FROM empresa_tipo_controls etc JOIN tipo_controls tc on tc.id=etc.id_tipo_control
            WHERE etc.id='$id' and etc.mes='$mes' and etc.anio='$anio' ORDER BY tc.orden";
            $listacontrolees = DB::select($sqlliscontrole);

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
                td.id, td.tipo_documento, td.prioridad, d.estado, d.id as id_doc, d.valor, d.id_cli, d.id_ter, d.mes, d.anio, GROUP_CONCAT(dar.id_archivo) AS ARCHIVO, a.revisado
                FROM tipo_documentos td
                LEFT OUTER JOIN documentos d ON td.id=d.id_tipo_doc AND d.id_cli='$id'
                LEFT JOIN documento_archivos dar ON d.id_documento=dar.id_documento
                LEFT JOIN archivos a ON dar.id_archivo=a.id
                WHERE d.mes='$mes' AND d.anio='$anio'
                GROUP BY td.id, d.id_ter ORDER BY td.prioridad";
            $documentos = DB::select($sqldocumentos);
            $sqldocumentosper = "SELECT id_tipo_doc FROM empresa_tipo_documentos etd WHERE etd.id='$id' AND etd.mes='$mes' AND etd.anio='$anio'";
            $documentosper = DB::select($sqldocumentosper);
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
            WHERE ee.id_cli='$id' AND ISNULL(e.deleted_at)
            AND ee.subseccion='' AND  (ee.egreso = '0000-00-00' OR ee.egreso >= DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH) )
            AND ee.ingreso <=DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH) AND accion='1' ORDER BY ee.id_ter, nombre";
            $sqlempleadosactivos = $sqlempleadosactivos1.''.$sqlempleadosactivos2.''.$sqlempleadosactivos3;
            $empleadosactivos = DB::select($sqlempleadosactivos);
            //EMPLEADOS EGRESADOS
            $sqlempleadosegresados1 = "SELECT e.id, CONCAT (e.apellido,', ',e.nombre) as nombre, e.ci,
            ee.ingreso, ee.egreso, cargo, DATE_FORMAT('%d/%m/%Y', fecha) AS fecha";
            $sqlempleadosegresados2 = "";
            foreach ($listacontrolees as $listacontrole) {
                # code...
                $sqlempleadosegresados2.=", (SELECT MAX(valor) FROM control_empleados ce
                    WHERE ce.id_cli=ee.id_cli
                    AND ce.id_ter=ee.id_ter
                    AND ce.subseccion=ee.subseccion
                    AND ce.id_empl=ee.id_empl
                    AND id_tipo_control='".$listacontrole->id_tipo_control."'
                    AND mes='$mes'
                    AND anio='$anio'
                    AND ee.id_cli='$id'
                    AND ee.subseccion='' ) AS '".$listacontrole->id_tipo_control."'";
            }
            $sqlempleadosegresados3 = ",
            ee.id_ter, accion
            FROM empleado_empresas ee LEFT OUTER JOIN empleado_standbies s ON ee.id_cli=s.id_cli
            AND ee.id_ter=s.id_ter AND ee.subseccion=s.subseccion
            AND s.id_empl=ee.id_empl  AND s.fecha=(SELECT MAX(fecha)
            FROM empleado_standbies s1 WHERE s.id_empl=s1.id_empl
            AND s.id_cli=s1.id_cli AND s.id_ter=s1.id_ter
            AND s.subseccion=s1.subseccion AND fecha <= '$anio-$mes-01')
            LEFT OUTER JOIN empleados e ON  e.id=ee.id_empl
            WHERE ee.id_cli='$id' AND ISNULL(e.deleted_at)
            AND ee.subseccion='' AND  ee.egreso != '0000-00-00' and ee.egreso <= LAST_DAY('$anio-$mes-01')
            AND ee.ingreso <=DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH) AND accion='1' ORDER BY ee.id_ter, nombre";
            $sqlempleadosegresados = $sqlempleadosegresados1.''.$sqlempleadosegresados2.''.$sqlempleadosegresados3;
            $empleadosegresados = DB::select($sqlempleadosegresados);
            $id_user = Auth::user()->id;

            $sqlcategorias = "select * from categoria_clientes cc left join relacion_cliente_categorias rcc on
            rcc.id_estado=cc.valor where rcc.id_cliente='$id' and rcc.mes='$mes' and rcc.anio='$anio'";
            $categorias = DB::select($sqlcategorias);

            $sqlcategoriashace_1 = "select * from categoria_clientes cc left join relacion_cliente_categorias rcc on
            rcc.id_estado=cc.valor where rcc.id_cliente='$id' and rcc.mes='$num_mes_1' and rcc.anio='$num_anio_1'";
            $categoriashace_1 = DB::select($sqlcategoriashace_1);

            $sqlcategoriashace_2 = "select * from categoria_clientes cc left join relacion_cliente_categorias rcc on
            rcc.id_estado=cc.valor where rcc.id_cliente='$id' and rcc.mes='$num_mes_2' and rcc.anio='$num_anio_2'";
            $categoriashace_2 = DB::select($sqlcategoriashace_2);

            $sqltercatempresas = "SELECT *, e.razon, cc.estado as descripestado
                                    FROM tercerizas t left outer join empresats e on t.id_ter=e.id
                                    left join categoria_clientes cc on t.estado=cc.valor
                                    WHERE t.estado NOT IN (
                                        SELECT rcc.id_estado
                                        FROM relacion_cliente_categorias rcc where rcc.id_cliente='$id' and rcc.mes='$mes' and rcc.anio='$anio')
                                        and t.id_cli='$id' and t.mes='$mes' and t.anio='$anio'";
            $tercatempresas = DB::select($sqltercatempresas);

            $sqltercatempresashace_1 = "SELECT *, e.razon, cc.estado as descripestado
                                    FROM tercerizas t left outer join empresats e on t.id_ter=e.id
                                    left join categoria_clientes cc on t.estado=cc.valor
                                    WHERE t.estado NOT IN (
                                        SELECT rcc.id_estado
                                        FROM relacion_cliente_categorias rcc where rcc.id_cliente='$id' and rcc.mes='$num_mes_1' and rcc.anio='$num_anio_1')
                                        and t.id_cli='$id' and t.mes='$num_mes_1' and t.anio='$num_anio_1'";
            $tercatempresashace_1 = DB::select($sqltercatempresashace_1);

            $sqltercatempresashace_2 = "SELECT *, e.razon, cc.estado as descripestado
                                    FROM tercerizas t left outer join empresats e on t.id_ter=e.id
                                    left join categoria_clientes cc on t.estado=cc.valor
                                    WHERE t.estado NOT IN (
                                        SELECT rcc.id_estado
                                        FROM relacion_cliente_categorias rcc where rcc.id_cliente='$id' and rcc.mes='$num_mes_2' and rcc.anio='$num_anio_2')
                                        and t.id_cli='$id' and t.mes='$num_mes_2' and t.anio='$num_anio_2'";
            $tercatempresashace_2 = DB::select($sqltercatempresashace_2);
            $tercerempresas = Terceriza::where('id_cli', $id)
                ->where('anio',$anio)
                ->where('mes',$mes)
                ->get();
            $tercerempresas_1 = Terceriza::where('id_cli', $id)
                ->where('anio',$num_anio_1)
                ->where('mes',$num_mes_1)
                ->get();
            $tercerempresas_2 = Terceriza::where('id_cli', $id)
                ->where('anio',$num_anio_2)
                ->where('mes',$num_mes_2)
                ->get();
            if (count($tercatempresas) != 0 || count($tercatempresashace_1) != 0 || count($tercatempresashace_2) != 0 || count($tercerempresas) == 0 || count($tercerempresas_1) == 0 || count($tercerempresas_2) == 0) {
                return view('dash.info', ['tercatempresas'=>$tercatempresas, 'tercatempresashace_1'=>$tercatempresashace_1, 'tercatempresashace_2'=>$tercatempresashace_2, 'nom_cliente'=>$nom_cliente, 'num_mes_1'=>$num_mes_1, 'num_mes_2'=>$num_mes_2, 'mes'=>$mes, 'anio'=>$anio,]);
            } else {
                return view('dash.infoview', ['categorias'=>$categorias, 'categoriashace_1'=>$categoriashace_1, 'categoriashace_2'=>$categoriashace_2, 'informespdf'=>$informespdf, 'tercerizadas'=>$tercerizadas, 'documentos'=>$documentos, 'nom_cliente'=>$nom_cliente, 'num_mes_1'=>$num_mes_1, 'num_mes_2'=>$num_mes_2, 'mes'=>$mes, 'anio'=>$anio, 'listacontroles'=>$listacontroles, 'listacontrolees'=>$listacontrolees, 'estadoempresas'=>$estadoempresas, 'empleadosactivos'=>$empleadosactivos, 'empleadosegresados'=>$empleadosegresados, 'cantidadempleados'=>$cantidadempleados, 'cantidadempleadosegre'=>$cantidadempleadosegre, 'documentosper'=>$documentosper]);
            }
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador InfoController, function: infoview()');
            return redirect()->route('inicio');
        }
    }

    public function infodocumento($id_ter, $id_documento)
    {
        # code...
        if (auth()->check()) {
            # code...
            $fecha =  session()->get('fechainfo');
            $anio = substr($fecha,3);
            $mes = substr($fecha,0,2);
            if(substr($mes,0,1)==0)
            {
                $mes = substr($mes,1);
            }
            $id_cli = session('id_cli_info');
            $sqldocter = "SELECT * from tipo_documentos t LEFT JOIN documentos d ON t.id=d.id_tipo_doc
            LEFT JOIN documento_archivos da ON d.id_documento=da.id_documento
            LEFT JOIN archivos a ON da.id_archivo=a.id
            WHERE d.id_cli='$id_cli' AND d.id_ter='$id_ter' AND t.id='$id_documento' AND d.mes='$mes' AND d.anio='$anio' AND a.revisado = '1'";
            $doctercerizadas = DB::select($sqldocter);
            return view('dash.doctercer', [ 'doctercerizadas'=>$doctercerizadas]);
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador InfoController, function: infodocumento()');
            return redirect()->route('inicio');
        }
    }

    public function informeForm()
    {
        $images = Storage::files('public/images');
        return view('dash.newinfo',['imagenes'=> $images]);
    }

    public function subImagen(Request $request)
    {
        $validated = $request->validate([
            'foto'=>'required|image',
        ]);
        $foto = $request->file('foto');
        $extension = $foto->extension();
        $name = $foto->getClientOriginalName();
        $path = $foto->storeAs('public/images',$name);
        $size = Storage::size($path);
        if (session()->has('id_cli_newinfo')) {
            # code...
            $id_cli = session('id_cli_newinfo');
            $cliente = Empresa::find($id_cli);
            $nom_cliente = $cliente->nombre;
            $images = Storage::files('public/images');
            $emp = '3';
            return view('dash.newinfo', [ 'emp'=>$emp, 'imagenes'=> $images, 'nom_cliente'=>$nom_cliente]);

	    }
        else {
            # code...
            session()->flash('messaged', 'Error # 3. (CtrlController). Ha ocurrido un error inesperado, la session de usuario ha caducado.');
            return redirect('/dashboard/');
        }
    }

    public function generarInfo(Request $request)
    {
        if (session()->has('id_cli_newinfo')) {
            # code...
            //GENERAR DATOS
            $id = $request->session()->get('id_cli_newinfo');
            $cliente = Empresa::find($id);
            $nom_cliente = $cliente->nombre;
            $fecha =  session()->get('fechanewinfo');
            $anio = substr($fecha,3);
            $mesc = substr($fecha,0,2);
            if(substr($mesc,0,1)==0)
            {
                $mes = substr($mesc,1);
            }
            else {
                # code...
                $mes = $mesc;
            }
            //EMPRESAS TERCERIZADAS DEL CLIENTE
            $sqltercerizadas = "SELECT t.id_ter, t.estado as ESTADO, t.coment_emp as OBSERVACIONES, e.rut as RUT, e.nombre AS NOMBRE, e.razon AS RAZON FROM tercerizas t JOIN empresats e ON t.id_ter=e.id
            WHERE t.anio='$anio' AND t.mes='$mes' AND t.id_cli='$id' order by e.razon";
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

            //VER PDF
            $sqlinformespdf = "SELECT DATE_FORMAT(creacion, '%d/%m/%Y %h:%i') as creacion, nombre_archivo, id_informe
            FROM empresa_informes WHERE id_cli='$id' AND fecha='$anio-$mes-01'";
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
            LEFT OUTER JOIN empresats em ON em.id=ee.id_ter
            LEFT OUTER JOIN tercerizas t ON t.id_cli=em.id_cli AND t.id_ter=em.id
            WHERE ee.id_cli='$id' AND t.mes='$mes' AND t.anio='$anio' AND ISNULL(e.deleted_at) AND ISNULL(em.deleted_at)
            AND ee.subseccion='' AND  (ee.egreso = '0000-00-00' OR ee.egreso >= DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH) )
            AND ee.ingreso <=DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH) AND accion='1' ORDER BY ee.id_ter";
            $cantidadempleados = DB::select($sqlcantidadempleados);
            //CANTIDAD DE EMPLEADOS EGRESADOS
            $sqlcantidadempleadosegre = "SELECT *
            FROM empleado_empresas ee LEFT OUTER JOIN empleado_standbies s ON ee.id_cli=s.id_cli
            AND ee.id_ter=s.id_ter AND ee.subseccion=s.subseccion
            AND s.id_empl=ee.id_empl  AND s.fecha=(SELECT MAX(fecha)
            FROM empleado_standbies s1 WHERE s.id_empl=s1.id_empl
            AND s.id_cli=s1.id_cli AND s.id_ter=s1.id_ter
            AND s.subseccion=s1.subseccion AND fecha <= '$anio-$mes-01')
            LEFT OUTER JOIN empleados e ON  e.id=ee.id_empl
            LEFT OUTER JOIN empresats em ON em.id=ee.id_ter
            LEFT OUTER JOIN tercerizas t ON t.id_cli=em.id_cli AND t.id_ter=em.id
            WHERE ee.id_cli='$id' AND t.mes='$mes' AND t.anio='$anio' AND ISNULL(e.deleted_at) AND ISNULL(em.deleted_at)
            AND ee.subseccion='' AND  ee.egreso != '0000-00-00' and ee.egreso <= LAST_DAY('$anio-$mes-01')/* (ee.egreso != '0000-00-00' OR ee.egreso > DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH) ) */
            AND ee.ingreso <=DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH) AND accion='1' ORDER BY ee.id_ter";
            $cantidadempleadosegre = DB::select($sqlcantidadempleadosegre);
            //LISTA DE CONTROLES
            $sqlliscontrol = "SELECT etc.id_tipo_control, tc.tipo_control, tc.orden, tc.visual
            FROM empresa_tipo_controls etc JOIN tipo_controls tc on tc.id=etc.id_tipo_control
            WHERE etc.id='$id' AND tc.visual!='egresados' and etc.mes='$mes' and etc.anio='$anio' ORDER BY tc.orden";
            $listacontroles = DB::select($sqlliscontrol);
            //LISTA DE CONTROELS EGRESADOS
            $sqlliscontrole = "SELECT etc.id_tipo_control, tc.tipo_control, tc.orden, tc.visual
            FROM empresa_tipo_controls etc JOIN tipo_controls tc on tc.id=etc.id_tipo_control
            WHERE etc.id='$id' and etc.mes='$mes' and etc.anio='$anio' ORDER BY tc.orden";
            $listacontrolees = DB::select($sqlliscontrole);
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
                td.id, td.tipo_documento, td.prioridad, d.estado, d.id as id_doc, d.valor, d.id_cli, d.id_ter, d.mes, d.anio, GROUP_CONCAT(dar.id_archivo) AS ARCHIVO, a.revisado
                FROM tipo_documentos td
                LEFT OUTER JOIN documentos d ON td.id=d.id_tipo_doc AND d.id_cli='$id'
                LEFT JOIN documento_archivos dar ON d.id_documento=dar.id_documento
                LEFT JOIN archivos a ON dar.id_archivo=a.id
                WHERE d.mes='$mes' AND d.anio='$anio'
                GROUP BY td.id, d.id_ter ORDER BY td.prioridad";
            $documentos = DB::select($sqldocumentos);
            $sqldocumentosper = "SELECT id_tipo_doc FROM empresa_tipo_documentos etd WHERE etd.id='$id' AND etd.mes='$mes' AND etd.anio='$anio'";
            $documentosper = DB::select($sqldocumentosper);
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
            WHERE ee.id_cli='$id' AND ISNULL(e.deleted_at)
            AND ee.subseccion='' AND  (ee.egreso = '0000-00-00' OR ee.egreso >= DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH) )
            AND ee.ingreso <=DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH) AND accion='1' ORDER BY ee.id_ter, nombre";
            $sqlempleadosactivos = $sqlempleadosactivos1.''.$sqlempleadosactivos2.''.$sqlempleadosactivos3;
            $empleadosactivos = DB::select($sqlempleadosactivos);
            $countempleadosactivos = sizeof($empleadosactivos);
            //EMPLEADOS EGRESADOS
            $sqlempleadosegresados1 = "SELECT e.id, CONCAT (e.apellido,', ',e.nombre) as nombre, e.ci,
            ee.ingreso, ee.egreso, cargo, DATE_FORMAT('%d/%m/%Y', fecha) AS fecha";
            $sqlempleadosegresados2 = "";
            foreach ($listacontrolees as $listacontrole) {
                # code...
                $sqlempleadosegresados2.=", (SELECT MAX(valor) FROM control_empleados ce
                    WHERE ce.id_cli=ee.id_cli
                    AND ce.id_ter=ee.id_ter
                    AND ce.subseccion=ee.subseccion
                    AND ce.id_empl=ee.id_empl
                    AND id_tipo_control='".$listacontrole->id_tipo_control."'
                    AND mes='$mes'
                    AND anio='$anio'
                    AND ee.id_cli='$id'
                    AND ee.subseccion='' ) AS '".$listacontrole->id_tipo_control."'";
            }
            $sqlempleadosegresados3 = ",
            ee.id_ter, accion
            FROM empleado_empresas ee LEFT OUTER JOIN empleado_standbies s ON ee.id_cli=s.id_cli
            AND ee.id_ter=s.id_ter AND ee.subseccion=s.subseccion
            AND s.id_empl=ee.id_empl  AND s.fecha=(SELECT MAX(fecha)
            FROM empleado_standbies s1 WHERE s.id_empl=s1.id_empl
            AND s.id_cli=s1.id_cli AND s.id_ter=s1.id_ter
            AND s.subseccion=s1.subseccion AND fecha <= '$anio-$mes-01')
            LEFT OUTER JOIN empleados e ON  e.id=ee.id_empl
            WHERE ee.id_cli='$id' AND ISNULL(e.deleted_at)
            AND ee.subseccion='' AND  ee.egreso != '0000-00-00' and ee.egreso <= LAST_DAY('$anio-$mes-01')
            AND ee.ingreso <=DATE_ADD('$anio-$mes-01', INTERVAL 1 MONTH) AND accion='1' ORDER BY ee.id_ter, nombre";
            $sqlempleadosegresados = $sqlempleadosegresados1.''.$sqlempleadosegresados2.''.$sqlempleadosegresados3;
            $empleadosegresados = DB::select($sqlempleadosegresados);
            $countempleadosegresados = sizeof($empleadosegresados);
            $sqlcategorias = "select * from categoria_clientes cc left join relacion_cliente_categorias rcc on
            rcc.id_estado=cc.valor where rcc.id_cliente='$id' and rcc.mes='$mes' and rcc.anio='$anio'";
            $categorias = DB::select($sqlcategorias);

            $sqlcategoriashace_1 = "select * from categoria_clientes cc left join relacion_cliente_categorias rcc on
            rcc.id_estado=cc.valor where rcc.id_cliente='$id' and rcc.mes='$num_mes_1' and rcc.anio='$num_anio_1'";
            $categoriashace_1 = DB::select($sqlcategoriashace_1);

            $sqlcategoriashace_2 = "select * from categoria_clientes cc left join relacion_cliente_categorias rcc on
            rcc.id_estado=cc.valor where rcc.id_cliente='$id' and rcc.mes='$num_mes_2' and rcc.anio='$num_anio_2'";
            $categoriashace_2 = DB::select($sqlcategoriashace_2);

            $sqltercatempresas = "SELECT *, e.razon, cc.estado as descripestado
                                    FROM tercerizas t left outer join empresats e on t.id_ter=e.id
                                    left join categoria_clientes cc on t.estado=cc.valor
                                    WHERE t.estado NOT IN (
                                        SELECT rcc.id_estado
                                        FROM relacion_cliente_categorias rcc where rcc.id_cliente='$id' and rcc.mes='$mes' and rcc.anio='$anio')
                                        and t.id_cli='$id' and t.mes='$mes' and t.anio='$anio'";
            $tercatempresas = DB::select($sqltercatempresas);

            $sqltercatempresashace_1 = "SELECT *, e.razon, cc.estado as descripestado
                                    FROM tercerizas t left outer join empresats e on t.id_ter=e.id
                                    left join categoria_clientes cc on t.estado=cc.valor
                                    WHERE t.estado NOT IN (
                                        SELECT rcc.id_estado
                                        FROM relacion_cliente_categorias rcc where rcc.id_cliente='$id' and rcc.mes='$num_mes_1' and rcc.anio='$num_anio_1')
                                        and t.id_cli='$id' and t.mes='$num_mes_1' and t.anio='$num_anio_1'";
            $tercatempresashace_1 = DB::select($sqltercatempresashace_1);

            $sqltercatempresashace_2 = "SELECT *, e.razon, cc.estado as descripestado
                                    FROM tercerizas t left outer join empresats e on t.id_ter=e.id
                                    left join categoria_clientes cc on t.estado=cc.valor
                                    WHERE t.estado NOT IN (
                                        SELECT rcc.id_estado
                                        FROM relacion_cliente_categorias rcc where rcc.id_cliente='$id' and rcc.mes='$num_mes_2' and rcc.anio='$num_anio_2')
                                        and t.id_cli='$id' and t.mes='$num_mes_2' and t.anio='$num_anio_2'";
            $tercatempresashace_2 = DB::select($sqltercatempresashace_2);
            //FIN GENERAR DATOS
            $tercerempresas = Terceriza::where('id_cli', $id)
                ->where('anio',$anio)
                ->where('mes',$mes)
                ->get();
            $tercerempresas_1 = Terceriza::where('id_cli', $id)
                ->where('anio',$num_anio_1)
                ->where('mes',$num_mes_1)
                ->get();
            $tercerempresas_2 = Terceriza::where('id_cli', $id)
                ->where('anio',$num_anio_2)
                ->where('mes',$num_mes_2)
                ->get();
            if (count($tercatempresas) != 0 || count($tercatempresashace_1) != 0 || count($tercatempresashace_2) != 0 || count($tercerempresas) == 0 || count($tercerempresas_1) == 0 || count($tercerempresas_2) == 0) {
                return view('dash.info', ['tercatempresas'=>$tercatempresas, 'tercatempresashace_1'=>$tercatempresashace_1, 'tercatempresashace_2'=>$tercatempresashace_2, 'nom_cliente'=>$nom_cliente, 'num_mes_1'=>$num_mes_1, 'num_mes_2'=>$num_mes_2, 'mes'=>$mes, 'anio'=>$anio,]);
            } else {
                $faker = Factory::create();
                $informe = new Empresa_informe;
                $images = Storage::files('public/images');
                view()->share('dash/infopdf', ['imagenes'=>$images, 'informespdf'=>$informespdf, 'tercerizadas'=>$tercerizadas, 'documentos'=>$documentos, 'nom_cliente'=>$nom_cliente, 'num_mes_1'=>$num_mes_1, 'num_mes_2'=>$num_mes_2, 'mes'=>$mes, 'anio'=>$anio, 'listacontroles'=>$listacontroles, 'estadoempresas'=>$estadoempresas, 'empleadosactivos'=>$empleadosactivos, 'empleadosegresados'=>$empleadosegresados, 'cantidadempleados'=>$cantidadempleados, 'cantidadempleadosegre'=>$cantidadempleadosegre, 'categorias'=>$categorias, 'categoriashace_1'=>$categoriashace_1, 'categoriashace_2'=>$categoriashace_2,  'documentosper'=>$documentosper]);
                $pdf = PDF::loadView('dash/infopdf', ['imagenes'=>$images, 'informespdf'=>$informespdf, 'tercerizadas'=>$tercerizadas, 'documentos'=>$documentos, 'nom_cliente'=>$nom_cliente, 'num_mes_1'=>$num_mes_1, 'num_mes_2'=>$num_mes_2, 'mes'=>$mes, 'anio'=>$anio, 'listacontroles'=>$listacontroles, 'listacontrolees'=>$listacontrolees, 'estadoempresas'=>$estadoempresas, 'empleadosactivos'=>$empleadosactivos, 'empleadosegresados'=>$empleadosegresados, 'countempleadosegresados'=>$countempleadosegresados, 'countempleadosactivos'=>$countempleadosactivos, 'cantidadempleados'=>$cantidadempleados, 'cantidadempleadosegre'=>$cantidadempleadosegre, 'categorias'=>$categorias, 'categoriashace_1'=>$categoriashace_1, 'categoriashace_2'=>$categoriashace_2, 'documentosper'=>$documentosper]);

                $pdf->setPaper('letter', 'portrait');
                $pdf->set_option('defaultFont', 'Courier');
                $pdf->setOption('dpi', 105);

                $pdf->setOption('isPhpEnabled', true);
                $pdf->setOption('isHtml5ParserEnabled', true);
                $pdf->setOption('isJavascriptEnabled', true);
                $pdf->setOption('isHtml5ParserEnabled', true);

                $content = $pdf->download()->getOriginalContent();
                $nombre = $faker->regexify('[A-Za-z0-9]{20}');
                $nombre_real = $nom_cliente.'_'.$mes.'_'.$anio;
                $periodo = $anio."-".$mesc;
                $fecha =  Carbon::parse($periodo.'-01');
                $mayor = DB::table('empresa_informes')->max('id_informe');
                $numero = '1';
                $mayor_id = $mayor + $numero;
                $informe->nombre_archivo = $nombre;
                $informe->nombre = $nombre_real;
                $informe->id_cli = $id;
                $informe->creacion = Carbon::now();
                $informe->fecha = $fecha;
                $informe->id_informe = $mayor_id;
                $informe->save();
                Storage::disk('public')->put('pdf/'.$nombre.'.pdf', $content);
                Storage::delete($images);
                $date = Carbon::now();
                $id_user = Auth::user()->id;
                $fecha = $date->format('Y-m-d');
                $hora = $date->format('h:i:s');
                $oper = 'REGISTRAR';
                $modulo = 'INFORMES';
                $descrip = 'Se ha creado un Informe nuevo para '. $cliente->nombre.' en el período '.$periodo;
                Security::create( [
                        'id_user' =>  $id_user,
                        'fecha' => $fecha,
                        'hora' => $hora,
                        'operacion' => $oper,
                        'modulo' => $modulo,
                        'descrip' =>  $descrip,
                ]);
                return redirect()->to('/adminfo');
            }
	    }
        else {
            # code...
            session()->flash('messaged', 'Error # 4. (CtrlController). Ha ocurrido un error inesperado, la session de usuario ha caducado.');
            return redirect('/dashboard/');
        }
    }

    public function deleteImg($name)
    {
        $imagen = "public/images/".$name;
        Storage::delete($imagen);
        $images = Storage::files('public/images');
        $emp = '3';
        if (session()->has('id_cli_newinfo')) {
            # code...
            $id_cli = session('id_cli_newinfo');
            $cliente = Empresa::find($id_cli);
            $nom_cliente = $cliente->nombre;
            return view('dash.newinfo', [ 'emp'=>$emp, 'imagenes'=> $images, 'nom_cliente'=>$nom_cliente]);
	    }
        else {
            # code...
            session()->flash('messaged', 'Error # 5. (CtrlController). Ha ocurrido un error inesperado, la session de usuario ha caducado.');
            return redirect('/dashboard/');
        }
    }

    public function deletePdf($name)
    {
            # code...
            $pdf = "public/pdf/".$name.'.pdf';
            Storage::delete($pdf);
            $pdfs = Storage::files('public/pdf');
            $emp = '3';
            $empresainforme = Empresa_informe::where('nombre_archivo', $name)->first();
            $empresacli = Empresa::where('id', $empresainforme->id_cli)->first();
            Empresa_informe::where('nombre_archivo', $name)->delete();
            $date = Carbon::now();
            $id_user = Auth::user()->id;
            $fecha = $date->format('Y-m-d');
            $hora = $date->format('h:i:s');
            $oper = 'DELETE';
            $modulo = 'INFORMES';
            $descrip = 'Se ha eliminado un Informe '.$name.'.pdf, de '.$empresacli->razon;
            Security::create( [
                    'id_user' =>  $id_user,
                    'fecha' => $fecha,
                    'hora' => $hora,
                    'operacion' => $oper,
                    'modulo' => $modulo,
                    'descrip' =>  $descrip,
            ]);
            session()->flash('message', 'Se ha eliminado el informe correctamente.');
            return redirect()->to('/adminfo');
    }

    public function storeforminfopdf(Request $request)
    {
        $request->validate([
            'nuevo_nombre' => 'required|string|max:255'
        ]);

        $informe = Empresa_informe::where('nombre_archivo', $request->nombre_archivo)->firstOrFail();
        $informe->nombre = $request->nuevo_nombre;
        $informe->save();

        return redirect()->back()->with('message', 'Nombre del informe actualizado correctamente.');
    }
}