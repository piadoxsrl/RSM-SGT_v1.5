<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Empresa;
use App\Models\Empresat;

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
        $date = Carbon::now();
        $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
        session(['hoy' => $hoy]);
        $data = Empresa::where('tipo', 0)
                ->wherenot('id', 0)
                ->get();
        return view('/dash.empleadosadcli',['empresas'=>$data]);
    }

    public function empresateremp($idempresa)
    {
        $cliente = Empresa::find($idempresa);
        $nom_cliente = $cliente->nombre;
        $data = Empresat::where('id_cli', $idempresa)
                ->get();
        return view('/dash.empleadosadter',['empresas'=>$data, 'nom_cliente'=>$nom_cliente]);
    }

    public function empleadosadmcli($idempresa)
    {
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
