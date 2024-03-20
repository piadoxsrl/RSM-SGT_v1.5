<?php

namespace App\Http\Controllers;

use App\Models\Empleado_standby;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Empresa;
use App\Models\Empresat;
use App\Models\Terceriza;
use App\Models\Users;
use App\Models\Control_empleado;
use App\Models\Mensaje;
use App\Models\Security;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class SegurityController extends Controller
{
    //
    public function index(Request $request)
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
        $usuarios = DB::table('users')
            ->select('*')
            ->where('role_id', 0)
            ->get();
        $operaciones = DB::table('securities')
            ->select('operacion')
            ->distinct()
            ->get();
        $modulos = DB::table('securities')
            ->select('modulo')
            ->distinct()
            ->get();

        $sec = '1';
        if ($request->ajax()) {
            $data = DB::table('securities')
            ->join('users', 'users.id', '=', 'securities.id_user')
            ->select('users.*', 'securities.*')
            ->get();
            return Datatables::of($data)->toJson();
        }
        return view('/dash.segurity',['bandejas'=>$bandeja, 'emails'=>$mailcount, 'usuarios'=>$usuarios, 'operaciones'=>$operaciones, 'modulos'=>$modulos, 'sec'=>$sec]);
    }

    public function storedsecurity(Request $request)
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
        //Request
        $usuario= $request->input('usuario');
        $operacion= $request->input('operacion');
        $modulo= $request->input('modulo');
        $fecha = Carbon::parse($request->fecha);
        $fecharep = $fecha->format('Y-m-d');
        $anio = substr($fecha,3);
        $mes = substr($fecha,0,2);
        if(substr($mes,0,1)==0)
        {
            $mes = substr($mes,1);
        }
        $data = DB::table('securities')
            ->join('users', 'users.id', '=', 'securities.id_user')
            ->select('users.*', 'securities.*')
            ->where('fecha', $fecharep)
            ->where('operacion', $operacion)
            ->where('modulo', $modulo)
            ->where('id_user', $usuario)
            ->get();
        //
        $usuarios = DB::table('users')
            ->select('*')
            ->where('role_id', 0)
            ->get();
        $operaciones = DB::table('securities')
            ->select('operacion')
            ->distinct()
            ->get();
        $modulos = DB::table('securities')
            ->select('modulo')
            ->distinct()
            ->get();

        $sec = '2';
        return view('/dash.segurity',['bandejas'=>$bandeja, 'bitacoras'=>$data, 'emails'=>$mailcount, 'usuarios'=>$usuarios, 'operaciones'=>$operaciones, 'modulos'=>$modulos, 'sec'=>$sec]);
    }
}
