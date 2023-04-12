<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empresa;
use App\Models\Transaccione;
use App\Models\Archivo;
use App\Models\User;
use App\Models\Terceriza;
use App\Models\Empresat;
use App\Models\Documento;
use App\Models\Documento_archivo;
use App\Models\Tipo_documento;
use App\Models\Empresa_tipo_documento;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DocumentoController extends Controller
{
    //
    public function index(Request $request)
    {
        if ($request->session()->has('id_t')) {
            # code...
            $request->session()->forget('id_t');
        }
        $date = Carbon::now();
        $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
        session(['hoy' => $hoy]);
        $id_user = Auth::user()->id;
        $sqldoc ="SELECT t.id_transaccion, e.nombre AS nombre_empresa, u.name, u.role_id,
        DATE_FORMAT(t.fecha, '%Y/%m/%d %H:%i') AS fecha, e.id FROM transacciones t
        LEFT JOIN users u ON u.id=t.id_usuario LEFT JOIN empresas e ON u.id_empresa=e.id JOIN archivos a ON t.id_transaccion=a.id_transaccion AND a.revisado=0 GROUP BY t.id_transaccion ORDER BY fecha ASC";
        $documentos = DB::select($sqldoc);
        $sqlpermisos = "SELECT * FROM permisos WHERE permisos.id_usuario='$id_user'";
        $permisos = DB::select($sqlpermisos);
        return view('/dash.bandejaent',['documentos'=>$documentos, 'permisos'=>$permisos]);
    }

    public function documentos()
    {
        $sqldoc ="SELECT e.deleted_at, e.id, t.id_transaccion, e.nombre AS nombre_empresa, u.name,
        u.role_id, DATE_FORMAT(t.fecha, '%Y/%m/%d %H:%i') AS fecha
        FROM transacciones t
        LEFT JOIN users u ON u.id=t.id_usuario
        LEFT JOIN empresas e ON u.id_empresa=e.id
        JOIN archivos a ON t.id_transaccion=a.id_transaccion
        WHERE ISNULL(e.deleted_at) AND e.id!='0' AND t.fecha > '2022/01/01'
        GROUP BY t.id_transaccion ORDER BY fecha DESC";
        $documentos = DB::select($sqldoc);
        return view('/dash.documentadmin',['documentos'=>$documentos]);
    }

    public function documentoad($id)
    {
        $id_user = Auth::user()->id;
        $sqldoc ="SELECT a.id, a.extension, d.id_documento, a.nombre_original, a.tamano, e.nombre AS nombre_empresa, d.subseccion, d.mes, d.anio, a.revisado, t.tipo_documento FROM archivos a LEFT JOIN documento_archivos ad ON a.id=ad.id_archivo LEFT JOIN documentos d ON ad.id_documento=d.id_documento LEFT JOIN tipo_documentos t ON d.id_tipo_doc=t.id LEFT JOIN empresas e ON d.id_cli=e.id WHERE id_transaccion='$id' AND a.revisado!='3' GROUP BY a.id";
        $documentos = DB::select($sqldoc);
        $sqlpermisos = "SELECT * FROM permisos WHERE permisos.id_usuario='$id_user'";
        $permisos = DB::select($sqlpermisos);
        return view('/dash.documentosad',['documentos'=>$documentos, 'permisos'=>$permisos]);
    }

    public function documento($id, $id_t)
    {
        $id_user = Auth::user()->id;
        $sqldoc ="SELECT a.id, a.extension, d.id_documento, a.nombre_original, a.tamano, e.nombre AS nombre_empresa, d.subseccion, d.mes, d.anio, a.revisado, t.tipo_documento FROM archivos a LEFT JOIN documento_archivos ad ON a.id=ad.id_archivo LEFT JOIN documentos d ON ad.id_documento=d.id_documento LEFT JOIN tipo_documentos t ON d.id_tipo_doc=t.id LEFT JOIN empresas e ON d.id_cli=e.id WHERE id_transaccion='$id' AND a.revisado!='3' GROUP BY a.id";
        $documentos = DB::select($sqldoc);
        $nom_cliente = $documentos[0]->nombre_empresa;
        $empresa_t = Empresat::where('id', $id_t)->first();
        $empresa = $empresa_t->nombre;
        $sqlpermisos = "SELECT * FROM permisos WHERE permisos.id_usuario='$id_user'";
        $permisos = DB::select($sqlpermisos);
        session(['id_t' => $id_t]);
        return view('/dash.documentos',['documentos'=>$documentos, 'empresa'=>$empresa, 'nom_cliente'=>$nom_cliente, 'permisos'=>$permisos]);
    }

    public function confirmar($id)
    {
        $nombre = Archivo::find($id);
        $id_t =  session()->get('id_t');
        $file = $nombre->id.'.'.$nombre->extension;
        if (Storage::disk('public')->exists($file)) {
            # code...
            DB::table('archivos')
              ->where('id', $id)
              ->update(['revisado' => 1]);
           session()->flash('message', 'Se ha verificado el fichero:'. $nombre->nombre_original);
        }
        else {
            # code...
            session()->flash('messaged', 'Este fichero no existe: '. $nombre->nombre_original);
        }
        return redirect()->to('/documento/'. $nombre->id_transaccion .'/'. $id_t);
    }

    public function confirmarad($id)
    {
        //UPDATE archivos SET revisado=1 WHERE id_archivo=$id_archivo
        $nombre = Archivo::find($id);
        $file = $nombre->id.'.'.$nombre->extension;
        if (Storage::disk('public')->exists($file)) {
            # code...
            DB::table('archivos')
              ->where('id', $id)
              ->update(['revisado' => 1]);
           session()->flash('message', 'Se ha verificado el fichero:'. $nombre->nombre_original);
        }
        else {
            # code...
            session()->flash('messaged', 'Este fichero no existe: '. $nombre->nombre_original);
        }
        return redirect()->to('/documentoad/'. $nombre->id_transaccion);
    }

    public function noconfirmar($id)
    {
        $nombre = Archivo::find($id);
        $id_t =  session()->get('id_t');
        $file = $nombre->id.'.'.$nombre->extension;
        if (Storage::disk('public')->exists($file)) {
            # code...
            //$pathSource = storage_path('app/public/'. $nombre->nombre_original);
           // $pathDestination = storage_path('app/'. $nombre->nombre_original);
            DB::table('archivos')
              ->where('id', $id)
              ->update(['revisado' => 2]);
           // Storage::move($pathSource, $pathDestination);
           session()->flash('message', 'No se ha verificado el fichero:'. $nombre->nombre_original);
        }
        else {
            # code...
            session()->flash('messaged', 'Este fichero no existe: '. $nombre->nombre_original);
        }
        return redirect()->to('/documento/'. $nombre->id_transaccion .'/'. $id_t);
    }

    public function noconfirmarad($id)
    {
        //UPDATE archivos SET revisado=2 WHERE id_archivo=$id_archivo
        $nombre = Archivo::find($id);
        $file = $nombre->id.'.'.$nombre->extension;
        if (Storage::disk('public')->exists($file)) {
            # code...
            //$pathSource = storage_path('app/public/'. $nombre->nombre_original);
           // $pathDestination = storage_path('app/'. $nombre->nombre_original);
            DB::table('archivos')
              ->where('id', $id)
              ->update(['revisado' => 2]);
           // Storage::move($pathSource, $pathDestination);
           session()->flash('message', 'No se ha verificado el fichero:'. $nombre->nombre_original);
        }
        else {
            # code...
            session()->flash('messaged', 'Este fichero no existe: '. $nombre->nombre_original);
        }
        return redirect()->to('/documentoad/'. $nombre->id_transaccion);
    }

    public function eliminarbe($id)
    {
        $nombre = Archivo::find($id);
        $file = $nombre->id.'.'.$nombre->extension;
        $id_t =  session()->get('id_t');
        if (Storage::disk('public')->exists($file)) {
            # code...
            DB::table('archivos')
              ->where('id', $id)
              ->update(['revisado' => 3]);
            Storage::disk('public')->delete($file);
            session()->flash('message', 'Se ha eliminado correctamente el fichero:'. $nombre->nombre_original);
        }
        else {
            # code...
            session()->flash('messaged', 'Este fichero no existe: '. $nombre->nombre_original);
        }
        return redirect()->to('/documento/'. $nombre->id_transaccion .'/'. $id_t);
    }

    public function eliminar($id)
    {
        $nombre = Archivo::find($id);
        $file = $nombre->id.'.'.$nombre->extension;
        if (Storage::disk('public')->exists($file)) {
            # code...
            DB::table('archivos')
              ->where('id', $id)
              ->update(['revisado' => 3]);
            Storage::disk('public')->delete($file);
            session()->flash('message', 'Se ha eliminado correctamente el fichero:'. $nombre->nombre_original);
        }
        else {
            # code...
            session()->flash('messaged', 'Este fichero no existe: '. $nombre->nombre_original);
        }
        return redirect()->to('/documentoad/'. $nombre->id_transaccion);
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

    public function subirDocumentos(Request $request)
    {
        $id_ter=$request->user()->id_empresa;
        $tercerizacion = Terceriza::where('id_ter', $id_ter)->first();
        $empresa = Empresa::find($tercerizacion->id_cli);
        $transaccion =  $request->session()->get('id_transaccion');
        $db_transaccion = Transaccione::firstOrCreate(['id_transaccion'=>$transaccion]);
        $db_transaccion->id_usuario = $request->user()->id;
        $db_transaccion->fecha = Carbon::now();
        $db_transaccion->save();
        $id= $empresa->id;
        $sqldoc ="SELECT tipo_documentos.id as id, tipo_documentos.tipo_documento as documento FROM empresas
        INNER JOIN empresa_tipo_documentos ON empresas.id = empresa_tipo_documentos.id
        INNER JOIN tipo_documentos ON tipo_documentos.id = empresa_tipo_documentos.id_tipo_doc
        WHERE empresas.id = ".$id;
        $tipos = DB::select($sqldoc);
        //return response()->json($tipos);
        return view('/dash.upload',['tipo_docs'=>$tipos]);
    }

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

            if($extension == 'pdf' || $extension == 'xls' ||  $extension == 'xlsx' || $extension == 'jpg')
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

    //Documentaciones
    public function document(Request $request)
    {
        # code...
        /*if ($request->session()->has('fecha')) {
            # code...
            $request->session()->forget('fecha');
            $request->session()->forget('id_cli_control');
            $request->session()->forget('id_ter_control');
        }*/
        $date = Carbon::now();
        $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
        session(['hoy' => $hoy]);
        $data = Empresa::where('tipo', 0)
                ->wherenot('id', 0)
                ->get();
        return view('/dash.document',['empresas'=>$data]);
    }
}