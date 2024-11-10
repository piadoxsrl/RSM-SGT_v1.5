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
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Log;

class SecurityController extends Controller
{
    public function __construct()
    {
        set_time_limit(0);
        ini_set("memory_limit",-1);
        ini_set('max_execution_time', 0);
    }

    public function index()
    {
        if (auth()->check()) {
            # code...
            return view('/dash.security');
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador securityController, function: index()');
            return view('/');
        }
    }
    /* public function index(Request $request)
    {
        if (auth()->check()) {
            # code...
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
            return view('/dash.security',['usuarios'=>$usuarios, 'operaciones'=>$operaciones, 'modulos'=>$modulos, 'sec'=>$sec]);
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador securityController, function: index()');
            return view('/');
        }
    } */

    /* public function storedsecurity(Request $request)
    {
        $validatedData = $request->validate([
            'fechain' => 'required|date|before_or_equal:fechaout',
            'fechaout' => 'required|date|after_or_equal:fechain',
        ], [
            'fechain.required' => 'La fecha de inicio es obligatoria.',
            'fechain.date' => 'La fecha de inicio debe ser una fecha válida.',
            'fechain.before_or_equal' => 'La fecha de inicio debe ser anterior o igual a la fecha de fin.',
            'fechaout.required' => 'La fecha de fin es obligatoria.',
            'fechaout.date' => 'La fecha de fin debe ser una fecha válida.',
            'fechaout.after_or_equal' => 'La fecha de fin debe ser posterior o igual a la fecha de inicio.',
        ]);
        $date = Carbon::now();
        $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
        session(['hoy' => $hoy]);
        $usuario= $request->input('usuario');
        $operacion= $request->input('operacion');
        $modulo= $request->input('modulo');
        $fechain = Carbon::parse($request->fechain);
        $fechaout = Carbon::parse($request->fechaout);
        $fecharepin = $fechain->format('Y-m-d');
        $fecharepout = $fechaout->format('Y-m-d');
        $anioin = substr($fechain,3);
        $mesin = substr($fechain,0,2);
        if(substr($mesin,0,1)==0)
        {
            $mesin = substr($mesin,1);
        }
        $anioout = substr($fechaout,3);
        $mesout = substr($fechaout,0,2);
        if(substr($mesout,0,1)==0)
        {
            $mesout = substr($mesout,1);
        }

        $data = DB::table('securities')
                    ->join('users', 'users.id', '=', 'securities.id_user')
                    ->select('users.*', 'securities.*')
                    ->where('id_user', $usuario)
                    ->whereBetween('fecha', [$fecharepin, $fecharepout])
                    ->when(!empty($operacion), function ($query) use ($operacion) {
                        return $query->where('operacion', $operacion);
                    })
                    ->when(!empty($modulo), function ($query) use ($modulo) {
                        return $query->where('modulo', $modulo);
                    })->get();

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
        return view('/dash.security',['bitacoras'=>$data, 'usuarios'=>$usuarios, 'operaciones'=>$operaciones, 'modulos'=>$modulos, 'sec'=>$sec]);
    } */
}
