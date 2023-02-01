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

class RolUsuarioController extends Controller
{
    //Usuarios
    public function usuarios()
    {
        if (auth()->check()) {
            # code...
            if (Auth::user()->role_id == 1) {
                # code...
                $roles = Role::all();
                $empresasc = null;
                $empresas = Empresa::all();
                $empresats = Empresa::all()->where('tipo', 1);
                $empresacs = Empresa::all()->where('tipo', 0);
                $date = Carbon::now();
                $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
                session(['hoy' => $hoy]);
                $data = User::withTrashed()
                    ->join("roles", "roles.id", "=", "users.role_id")
                    ->join('empresas', 'empresas.id', '=', 'users.id_empresa')
                    ->select("users.*", "roles.id as idrol", "roles.nombre", "empresas.nombre as nombreemp")
                    ->orderby('users.id')
                    ->get();
                return view('/dash.usersview',['usuarios'=>$data]);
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

    //Roles
    public function roles()
    {
        if (auth()->check()) {
            # code...
            if (Auth::user()->role_id == 1) {
                # code...
               // $data = Role::all();
               $data = Role::withTrashed()->get();
                return view('dash.rolesview', ['roles'=>$data]);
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

    //Permisos
    public function permisos()
    {
        if (auth()->check()) {
            # code...
            if (Auth::user()->role_id == 1) {
                # code...
                $data = Permission::all();
                return view('dash.permisosview', ['permisos'=>$data]);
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

    //Empresas Clientes
    public function empresa()
    {
        if (auth()->check()) {
            # code...
            if (Auth::user()->role_id == 1) {
                # code...
                $data = Empresa::withTrashed()
                ->where('tipo', 0)
                ->get();
            return view('dash.empresasview', ['empresas'=>$data]);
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

    //Empresas Tercerizadas
    public function empresat()
    {
        if (auth()->check()) {
            # code...
            if (Auth::user()->role_id == 1) {
                # code...
                //$data = Empresat::all();
                $empresas = Empresa::where('tipo', 0)
                    ->get();
                $data = Empresat::withTrashed()
                    ->join("empresas", "empresas.id", "=", "empresats.id_cli")
                    ->select("empresats.*", "empresas.id as idclie", "empresas.nombre as nombreclie")
                    ->orderby('empresats.id')
                    ->get();
                return view('dash.empresastview', ['empresast'=>$data, 'empresas'=>$empresas]);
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
            if (Auth::user()->role_id == 1) {
                # code...
                $empresas = Empresat::all();
                $data = Empleado::withTrashed()
                    ->join("empleado_empresas", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->join('empresats', 'empleado_empresas.id_ter', '=', 'empresats.id')
                    ->join('empresas', 'empresas.id', '=', 'empresats.id_cli')
                    ->select("empleados.id AS ID_EMPLEADO", "empleados.nombre AS NOMBRE", "empleados.deleted_at", "empleados.apellido AS APELLIDO", "empleados.ci AS CI", "empresats.id AS ID_EMPRESA", "empresats.nombre AS NOMBRE_EMPRESA", "empresas.id as ID_CLIENTE", "empresas.id as ID_CLIENTE", "empresas.nombre AS NOMBRE_CLIENTE", "empleado_empresas.ingreso AS INGRESO", "empleado_empresas.egreso AS EGRESO")
                    ->orderby('empleado_empresas.id')
                    ->get();
                return view('dash.empleadosview', ['empleados'=>$data, 'empresas'=>$empresas]);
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
    public function bandent()
    {
        $sqldoc ="SELECT t.id_transaccion, e.nombre AS nombre_empresa, u.name, u.role_id, DATE_FORMAT(t.fecha, '%Y/%m/%d %H:%i') AS fecha FROM transacciones t LEFT JOIN users u ON u.id=t.id_usuario LEFT JOIN empresas e ON u.id_empresa=e.id JOIN archivos a ON t.id_transaccion=a.id_transaccion AND a.revisado=0 GROUP BY t.id_transaccion ORDER BY fecha ASC";
        $documentos = DB::select($sqldoc);
        return view('/dash.bandejaentview',['documentos'=>$documentos]);
    }

    //Documentos
    public function documento($id)
    {
        $sqldoc ="SELECT a.id, a.extension, d.id_documento, a.nombre_original, a.tamano, e.nombre AS nombre_empresa, d.subseccion, d.mes, d.anio, a.revisado, t.tipo_documento FROM archivos a LEFT JOIN documento_archivos ad ON a.id=ad.id_archivo LEFT JOIN documentos d ON ad.id_documento=d.id_documento LEFT JOIN tipo_documentos t ON d.id_tipo_doc=t.id LEFT JOIN empresas e ON d.id_cli=e.id WHERE id_transaccion='$id' AND a.revisado < '2' GROUP BY a.id";
        $documentos = DB::select($sqldoc);
        return view('/dash.documentosview',['documentos'=>$documentos]);
    }

    public function documentos()
    {
        $sqldoc ="SELECT t.id_transaccion, e.nombre AS nombre_empresa, u.name, u.role_id, DATE_FORMAT(t.fecha, '%Y/%m/%d %H:%i') AS fecha FROM transacciones t LEFT JOIN users u ON u.id=t.id_usuario LEFT JOIN empresas e ON u.id_empresa=e.id JOIN archivos a ON t.id_transaccion=a.id_transaccion GROUP BY t.id_transaccion ORDER BY fecha ASC";
        $documentos = DB::select($sqldoc);
        return view('/dash.documentview',['documentos'=>$documentos]);
    }

    public function documentoad($id)
    {
        $sqldoc ="SELECT a.id, a.extension, d.id_documento, a.nombre_original, a.tamano, e.nombre AS nombre_empresa, d.subseccion, d.mes, d.anio, a.revisado, t.tipo_documento FROM archivos a LEFT JOIN documento_archivos ad ON a.id=ad.id_archivo LEFT JOIN documentos d ON ad.id_documento=d.id_documento LEFT JOIN tipo_documentos t ON d.id_tipo_doc=t.id LEFT JOIN empresas e ON d.id_cli=e.id WHERE id_transaccion='$id' GROUP BY a.id";
        $documentos = DB::select($sqldoc);
        return view('/dash.documentosadview',['documentos'=>$documentos]);
    }
}