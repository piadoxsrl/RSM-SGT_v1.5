<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empresa;
use App\Models\Empresat;
use App\Models\Empresa_tipo_control;
use App\Models\Security;
use App\Models\Empresa_tipo_documento;
use App\Models\Terceriza;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Mail\MessageExceptionSystem;
use App\Models\Relacion_cliente_categoria;
use Illuminate\Mail\SentMessage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ConfigempresaController extends Controller
{
    public function indexold($id)
    {
        if (auth()->check()) {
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
                $sqldoc ="SELECT distinct t.id id, e.id_tipo_doc selec, t.tipo_documento FROM tipo_documentos t LEFT JOIN empresa_tipo_documentos e ON t.id=e.id_tipo_doc AND e.id='$id' and e.mes='$mesdoc' and e.anio='$aniodoc' order by t.prioridad ASC";
                $documentos = DB::select($sqldoc);
                $sqlcon ="SELECT distinct t.id id, e.id_tipo_control selec, t.tipo_control FROM tipo_controls t LEFT JOIN empresa_tipo_controls e ON t.id=e.id_tipo_control AND e.id='$id' and e.mes='$mescon' and e.anio='$aniocon' order by t.id ASC";
                $controles = DB::select($sqlcon);
                $sqlcat ="SELECT distinct t.valor valor, e.id_estado selec, t.estado, t.color FROM categoria_clientes t LEFT JOIN relacion_cliente_categorias e ON t.valor=e.id_estado AND e.id_cliente='$id' and e.mes='$mescat' and e.anio='$aniocat' order by t.id ASC";
                $categorias = DB::select($sqlcat);
                return view('dash.config',['empresas'=>$empresa, 'documentos'=>$documentos, 'controles'=>$controles, 'empresasper'=>$data, 'periodos'=>$periodos, 'anio'=>$anio, 'mes'=>$mes, 'aniodoc'=>$aniodoc, 'mesdoc'=>$mesdoc, 'aniocon'=>$aniocon, 'mescon'=>$mescon, 'categorias'=>$categorias, 'aniocat'=>$aniocat, 'mescat'=>$mescat,]);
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
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador ConfigempresaController, function: index()');
            return redirect()->route('inicio');
        }
    }

    public function index($id)
    {
        // 1. Verificación de autenticación (sin cambios, es correcta)
        if (!auth()->check()) {
            Log::warning('Usuario no autenticado, sesión caducada, intenta acceder al Controlador ConfigempresaController, function: index().');
            return redirect()->route('inicio');
        }

        try {
            // 2. Información general y fecha
            $date = Carbon::now();
            $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
            session(['hoy' => $hoy]);

            // 3. Obtención de la empresa principal (sin transacción, es lectura)
            $empresa = Empresa::find($id);

            // Si la empresa no existe, redirigir o mostrar error 404
            if (!$empresa) {
                Log::warning("Intento de acceso a configuración de empresa no existente. ID: {$id}", [
                    'user_id' => Auth::id(),
                    'user_name' => Auth::user()->name,
                ]);
                session()->flash('messaged', 'La empresa solicitada no existe.');
                return redirect('/dashboard'); // O a una página de error 404 dedicada
            }

            // 4. Obtención de datos relacionados (sin transacciones, son lecturas)
            $data = Empresat::where('id_cli', $id)
                            ->join("empresas", "empresas.id", "=", "empresats.id_cli")
                            ->select("empresats.*", "empresas.id as idclie", "empresas.nombre as nombreclie")
                            ->orderby('empresats.id')
                            ->get();

            // Obtención de máximos años y meses
            $anio_tercerizas = Terceriza::where('id_cli', $id)->max('anio');
            $mes_tercerizas = Terceriza::where('id_cli', $id)->where('anio', $anio_tercerizas)->max('mes');

            $anio_documentos = Empresa_tipo_documento::where('id', $id)->max('anio');
            $mes_documentos = Empresa_tipo_documento::where('id', $id)->where('anio', $anio_documentos)->max('mes');

            $anio_controles = Empresa_tipo_control::where('id', $id)->max('anio');
            $mes_controles = Empresa_tipo_control::where('id', $id)->where('anio', $anio_controles)->max('mes');

            $anio_categorias = Relacion_cliente_categoria::where('id_cliente', $id)->max('anio');
            $mes_categorias = Relacion_cliente_categoria::where('id_cliente', $id)->where('anio', $anio_categorias)->max('mes');

            // Obtención de periodos usando Eloquent/Query Builder para consistencia
            $periodos = Terceriza::selectRaw('DISTINCT mes, anio')
                                ->where('id_cli', $id)
                                ->get();

            $periodosdoc = Empresa_tipo_documento::selectRaw('DISTINCT mes, anio')
                                                ->where('id', $id)
                                                ->get();

            // Obtención de documentos, controles y categorías
            $documentos = DB::select("SELECT distinct t.id id, e.id_tipo_doc selec, t.tipo_documento FROM tipo_documentos t LEFT JOIN empresa_tipo_documentos e ON t.id=e.id_tipo_doc AND e.id=? and e.mes=? and e.anio=? order by t.prioridad ASC", [$id, $mes_documentos, $anio_documentos]);

            $controles = DB::select("SELECT distinct t.id id, e.id_tipo_control selec, t.tipo_control FROM tipo_controls t LEFT JOIN empresa_tipo_controls e ON t.id=e.id_tipo_control AND e.id=? and e.mes=? and e.anio=? order by t.id ASC", [$id, $mes_controles, $anio_controles]);

            $categorias = DB::select("SELECT distinct t.valor valor, e.id_estado selec, t.estado, t.color FROM categoria_clientes t LEFT JOIN relacion_cliente_categorias e ON t.valor=e.id_estado AND e.id_cliente=? and e.mes=? and e.anio=? order by t.id ASC", [$id, $mes_categorias, $anio_categorias]);

            // 5. Retornar la vista
            return view('dash.config', [
                'empresas' => $empresa,
                'documentos' => $documentos,
                'controles' => $controles,
                'empresasper' => $data,
                'periodos' => $periodos,
                'anio' => $anio_tercerizas,
                'mes' => $mes_tercerizas,
                'aniodoc' => $anio_documentos,
                'mesdoc' => $mes_documentos,
                'aniocon' => $anio_controles,
                'mescon' => $mes_controles,
                'categorias' => $categorias,
                'aniocat' => $anio_categorias,
                'mescat' => $mes_categorias,
            ]);

        } catch (\Throwable $e) { // Usar \Throwable para capturar cualquier tipo de excepción
            // 6. Manejo de errores centralizado (similar a BandejaPpal)
            Log::error('Error crítico en ConfigempresaController::index().',
                [
                    'error_message' => $e->getMessage(),
                    'error_code' => $e->getCode(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTraceAsString(),
                    'user_id' => Auth::id(),
                    'user_name' => Auth::user()->name,
                    'request_id' => $id,
                ]
            );

            session()->flash('messaged', 'Ha ocurrido un error inesperado al cargar la configuración de la empresa. Por favor, notifique al Administrador del Sistema.');

            $dataexception = [
                'code'      => $e->getCode(),
                'error'     => 'Error inesperado al cargar la configuración de la empresa.',
                'message'   => $e->getMessage(),
                'file'      => $e->getFile(),
                'line'      => $e->getLine(),
            ];
            $emailexception = 'regis.cacerest@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception));

            return redirect('/dashboard');
        }
    }

    public function storeformdocold(Request $request)
    {
        if (auth()->check()) {

            $input = $request->all();
            $id_empresa = $request->empresa;
            $input['documento'] = $request->input('documento');
            $fecha = $request->input('periododoc');
            $anio = substr($fecha,3);
            $mes = substr($fecha,0,2);
            try{
                DB::beginTransaction();

                DB::table('empresa_tipo_documentos')
                    ->where([['id',$id_empresa]])
                    ->where([['mes',$mes]])
                    ->where([['anio',$anio]])
                    ->delete();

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
            $documentos=$request->input('documento');
            if (empty($documentos)) {

            }
            else {
                try{
                    DB::beginTransaction();
                    foreach($documentos as $documento){
                        $ids=new Empresa_tipo_documento();
                        $ids->id=$id_empresa;
                        $ids->id_tipo_doc=$documento;
                        $ids->mes=$mes;
                        $ids->anio=$anio;
                        $ids->save();
                    }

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

                Security::create( [
                    'id_user' =>  $id_user,
                    'fecha' => $fecha,
                    'hora' => $hora,
                    'operacion' => $oper,
                    'modulo' => $modulo,
                    'descrip' =>  $descrip,
                ]);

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

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador ConfigempresaController, function: storeformdoc()');
            return redirect()->route('inicio');
        }
    }

    public function storeformdoc(Request $request)
    {
        // 1. Verificación de autenticación (sin cambios)
        if (!auth()->check()) {
            Log::warning('Usuario no autenticado, sesión caducada, intenta acceder al Controlador ConfigempresaController, function: storeformdoc().');
            return redirect()->route('inicio');
        }

        // 2. Extracción y preparación de datos
        $id_empresa = $request->empresa;
        $fecha_periodo = $request->input('periododoc');
        $anio = substr($fecha_periodo, 3);
        $mes = substr($fecha_periodo, 0, 2);
        $documentos_seleccionados = $request->input('documento');

        try {
            // 3. Inicio de una ÚNICA transacción para todas las operaciones de escritura
            DB::beginTransaction();

            // Eliminar documentos existentes para el período y empresa
            DB::table('empresa_tipo_documentos')
                ->where('id', $id_empresa)
                ->where('mes', $mes)
                ->where('anio', $anio)
                ->delete();

            // Si hay documentos seleccionados, insertarlos
            if (!empty($documentos_seleccionados)) {
                foreach ($documentos_seleccionados as $documento_id) {
                    Empresa_tipo_documento::create([ // Usar create en lugar de new y save para concisión
                        'id' => $id_empresa,
                        'id_tipo_doc' => $documento_id,
                        'mes' => $mes,
                        'anio' => $anio,
                    ]);
                }
            }

            // Obtener datos de la empresa para el log y mensaje flash
            $empresa = Empresa::find($id_empresa);

            // Si la empresa no existe aquí, es un problema lógico grave.
            if (!$empresa) {
                throw new \Exception("Empresa con ID {$id_empresa} no encontrada durante la configuración de documentos.");
            }

            // Registrar la operación en la tabla de seguridad
            $date_log = Carbon::now();
            Security::create([
                'id_user' => Auth::id(),
                'fecha' => $date_log->format('Y-m-d'),
                'hora' => $date_log->format('H:i:s'), // Usar H:i:s para formato de 24 horas
                'operacion' => 'UPDATE',
                'modulo' => 'EMPRESAS',
                'descrip' => 'Se han configurado los Tipos de Documentos a la Empresa Cliente: ' . $empresa->razon,
            ]);

            // Confirmar todas las operaciones si todo fue exitoso
            DB::commit();

            // 4. Logging de éxito
            Log::info('Se ha configurado los Tipos de Documentos a la Empresa Cliente: ' . $empresa->razon,
                [
                    'módulo' => 'EMPRESAS',
                    'user_id' => Auth::id(),
                    'user_name' => Auth::user()->name
                ]
            );

            // 5. Mensaje flash de éxito y redirección
            session()->flash('messagedoc', 'Se han configurado los Tipos de Documentos a la Empresa Cliente: ' . $empresa->razon);
            return redirect()->to('/configempresac/' . $id_empresa);

        } catch (\Throwable $e) { // Capturar cualquier tipo de excepción
            // 6. Manejo de errores centralizado (similar a BandejaPpal)
            DB::rollback(); // Asegurar rollback si algo falla en la transacción

            Log::error('Error crítico en ConfigempresaController::storeformdoc().',
                [
                    'error_message' => $e->getMessage(),
                    'error_code' => $e->getCode(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTraceAsString(),
                    'user_id' => Auth::id(),
                    'user_name' => Auth::user()->name,
                    'request_data' => $request->all(), // Útil para depuración
                ]
            );

            session()->flash('messaged', 'Ha ocurrido un error inesperado al guardar los Tipos de Documentos. Por favor, notifique al Administrador del Sistema.');

            $dataexception = [
                'code'      => $e->getCode(),
                'error'     => 'Error inesperado al configurar los Tipos de Documentos.',
                'message'   => $e->getMessage(),
                'file'      => $e->getFile(),
                'line'      => $e->getLine(),
            ];
            $emailexception = 'regis.cacerest@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception));

            return redirect('/dashboard');
        }
    }

    public function storeformcon(Request $request)
    {
        if (auth()->check()) {

            $input = $request->all();
            $id_empresa = $request->empresa;
            $input['control'] = $request->input('control');
            $fecha = $request->input('periodocon');
            $anio = substr($fecha,3);
            $mes = substr($fecha,0,2);
            try{
                DB::beginTransaction();

                DB::table('empresa_tipo_controls')->where([
                    ['id',$id_empresa]])
                    ->where([['mes',$mes]])
                    ->where([['anio',$anio]])
                    ->delete();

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
            $controls=$request->input('control');
            if (empty($controls)) {

            }
            else {

                try{
                    DB::beginTransaction();

                    foreach($controls as $control){
                        $ids=new Empresa_tipo_control();
                        $ids->id=$id_empresa;
                        $ids->id_tipo_control=$control;
                        $ids->mes=$mes;
                        $ids->anio=$anio;
                        $ids->save();
                    }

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

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador ConfigempresaController, function: storeformcon()');
            return redirect()->route('inicio');
        }
    }

    public function storeperempresa(Request $request)
    {
        if (auth()->check()) {

            $input = $request->all();
            $id_empresa = $request->empresa;
            $input['empresasp'] = $request->input('empresasp');
            $fecha = $request->input('periodo');
            $anio = substr($fecha,3);
            $mes = substr($fecha,0,2);
            try{
                DB::beginTransaction();

                $empresa = Empresa::find($id_empresa);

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

                if(substr($mes,0,1)==0)
                {
                    $mes = substr($mes,1);
                }
                $empresasps=$request->input('empresasp');
                foreach ($empresasps as $empresasp) {

                    $sqlperemp = "SELECT * FROM tercerizas WHERE id_cli='$id_empresa' AND id_ter='$empresasp' AND mes='$mes' AND anio='$anio'";
                    $peremp = DB::select($sqlperemp);
                    if (count($peremp) >= 1) {

                        $sqldocu = "SELECT * FROM documentos WHERE id_cli='$id_empresa' AND id_ter='$empresasp' AND mes='$mes' AND anio='$anio'";
                        $docum = DB::select($sqldocu);
                        if (count($docum) >= 1) {

                        }
                        else {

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

                    }
                }
                session()->flash('messageper', 'Se ha desasignado el Período '. $mes .'-'.$anio.' a la Empresa Tercerizada: '. $empresa->razon);
                #fin desasignar
            }
            else {

                if(substr($mes,0,1)==0)
                {
                    $mes = substr($mes,1);
                }
                try{
                    DB::beginTransaction();
                    $id_tercerizacion = Terceriza::max('id_tercerizacion');
                    $empresasps=$request->input('empresasp');
                    foreach($empresasps as $empresasp){
                        $sqlperemp = "SELECT * FROM tercerizas WHERE id_cli='$id_empresa' AND id_ter='$empresasp' AND mes='$mes' AND anio='$anio'";
                        $peremp = DB::select($sqlperemp);
                        if (count($peremp) >= 1) {

                        }
                        else {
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
            return redirect()->to('/admempresas');
            return redirect()->to('/configempresac/'. $id_empresa);
        } else {

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador ConfigempresaController, function: storeperempresa()');
            return redirect()->route('inicio');
        }
    }

    public function storeformcat(Request $request)
    {
        if (auth()->check()) {

            $input = $request->all();
            $id_empresa = $request->empresa;
            $input['estado'] = $request->input('estado');
            $fecha = $request->input('periodocat');
            $anio = substr($fecha,3);
            $mes = substr($fecha,0,2);
            try{
                DB::beginTransaction();

                DB::table('relacion_cliente_categorias')->where([
                    ['id_cliente',$id_empresa]])
                    ->where([['mes',$mes]])
                    ->where([['anio',$anio]])
                    ->delete();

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
            $categorias=$request->input('categorias');
            if (empty($categorias)) {

            }
            else {
                try{
                    DB::beginTransaction();
                    foreach($categorias as $categoria){
                        $ids=new Relacion_cliente_categoria();
                        $ids->id_cliente=$id_empresa;
                        $ids->id_estado=$categoria;
                        $ids->mes=$mes;
                        $ids->anio=$anio;
                        $ids->save();
                    }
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
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador ConfigempresaController, function: storeformcat()');
            return redirect()->route('inicio');
        }
    }
}
