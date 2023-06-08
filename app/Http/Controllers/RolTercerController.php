<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empresa;
use App\Models\Transaccione;
use App\Models\Archivo;
use App\Models\User;
use App\Models\Terceriza;
use App\Models\Documento;
use App\Models\Documento_archivo;
use App\Models\Tipo_documento;
use App\Models\Empresa_tipo_documento;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class RolTercerController extends Controller
{
    //
    public function periodo(Request $request)
    {
        $fecha = $request->input('periodo');
        $anio = substr($fecha,3);
        $mes = substr($fecha,0,2);
        if(substr($mes,0,1)==0)
        {
            $mes = substr($mes,1);
        }
        $user=$request->user();
        $id_ter = $user->id_empresa;
        $tercerizacion = Terceriza::where('id_ter', $id_ter)
            ->where('anio',$anio)
            ->where('mes',$mes)
            ->first();
        if($tercerizacion)
        {
            session(['fecha' => $fecha]);
            return redirect()->to('/subdocumentos');
        }
        return redirect('/subdocumentos')->with('error', 'No hay trabajo planificado para ese Período');
    }
/*
    public function subirDocumentos(Request $request)
    {
        if (auth()->check()) {
            # code...
            if (Auth::user()->role_id == 3) {
                # code...
                $date = Carbon::now();
                $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
                session(['hoy' => $hoy]);
                $id_ter=$request->user()->id_empresa;
                $tercerizacion = Terceriza::where('id_ter', $id_ter)->first();
                $empresa = Empresa::find($tercerizacion->id_cli);
                $transaccion =  $request->session()->get('id_transaccion');
                $db_transaccion = Transaccione::firstOrCreate(['id_transaccion'=>$transaccion]);
                $db_transaccion->id_usuario = $request->user()->id;
                $db_transaccion->fecha= Carbon::now();
                $db_transaccion->save();
                $id= $empresa->id;

                $checkList = [];
                if($request->session()->get('fecha'))
                {
                    $fecha = $request->session()->get('fecha');
                    $anio = substr($fecha,3);
                    $mes = substr($fecha,0,2);
                    if(substr($mes,0,1)==0)
                    {
                        $mes = substr($mes,1);
                    }
                    $sqlcon="SELECT DISTINCT d.id_tipo_doc as tipo_id, t.tipo_documento, d.id_ter FROM tipo_documentos t
                    LEFT JOIN documentos d ON t.id=d.id_tipo_doc
                    AND d.id_cli='$id' AND d.id_ter='$id_ter' AND d.mes='$mes' AND anio='$anio'
                    JOIN empresa_tipo_documentos et ON t.id = et.id_tipo_doc
                    AND et.id ='$id' order by t.id ASC";
                    $checkList = DB::select($sqlcon);
                }

                $sqldoc ="SELECT t.id as id, t.tipo_documento as documento FROM tipo_documentos t
                JOIN empresa_tipo_documentos et ON t.id = et.id_tipo_doc
                AND et.id ='$id' order by t.id ASC";
                $tipos = DB::select($sqldoc);
                //return response()->json($checkList);
                return view('/dash.upload',['tipo_docs'=>$tipos, 'check_list'=>$checkList]);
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
    */
    public function subirDocumentos(Request $request)
    {
        if (auth()->check()) {
            # code...
            if (Auth::user()->role_id == 3) {
                # code...
                $date = Carbon::now();
                $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
                session(['hoy' => $hoy]);
                $id_ter=$request->user()->id_empresa;
                $tercerizacion = Terceriza::where('id_ter', $id_ter)->first();
                $empresa = Empresa::find($tercerizacion->id_cli);
                $id= $empresa->id;
                $checkList = [];
                if($request->session()->get('fecha'))
                {
                    $fecha = $request->session()->get('fecha');
                    $anio = substr($fecha,3);
                    $mes = substr($fecha,0,2);
                    if(substr($mes,0,1)==0)
                    {
                        $mes = substr($mes,1);
                    }
                    $sqlcon="SELECT DISTINCT d.id_tipo_doc as tipo_id, t.tipo_documento, d.id_ter FROM tipo_documentos t
                    LEFT JOIN documentos d ON t.id=d.id_tipo_doc
                    AND d.id_cli='$id' AND d.id_ter='$id_ter' AND d.mes='$mes' AND anio='$anio'
                    JOIN empresa_tipo_documentos et ON t.id = et.id_tipo_doc
                    AND et.id ='$id' order by t.id ASC";
                    $checkList = DB::select($sqlcon);
                }

                $sqldoc ="SELECT t.id as id, t.tipo_documento as documento FROM tipo_documentos t
                JOIN empresa_tipo_documentos et ON t.id = et.id_tipo_doc
                AND et.id ='$id' order by t.id ASC";
                $tipos = DB::select($sqldoc);
                //return response()->json($checkList);
                return view('/dash.upload',['tipo_docs'=>$tipos, 'check_list'=>$checkList]);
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
    /*
    public function store(Request $request)
    {
        $validated = $request->validate([
            'file'=>'required',
            'tip_doc'=>'required',
        ]);
        $file = $request->file('file');
        $transaccion =  $request->session()->get('id_transaccion');
        $extension = $file->extension();
        $name = $file->getClientOriginalName();
        $tipo_id= $request->input('tip_doc');
        $fecha = $request->session()->get('fecha');
        $anio = substr($fecha,3);
        $mes = substr($fecha,0,2);
        if(substr($mes,0,1)==0)
        {
            $mes = substr($mes,1);
        }
        $user=$request->user();
        $id_ter = $user->id_empresa;
        $tercerizacion = Terceriza::where('id_ter', $id_ter)
            ->where('anio',$anio)
            ->where('mes',$mes)
            ->first();
        $tipo_doc = Tipo_documento::find($tipo_id);
            if($tipo_id=="220")
            {
                if ($extension == 'xls' || $extension == 'xlsx' )
                {
                    $cliente = $tercerizacion->id_cli;
                $relacion = Empresa_tipo_documento::where('id',$cliente)
                ->where('id_tipo_doc',$tipo_id)
                ->first();
                if($relacion)
                {
                    $archivo = new Archivo;
                    $documento = new Documento;
                    $doc_archivo = new Documento_archivo;

                    $archivo->extension = $extension;
                    $archivo->nombre_original = $name;
                    $archivo->id_transaccion = $transaccion;
                    $archivo->save();
                    $ar_id = $archivo->id;
                    $org_name = $ar_id.".".$extension;
                    $path = $file->storeAs('public',$org_name);
                    $size = Storage::size($path);
                    $size_format = $size/1024;
                    $archivo->tamano = $size_format."K";
                    $archivo->save();

                    $documento->id_cli = $cliente;
                    $documento->id_ter = $id_ter;
                    $documento->mes = $mes;
                    $documento->anio = $anio;
                    $documento->id_tipo_doc = $tipo_id;
                    $documento->valor = "Pendiente";
                    $documento->save();
                    $documento->id_documento = $documento->id;
                    $documento->save();

                    $doc_archivo->id_documento =  $documento->id;
                    $doc_archivo->id_archivo = $archivo->id;
                    $doc_archivo->save();
                    return redirect('/subdocumentos')->with('success', 'Documento subido con éxito');
                }
                }
            }elseif($extension == 'pdf' || $extension == 'xls' ||  $extension == 'xlsx' || $extension == 'jpg' || $extension == 'png')
            {
                $cliente = $tercerizacion->id_cli;
                $relacion = Empresa_tipo_documento::where('id',$cliente)
                ->where('id_tipo_doc',$tipo_id)
                ->first();
                if($relacion)
                {
                    $archivo = new Archivo;
                    $documento = new Documento;
                    $doc_archivo = new Documento_archivo;

                    $archivo->extension = $extension;
                    $archivo->nombre_original = $name;
                    $archivo->id_transaccion = $transaccion;
                    $archivo->save();
                    $ar_id = $archivo->id;
                    $org_name = $ar_id.".".$extension;
                    $path = $file->storeAs('public',$org_name);
                    $size = Storage::size($path);
                    $size_format = $size/1024;
                    $archivo->tamano = $size_format."K";
                    $archivo->save();

                    $documento->id_cli = $cliente;
                    $documento->id_ter = $id_ter;
                    $documento->mes = $mes;
                    $documento->anio = $anio;
                    $documento->id_tipo_doc = $tipo_id;
                    $documento->valor = "Pendiente";
                    $documento->save();
                    $documento->id_documento = $documento->id;
                    $documento->save();

                    $doc_archivo->id_documento =  $documento->id;
                    $doc_archivo->id_archivo = $archivo->id;
                    $doc_archivo->save();
                    return redirect('/subdocumentos')->with('success', 'Documento subido con éxito');
                }


            }
        return redirect('/subdocumentos')->with('error', 'Error al subir el documento');
    }
    */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'files'=>'required',
            'tip_doc'=>'required',
        ]);

        $transaccion =  $request->session()->get('id_transaccion');
        $tipo_id= $request->input('tip_doc');
        $fecha = $request->session()->get('fecha');
        $anio = substr($fecha,3);
        $mes = substr($fecha,0,2);
        if(substr($mes,0,1)==0)
        {
            $mes = substr($mes,1);
        }
        $user=$request->user();
        $id_ter = $user->id_empresa;
        $tercerizacion = Terceriza::where('id_ter', $id_ter)
            ->where('anio',$anio)
            ->where('mes',$mes)
            ->first();
        $tipo_doc = Tipo_documento::find($tipo_id);
        $cliente = $tercerizacion->id_cli;
        $db_transaccion = Transaccione::firstOrCreate(['id_transaccion'=>$transaccion]);
        $db_transaccion->id_usuario = $request->user()->id;
        $db_transaccion->fecha= Carbon::now();
        $db_transaccion->save();
        $relacion = Empresa_tipo_documento::where('id',$cliente)
        ->where('id_tipo_doc',$tipo_id)
        ->first();

        $files = $request->file('files');
        if ($relacion) {
        foreach($files as $file){
            $extension = $file->extension();
            $name = $file->getClientOriginalName();
                if($extension == 'pdf' || $extension == 'xls' ||  $extension == 'xlsx' || $extension == 'jpg' || $extension == 'zip' || $extension == 'rar')
                {
                    $archivo = new Archivo;

                    $doc_archivo = new Documento_archivo;

                    $archivo->extension = $extension;
                    $archivo->nombre_original = $name;
                    $archivo->id_transaccion = $transaccion;
                    $archivo->save();
                    $ar_id = $archivo->id;
                    $org_name = $ar_id.".".$extension;
                    $path = $file->storeAs('public',$org_name);
                    $size = Storage::size($path);
                    $size_format = $size/1024;
                    $archivo->tamano = $size_format."K";
                    $archivo->save();

                    $documento = Documento::where('id_tipo_doc', $tipo_id)
                    ->where('id_ter', $id_ter)
                    ->where('mes', $mes)
                    ->where('anio', $anio)
                    ->first();
                    if(!$documento){
                    $documento = new Documento;
                    $documento->id_cli = $cliente;
                    $documento->id_ter = $id_ter;
                    $documento->mes = $mes;
                    $documento->anio = $anio;
                    $documento->id_tipo_doc = $tipo_id;
                    $documento->valor = "";
                    $documento->save();
                    $documento->id_documento = $documento->id;
                    $documento->save();
                    }
                    $doc_archivo->id_documento =  $documento->id;
                    $doc_archivo->id_archivo = $archivo->id;
                    $doc_archivo->save();

                } else { return redirect('/subdocumentos')->with('error', 'Tipo de archivo incorrecto');

                 }
            }
            return redirect('/subdocumentos')->with('success', 'Documento subido con éxito');
        }

        return redirect('/subdocumentos')->with('error', 'Error al subir el documento');
    }
    /*
    public function store(Request $request)
    {
        $validated = $request->validate([
            'files'=>'required',
            'tip_doc'=>'required',
        ]);

        $transaccion =  $request->session()->get('id_transaccion');
        $tipo_id= $request->input('tip_doc');
        $fecha = $request->session()->get('fecha');
        $anio = substr($fecha,3);
        $mes = substr($fecha,0,2);
        if(substr($mes,0,1)==0)
        {
            $mes = substr($mes,1);
        }
        $user=$request->user();
        $id_ter = $user->id_empresa;
        $tercerizacion = Terceriza::where('id_ter', $id_ter)
            ->where('anio',$anio)
            ->where('mes',$mes)
            ->first();
        $tipo_doc = Tipo_documento::find($tipo_id);
        $cliente = $tercerizacion->id_cli;
        $relacion = Empresa_tipo_documento::where('id',$cliente)
        ->where('id_tipo_doc',$tipo_id)
        ->first();

        $files = $request->file('files');
        if ($relacion) {
        foreach($files as $file){
            $extension = $file->extension();
            $name = $file->getClientOriginalName();
                if($extension == 'pdf' || $extension == 'xls' ||  $extension == 'xlsx' || $extension == 'jpg')
                {
                    $archivo = new Archivo;
                    $documento = new Documento;
                    $doc_archivo = new Documento_archivo;

                    $archivo->extension = $extension;
                    $archivo->nombre_original = $name;
                    $archivo->id_transaccion = $transaccion;
                    $archivo->save();
                    $ar_id = $archivo->id;
                    $org_name = $ar_id.".".$extension;
                    $path = $file->storeAs('public',$org_name);
                    $size = Storage::size($path);
                    $size_format = $size/1024;
                    $archivo->tamano = $size_format."K";
                    $archivo->save();

                    $documento->id_cli = $cliente;
                    $documento->id_ter = $id_ter;
                    $documento->mes = $mes;
                    $documento->anio = $anio;
                    $documento->id_tipo_doc = $tipo_id;
                    $documento->valor = "Pendiente";
                    $documento->save();
                    $documento->id_documento = $documento->id;
                    $documento->save();

                    $doc_archivo->id_documento =  $documento->id;
                    $doc_archivo->id_archivo = $archivo->id;
                    $doc_archivo->save();

                } else { return redirect('/subdocumentos')->with('error', 'Tipo de archivo incorrecto');

                 }
            }
            return redirect('/subdocumentos')->with('success', 'Documento subido con éxito');
        }

        return redirect('/subdocumentos')->with('error', 'Error al subir el documento');
    }
    */

    public function refresh(Request $request)
    {
        $request->session()->forget('fecha');
        return redirect()->to('/subdocumentos');
    }

    public function ctremperterceriza()
    {
        $id_terceriza = Auth::user()->id_empresa;
        return view('/dash.ctremperterceriza');
    }

    public function periodoconter(Request $request)
    {
        $fecha = $request->input('periodo');
        $anio = substr($fecha,3);
        $mes = substr($fecha,0,2);
        if(substr($mes,0,1)==0)
        {
            $mes = substr($mes,1);
        }
        //$user=$request->user();
        $id_ter = Auth::user()->id_empresa;
        $tercerizacion = Terceriza::where('id_ter', $id_ter)
            ->where('anio',$anio)
            ->where('mes',$mes)
            ->first();
        if($tercerizacion)
        {
            session(['fechater' => $fecha]);
            return redirect()->to('/tercempltercer/' .$id_ter);
        }
        session()->flash('messaged', 'Este Período no tiene informes para mostrar');
        return view('/dash.ctremperterceriza');
    }

    public function tercempl($id_ter)
    {
        session(['id_ter_control' => $id_ter]);
        $fecha =  session()->get('fechater');
        $anio = substr($fecha,3);
        $mes = substr($fecha,0,2);
        if(substr($mes,0,1)==0)
        {
            $mes = substr($mes,1);
        }
        $id_ter = Auth::user()->id_empresa;

        $sqlter = "SELECT e.id AS id, rut, razon, nombre, usuario, clave, tipo, t.estado, subseccion, coment_emp, nro_poliza FROM empresas e, tercerizas t WHERE e.id='$id_ter' AND e.id=t.id_ter AND subseccion='' AND mes='$mes' AND anio='$anio'";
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

        AND ee.id_ter='$id_ter'
        AND (ee.subseccion='' OR ee.subseccion=NULL)
        ORDER BY nombre, e.ci";
        $empleadosegre = DB::select($sqlempledosegre);
        return view('/dash.ctremperterceriza', ['tercerempleados'=>$terempl, 'empleados'=>$empleados, 'empleadosegre'=>$empleadosegre]);
    }

    public function documenter()
    {
        $id_user = Auth::user()->id;
        $sqldoc ="SELECT t.id_transaccion, e.nombre AS nombre_empresa, u.name,
        u.role_id, DATE_FORMAT(t.fecha, '%Y/%m/%d %H:%i') AS fecha,
        u.id_empresa, u.id as id_user FROM transacciones t LEFT JOIN users u ON u.id=t.id_usuario
        LEFT JOIN empresas e ON u.id_empresa=e.id JOIN archivos a ON t.id_transaccion=a.id_transaccion
        WHERE u.id='$id_user'
        GROUP BY t.id_transaccion ORDER BY fecha ASC";
        $documentos = DB::select($sqldoc);
        $sqlpermisos = "SELECT * FROM permisos WHERE permisos.id_usuario='$id_user'";
        $permisos = DB::select($sqlpermisos);
        return view('/dash.documentercer',['documentos'=>$documentos, 'permisos'=>$permisos]);
    }

    public function documento($id)
    {
        if (session()->has('fechater')) {
            # code...
            session()->forget('fechater');
        }
        $sqldoc ="SELECT a.id, a.extension, d.id_documento, a.nombre_original, a.tamano, e.nombre AS nombre_empresa, d.subseccion, d.mes, d.anio, a.revisado, t.tipo_documento FROM archivos a LEFT JOIN documento_archivos ad ON a.id=ad.id_archivo LEFT JOIN documentos d ON ad.id_documento=d.id_documento LEFT JOIN tipo_documentos t ON d.id_tipo_doc=t.id LEFT JOIN empresas e ON d.id_cli=e.id WHERE id_transaccion='$id' AND a.revisado < '2' GROUP BY a.id";
        $documentos = DB::select($sqldoc);
        $id_user = Auth::user()->id;
        $sqlpermisos = "SELECT * FROM permisos WHERE permisos.id_usuario='$id_user'";
        $permisos = DB::select($sqlpermisos);
        return view('/dash.documentosempter',['documentos'=>$documentos, 'permisos'=>$permisos]);
    }
}