<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Empresa;
use App\Models\Empresat;
use App\Models\Mensaje;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class EmpleadoController extends Controller
{
    public function index(Request $request)
    {
        # code...
        if (auth()->check()) {
            # code...
            if ($request->session()->has('tipo')) {
                # code...
                $request->session()->forget('tipo');
                $request->session()->forget('idempresa');
            }
            $date = Carbon::now();
            $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
            session(['hoy' => $hoy]);
            $data = Empresa::where('tipo', 0)
                    ->wherenot('id', 0)
                    ->get();
            return view('/dash.empleadosadcli',['empresas'=>$data]);
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador EmpleadoController, function: index()');
            return view('/');
        }
    }

    public function empresateremp($idempresa)
    {
        if (auth()->check()) {
            # code...
            $cliente = Empresa::find($idempresa);
            $nom_cliente = $cliente->nombre;
            $data = Empresat::where('id_cli', $idempresa)
                    ->get();
            return view('/dash.empleadosadter',['empresas'=>$data, 'nom_cliente'=>$nom_cliente]);
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador EmpleadoController, function: empresateremp()');
            return view('/');
        }
    }

    public function empleadosadmcli($idempresa)
    {
        if (auth()->check()) {
            # code...
            $tipo = '1';
            session(['tipo' => $tipo]);
            session(['idempresa' => $idempresa]);
            return redirect()->to('/admempleados');
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador EmpleadoController, function: empleadosadmcli()');
            return view('/');
        }
    }

    public function empleadosadmter($idempresa)
    {
        if (auth()->check()) {
            # code...
            $tipo = '2';
            session(['tipo' => $tipo]);
            session(['idempresa' => $idempresa]);
            return redirect()->to('/admempleados');
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador EmpleadoController, function: empleadosadmter()');
            return view('/');
        }
    }
}
