<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empresa;
use App\Models\Empresat;
use App\Models\Empresa_tipo_control;
use App\Models\Tipo_documento;
use App\Models\Tipo_control;
use App\Models\Security;
use App\Models\Empresa_tipo_documento;
use App\Models\Terceriza;
use App\Models\Mensaje;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Mail\MessageExceptionSystem;
use App\Models\Categoria_cliente;
use App\Models\Relacion_cliente_categoria;
use Illuminate\Mail\SentMessage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ConfigempresaController extends Controller
{
    //
    public function index($id)
    {
        if (auth()->check()) {
            # code...
            try{
                DB::beginTransaction();
                $date = Carbon::now();
                $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
                session(['hoy' => $hoy]);
                $data = Empresat::where('id_cli', $id)
                            ->join("empresas", "empresas.id", "=", "empresats.id_cli")
                            ->select("empresats.*", "empresas.id as idclie", "empresas.nombre as nombreclie")
                            ->orderby('empresats.id')
                            ->get();
                $empresa = Empresa::find($id);
                $sqlanio = "SELECT MAX(anio) FROM tercerizas WHERE tercerizas.id_cli='$id'";
                $anio = Terceriza::where('id_cli', $id)
                    ->max('anio');
                $mes = Terceriza::where('id_cli', $id)
                    ->where('anio', $anio)
                    ->max('mes');
                $aniodoc = Empresa_tipo_documento::where('id', $id)
                    ->max('anio');
                $mesdoc = Empresa_tipo_documento::where('id', $id)
                    ->where('anio', $aniodoc)
                    ->max('mes');
                $aniocon = Empresa_tipo_control::where('id', $id)
                    ->max('anio');
                $mescon = Empresa_tipo_control::where('id', $id)
                    ->where('anio', $aniocon)
                    ->max('mes');
                $aniocat = Relacion_cliente_categoria::where('id_cliente', $id)
                    ->max('anio');
                $mescat = Relacion_cliente_categoria::where('id_cliente', $id)
                    ->where('anio', $aniocat)
                    ->max('mes');
                $sqlmes = "SELECT distinct mes FROM tercerizas WHERE tercerizas.id_cli='$id' AND tercerizas.anio='$anio'";
                $sqlper = "SELECT distinct mes, anio FROM tercerizas WHERE tercerizas.id_cli='$id'";
                $periodos = DB::select($sqlper);
                $sqlperdoc = "SELECT distinct mes, anio FROM empresa_tipo_documentos WHERE empresa_tipo_documentos.id='$id'";
                $periodosdoc = DB::select($sqlper);
                $sqldoc ="SELECT distinct t.id id, e.id_tipo_doc selec, t.tipo_documento FROM tipo_documentos t LEFT JOIN empresa_tipo_documentos e ON t.id=e.id_tipo_doc AND e.id='$id' and e.mes='$mesdoc' and e.anio='$aniodoc' order by t.id ASC";
                $documentos = DB::select($sqldoc);
                $sqlcon ="SELECT distinct t.id id, e.id_tipo_control selec, t.tipo_control FROM tipo_controls t LEFT JOIN empresa_tipo_controls e ON t.id=e.id_tipo_control AND e.id='$id' and e.mes='$mescon' and e.anio='$aniocon' order by t.id ASC";
                $controles = DB::select($sqlcon);
                $sqlcat ="SELECT distinct t.valor valor, e.id_estado selec, t.estado, t.color FROM categoria_clientes t LEFT JOIN relacion_cliente_categorias e ON t.valor=e.id_estado AND e.id_cliente='$id' and e.mes='$mescat' and e.anio='$aniocat' order by t.id ASC";
                $categorias = DB::select($sqlcat);
                return view('/dash.config',['empresas'=>$empresa, 'documentos'=>$documentos, 'controles'=>$controles, 'empresasper'=>$data, 'periodos'=>$periodos, 'anio'=>$anio, 'mes'=>$mes, 'aniodoc'=>$aniodoc, 'mesdoc'=>$mesdoc, 'aniocon'=>$aniocon, 'mescon'=>$mescon, 'categorias'=>$categorias, 'aniocat'=>$aniocat, 'mescat'=>$mescat,]);
                DB::commit();
            /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 1: (ConfigempresaControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 1: (ConfigempresaControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 1: (ConfigempresaControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;return redirect('/dashboard');
                return redirect('/dashboard');
                /* Transaction failed. */
            }
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador ConfigempresaController, function: index()');
            return view('/');
        }

    }

    public function storeformdoc(Request $request)
    {
        if (auth()->check()) {
            # code...
            $input = $request->all();
            $id_empresa = $request->empresa;
            $input['documento'] = $request->input('documento');
            $fecha = $request->input('periododoc');
            $anio = substr($fecha,3);
            $mes = substr($fecha,0,2);
            //Borrar datos de empresa
            try{
                DB::beginTransaction();
                //
                DB::table('empresa_tipo_documentos')
                    ->where([['id',$id_empresa]])
                    ->where([['mes',$mes]])
                    ->where([['anio',$anio]])
                    ->delete();
                //
                DB::commit();
            /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 2: (ConfigempresaControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 2: (ConfigempresaControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 2: (ConfigempresaControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;return redirect('/dashboard');
                return redirect('/dashboard');
                /* Transaction failed. */
            }

            //Insertar documento de Empresa
            $documentos=$request->input('documento');
            if (empty($documentos)) {
                # code...
            }
            else {
                # code...
                try{
                    DB::beginTransaction();
                    //
                    foreach($documentos as $documento){
                        $ids=new Empresa_tipo_documento();
                        $ids->id=$id_empresa;
                        $ids->id_tipo_doc=$documento;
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
                    Log::error('Error # 3: (ConfigempresaControlller). Ha ocurrido un error inesperado.',
                    [
                        'error' => $e->getMessage(),
                        'code' =>  $e->getCode(),
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
                    session()->flash('messaged', 'Error # 3: (ConfigempresaControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                    $dataexception = array(
                        'code'      =>  $e->getCode(),
                        'error'      =>  'Error # 3: (ConfigempresaControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                        'message'   =>   $e->getMessage()
                    );
                    $emailexception = 'regis.cacerest@gmail.com';
                    Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;return redirect('/dashboard');
                    return redirect('/dashboard');
                    /* Transaction failed. */
                }
            }
            try{
                DB::beginTransaction();
                $empresa = Empresa::find($id_empresa);
                DB::commit();
                /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 4: (ConfigempresaControlller). Ha ocurrido un error inesperado.',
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
            $date = Carbon::now();
            $id_user = Auth::user()->id;
            $fecha = $date->format('Y-m-d');
            $hora = $date->format('h:i:s');
            $oper = 'UPDATE';
            $modulo = 'EMPRESAS';
            $descrip = 'Se ha configurado los Tipos de Documentos a la Empresa Cliente: '. $empresa->razon;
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
                Log::info('Se ha configurado los Tipos de Documentos a la Empresa Cliente: '. $empresa->razon,
                [
                    'módulo' => 'EMPRESAS',
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
            /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 5: (ConfigempresaControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 5: (ConfigempresaControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 5: (ConfigempresaControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;return redirect('/dashboard');
                return redirect('/dashboard');
                /* Transaction failed. */
            }
            session()->flash('messagedoc', 'Se ha configurado los Tipos de Documentos a la Empresa Cliente: '. $empresa->razon);
            return redirect()->to('/configempresac/'. $id_empresa);
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador ConfigempresaController, function: storeformdoc()');
            return view('/');
        }
    }

    public function storeformcon(Request $request)
    {
        if (auth()->check()) {
            # code...
            $input = $request->all();
            $id_empresa = $request->empresa;
            $input['control'] = $request->input('control');
            $fecha = $request->input('periodocon');
            $anio = substr($fecha,3);
            $mes = substr($fecha,0,2);
            //Borrar datos de empresa
            try{
                DB::beginTransaction();
                //
                DB::table('empresa_tipo_controls')->where([
                    ['id',$id_empresa]])
                    ->where([['mes',$mes]])
                    ->where([['anio',$anio]])
                    ->delete();
                //
                DB::commit();
            /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 6: (ConfigempresaControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 6: (ConfigempresaControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 6: (ConfigempresaControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;return redirect('/dashboard');
                return redirect('/dashboard');
                /* Transaction failed. */
            }
            //Insertar documento de Empresa
            $controls=$request->input('control');
            if (empty($controls)) {
                # code...
            }
            else {
                # code...
                try{
                    DB::beginTransaction();
                    //
                    foreach($controls as $control){
                        $ids=new Empresa_tipo_control();
                        $ids->id=$id_empresa;
                        $ids->id_tipo_control=$control;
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
                    Log::error('Error # 7: (ConfigempresaControlller). Ha ocurrido un error inesperado.',
                    [
                        'error' => $e->getMessage(),
                        'code' =>  $e->getCode(),
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
                    session()->flash('messaged', 'Error # 7: (ConfigempresaControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                    $dataexception = array(
                        'code'      =>  $e->getCode(),
                        'error'      =>  'Error # 7: (ConfigempresaControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                        'message'   =>   $e->getMessage()
                    );
                    $emailexception = 'regis.cacerest@gmail.com';
                    Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;return redirect('/dashboard');
                    return redirect('/dashboard');
                    /* Transaction failed. */
                }
            }
            try{
                DB::beginTransaction();
                $empresa = Empresa::find($id_empresa);
                DB::commit();
                /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 8: (ConfigempresaControlller). Ha ocurrido un error inesperado.',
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

            $date = Carbon::now();
            $id_user = Auth::user()->id;
            $fecha = $date->format('Y-m-d');
            $hora = $date->format('h:i:s');
            $oper = 'UPDATE';
            $modulo = 'EMPRESAS';
            $descrip = 'Se ha configurado los Tipos de Controles a la Empresa Cliente: '. $empresa->razon;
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
                Log::info('Se ha configurado los Tipos de Controles a la Empresa Cliente: '. $empresa->razon,
                    [
                        'módulo' => 'DOCUMENTOS',
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 9: (ConfigempresaControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 9: (ConfigempresaControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 9: (ConfigempresaControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;return redirect('/dashboard');
                return redirect('/dashboard');
                /* Transaction failed. */
            }
            session()->flash('messagecon', 'Se ha configurado los Tipo de Controles a la Empresa Cliente: '. $empresa->razon);
            return redirect()->to('/configempresac/'. $id_empresa);
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador ConfigempresaController, function: storeformcon()');
            return view('/');
        }
    }

    public function storeperempresa(Request $request)
    {
        if (auth()->check()) {
            # code...
            $input = $request->all();
            $id_empresa = $request->empresa;
            $input['empresasp'] = $request->input('empresasp');
            $fecha = $request->input('periodo');
            $anio = substr($fecha,3);
            $mes = substr($fecha,0,2);
            try{
                DB::beginTransaction();
                //
                $empresa = Empresa::find($id_empresa);
                //
                DB::commit();
            /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 10: (ConfigempresaControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 10: (ConfigempresaControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 10: (ConfigempresaControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;return redirect('/dashboard');
                return redirect('/dashboard');
                /* Transaction failed. */
            }

            if ($request->desasignar) {
                # code...
                if(substr($mes,0,1)==0)
                {
                    $mes = substr($mes,1);
                }
                $empresasps=$request->input('empresasp');
                foreach ($empresasps as $empresasp) {
                    # code...
                    $sqlperemp = "SELECT * FROM tercerizas WHERE id_cli='$id_empresa' AND id_ter='$empresasp' AND mes='$mes' AND anio='$anio'";
                    $peremp = DB::select($sqlperemp);
                    if (count($peremp) >= 1) {
                        # code...
                        $sqldocu = "SELECT * FROM documentos WHERE id_cli='$id_empresa' AND id_ter='$empresasp' AND mes='$mes' AND anio='$anio'";
                        $docum = DB::select($sqldocu);
                        if (count($docum) >= 1) {
                            # code...
                        }
                        else {
                            # code...
                            try{
                                DB::beginTransaction();
                                $borraper=Terceriza::where('id_cli', $id_empresa)
                                    ->where('id_ter', $empresasp)
                                    ->where('mes', $mes)
                                    ->where('anio', $anio)
                                    ->delete();
                                $date = Carbon::now();
                                $id_user = Auth::user()->id;
                                $fecha = $date->format('Y-m-d');
                                $hora = $date->format('h:i:s');
                                $oper = 'UPDATE';
                                $modulo = 'EMPRESAS';
                                $empresaterc = Empresat::find($empresasp);
                                $descrip = 'Se ha desasignado el Período '. $mes .'-'.$anio.' a las Empresas Tercerizadas de:  '. $empresaterc->razon;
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
                                Log::info('Se ha desasignado el Período '. $mes .'-'.$anio.' a las Empresas Tercerizadas de:  '. $empresaterc->razon,
                                [
                                    'módulo' => 'DOCUMENTOS',
                                    'user_id' => Auth::user()->id,
                                    'user_name' => Auth::user()->name
                                ]);
                            }
                            catch(\Illuminate\Database\QueryException $e)
                            {
                                DB::rollback();
                                Log::error('Error # 11: (ConfigempresaControlller). Ha ocurrido un error inesperado.',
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
                        }
                    }
                    else {
                        # code...
                    }
                }
                session()->flash('messageper', 'Se ha desasignado el Período '. $mes .'-'.$anio.' a la Empresa Tercerizada: '. $empresa->razon);
                #fin desasignar
            }
            else {
                # code...
                if(substr($mes,0,1)==0)
                {
                    $mes = substr($mes,1);
                }
                //Insertar periodo de Empresa
                try{
                    DB::beginTransaction();
                    $id_tercerizacion = Terceriza::max('id_tercerizacion');
                    $empresasps=$request->input('empresasp');

                    //
                    foreach($empresasps as $empresasp){
                        $sqlperemp = "SELECT * FROM tercerizas WHERE id_cli='$id_empresa' AND id_ter='$empresasp' AND mes='$mes' AND anio='$anio'";
                        $peremp = DB::select($sqlperemp);
                        if (count($peremp) >= 1) {
                            # code...
                        }
                        else {
                            # code...
                            $id_tercerizacion+=1;
                            $ids=new Terceriza();
                            $ids->id_tercerizacion=$id_tercerizacion;
                            $ids->id_cli=$id_empresa;
                            $ids->id_ter=$empresasp;
                            $ids->anio=$anio;
                            $ids->mes=$mes;
                            $ids->estado=0;
                            $ids->save();

                            $date = Carbon::now();
                            $id_user = Auth::user()->id;
                            $fecha = $date->format('Y-m-d');
                            $hora = $date->format('h:i:s');
                            $oper = 'UPDATE';
                            $modulo = 'EMPRESAS';
                            $empresaterc = Empresat::find($empresasp);
                            $descrip = 'Se ha asignado el Período '. $mes .'-'.$anio.' a la Empresa Tercerizada:  '. $empresaterc->razon;
                            Security::create( [
                                'id_user' =>  $id_user,
                                'fecha' => $fecha,
                                'hora' => $hora,
                                'operacion' => $oper,
                                'modulo' => $modulo,
                                'descrip' =>  $descrip,
                            ]);
                            session()->flash('messageper', 'Se ha configurado el Período '. $mes .'-'.$anio.' a las Empresas Tercerizadas de: '. $empresa->razon);
                            Log::info('Se ha asignado el Período '. $mes .'-'.$anio.' a la Empresa Tercerizada:  '. $empresaterc->razon,
                            [
                                'módulo' => 'DOCUMENTOS',
                                'user_id' => Auth::user()->id,
                                'user_name' => Auth::user()->name
                            ]);
                        }
                    }
                    //
                    DB::commit();
                    /* Transaction successful. */
                }
                catch(\Illuminate\Database\QueryException $e)
                {
                    DB::rollback();
                    Log::error('Error # 12: (ConfigempresaControlller). Ha ocurrido un error inesperado.',
                    [
                        'error' => $e->getMessage(),
                        'code' =>  $e->getCode(),
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
                    session()->flash('messaged', 'Error # 12: (ConfigempresaControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                    $dataexception = array(
                        'code'      =>  $e->getCode(),
                        'error'      =>  'Error # 12: (ConfigempresaControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                        'message'   =>   $e->getMessage()
                    );
                    $emailexception = 'regis.cacerest@gmail.com';
                    Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                    return redirect('/dashboard');
                    /* Transaction failed. */
                }
            }
            //return redirect()->to('/admempresas');
            return redirect()->to('/configempresac/'. $id_empresa);
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador ConfigempresaController, function: storeperempresa()');
            return view('/');
        }
    }

    public function storeformcat(Request $request)
    {
        if (auth()->check()) {
            # code...
            $input = $request->all();
            $id_empresa = $request->empresa;
            $input['estado'] = $request->input('estado');
            $fecha = $request->input('periodocat');
            $anio = substr($fecha,3);
            $mes = substr($fecha,0,2);
            //Borrar datos de empresa
            try{
                DB::beginTransaction();
                //
                DB::table('relacion_cliente_categorias')->where([
                    ['id_cliente',$id_empresa]])
                    ->where([['mes',$mes]])
                    ->where([['anio',$anio]])
                    ->delete();
                //
                DB::commit();
            /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 13: (ConfigempresaControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 13: (ConfigempresaControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 13: (ConfigempresaControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;return redirect('/dashboard');
                return redirect('/dashboard');
                /* Transaction failed. */
            }
            //Insertar documento de Empresa
            $categorias=$request->input('categorias');
            if (empty($categorias)) {
                # code...
            }
            else {
                # code...
                try{
                    DB::beginTransaction();
                    //
                    foreach($categorias as $categoria){
                        $ids=new Relacion_cliente_categoria();
                        $ids->id_cliente=$id_empresa;
                        $ids->id_estado=$categoria;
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
                    Log::error('Error # 14: (ConfigempresaControlller). Ha ocurrido un error inesperado.',
                    [
                        'error' => $e->getMessage(),
                        'code' =>  $e->getCode(),
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
                    session()->flash('messaged', 'Error # 14: (ConfigempresaControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                    $dataexception = array(
                        'code'      =>  $e->getCode(),
                        'error'      =>  'Error # 14: (ConfigempresaControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                        'message'   =>   $e->getMessage()
                    );
                    $emailexception = 'regis.cacerest@gmail.com';
                    Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;return redirect('/dashboard');
                    return redirect('/dashboard');
                    /* Transaction failed. */
                }
            }
            try{
                DB::beginTransaction();
                $empresa = Empresa::find($id_empresa);
                DB::commit();
                /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 15: (ConfigempresaControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 15: (ConfigempresaControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 15: (ConfigempresaControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }

            $date = Carbon::now();
            $id_user = Auth::user()->id;
            $fecha = $date->format('Y-m-d');
            $hora = $date->format('h:i:s');
            $oper = 'UPDATE';
            $modulo = 'EMPRESAS';
            $descrip = 'Se ha configurado los Tipos Categoría a la Empresa Cliente: '. $empresa->razon;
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
                Log::info('Se ha configurado los Tipos Categoría a la Empresa Cliente: '. $empresa->razon,
                    [
                        'módulo' => 'DOCUMENTOS',
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 16: (ConfigempresaControlller). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 16: (ConfigempresaControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 16: (ConfigempresaControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;return redirect('/dashboard');
                return redirect('/dashboard');
                /* Transaction failed. */
            }
            session()->flash('messagecat', 'Se ha configurado los Tipo de Categorías a la Empresa Cliente: '. $empresa->razon);
            return redirect()->to('/configempresac/'. $id_empresa);
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador ConfigempresaController, function: storeformcat()');
            return view('/');
        }
    }
}
