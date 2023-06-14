<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Empresa;
use App\Models\Empresat;
use App\Models\Mensaje;
use Illuminate\Support\Facades\Auth;

class EmpleadoController extends Controller
{
    public function index(Request $request)
    {
        # code...
        if ($request->session()->has('tipo')) {
            # code...
            $request->session()->forget('tipo');
            $request->session()->forget('idempresa');
        }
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
        $data = Empresa::where('tipo', 0)
                ->wherenot('id', 0)
                ->get();
        return view('/dash.empleadosadcli',['bandejas'=>$bandeja, 'emails'=>$mailcount, 'empresas'=>$data]);
    }

    public function empresateremp($idempresa)
    {
        $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                ->where('id_userR', Auth::user()->id)
                ->where('mensajes.estado', '=', '1')
                ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                ->get();
        $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                ->where('estado', '=', '1')
                ->count();
        $cliente = Empresa::find($idempresa);
        $nom_cliente = $cliente->nombre;
        $data = Empresat::where('id_cli', $idempresa)
                ->get();
        return view('/dash.empleadosadter',['bandejas'=>$bandeja, 'emails'=>$mailcount, 'empresas'=>$data, 'nom_cliente'=>$nom_cliente]);
    }

    public function empleadosadmcli($idempresa)
    {
        $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                ->where('id_userR', Auth::user()->id)
                ->where('mensajes.estado', '=', '1')
                ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                ->get();
        $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                ->where('estado', '=', '1')
                ->count();
        $tipo = '1';
        session(['tipo' => $tipo]);
        session(['idempresa' => $idempresa]);
        return redirect()->to('/admempleados');

    }

    public function empleadosadmter($idempresa)
    {
        $tipo = '2';
        session(['tipo' => $tipo]);
        session(['idempresa' => $idempresa]);
        return redirect()->to('/admempleados');

    }

}