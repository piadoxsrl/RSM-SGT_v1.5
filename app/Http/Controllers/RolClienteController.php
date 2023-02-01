<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Role;
use App\Models\Empresa;
use App\Models\Empresat;
use App\Models\User;
use App\Models\Empleado;
use App\Models\Permission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class RolClienteController extends Controller
{
    //Empresas Tercerizadas
    public function empresat()
    {
        if (auth()->check()) {
            # code...
            if (Auth::user()->role_id == 2) {
                # code...
                $date = Carbon::now();
                $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
                session(['hoy' => $hoy]);
                $empresacli = Auth::user()->id_empresa;
                $empresas = Empresa::where('tipo', 0)
                    ->get();
                $data = Empresat::withTrashed()
                    ->join("empresas", "empresas.id", "=", "empresats.id_cli")
                    ->select("empresats.*", "empresas.id as idclie", "empresas.nombre as nombreclie")
                    ->orderby('empresats.id')
                    ->where('id_cli', $empresacli)
                    ->get();
                return view('dash.empresastcli', ['empresast'=>$data, 'empresas'=>$empresas]);
            }
            else {
                # code...
                return view('error.403');
            }
        }
        else {
            # code...
            return view('/');
        }
    }

    //Empleados
    public function empleados()
    {
        if (auth()->check()) {
            # code...
            if (Auth::user()->role_id == 2) {
                # code...
                $empresas = Empresat::all();
                $empresacli = Auth::user()->id_empresa;
                $data = Empleado::withTrashed()
                    ->join("empleado_empresas", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->join('empresats', 'empleado_empresas.id_ter', '=', 'empresats.id')
                    ->join('empresas', 'empresas.id', '=', 'empresats.id_cli')
                    ->select("empleados.id AS ID_EMPLEADO", "empleados.nombre AS NOMBRE", "empleados.deleted_at", "empleados.apellido AS APELLIDO", "empleados.ci AS CI", "empresats.id AS ID_EMPRESA", "empresats.nombre AS NOMBRE_EMPRESA", "empresas.id as ID_CLIENTE", "empresas.id as ID_CLIENTE", "empresas.nombre AS NOMBRE_CLIENTE", "empleado_empresas.ingreso AS INGRESO", "empleado_empresas.egreso AS EGRESO")
                    ->where('empleado_empresas.id_cli', $empresacli)
                    ->orderby('empleado_empresas.id')
                    ->get();
                return view('dash.empleadoscli', ['empleados'=>$data, 'empresas'=>$empresas]);
            }
            else {
                # code...
                return view('error.403');
            }
        }
        else {
            # code...
            return view('/');
        }
    }

    //Bandeja de Entrada
    public function bandejent($id)
    {
        if (auth()->check()) {
            # code...
            if (Auth::user()->role_id == 2) {
                # code...
                $empresacli = Auth::user()->id_empresa;
                $sqldoc ="SELECT t.id_transaccion, e.nombre AS nombre_empresa, u.name, u.role_id, DATE_FORMAT(t.fecha, '%Y/%m/%d %H:%i') AS fecha FROM transacciones t LEFT JOIN users u ON u.id=t.id_usuario LEFT JOIN empresas e ON u.id_empresa=e.id JOIN archivos a ON t.id_transaccion=a.id_transaccion AND a.revisado=0 WHERE e.id='$id' GROUP BY t.id_transaccion ORDER BY fecha ASC";
                $documentos = DB::select($sqldoc);
                return view('/dash.bandejaentcli',['documentos'=>$documentos]);
            }
            else {
                # code...
                return view('error.403');
            }
        }
        else {
            # code...
            return view('/');
        }
    }

    //Ver Documento Empresa
    public function documento($id)
    {
        $sqldoc ="SELECT a.id, a.extension, d.id_documento, a.nombre_original, a.tamano, e.nombre AS nombre_empresa, d.subseccion, d.mes, d.anio, a.revisado, t.tipo_documento FROM archivos a LEFT JOIN documento_archivos ad ON a.id=ad.id_archivo LEFT JOIN documentos d ON ad.id_documento=d.id_documento LEFT JOIN tipo_documentos t ON d.id_tipo_doc=t.id LEFT JOIN empresas e ON d.id_cli=e.id WHERE id_transaccion='$id' AND a.revisado < '2' GROUP BY a.id";
        $documentos = DB::select($sqldoc);
        return view('/dash.documentoster',['documentos'=>$documentos]);
    }

    //Empresas para ver documentos
    public function empresastdoc()
    {
        if (auth()->check()) {
            # code...
            if (Auth::user()->role_id == 2) {
                # code...
                //$data = Empresat::all();
                $empresacli = Auth::user()->id_empresa;
                $empresas = Empresa::where('tipo', 0)
                    ->get();
                $data = Empresat::withTrashed()
                    ->join("empresas", "empresas.id", "=", "empresats.id_cli")
                    ->select("empresats.*", "empresas.id as idclie", "empresas.nombre as nombreclie")
                    ->orderby('empresats.id')
                    ->where('id_cli', $empresacli)
                    ->get();
                return view('dash.empresastdoc', ['empresast'=>$data, 'empresas'=>$empresas]);
            }
            else {
                # code...
                return view('error.403');
            }
        }
        else {
            # code...
            return view('/');
        }
    }
}