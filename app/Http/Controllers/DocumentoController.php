<?php

namespace App\Http\Controllers;

use App\Mail\MessageExceptionSystem;
use Illuminate\Http\Request;
use App\Models\Empresa;
use App\Models\Transaccione;
use App\Models\Archivo;
use App\Models\Terceriza;
use App\Models\Empresat;
use App\Models\Documento;
use App\Models\Documento_archivo;
use App\Models\Empleado_empresa;
use App\Models\Tipo_documento;
use App\Models\Empresa_tipo_documento;
use App\Models\Security;
use Illuminate\Mail\SentMessage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class DocumentoController extends Controller
{

    public function index(Request $request)
    {
        if (auth()->check()) {

            if ($request->session()->has('id_t')) {

                $request->session()->forget('id_t');
            }
            $date = Carbon::now();
            $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
            session(['hoy' => $hoy]);
            $id_user = Auth::user()->id;
            try{
                DB::beginTransaction();
                $sqldoc ="SELECT t.id_transaccion, e.nombre AS nombre_empresa, e.razon AS razon_empresa, u.name,
                    DATE_FORMAT(t.fecha, '%Y/%m/%d %H:%i') AS fecha, e.id FROM transacciones t
                    LEFT JOIN users u ON u.id=t.id_usuario LEFT JOIN empresas e ON u.id_empresa=e.id JOIN archivos a ON t.id_transaccion=a.id_transaccion AND a.revisado=0 GROUP BY t.id_transaccion ORDER BY fecha ASC";
                $documentos = DB::select($sqldoc);
                DB::commit();
                /* Transaction successful. */
                return view('dash.bandejaent',['documentos'=>$documentos]);
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 1: (DocumentoControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 1: (DocumentoControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 1: (DocumentoControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
        } else {
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DocumentoController, function: index()');
            return redirect()->route('inicio');
        }
    }

    public function documento($id, $id_t)
    {
        if (auth()->check()) {

            try{
                DB::beginTransaction();
                $id_user = Auth::user()->id;
                $sqldoc ="SELECT a.id, a.extension, d.id_documento, a.nombre_original, a.tamano, e.nombre AS nombre_empresa, e.razon AS razon_empresa, d.subseccion, d.mes, d.anio, a.revisado, t.tipo_documento FROM archivos a LEFT JOIN documento_archivos ad ON a.id=ad.id_archivo LEFT JOIN documentos d ON ad.id_documento=d.id_documento LEFT JOIN tipo_documentos t ON d.id_tipo_doc=t.id LEFT JOIN empresas e ON d.id_cli=e.id WHERE id_transaccion='$id' AND a.revisado!='3' GROUP BY a.id";
                $documentos = DB::select($sqldoc);
                $nom_cliente = $documentos[0]->razon_empresa;
                $empresa_t = Empresat::where('id', $id_t)->first();
                if (is_null($empresa_t)) {

                    $empresa = '_';
                }
                else {

                    $empresa = $empresa_t->razon;
                }
                session(['id_t' => $id_t]);
                DB::commit();
                /* Transaction successful. */
                return view('dash.documentos',['documentos'=>$documentos, 'empresa'=>$empresa, 'nom_cliente'=>$nom_cliente]);
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 2: (DocumentoControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 2: (DocumentoControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 2: (DocumentoControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
        } else {

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DocumentoController, function: documento()');
            return redirect()->route('inicio');

        }
    }

    public function documentos()
    {
        if (auth()->check()) {

            try{
                DB::beginTransaction();
                $sqldoc ="SELECT e.deleted_at, e.id, t.id_transaccion, e.nombre AS nombre_empresa, u.name, e.razon AS razon_empresa,
                    DATE_FORMAT(t.fecha, '%Y/%m/%d %H:%i') AS fecha
                    FROM transacciones t
                    LEFT JOIN users u ON u.id=t.id_usuario
                    LEFT JOIN empresas e ON u.id_empresa=e.id
                    JOIN archivos a ON t.id_transaccion=a.id_transaccion
                    WHERE ISNULL(e.deleted_at) AND e.id!='0' AND t.fecha > '2022/01/01'
                    GROUP BY t.id_transaccion ORDER BY fecha DESC";
                $documentos = DB::select($sqldoc);
                DB::commit();
                /* Transaction successful. */
                return view('dash.documentadmin',['documentos'=>$documentos]);
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 3: (DocumentoControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 3: (DocumentoControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 3: (DocumentoControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
        } else {

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DocumentoController, function: documentos()');
            return redirect()->route('inicio');

        }
    }

    public function documentoad($id)
    {
        if (auth()->check()) {

            try{
                DB::beginTransaction();
                $id_user = Auth::user()->id;
                $sqldoc ="SELECT a.id, a.extension, d.id_documento, a.nombre_original, a.tamano, e.nombre AS nombre_empresa, e.razon AS razon_empresa, d.subseccion, d.mes, d.anio, a.revisado, t.tipo_documento FROM archivos a LEFT JOIN documento_archivos ad ON a.id=ad.id_archivo LEFT JOIN documentos d ON ad.id_documento=d.id_documento LEFT JOIN tipo_documentos t ON d.id_tipo_doc=t.id LEFT JOIN empresas e ON d.id_cli=e.id WHERE id_transaccion='$id' AND a.revisado!='3' GROUP BY a.id";
                $documentos = DB::select($sqldoc);
                DB::commit();
                /* Transaction successful. */
                return view('dash.documentosad',['documentos'=>$documentos]);
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 4: (DocumentoControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 4: (DocumentoControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 4: (DocumentoControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
        } else {

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DocumentoController, function: documentoad()');
            return redirect()->route('inicio');

        }

    }

    public function confirmarad($id)
    {
        if (auth()->check()) {

            $nombre = Archivo::find($id);
            $file = $nombre->id.'.'.$nombre->extension;
            if (Storage::disk('public')->exists($file)) {

                try{
                    DB::beginTransaction();
                    DB::table('archivos')
                        ->where('id', $id)
                        ->update(['revisado' => 1]);
                    $date = Carbon::now();
                    $id_user = Auth::user()->id;
                    $fecha = $date->format('Y-m-d');
                    $hora = $date->format('h:i:s');
                    $oper = 'UPDATE';
                    $modulo = 'DOCUMENTOS';
                    $descrip = 'Se ha verificado el Documento '.$nombre->nombre_original;
                    Security::create( [
                        'id_user' =>  $id_user,
                        'fecha' => $fecha,
                        'hora' => $hora,
                        'operacion' => $oper,
                        'modulo' => $modulo,
                        'descrip' =>  $descrip,
                    ]);
                    session()->flash('message', 'Se ha verificado el fichero:'. $nombre->nombre_original);
                    DB::commit();
                    /* Transaction successful. */
                    Log::info('Se ha verificado el Documento '.$nombre->nombre_original,
                    [
                        'módulo' => 'DOCUMENTOS',
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
                }
                catch(\Illuminate\Database\QueryException $e)
                {
                    DB::rollback();
                    Log::error('Error # 5: (DocumentoControlller). Ha ocurrido un error inesperado.',
                    [
                        'error' => $e->getMessage(),
                        'code' =>  $e->getCode(),
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
                    session()->flash('messaged', 'Error # 5: (DocumentoControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                    $dataexception = array(
                        'code'      =>  $e->getCode(),
                        'error'      =>  'Error # 5: (DocumentoControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                        'message'   =>   $e->getMessage()
                    );
                    $emailexception = 'regis.cacerest@gmail.com';
                    Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                    return redirect('/dashboard');
                    /* Transaction failed. */
                }

            }
            else {

                session()->flash('messaged', 'Este fichero no existe: '. $nombre->nombre_original);
            }
            return redirect()->to('/documentoad/'. $nombre->id_transaccion);
        } else {

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DocumentoController, function: confirmarad()');
            return redirect()->route('inicio');

        }
    }

    public function noconfirmarad($id)
    {
        if (auth()->check()) {

            $nombre = Archivo::find($id);
            $file = $nombre->id.'.'.$nombre->extension;
            if (Storage::disk('public')->exists($file)) {

                try{
                    DB::beginTransaction();
                    DB::table('archivos')
                        ->where('id', $id)
                        ->update(['revisado' => 2]);
                    $date = Carbon::now();
                    $id_user = Auth::user()->id;
                    $fecha = $date->format('Y-m-d');
                    $hora = $date->format('h:i:s');
                    $oper = 'UPDATE';
                    $modulo = 'DOCUMENTOS';
                    $descrip = 'No se ha verificado el Documento '.$nombre->nombre_original;
                    Security::create( [
                        'id_user' =>  $id_user,
                        'fecha' => $fecha,
                        'hora' => $hora,
                        'operacion' => $oper,
                        'modulo' => $modulo,
                        'descrip' =>  $descrip,
                    ]);
                    session()->flash('message', 'No se ha verificado el fichero:'. $nombre->nombre_original);
                    DB::commit();
                    /* Transaction successful. */
                    Log::info('No se ha verificado el Documento '.$nombre->nombre_original,
                    [
                        'módulo' => 'DOCUMENTOS',
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
                }
                catch(\Illuminate\Database\QueryException $e)
                {
                    DB::rollback();
                    Log::error('Error # 6: (DocumentoControlller). Ha ocurrido un error inesperado.',
                    [
                        'error' => $e->getMessage(),
                        'code' =>  $e->getCode(),
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
                    session()->flash('messaged', 'Error # 6: (DocumentoControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                    $dataexception = array(
                        'code'      =>  $e->getCode(),
                        'error'      =>  'Error # 6: (DocumentoControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                        'message'   =>   $e->getMessage()
                    );
                    $emailexception = 'regis.cacerest@gmail.com';
                    Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                    return redirect('/dashboard');
                    /* Transaction failed. */
                }
            }
            else {

                session()->flash('messaged', 'Este fichero no existe: '. $nombre->nombre_original);
            }
            return redirect()->to('/documentoad/'. $nombre->id_transaccion);
        } else {

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DocumentoController, function: noconfirmarad()');
            return redirect()->route('inicio');

        }
    }

    public function eliminar($id)
    {
        if (auth()->check()) {

            $nombre = Archivo::find($id);
            $file = $nombre->id.'.'.$nombre->extension;
            if (Storage::disk('public')->exists($file)) {

                try{
                    DB::beginTransaction();
                    DB::table('archivos')
                        ->where('id', $id)
                        ->update(['revisado' => 3]);
                    Storage::disk('public')->delete($file);
                    $date = Carbon::now();
                    $id_user = Auth::user()->id;
                    $fecha = $date->format('Y-m-d');
                    $hora = $date->format('h:i:s');
                    $oper = 'DELETE';
                    $modulo = 'DOCUMENTOS';
                    $descrip = 'Se ha eliminado el Documento '.$nombre->nombre_original;
                    Security::create( [
                        'id_user' =>  $id_user,
                        'fecha' => $fecha,
                        'hora' => $hora,
                        'operacion' => $oper,
                        'modulo' => $modulo,
                        'descrip' =>  $descrip,
                    ]);
                    session()->flash('message', 'Se ha eliminado correctamente el fichero:'. $nombre->nombre_original);
                    DB::commit();
                    /* Transaction successful. */
                    Log::info('Se ha eliminado el Documento '.$nombre->nombre_original,
                    [
                        'módulo' => 'DOCUMENTOS',
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
                }
                catch(\Illuminate\Database\QueryException $e)
                {
                    DB::rollback();
                    Log::error('Error # 7: (DocumentoControlller). Ha ocurrido un error inesperado.',
                    [
                        'error' => $e->getMessage(),
                        'code' =>  $e->getCode(),
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
                    session()->flash('messaged', 'Error # 7: (DocumentoControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                    $dataexception = array(
                        'code'      =>  $e->getCode(),
                        'error'      =>  'Error # 7: (DocumentoControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                        'message'   =>   $e->getMessage()
                    );
                    $emailexception = 'regis.cacerest@gmail.com';
                    Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                    return redirect('/dashboard');
                    /* Transaction failed. */
                }
            }
            else {

                session()->flash('messaged', 'Este fichero no existe: '. $nombre->nombre_original);
            }
            return redirect()->to('/documentoad/'. $nombre->id_transaccion);
        } else {

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DocumentoController, function: eliminar()');
            return redirect()->route('inicio');

        }
    }

    public function confirmar($id)
    {
        if (auth()->check()) {

            $nombre = Archivo::find($id);
            $id_t =  session()->get('id_t');
            $file = $nombre->id.'.'.$nombre->extension;
            if (Storage::disk('public')->exists($file)) {

                try{
                    DB::beginTransaction();
                    DB::table('archivos')
                        ->where('id', $id)
                        ->update(['revisado' => 1]);
                    session()->flash('message', 'Se ha verificado el fichero:'. $nombre->nombre_original);
                    $date = Carbon::now();
                    $id_user = Auth::user()->id;
                    $fecha = $date->format('Y-m-d');
                    $hora = $date->format('h:i:s');
                    $oper = 'UPDATE';
                    $modulo = 'DOCUMENTOS';
                    $descrip = 'Se ha verificado el Documento '.$nombre->nombre_original;
                    Security::create( [
                        'id_user' =>  $id_user,
                        'fecha' => $fecha,
                        'hora' => $hora,
                        'operacion' => $oper,
                        'modulo' => $modulo,
                        'descrip' =>  $descrip,
                    ]);
                    DB::commit();
                    /* Transaction successful. */
                    Log::info('Se ha verificado el Documento '.$nombre->nombre_original,
                    [
                        'módulo' => 'DOCUMENTOS',
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
                }
                catch(\Illuminate\Database\QueryException $e)
                {
                    DB::rollback();
                    Log::error('Error # 8: (DocumentoControlller). Ha ocurrido un error inesperado.',
                    [
                        'error' => $e->getMessage(),
                        'code' =>  $e->getCode(),
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
                    session()->flash('messaged', 'Error # 8: (DocumentoControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                    $dataexception = array(
                        'code'      =>  $e->getCode(),
                        'error'      =>  'Error # 8: (DocumentoControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                        'message'   =>   $e->getMessage()
                    );
                    $emailexception = 'regis.cacerest@gmail.com';
                    Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                    return redirect('/dashboard');
                    /* Transaction failed. */
                }
            }
            else {

                session()->flash('messaged', 'Este fichero no existe: '. $nombre->nombre_original);
            }
            return redirect()->to('/documento/'. $nombre->id_transaccion .'/'. $id_t);
        } else {

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DocumentoController, function: confirmar()');
            return redirect()->route('inicio');

        }
    }

    public function noconfirmar($id)
    {
        if (auth()->check()) {

            $nombre = Archivo::find($id);
            $id_t =  session()->get('id_t');
            $file = $nombre->id.'.'.$nombre->extension;
            if (Storage::disk('public')->exists($file)) {

                try{
                    DB::beginTransaction();
                    DB::table('archivos')
                    ->where('id', $id)
                    ->update(['revisado' => 2]);
                    session()->flash('message', 'No se ha verificado el fichero:'. $nombre->nombre_original);
                    $date = Carbon::now();
                    $id_user = Auth::user()->id;
                    $fecha = $date->format('Y-m-d');
                    $hora = $date->format('h:i:s');
                    $oper = 'UPDATE';
                    $modulo = 'DOCUMENTOS';
                    $descrip = 'No se ha verificado el Documento '.$nombre->nombre_original;
                    Security::create( [
                            'id_user' =>  $id_user,
                            'fecha' => $fecha,
                            'hora' => $hora,
                            'operacion' => $oper,
                            'modulo' => $modulo,
                            'descrip' =>  $descrip,
                    ]);
                    DB::commit();
                    /* Transaction successful. */
                    Log::info('No se ha verificado el Documento '.$nombre->nombre_original,
                    [
                        'módulo' => 'DOCUMENTOS',
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
                }
                catch(\Illuminate\Database\QueryException $e)
                {
                    DB::rollback();
                    Log::error('Error # 9: (DocumentoControlller). Ha ocurrido un error inesperado.',
                    [
                        'error' => $e->getMessage(),
                        'code' =>  $e->getCode(),
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
                    session()->flash('messaged', 'Error # 9: (DocumentoControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                    $dataexception = array(
                        'code'      =>  $e->getCode(),
                        'error'      =>  'Error # 9: (DocumentoControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                        'message'   =>   $e->getMessage()
                    );
                    $emailexception = 'regis.cacerest@gmail.com';
                    Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                    return redirect('/dashboard');
                    /* Transaction failed. */
                }
            }
            else {

                session()->flash('messaged', 'Este fichero no existe: '. $nombre->nombre_original);
            }
            return redirect()->to('/documento/'. $nombre->id_transaccion .'/'. $id_t);
        } else {

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DocumentoController, function: noconfirmar()');
            return redirect()->route('inicio');

        }
    }

    public function eliminarbe($id)
    {
        if (auth()->check()) {

            $nombre = Archivo::find($id);
            $file = $nombre->id.'.'.$nombre->extension;
            $id_t =  session()->get('id_t');
            if (Storage::disk('public')->exists($file)) {

                try{
                    DB::beginTransaction();
                    DB::table('archivos')
                        ->where('id', $id)
                        ->update(['revisado' => 3]);
                    Storage::disk('public')->delete($file);
                    session()->flash('message', 'Se ha eliminado correctamente el fichero:'. $nombre->nombre_original);
                    $date = Carbon::now();
                    $id_user = Auth::user()->id;
                    $fecha = $date->format('Y-m-d');
                    $hora = $date->format('h:i:s');
                    $oper = 'DELETE';
                    $modulo = 'DOCUMENTOS';
                    $descrip = 'Se ha eliminado el Documento '.$nombre->nombre_original;
                    Security::create( [
                        'id_user' =>  $id_user,
                        'fecha' => $fecha,
                        'hora' => $hora,
                        'operacion' => $oper,
                        'modulo' => $modulo,
                        'descrip' =>  $descrip,
                    ]);
                    DB::commit();
                    /* Transaction successful. */
                    Log::info('Se ha eliminado el Documento '.$nombre->nombre_original,
                    [
                        'módulo' => 'DOCUMENTOS',
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
                }
                catch(\Illuminate\Database\QueryException $e)
                {
                    DB::rollback();
                    Log::error('Error # 10: (DocumentoControlller). Ha ocurrido un error inesperado.',
                    [
                        'error' => $e->getMessage(),
                        'code' =>  $e->getCode(),
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
                    Log::error('Error # 10: (DocumentoControlller). Ha ocurrido un error inesperado.',
                    [
                        'error' => $e->getMessage(),
                        'code' =>  $e->getCode(),
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
                    session()->flash('messaged', 'Error # 10: (DocumentoControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                    $dataexception = array(
                        'code'      =>  $e->getCode(),
                        'error'      =>  'Error # 10: (DocumentoControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                        'message'   =>   $e->getMessage()
                    );
                    $emailexception = 'regis.cacerest@gmail.com';
                    Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                    return redirect('/dashboard');
                    /* Transaction failed. */
                }
            }
            else {

                session()->flash('messaged', 'Este fichero no existe: '. $nombre->nombre_original);
            }
            return redirect()->to('/documento/'. $nombre->id_transaccion .'/'. $id_t);
        } else {

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DocumentoController, function: eliminarbe()');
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
        return view('dash.upload',['tipo_docs'=>$tipos]);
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

    public function document(Request $request)
    {

        if (auth()->check()) {

            if ($request->session()->has('fechadocum')) {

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
            return view('dash.document',['empresas'=>$data]);
        } else {

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DocumentoController, function: document()');
            return redirect()->route('inicio');

        }
    }

    public function documempter($id)
    {
        if (auth()->check()) {

            session(['id_cli_docum' => $id]);
            $fecha =  session()->get('fechadocum');
            $anio = substr($fecha,3);
            $mes = substr($fecha,0,2);
            if(substr($mes,0,1)==0)
            {
                $mes = substr($mes,1);
            }
            $sqlempter = "SELECT * FROM empresas e WHERE e.id IN (SELECT id_ter FROM tercerizas WHERE id_cli = '$id' AND anio='$anio' AND mes='$mes') AND e.deleted_at IS NULL ORDER BY razon";
            $empresas = DB::select($sqlempter);
            $cliente = Empresa::find($id);
            $nom_cliente = $cliente->nombre;
            return view('dash.documempter',['empresas'=>$empresas, 'nom_cliente'=>$nom_cliente, 'mes'=>$mes, 'anio'=>$anio]);
        } else {

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DocumentoController, function: documempter()');
            return redirect()->route('inicio');

        }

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
        $user=$request->user();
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
        if (auth()->check()) {
            session(['id_ter_docum' => $id_ter]);
            $fecha =  session()->get('fechadocum');
            $anio = substr($fecha,3);
            $mes = substr($fecha,0,2);
            if(substr($mes,0,1)==0)
            {
                $mes = substr($mes,1);
            }
            if (session()->has('id_cli_docum')) {
                $id_cli = session()->get('id_cli_docum');
                $cliente = Empresa::find($id_cli);
                $nom_cliente = $cliente->razon;
                $tercerizada = Empresat::find($id_ter);
                $nom_ter = $tercerizada->razon;
                $sqldocum = "SELECT d.id as iddoc, d.id_documento, d.id_cli, d.id_ter, d.mes, d.anio, d.id_tipo_doc, t.id as idtipo, t.tipo_documento, t.prioridad, d.estado, IFNULL(d.valor, ' - ') AS valor
                FROM tipo_documentos t
                LEFT OUTER JOIN documentos d ON t.id = d.id_tipo_doc
                AND d.id_cli='$id_cli'
                AND d.id_ter='$id_ter'
                AND d.mes='$mes' AND d.anio='$anio'
                WHERE t.id IN (SELECT id_tipo_doc FROM empresa_tipo_documentos WHERE id='$id_cli' and mes='$mes' and anio='$anio') order by t.prioridad ASC";
                $docum = DB::select($sqldocum);
                $sqlarchivos = "SELECT d.id_documento, t.prioridad, d.id_cli, d.id_ter, e.razon, e.fecha_bps, e.fecha_dgi, d.mes, d.anio, d.id_tipo_doc, t.id, t.tipo_documento, IFNULL(d.valor, ' - ') AS valor,
                d.created_at, a.id as idarchivo, a.id_transaccion, a.nombre_original, a.extension
                FROM tipo_documentos t
                LEFT OUTER JOIN documentos d ON t.id = d.id_tipo_doc
                JOIN documento_archivos da ON da.id_documento=d.id_documento
                JOIN archivos a ON a.id=da.id_archivo
                JOIN empresas e ON d.id_ter=e.id
                AND d.id_cli='$id_cli'
                AND d.id_ter='$id_ter'
                AND d.mes='$mes' AND d.anio='$anio'
                AND a.revisado='1'
                WHERE t.id IN (SELECT id_tipo_doc FROM empresa_tipo_documentos WHERE id='$id_cli' and mes='$mes' and anio='$anio')
                GROUP BY d.id_tipo_doc ORDER BY t.prioridad ASC";
                $fechadocum = $anio.'-'.str_pad($mes, 2, "0", STR_PAD_LEFT).'-28';
                $archivos = DB::select($sqlarchivos);
                $fecempresa = Empresa::find($id_ter);
                $fecha_bps = $fecempresa->fecha_bps;
                $fecha_dgi = $fecempresa->fecha_dgi;
                return view('dash.tercdoc', ['fechadocum'=>$fechadocum, 'fecha_bps'=>$fecha_bps, 'fecha_dgi'=>$fecha_dgi, 'nom_cliente'=>$nom_cliente, 'nom_ter'=>$nom_ter, 'id_ter'=>$id_ter, 'id_cli'=>$id_cli, 'mes'=>$mes, 'anio'=>$anio, 'documentos'=>$docum, 'archivos'=>$archivos]);
            }
            else {
                session()->flash('messaged', 'Error # 11: (DocumentoControlller). Ha ocurrido un error inesperado, su sesión de usuario ha caducado.');
                return redirect()->route('dashboard');
            }
        } else {
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DocumentoController, function: tercdoc()');
            return redirect()->route('inicio');
        }
    }

    public function archivoview($id_tipo_doc)
    {
        if (auth()->check()) {

            $fecha =  session()->get('fechadocum');
            $anio = substr($fecha,3);
            $mes = substr($fecha,0,2);
            if(substr($mes,0,1)==0)
            {
                $mes = substr($mes,1);
            }
            if (session()->has('id_cli_docum')) {

                $id_cli = session()->get('id_cli_docum');
                $id_ter = session()->get('id_ter_docum');
                $cliente = Empresa::find($id_cli);
                $nom_cliente = $cliente->nombre;
                $tercerizada = Empresat::find($id_ter);
                $nom_ter = $tercerizada->razon;
                $sqlarchivos = "SELECT a.id, a.id_transaccion, a.nombre_original, a.extension FROM archivos a LEFT OUTER JOIN documento_archivos da ON a.id=da.id_archivo
                LEFT OUTER JOIN documentos d ON da.id_documento=d.id_documento WHERE d.id_cli='$id_cli' AND d.id_ter='$id_ter' AND d.anio='$anio' AND d.mes='$mes' AND d.id_tipo_doc='$id_tipo_doc' AND a.revisado='1'";
                $archivos = DB::select($sqlarchivos);
                return view('dash.tercdocview', ['nom_cliente'=>$nom_cliente, 'nom_ter'=>$nom_ter, 'id_ter'=>$id_ter, 'id_cli'=>$id_cli, 'mes'=>$mes, 'anio'=>$anio, 'archivos'=>$archivos]);
            }
            else {

                session()->flash('messaged', 'Error # 12: (DocumentoControlller). Ha ocurrido un error inesperado, su sesión de usuario ha caducado.');
                return redirect('/dashboard/');
            }
        } else {

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DocumentoController, function: archivoview()');
            return redirect()->route('inicio');

        }
    }

    public function storeformdocument(Request $request)
    {

        $input = $request->all();
        $mes = $request->mes;
        $anio = $request->anio;
        $id_cli = $request->id_cli;
        $id_ter = $request->id_ter;
        $input['comentario'] = $request->input('comentario');
        $input['id_documento'] = $request->input('id_documento');
        $input['id_tipo_doc'] = $request->input('id_tipo_doc');
        $input['estado'] = $request->input('estado');
        $comentarios=$request->input('comentario');
        $id_documentos=$request->input('id_documento');
        $id_tipo_docs=$request->input('id_tipo_doc');
        $estados=$request->input('estado');
        $idtipos=$request->input('idtipo');
        for ($i=0; $i < count($idtipos); $i++) {

            $document = Documento::where('id_tipo_doc', $id_tipo_docs[$i])
                ->where('id_cli', $id_cli)
                ->where('id_ter', $id_ter)
                ->where('mes', $mes)
                ->where('anio', $anio)
                ->first();
            if ($document) {

                Documento::where('id_tipo_doc', $id_tipo_docs[$i])
                ->where('id_documento', $id_documentos[$i])
                ->where('id_cli', $id_cli)
                ->where('id_ter', $id_ter)
                ->where('mes', $mes)
                ->where('anio', $anio)
                ->update([
                    'valor' => $comentarios[$i],
                    'estado' => $estados[$i]
                ]);
            }
            else {
                Documento::create([
                    'id_tipo_doc' => $idtipos[$i],
                    'id_cli' => $id_cli,
                    'id_ter' => $id_ter,
                    'mes' => $mes,
                    'anio' => $anio,
                    'valor' => $comentarios[$i],
                    'estado' => $estados[$i]
                ]);
                $document = Documento::where('id_tipo_doc', $idtipos[$i])
                    ->where('id_cli', $id_cli)
                    ->where('id_ter', $id_ter)
                    ->where('mes', $mes)
                    ->where('anio', $anio)
                    ->first();
                if ($document) {

                    Documento::where('id_tipo_doc', $idtipos[$i])
                        ->where('id_cli', $id_cli)
                        ->where('id_ter', $id_ter)
                        ->where('mes', $mes)
                        ->where('anio', $anio)
                        ->update(['id_documento' => $document->id]);
                }
            }
        }
        $empresa = Empresat::where('id', $id_ter)->first();
        $date = Carbon::now();
        $id_user = Auth::user()->id;
        $fecha = $date->format('Y-m-d');
        $hora = $date->format('h:i:s');
        $oper = 'UPDATE';
        $modulo = 'DOCUMENTOS';
        $descrip = 'Se han actualizado el Control de Documentos de la Empresa '.$empresa->razon;
        Security::create( [
                'id_user' =>  $id_user,
                'fecha' => $fecha,
                'hora' => $hora,
                'operacion' => $oper,
                'modulo' => $modulo,
                'descrip' =>  $descrip,
        ]);
        Log::info('Se han actualizado el Control de Documentos de la Empresa '.$empresa->razon,
                    [
                        'módulo' => 'DOCUMENTOS',
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
        session()->flash('messagecont', 'Se ha introducido Notificaciones de Documentos');
        return redirect()->to('/tercdoc/'. $id_ter);
    }

    public function bpsvencimiento(Request $request)
    {

        if (auth()->check()) {

            $input = $request->all();
            $fecha = Carbon::parse($request->fecha);
            if ($request->estado) {

                $fechavenc = null;
                $id_cli = $request->id_cli;
                $id_ter = $request->id_ter;
                Empresa::where('id', $id_ter)
                        ->update(['fecha_bps' => $fechavenc]);
            }
            else{
                $fechavenc = $fecha->format('Y-m-d');
                $id_cli = $request->id_cli;
                $id_ter = $request->id_ter;
                Empresa::where('id', $id_ter)
                        ->update(['fecha_bps' => $fechavenc]);
            }
            return redirect()->to('/tercdoc/'. $id_ter);
        } else {

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DocumentoController, function: bpsvencimiento()');
            return redirect()->route('inicio');

        }
    }

    public function dgivencimiento(Request $request)
    {

        if (auth()->check()) {

            $input = $request->all();
            $fecha = Carbon::parse($request->fecha);
            if ($request->estado) {

                $fechavenc = null;
                $id_cli = $request->id_cli;
                $id_ter = $request->id_ter;
                Empresa::where('id', $id_ter)
                        ->update(['fecha_dgi' => $fechavenc]);
            }
            else {

                $fechavenc = $fecha->format('Y-m-d');
                $id_cli = $request->id_cli;
                $id_ter = $request->id_ter;
                Empresa::where('id', $id_ter)
                        ->update(['fecha_dgi' => $fechavenc]);
            }
            return redirect()->to('/tercdoc/'. $id_ter);
        } else {

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DocumentoController, function: dgivencimiento()');
            return redirect()->route('inicio');

        }
    }

    public function empleadosvencim($id_cli, $id_ter, $id_tipo_doc)
    {
        if (auth()->check()) {
            $cliente = Empresa::find($id_cli);
            $nom_cliente = $cliente->razon;
            $tercerizada = Empresat::find($id_ter);
            $nom_ter = $tercerizada->razon;
            $date = Carbon::now();
            $date = $date->format('Y-m-d');
            $fecha =  session()->get('fechadocum');
            $anio = substr($fecha,3);
            $mes = substr($fecha,0,2);
            if(substr($mes,0,1)==0)
            {
                $mes = substr($mes,1);
            }
            $accion = 1;
            $egreso = '0000-00-00';
            $fechaanalisis = $anio.'-'.$mes.'-01';
            $fechadocum = $anio.'-'.str_pad($mes, 2, "0", STR_PAD_LEFT).'-01';

            $data = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                        ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                        ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                        ->where('empleado_empresas.id_cli',$id_cli)
                        ->where('empleado_empresas.id_ter',$id_ter)
                        ->where('empleado_standbies.fecha', $fechaanalisis)
                        ->where('empleado_standbies.accion', $accion)
                        ->where('empleado_empresas.egreso', $egreso)
                        ->orderby('empleados.id')
                        ->get();
            $tipo_doc = Tipo_documento::find($id_tipo_doc);
            if ($id_tipo_doc == 229) {
                $tipo = $tipo_doc->tipo_documento;
                $id_tipo = $id_tipo_doc;
                $datafalta = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                        ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                        ->where('empleado_empresas.id_cli',$id_cli)
                        ->where('empleado_empresas.id_ter',$id_ter)
                        ->where('fecha_altabps', null)
                        ->where('empleado_standbies.fecha', $fechaanalisis)
                        ->where('empleado_standbies.accion', $accion)
                        ->orderby('empleados.id')
                        ->get()
                        ->count();
                $datavigente = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                        ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                        ->where('empleado_empresas.id_cli',$id_cli)
                        ->where('empleado_empresas.id_ter',$id_ter)
                        ->where('fecha_altabps', '>', $fechadocum)
                        ->where('empleado_standbies.fecha', $fechaanalisis)
                        ->where('empleado_standbies.accion', $accion)
                        ->orderby('empleados.id')
                        ->get()
                        ->count();
                $datavencido = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                        ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                        ->where('empleado_empresas.id_cli',$id_cli)
                        ->where('empleado_empresas.id_ter',$id_ter)
                        ->where('fecha_altabps', '<', $fechadocum)
                        ->where('empleado_standbies.fecha', $fechaanalisis)
                        ->where('empleado_standbies.accion', $accion)
                        ->orderby('empleados.id')
                        ->get()
                        ->count();
                return view('dash.tercdoctipo', ['empleados'=>$data, 'fechadocum'=>$fechadocum, 'datavigente'=>$datavigente,'datavencido'=>$datavencido, 'datafalta'=>$datafalta, 'tipo'=>$tipo, 'nom_cliente'=>$nom_cliente, 'nom_ter'=>$nom_ter, 'id_ter'=>$id_ter, 'id_cli'=>$id_cli, 'id_tipo'=>$id_tipo]);
            }
            elseif ($id_tipo_doc == 232) {
                $tipo = $tipo_doc->tipo_documento;
                $id_tipo = $id_tipo_doc;
                $datafalta = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                        ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                        ->where('empleado_empresas.id_cli',$id_cli)
                        ->where('empleado_empresas.id_ter',$id_ter)
                        ->where('fecha_csalud', null)
                        ->where('empleado_standbies.fecha', $fechaanalisis)
                        ->where('empleado_standbies.accion', $accion)
                        ->orderby('empleados.id')
                        ->get()
                        ->count();
                $datavigente = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                        ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                        ->where('empleado_empresas.id_cli',$id_cli)
                        ->where('empleado_empresas.id_ter',$id_ter)
                        ->where('fecha_csalud', '>', $fechadocum)
                        ->where('empleado_standbies.fecha', $fechaanalisis)
                        ->where('empleado_standbies.accion', $accion)
                        ->orderby('empleados.id')
                        ->get()
                        ->count();
                $datavencido = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                        ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                        ->where('empleado_empresas.id_cli',$id_cli)
                        ->where('empleado_empresas.id_ter',$id_ter)
                        ->where('fecha_csalud', '<', $fechadocum)
                        ->where('empleado_standbies.fecha', $fechaanalisis)
                        ->where('empleado_standbies.accion', $accion)
                        ->orderby('empleados.id')
                        ->get()
                        ->count();
                return view('dash.tercdoctipo', ['empleados'=>$data, 'fechadocum'=>$fechadocum, 'datavigente'=>$datavigente,'datavencido'=>$datavencido, 'datafalta'=>$datafalta, 'tipo'=>$tipo, 'nom_cliente'=>$nom_cliente, 'nom_ter'=>$nom_ter, 'id_ter'=>$id_ter, 'id_cli'=>$id_cli, 'id_tipo'=>$id_tipo]);
            }
            elseif ($id_tipo_doc == 233) {

                $tipo = $tipo_doc->tipo_documento;
                $id_tipo = $id_tipo_doc;
                $datafalta = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                        ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                        ->where('empleado_empresas.id_cli',$id_cli)
                        ->where('empleado_empresas.id_ter',$id_ter)
                        ->where('fecha_didentidad', null)
                        ->where('empleado_standbies.fecha', $fechaanalisis)
                        ->where('empleado_standbies.accion', $accion)
                        ->orderby('empleados.id')
                        ->get()
                        ->count();
                $datavigente = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                        ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                        ->where('empleado_empresas.id_cli',$id_cli)
                        ->where('empleado_empresas.id_ter',$id_ter)
                        ->where('fecha_didentidad', '>', $fechadocum)
                        ->where('empleado_standbies.fecha', $fechaanalisis)
                        ->where('empleado_standbies.accion', $accion)
                        ->orderby('empleados.id')
                        ->get()
                        ->count();
                $datavencido = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                        ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                        ->where('empleado_empresas.id_cli',$id_cli)
                        ->where('empleado_empresas.id_ter',$id_ter)
                        ->where('fecha_didentidad', '<', $fechadocum)
                        ->where('empleado_standbies.fecha', $fechaanalisis)
                        ->where('empleado_standbies.accion', $accion)
                        ->orderby('empleados.id')
                        ->get()
                        ->count();
                return view('dash.tercdoctipo', ['empleados'=>$data, 'fechadocum'=>$fechadocum, 'datavigente'=>$datavigente,'datavencido'=>$datavencido, 'datafalta'=>$datafalta, 'tipo'=>$tipo, 'nom_cliente'=>$nom_cliente, 'nom_ter'=>$nom_ter, 'id_ter'=>$id_ter, 'id_cli'=>$id_cli, 'id_tipo'=>$id_tipo]);
            }
            elseif ($id_tipo_doc == 236) {
                $tipo = $tipo_doc->tipo_documento;
                $id_tipo = $id_tipo_doc;
                $datafalta = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                        ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                        ->where('empleado_empresas.id_cli',$id_cli)
                        ->where('empleado_empresas.id_ter',$id_ter)
                        ->where('fecha_cbconducta', null)
                        ->where('empleado_standbies.fecha', $fechaanalisis)
                        ->where('empleado_standbies.accion', $accion)
                        ->orderby('empleados.id')
                        ->get()
                        ->count();
                $datavigente = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                        ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                        ->where('empleado_empresas.id_cli',$id_cli)
                        ->where('empleado_empresas.id_ter',$id_ter)
                        ->where('fecha_cbconducta', '>', $fechadocum)
                        ->where('empleado_standbies.fecha', $fechaanalisis)
                        ->where('empleado_standbies.accion', $accion)
                        ->orderby('empleados.id')
                        ->get()
                        ->count();
                $datavencido = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                        ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                        ->where('empleado_empresas.id_cli',$id_cli)
                        ->where('empleado_empresas.id_ter',$id_ter)
                        ->where('fecha_cbconducta', '<', $fechadocum)
                        ->where('empleado_standbies.fecha', $fechaanalisis)
                        ->where('empleado_standbies.accion', $accion)
                        ->orderby('empleados.id')
                        ->get()
                        ->count();
                return view('dash.tercdoctipo', ['empleados'=>$data, 'fechadocum'=>$fechadocum, 'datavigente'=>$datavigente,'datavencido'=>$datavencido, 'datafalta'=>$datafalta, 'tipo'=>$tipo, 'nom_cliente'=>$nom_cliente, 'nom_ter'=>$nom_ter, 'id_ter'=>$id_ter, 'id_cli'=>$id_cli, 'id_tipo'=>$id_tipo]);
            }
            elseif ($id_tipo_doc == 245) {
                $tipo = $tipo_doc->tipo_documento;
                $id_tipo = $id_tipo_doc;
                $datafalta = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                        ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                        ->where('empleado_empresas.id_cli',$id_cli)
                        ->where('empleado_empresas.id_ter',$id_ter)
                        ->where('fecha_lconducir', null)
                        ->where('empleado_standbies.fecha', $fechaanalisis)
                        ->where('empleado_standbies.accion', $accion)
                        ->orderby('empleados.id')
                        ->get()
                        ->count();
                $datavigente = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                        ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                        ->where('empleado_empresas.id_cli',$id_cli)
                        ->where('empleado_empresas.id_ter',$id_ter)
                        ->where('fecha_lconducir', '>', $fechadocum)
                        ->where('empleado_standbies.fecha', $fechaanalisis)
                        ->where('empleado_standbies.accion', $accion)
                        ->orderby('empleados.id')
                        ->get()
                        ->count();
                $datavencido = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                        ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                        ->where('empleado_empresas.id_cli',$id_cli)
                        ->where('empleado_empresas.id_ter',$id_ter)
                        ->where('fecha_lconducir', '<', $fechadocum)
                        ->where('empleado_standbies.fecha', $fechaanalisis)
                        ->where('empleado_standbies.accion', $accion)
                        ->orderby('empleados.id')
                        ->get()
                        ->count();
                return view('dash.tercdoctipo', ['empleados'=>$data, 'fechadocum'=>$fechadocum, 'datavigente'=>$datavigente,'datavencido'=>$datavencido, 'datafalta'=>$datafalta, 'tipo'=>$tipo, 'nom_cliente'=>$nom_cliente, 'nom_ter'=>$nom_ter, 'id_ter'=>$id_ter, 'id_cli'=>$id_cli, 'id_tipo'=>$id_tipo]);
            }
            elseif ($id_tipo_doc == 246) {
                $tipo = $tipo_doc->tipo_documento;
                $id_tipo = $id_tipo_doc;
                $datafalta = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                        ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                        ->where('empleado_empresas.id_cli',$id_cli)
                        ->where('empleado_empresas.id_ter',$id_ter)
                        ->where('fecha_dparentesco', null)
                        ->where('empleado_standbies.fecha', $fechaanalisis)
                        ->where('empleado_standbies.accion', $accion)
                        ->orderby('empleados.id')
                        ->get()
                        ->count();
                $datavigente = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                        ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                        ->where('empleado_empresas.id_cli',$id_cli)
                        ->where('empleado_empresas.id_ter',$id_ter)
                        ->where('fecha_dparentesco', '>', $fechadocum)
                        ->where('empleado_standbies.fecha', $fechaanalisis)
                        ->where('empleado_standbies.accion', $accion)
                        ->orderby('empleados.id')
                        ->get()
                        ->count();
                $datavencido = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                        ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                        ->where('empleado_empresas.id_cli',$id_cli)
                        ->where('empleado_empresas.id_ter',$id_ter)
                        ->where('fecha_dparentesco', '<', $fechadocum)
                        ->where('empleado_standbies.fecha', $fechaanalisis)
                        ->where('empleado_standbies.accion', $accion)
                        ->orderby('empleados.id')
                        ->get()
                        ->count();
                return view('dash.tercdoctipo', ['empleados'=>$data, 'fechadocum'=>$fechadocum, 'datavigente'=>$datavigente,'datavencido'=>$datavencido, 'datafalta'=>$datafalta, 'tipo'=>$tipo, 'nom_cliente'=>$nom_cliente, 'nom_ter'=>$nom_ter, 'id_ter'=>$id_ter, 'id_cli'=>$id_cli, 'id_tipo'=>$id_tipo]);
            }
            elseif ($id_tipo_doc == 247) {
                $tipo = $tipo_doc->tipo_documento;
                $id_tipo = $id_tipo_doc;
                $datafalta = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                        ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                        ->where('empleado_empresas.id_cli',$id_cli)
                        ->where('empleado_empresas.id_ter',$id_ter)
                        ->where('fecha_fingreso', null)
                        ->where('empleado_standbies.fecha', $fechaanalisis)
                        ->where('empleado_standbies.accion', $accion)
                        ->orderby('empleados.id')
                        ->get()
                        ->count();
                $datavigente = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                        ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                        ->where('empleado_empresas.id_cli',$id_cli)
                        ->where('empleado_empresas.id_ter',$id_ter)
                        ->where('fecha_fingreso', '>', $fechadocum)
                        ->where('empleado_standbies.fecha', $fechaanalisis)
                        ->where('empleado_standbies.accion', $accion)
                        ->orderby('empleados.id')
                        ->get()
                        ->count();
                $datavencido = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                        ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                        ->where('empleado_empresas.id_cli',$id_cli)
                        ->where('empleado_empresas.id_ter',$id_ter)
                        ->where('fecha_fingreso', '<', $fechadocum)
                        ->where('empleado_standbies.fecha', $fechaanalisis)
                        ->where('empleado_standbies.accion', $accion)
                        ->orderby('empleados.id')
                        ->get()
                        ->count();
                return view('dash.tercdoctipo', ['empleados'=>$data, 'fechadocum'=>$fechadocum, 'datavigente'=>$datavigente,'datavencido'=>$datavencido, 'datafalta'=>$datafalta, 'tipo'=>$tipo, 'nom_cliente'=>$nom_cliente, 'nom_ter'=>$nom_ter, 'id_ter'=>$id_ter, 'id_cli'=>$id_cli, 'id_tipo'=>$id_tipo]);
            }
            else {
                $tipo = $tipo_doc->tipo_documento;
                $id_tipo = $id_tipo_doc;
                $datafalta = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                        ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                        ->where('empleado_empresas.id_cli',$id_cli)
                        ->where('empleado_empresas.id_ter',$id_ter)
                        ->where('fecha_cmanipulacion', null)
                        ->where('empleado_standbies.fecha', $fechaanalisis)
                        ->where('empleado_standbies.accion', $accion)
                        ->orderby('empleados.id')
                        ->get()
                        ->count();
                $datavigente = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                        ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                        ->where('empleado_empresas.id_cli',$id_cli)
                        ->where('empleado_empresas.id_ter',$id_ter)
                        ->where('fecha_cmanipulacion', '>', $fechadocum)
                        ->where('empleado_standbies.fecha', $fechaanalisis)
                        ->where('empleado_standbies.accion', $accion)
                        ->orderby('empleados.id')
                        ->get()
                        ->count();
                $datavencido = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                        ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                        ->where('empleado_empresas.id_cli',$id_cli)
                        ->where('empleado_empresas.id_ter',$id_ter)
                        ->where('fecha_cmanipulacion', '<', $fechadocum)
                        ->where('empleado_standbies.fecha', $fechaanalisis)
                        ->where('empleado_standbies.accion', $accion)
                        ->orderby('empleados.id')
                        ->get()
                        ->count();
                return view('dash.tercdoctipo', ['empleados'=>$data, 'fechadocum'=>$fechadocum, 'datavigente'=>$datavigente,'datavencido'=>$datavencido, 'datafalta'=>$datafalta, 'tipo'=>$tipo, 'nom_cliente'=>$nom_cliente, 'nom_ter'=>$nom_ter, 'id_ter'=>$id_ter, 'id_cli'=>$id_cli, 'id_tipo'=>$id_tipo]);
            }
        } else {
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador DocumentoController, function: empleadosvencim()');
            return redirect()->route('inicio');
        }
    }

    public function storeformvencim(Request $request)
    {

        $input = $request->all();
        $id_cli = $request->id_cli;
        $id_ter = $request->id_ter;
        $tipo = $request->tipo;
        $id_tipo = $request->id_tipo;
        $date = Carbon::now();
        $date = $date->format('Y-m-d');
        $tipo_doc = Tipo_documento::find($id_tipo);
        if ($id_tipo == 229) {
            $input['fecha'] = $request->input('fecha');
            $input['id_empl'] = $request->input('id_empl');
            $input['estado'] = $request->input('estado');
            $fecha=$request->input('fecha');
            $id_empl=$request->input('id_empl');
            $estado = $request->input('estado');

            for ($i=0; $i < count($id_empl); $i++) {
                if ($fecha[$i] == '') {

                    if (in_array($id_empl[$i], $estado ?? [])) {

                        $fechavenc = null;
                        Empleado_empresa::where('id_empl', $id_empl[$i])
                            ->where('id_cli', $id_cli)
                            ->where('id_ter', $id_ter)
                            ->update(['fecha_altabps' => $fechavenc]);
                    }
                }else {

                    Empleado_empresa::where('id_empl', $id_empl[$i])
                    ->where('id_cli', $id_cli)
                    ->where('id_ter', $id_ter)
                    ->update(['fecha_altabps' => $fecha[$i]]);
                }
            }
        }
        elseif ($id_tipo == 232) {

            $input['fecha'] = $request->input('fecha');
            $input['id_empl'] = $request->input('id_empl');
            $input['estado'] = $request->input('estado');
            $fecha=$request->input('fecha');
            $id_empl=$request->input('id_empl');
            $estado = $request->input('estado');
            for ($i=0; $i < count($id_empl); $i++) {
                if ($fecha[$i] == '') {

                    if (in_array($id_empl[$i], $estado ?? [])) {

                        $fechavenc = null;
                        Empleado_empresa::where('id_empl', $id_empl[$i])
                            ->where('id_cli', $id_cli)
                            ->where('id_ter', $id_ter)
                            ->update(['fecha_csalud' => $fechavenc]);
                    }
                }else {

                    Empleado_empresa::where('id_empl', $id_empl[$i])
                        ->where('id_cli', $id_cli)
                        ->where('id_ter', $id_ter)
                        ->update(['fecha_csalud' => $fecha[$i]]);
                }
            }
        }
        elseif ($id_tipo == 233) {

            $input['fecha'] = $request->input('fecha');
            $input['id_empl'] = $request->input('id_empl');
            $input['estado'] = $request->input('estado');
            $fecha=$request->input('fecha');
            $id_empl=$request->input('id_empl');
            $estado = $request->input('estado');
            for ($i=0; $i < count($id_empl); $i++) {
                if ($fecha[$i] == '') {

                    if (in_array($id_empl[$i], $estado ?? [])) {

                        $fechavenc = null;
                        Empleado_empresa::where('id_empl', $id_empl[$i])
                            ->where('id_cli', $id_cli)
                            ->where('id_ter', $id_ter)
                            ->update(['fecha_didentidad' => $fechavenc]);
                    }
                }
                else {

                    Empleado_empresa::where('id_empl', $id_empl[$i])
                    ->where('id_cli', $id_cli)
                    ->where('id_ter', $id_ter)
                    ->update(['fecha_didentidad' => $fecha[$i]]);
                }
            }
        }
        elseif ($id_tipo == 236) {

            $input['fecha'] = $request->input('fecha');
            $input['id_empl'] = $request->input('id_empl');
            $input['estado'] = $request->input('estado');
            $fecha=$request->input('fecha');
            $id_empl=$request->input('id_empl');
            $estado = $request->input('estado');
            for ($i=0; $i < count($id_empl); $i++) {
                if ($fecha[$i] == '') {

                    if (in_array($id_empl[$i], $estado ?? [])) {

                        $fechavenc = null;
                        Empleado_empresa::where('id_empl', $id_empl[$i])
                            ->where('id_cli', $id_cli)
                            ->where('id_ter', $id_ter)
                            ->update(['fecha_cbconducta' => $fechavenc]);
                    }
                }
                else {

                    Empleado_empresa::where('id_empl', $id_empl[$i])
                    ->where('id_cli', $id_cli)
                    ->where('id_ter', $id_ter)
                    ->update(['fecha_cbconducta' => $fecha[$i]]);
                }
            }
        }
        else {

            $input['fecha'] = $request->input('fecha');
            $input['id_empl'] = $request->input('id_empl');
            $input['estado'] = $request->input('estado');
            $fecha=$request->input('fecha');
            $id_empl=$request->input('id_empl');
            $estado = $request->input('estado');
            for ($i=0; $i < count($id_empl); $i++) {
                if ($fecha[$i] == '') {

                    if (in_array($id_empl[$i], $estado ?? [])) {

                        $fechavenc = null;
                        Empleado_empresa::where('id_empl', $id_empl[$i])
                            ->where('id_cli', $id_cli)
                            ->where('id_ter', $id_ter)
                            ->update(['fecha_lconducir' => $fechavenc]);
                    }
                }
                else {

                    Empleado_empresa::where('id_empl', $id_empl[$i])
                    ->where('id_cli', $id_cli)
                    ->where('id_ter', $id_ter)
                    ->update(['fecha_lconducir' => $fecha[$i]]);
                }
            }
        }

        $cliente = Empresa::find($id_cli);
        $nom_cliente = $cliente->razon;
        $tercerizada = Empresat::find($id_ter);
        $nom_ter = $tercerizada->razon;
        $date = Carbon::now();
        $date = $date->format('Y-m-d');
        $fecha =  session()->get('fechadocum');
        $anio = substr($fecha,3);
        $mes = substr($fecha,0,2);
        if(substr($mes,0,1)==0)
        {
            $mes = substr($mes,1);
        }
        $accion = 1;
        $egreso = '0000-00-00';
        $fechaanalisis = $anio.'-'.$mes.'-01';
        $fechadocum = $anio.'-'.str_pad($mes, 2, "0", STR_PAD_LEFT).'-01';

        $data = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                    ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                    ->where('empleado_empresas.id_cli',$id_cli)
                    ->where('empleado_empresas.id_ter',$id_ter)
                    ->where('empleado_standbies.fecha', $fechaanalisis)
                    ->where('empleado_standbies.accion', $accion)
                    ->where('empleado_empresas.egreso', $egreso)
                    ->orderby('empleados.id')
                    ->get();
        $tipo_doc = Tipo_documento::find($id_tipo);
        if ($id_tipo == 229) {

            $tipo = $tipo_doc->tipo_documento;
            $id_tipo = $id_tipo;
            $datafalta = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
            ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                    ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                    ->where('empleado_empresas.id_cli',$id_cli)
                    ->where('empleado_empresas.id_ter',$id_ter)
                    ->where('fecha_altabps', null)
                    ->where('empleado_standbies.fecha', $fechaanalisis)
                    ->where('empleado_standbies.accion', $accion)
                    ->orderby('empleados.id')
                    ->get()
                    ->count();
            $datavigente = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
            ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                    ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                    ->where('empleado_empresas.id_cli',$id_cli)
                    ->where('empleado_empresas.id_ter',$id_ter)
                    ->where('fecha_altabps', '>', $fechadocum)
                    ->where('empleado_standbies.fecha', $fechaanalisis)
                    ->where('empleado_standbies.accion', $accion)
                    ->orderby('empleados.id')
                    ->get()
                    ->count();
            $datavencido = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
            ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                    ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                    ->where('empleado_empresas.id_cli',$id_cli)
                    ->where('empleado_empresas.id_ter',$id_ter)
                    ->where('fecha_altabps', '<', $fechadocum)
                    ->where('empleado_standbies.fecha', $fechaanalisis)
                    ->where('empleado_standbies.accion', $accion)
                    ->orderby('empleados.id')
                    ->get()
                    ->count();
            return view('dash.tercdoctipo', ['empleados'=>$data, 'fechadocum'=>$fechadocum, 'datavigente'=>$datavigente,'datavencido'=>$datavencido, 'datafalta'=>$datafalta, 'tipo'=>$tipo, 'nom_cliente'=>$nom_cliente, 'nom_ter'=>$nom_ter, 'id_ter'=>$id_ter, 'id_cli'=>$id_cli, 'id_tipo'=>$id_tipo]);
        }
        elseif ($id_tipo == 232) {

            $tipo = $tipo_doc->tipo_documento;
            $id_tipo = $id_tipo;
            $datafalta = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
            ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                    ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                    ->where('empleado_empresas.id_cli',$id_cli)
                    ->where('empleado_empresas.id_ter',$id_ter)
                    ->where('fecha_csalud', null)
                    ->where('empleado_standbies.fecha', $fechaanalisis)
                    ->where('empleado_standbies.accion', $accion)
                    ->orderby('empleados.id')
                    ->get()
                    ->count();
            $datavigente = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
            ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                    ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                    ->where('empleado_empresas.id_cli',$id_cli)
                    ->where('empleado_empresas.id_ter',$id_ter)
                    ->where('fecha_csalud', '>', $fechadocum)
                    ->where('empleado_standbies.fecha', $fechaanalisis)
                    ->where('empleado_standbies.accion', $accion)
                    ->orderby('empleados.id')
                    ->get()
                    ->count();
            $datavencido = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
            ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                    ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                    ->where('empleado_empresas.id_cli',$id_cli)
                    ->where('empleado_empresas.id_ter',$id_ter)
                    ->where('fecha_csalud', '<', $fechadocum)
                    ->where('empleado_standbies.fecha', $fechaanalisis)
                    ->where('empleado_standbies.accion', $accion)
                    ->orderby('empleados.id')
                    ->get()
                    ->count();
            return view('dash.tercdoctipo', ['empleados'=>$data, 'fechadocum'=>$fechadocum, 'datavigente'=>$datavigente,'datavencido'=>$datavencido, 'datafalta'=>$datafalta, 'tipo'=>$tipo, 'nom_cliente'=>$nom_cliente, 'nom_ter'=>$nom_ter, 'id_ter'=>$id_ter, 'id_cli'=>$id_cli, 'id_tipo'=>$id_tipo]);
        }
        elseif ($id_tipo == 233) {

            $tipo = $tipo_doc->tipo_documento;
            $id_tipo = $id_tipo;
            $datafalta = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
            ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                    ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                    ->where('empleado_empresas.id_cli',$id_cli)
                    ->where('empleado_empresas.id_ter',$id_ter)
                    ->where('fecha_didentidad', null)
                    ->where('empleado_standbies.fecha', $fechaanalisis)
                    ->where('empleado_standbies.accion', $accion)
                    ->orderby('empleados.id')
                    ->get()
                    ->count();
            $datavigente = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
            ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                    ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                    ->where('empleado_empresas.id_cli',$id_cli)
                    ->where('empleado_empresas.id_ter',$id_ter)
                    ->where('fecha_didentidad', '>', $fechadocum)
                    ->where('empleado_standbies.fecha', $fechaanalisis)
                    ->where('empleado_standbies.accion', $accion)
                    ->orderby('empleados.id')
                    ->get()
                    ->count();
            $datavencido = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
            ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                    ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                    ->where('empleado_empresas.id_cli',$id_cli)
                    ->where('empleado_empresas.id_ter',$id_ter)
                    ->where('fecha_didentidad', '<', $fechadocum)
                    ->where('empleado_standbies.fecha', $fechaanalisis)
                    ->where('empleado_standbies.accion', $accion)
                    ->orderby('empleados.id')
                    ->get()
                    ->count();
            return view('dash.tercdoctipo', ['empleados'=>$data, 'fechadocum'=>$fechadocum, 'datavigente'=>$datavigente,'datavencido'=>$datavencido, 'datafalta'=>$datafalta, 'tipo'=>$tipo, 'nom_cliente'=>$nom_cliente, 'nom_ter'=>$nom_ter, 'id_ter'=>$id_ter, 'id_cli'=>$id_cli, 'id_tipo'=>$id_tipo]);
        }
        elseif ($id_tipo == 236) {

            $tipo = $tipo_doc->tipo_documento;
            $id_tipo = $id_tipo;
            $datafalta = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
            ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                    ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                    ->where('empleado_empresas.id_cli',$id_cli)
                    ->where('empleado_empresas.id_ter',$id_ter)
                    ->where('fecha_cbconducta', null)
                    ->where('empleado_standbies.fecha', $fechaanalisis)
                    ->where('empleado_standbies.accion', $accion)
                    ->orderby('empleados.id')
                    ->get()
                    ->count();
            $datavigente = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
            ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                    ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                    ->where('empleado_empresas.id_cli',$id_cli)
                    ->where('empleado_empresas.id_ter',$id_ter)
                    ->where('fecha_cbconducta', '>', $fechadocum)
                    ->where('empleado_standbies.fecha', $fechaanalisis)
                    ->where('empleado_standbies.accion', $accion)
                    ->orderby('empleados.id')
                    ->get()
                    ->count();
            $datavencido = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
            ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                    ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                    ->where('empleado_empresas.id_cli',$id_cli)
                    ->where('empleado_empresas.id_ter',$id_ter)
                    ->where('fecha_cbconducta', '<', $fechadocum)
                    ->where('empleado_standbies.fecha', $fechaanalisis)
                    ->where('empleado_standbies.accion', $accion)
                    ->orderby('empleados.id')
                    ->get()
                    ->count();
            return view('dash.tercdoctipo', ['empleados'=>$data, 'fechadocum'=>$fechadocum, 'datavigente'=>$datavigente,'datavencido'=>$datavencido, 'datafalta'=>$datafalta, 'tipo'=>$tipo, 'nom_cliente'=>$nom_cliente, 'nom_ter'=>$nom_ter, 'id_ter'=>$id_ter, 'id_cli'=>$id_cli, 'id_tipo'=>$id_tipo]);
        }
        else {

            $tipo = $tipo_doc->tipo_documento;
            $id_tipo = $id_tipo;
            $datafalta = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
            ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                    ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                    ->where('empleado_empresas.id_cli',$id_cli)
                    ->where('empleado_empresas.id_ter',$id_ter)
                    ->where('fecha_lconducir', null)
                    ->where('empleado_standbies.fecha', $fechaanalisis)
                    ->where('empleado_standbies.accion', $accion)
                    ->orderby('empleados.id')
                    ->get()
                    ->count();
            $datavigente = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
            ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                    ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                    ->where('empleado_empresas.id_cli',$id_cli)
                    ->where('empleado_empresas.id_ter',$id_ter)
                    ->where('fecha_lconducir', '>', $fechadocum)
                    ->where('empleado_standbies.fecha', $fechaanalisis)
                    ->where('empleado_standbies.accion', $accion)
                    ->orderby('empleados.id')
                    ->get()
                    ->count();
            $datavencido = Empleado_empresa::join("empleados", "empleados.id", "=", "empleado_empresas.id_empl")
            ->join("empleado_standbies", "empleado_empresas.id_empl", "=", "empleado_standbies.id_empl")
                    ->select("empleado_empresas.*", "empleados.*", "empleado_standbies.fecha", "empleado_standbies.accion")
                    ->where('empleado_empresas.id_cli',$id_cli)
                    ->where('empleado_empresas.id_ter',$id_ter)
                    ->where('fecha_lconducir', '<', $fechadocum)
                    ->where('empleado_standbies.fecha', $fechaanalisis)
                    ->where('empleado_standbies.accion', $accion)
                    ->orderby('empleados.id')
                    ->get()
                    ->count();
            return view('dash.tercdoctipo', ['empleados'=>$data, 'fechadocum'=>$fechadocum, 'datavigente'=>$datavigente,'datavencido'=>$datavencido, 'datafalta'=>$datafalta, 'tipo'=>$tipo, 'nom_cliente'=>$nom_cliente, 'nom_ter'=>$nom_ter, 'id_ter'=>$id_ter, 'id_cli'=>$id_cli, 'id_tipo'=>$id_tipo]);
        }

    }
}
