<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Permiso;
use App\Models\Permission;
use App\Models\User;
use App\Models\Mensaje;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class PermisosController extends Controller
{
    //
    public function index($id)
    {
        $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                ->where('id_userR', Auth::user()->id)
                ->where('mensajes.estado', '=', '1')
                ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                ->get();
        $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                ->where('estado', '=', '1')
                ->count();
        $date = Carbon::now();
        $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
        session(['hoy' => $hoy]);
        $usuario = User::find($id);
        $sql ="SELECT t.id, t.permiso per, e.permiso selec, t.descrip FROM permissions t LEFT JOIN permisos e ON t.permiso=e.permiso AND e.id_usuario='$id' ORDER BY t.id";
        $permisos = DB::select($sql);
        return view('/dash.permisos',['bandejas'=>$bandeja, 'emails'=>$mailcount, 'usuario'=>$usuario, 'permisos'=>$permisos]);
    }

    public function storeformper(Request $request)
    {
        $input = $request->all();
        $usuario = $request->usuario;
        $input['permiso'] = $request->input('permiso');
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
                $ids=new Permiso();
                $ids->id=$usuario;
                $ids->id_usuario=$usuario;
                $ids->permiso=$permiso;
                $ids->save();
            }
        }

        $usuario = User::find($usuario);
        session()->flash('message', 'Se ha configurado Permisos al Usuario: '. $usuario->name);
        return redirect()->to('/adminusers');
    }

}
