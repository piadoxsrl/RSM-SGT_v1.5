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
        $sqldoc ="SELECT t.id_transaccion, e.nombre AS nombre_empresa, e.razon AS razon_empresa, u.name, u.role_id,
        DATE_FORMAT(t.fecha, '%Y/%m/%d %H:%i') AS fecha, e.id FROM transacciones t
        LEFT JOIN users u ON u.id=t.id_usuario LEFT JOIN empresas e ON u.id_empresa=e.id JOIN archivos a ON t.id_transaccion=a.id_transaccion AND a.revisado=0 GROUP BY t.id_transaccion ORDER BY fecha ASC";
        $documentos = DB::select($sqldoc);
        $sqlpermisos = "SELECT * FROM permisos WHERE permisos.id_usuario='$id_user'";
        $permisos = DB::select($sqlpermisos);
        return view('/dash.bandejaent',['documentos'=>$documentos, 'permisos'=>$permisos]);
    }

    public function documentos()
    {
        $sqldoc ="SELECT e.deleted_at, e.id, t.id_transaccion, e.nombre AS nombre_empresa, u.name, e.razon AS razon_empresa,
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
        $sqldoc ="SELECT a.id, a.extension, d.id_documento, a.nombre_original, a.tamano, e.nombre AS nombre_empresa, e.razon AS razon_empresa, d.subseccion, d.mes, d.anio, a.revisado, t.tipo_documento FROM archivos a LEFT JOIN documento_archivos ad ON a.id=ad.id_archivo LEFT JOIN documentos d ON ad.id_documento=d.id_documento LEFT JOIN tipo_documentos t ON d.id_tipo_doc=t.id LEFT JOIN empresas e ON d.id_cli=e.id WHERE id_transaccion='$id' AND a.revisado!='3' GROUP BY a.id";
        $documentos = DB::select($sqldoc);
        $sqlpermisos = "SELECT * FROM permisos WHERE permisos.id_usuario='$id_user'";
        $permisos = DB::select($sqlpermisos);
        return view('/dash.documentosad',['documentos'=>$documentos, 'permisos'=>$permisos]);
    }

    public function documento($id, $id_t)
    {
        $id_user = Auth::user()->id;
        $sqldoc ="SELECT a.id, a.extension, d.id_documento, a.nombre_original, a.tamano, e.nombre AS nombre_empresa, e.razon AS razon_empresa, d.subseccion, d.mes, d.anio, a.revisado, t.tipo_documento FROM archivos a LEFT JOIN documento_archivos ad ON a.id=ad.id_archivo LEFT JOIN documentos d ON ad.id_documento=d.id_documento LEFT JOIN tipo_documentos t ON d.id_tipo_doc=t.id LEFT JOIN empresas e ON d.id_cli=e.id WHERE id_transaccion='$id' AND a.revisado!='3' GROUP BY a.id";
        $documentos = DB::select($sqldoc);
        $nom_cliente = $documentos[0]->razon_empresa;
        $empresa_t = Empresat::where('id', $id_t)->first();
        $empresa = $empresa_t->razon;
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
        if ($request->session()->has('fechadocum')) {
            # code...
            $request->session()->forget('fechadocum');
            $request->session()->forget('id_cli_docum');
            $request->session()->forget('id_ter_docum');
        }
        $date = Carbon::now();
        $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
        session(['hoy' => $hoy]);
        $data = Empresa::where('tipo', 0)
                ->wherenot('id', 0)
                ->get();
        return view('/dash.document',['empresas'=>$data]);
    }

    public function documempter($id)
    {
        session(['id_cli_docum' => $id]);
        $fecha =  session()->get('fechadocum');
        $anio = substr($fecha,3);
        $mes = substr($fecha,0,2);
        if(substr($mes,0,1)==0)
        {
            $mes = substr($mes,1);
        }
        $sqlempter = "SELECT * FROM empresas e WHERE id IN (SELECT id_ter FROM tercerizas WHERE id_cli = '$id' AND anio='$anio' AND mes='$mes') ORDER BY razon";
        $empresas = DB::select($sqlempter);
        $cliente = Empresa::find($id);
        $nom_cliente = $cliente->nombre;
        return view('/dash.documempter',['empresas'=>$empresas, 'nom_cliente'=>$nom_cliente, 'mes'=>$mes, 'anio'=>$anio]);

    }

    public function periododoc(Request $request)
    {
        $fecha = $request->input('periodo');
        $anio = substr($fecha,3);
        $mes = substr($fecha,0,2);
        if(substr($mes,0,1)==0)
        {
            $mes = substr($mes,1);
        }
        //$user=$request->user();
        $id_cli = $request->session()->get('id_cli_docum');
        $tercerizacion = Terceriza::where('id_cli', $id_cli)
            ->where('anio',$anio)
            ->where('mes',$mes)
            ->first();
        if($tercerizacion)
        {
            session(['fechadocum' => $fecha]);
            return redirect()->to('/documempter/'. $id_cli);
        }
        return redirect('/documempter/'. $id_cli)->with('error', 'No hay trabajo planificado para ese Período');
    }

    public function tercdoc($id_ter)
    {
        # code...
        session(['id_ter_docum' => $id_ter]);
        $fecha =  session()->get('fechadocum');
        $anio = substr($fecha,3);
        $mes = substr($fecha,0,2);
        if(substr($mes,0,1)==0)
        {
            $mes = substr($mes,1);
        }
        $id_cli = session()->get('id_cli_docum');
        $cliente = Empresa::find($id_cli);
        $nom_cliente = $cliente->razon;
        $tercerizada = Empresat::find($id_ter);
        $nom_ter = $tercerizada->razon;

        $sqldocum = "SELECT d.id_documento, d.id_cli, d.id_ter, d.mes, d.anio, d.id_tipo_doc, t.id, t.tipo_documento, IFNULL(d.valor, ' - ') AS valor
        FROM tipo_documentos t
        LEFT OUTER JOIN documentos d ON t.id = d.id_tipo_doc
        AND d.id_cli='$id_cli'
        AND d.id_ter='$id_ter'
        AND d.mes='$mes' AND d.anio='$anio'
        WHERE t.id IN (SELECT id_tipo_doc FROM empresa_tipo_documentos WHERE id='$id_cli')";
        $docum = DB::select($sqldocum);
        $sqlarchivos = "SELECT d.id_documento, d.id_cli, d.id_ter, d.mes, d.anio, d.id_tipo_doc, t.id, t.tipo_documento, IFNULL(d.valor, ' - ') AS valor,
        d.created_at, a.id as idarchivo, a.id_transaccion, a.nombre_original, a.extension
        FROM tipo_documentos t
        LEFT OUTER JOIN documentos d ON t.id = d.id_tipo_doc
        JOIN documento_archivos da ON da.id_documento=d.id_documento
        JOIN archivos a ON a.id=da.id_archivo
        AND d.id_cli='$id_cli'
        AND d.id_ter='$id_ter'
        AND d.mes='$mes' AND d.anio='$anio'
        AND a.revisado='1'
        WHERE t.id IN (SELECT id_tipo_doc FROM empresa_tipo_documentos WHERE id='$id_cli')
        GROUP BY d.id_tipo_doc";
        $archivos = DB::select($sqlarchivos);
        return view('/dash.tercdoc', ['nom_cliente'=>$nom_cliente, 'nom_ter'=>$nom_ter, 'id_ter'=>$id_ter, 'id_cli'=>$id_cli, 'mes'=>$mes, 'anio'=>$anio, 'documentos'=>$docum, 'archivos'=>$archivos]);
    }

    public function archivoview($id_tipo_doc)
    {
        $fecha =  session()->get('fechadocum');
        $anio = substr($fecha,3);
        $mes = substr($fecha,0,2);
        if(substr($mes,0,1)==0)
        {
            $mes = substr($mes,1);
        }
        $id_cli = session()->get('id_cli_docum');
        $id_ter = session()->get('id_ter_docum');
        $cliente = Empresa::find($id_cli);
        $nom_cliente = $cliente->nombre;
        $tercerizada = Empresat::find($id_ter);
        $nom_ter = $tercerizada->nombre;
        $sqlarchivos = "SELECT a.id, a.id_transaccion, a.nombre_original, a.extension FROM archivos a LEFT OUTER JOIN documento_archivos da ON a.id=da.id_archivo
        LEFT OUTER JOIN documentos d ON da.id_documento=d.id_documento WHERE d.id_cli='$id_cli' AND d.id_ter='$id_ter' AND d.anio='$anio' AND d.mes='$mes' AND d.id_tipo_doc='$id_tipo_doc' AND a.revisado='1'";
        $archivos = DB::select($sqlarchivos);
        return view('/dash.tercdocview', ['nom_cliente'=>$nom_cliente, 'nom_ter'=>$nom_ter, 'id_ter'=>$id_ter, 'id_cli'=>$id_cli, 'mes'=>$mes, 'anio'=>$anio, 'archivos'=>$archivos]);
    }

    public function storeformdocument(Request $request)
    {
        # code...
        $input = $request->all();
        $mes = $request->mes;
        $anio = $request->anio;
        $id_cli = $request->id_cli;
        $id_ter = $request->id_ter;
        $input['comentario'] = $request->input('comentario');
        $input['id_documento'] = $request->input('id_documento');
        $input['id_tipo_doc'] = $request->input('id_tipo_doc');

        //Insertar documento de Empresa
        $comentarios=$request->input('comentario');
        $id_documentos=$request->input('id_documento');
        $id_tipo_docs=$request->input('id_tipo_doc');
        for ($i=0; $i < count($id_documentos); $i++) {

            Documento::where('id_tipo_doc', $id_tipo_docs[$i])
                ->where('id_documento', $id_documentos[$i])
                ->where('id_cli', $id_cli)
                ->where('id_ter', $id_ter)
                ->where('mes', $mes)
                ->where('anio', $anio)
                ->update(['valor' => $comentarios[$i]]);
        }
        session()->flash('messagecont', 'Se ha introducido Notificaciones de Documentos');
        return redirect()->to('/tercdoc/'. $id_ter);
    }


}
