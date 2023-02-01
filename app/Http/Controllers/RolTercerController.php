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

    public function refresh(Request $request)
    {
        $request->session()->forget('fecha');
        return redirect()->to('/subdocumentos');
    }
}