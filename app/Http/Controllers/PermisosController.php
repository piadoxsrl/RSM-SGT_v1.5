<?php

namespace App\Http\Controllers;

use App\Mail\MessageExceptionSystem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Permiso;
use App\Models\Permission;
use App\Models\Security;
use App\Models\User;
use App\Models\Mensaje;
use Illuminate\Mail\SentMessage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PermisosController extends Controller
{
    //
    public function index($id)
    {
        if (auth()->check()) {
            # code...
            $date = Carbon::now();
            $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
            session(['hoy' => $hoy]);
            $usuario = User::find($id);
            $sql ="SELECT t.id, t.permiso per, e.permiso selec, t.descrip FROM permissions t LEFT JOIN permisos e ON t.permiso=e.permiso AND e.id_usuario='$id' ORDER BY t.id";
            $permisos = DB::select($sql);
            return view('/dash.permisos',['usuario'=>$usuario, 'permisos'=>$permisos]);
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador PermisosController, function: index()');
            return view('/');
        }

    }

    public function storeformper(Request $request)
    {
        $input = $request->all();
        $usuario = $request->usuario;
        $input['permiso'] = $request->input('permiso');
        try{
            DB::beginTransaction();
            //Borrar datos de usuario
            DB::table('permisos')->where([
                ['id',$usuario]
                ])->delete();
            DB::table('permisos')->where([
                    ['id_usuario',$usuario]
                    ])->delete();
            //Insertar permisos de Usuario
            $permisos=$request->input('permiso');
            if(!is_null($permisos)) {
                foreach($permisos as $permiso){
                    //dd($permiso);
                    $ids=new Permiso();
                    $ids->id=$usuario;
                    $ids->id_usuario=$usuario;
                    $ids->permiso=$permiso;
                    $ids->save();
                }
            }
            $usuario = User::find($usuario);
            $date = Carbon::now();
            $id_user = Auth::user()->id;
            $fecha = $date->format('Y-m-d');
            $hora = $date->format('h:i:s');
            $oper = 'UPDATE';
            $modulo = 'PERMISOS';
            $email = ' Se han actualizado los permisos al Usuario. Email: '. $usuario->email .' - ';
            $name = ' Nombre: '. $usuario->name .'';
            $descrip = $email.''.$name.'';
            Security::create( [
                    'id_user' =>  $id_user,
                    'fecha' => $fecha,
                    'hora' => $hora,
                    'operacion' => $oper,
                    'modulo' => $modulo,
                    'descrip' =>  $descrip,
            ]);
            Log::info(''. $descrip .'',
            [
                'módulo' => 'PERMISOS',
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('message', 'Se ha configurado Permisos al Usuario: '. $usuario->name);

            DB::commit();
            /* Transaction successful. */
            return redirect()->to('/adminusers');
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 1: (PermisosControlller). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'code' =>  $e->getCode(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('messaged', 'Error # 1: (PermisosControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 1: (PermisosControlller). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage()
            );
            $emailexception = 'regis.cacerest@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
            /* Transaction failed. */
        }
    }

}
