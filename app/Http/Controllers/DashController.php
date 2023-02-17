<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Empresa;
use App\Models\Empresat;
use App\Models\Empleado;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\MessageRecievedContact;
use Illuminate\Mail\SentMessage;


class DashController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }
    /**
     * FUNCIONES
     */
    public function dashboard()
    {
        //
        $countuser = User::where('estado','=','1')->count();
        $empclientes = Empresa::where('tipo','=','0')->count();
        $emptercera = Empresat::all()->count();
        $empleados = Empleado::all()->count();
        $date = Carbon::now();
        $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
        session(['hoy' => $hoy]);
        $date = $date->format('Y-m-d');
        $fecha = Carbon::parse($date);
        $anio =$fecha->year;
        session(['anio' => $anio]);
        if (auth()->check())
        {
            if(Auth::user()->role_id == 0){
                # code...Admin
                $rolcode = 0;
                return view("dash/dashboard", ['users'=>$countuser, 'empclientes'=>$empclientes, 'empterceras'=>$emptercera, 'empleados'=>$empleados, 'rolcode'=>$rolcode]);
            }
            elseif (Auth::user()->role_id == 1) {
                # code...User
                $rolcode = 1;
                return view("dash/dashboard", ['users'=>$countuser, 'empclientes'=>$empclientes, 'empterceras'=>$emptercera, 'empleados'=>$empleados, 'rolcode'=>$rolcode]);
            }
            elseif (Auth::user()->role_id == 2) {
                # code...Cliente
                $rolcode = 2;
                $empresa = Auth::user()->id_empresa;
                $clitercerizadas =Empresat::where('id_cli','=', $empresa)->count();
                $empleadoter = Empleado::withTrashed()
                    ->join("empleado_empresas", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->join('empresats', 'empleado_empresas.id_ter', '=', 'empresats.id')
                    ->join('empresas', 'empresas.id', '=', 'empresats.id_cli')
                    ->select("empleados.id AS ID_EMPLEADO", "empleados.nombre AS NOMBRE", "empleados.deleted_at", "empleados.apellido AS APELLIDO", "empleados.ci AS CI", "empresats.id AS ID_EMPRESA", "empresats.nombre AS NOMBRE_EMPRESA", "empresas.id as ID_CLIENTE", "empresas.id as ID_CLIENTE", "empresas.nombre AS NOMBRE_CLIENTE", "empleado_empresas.ingreso AS INGRESO", "empleado_empresas.egreso AS EGRESO")
                    ->where('empleado_empresas.id_cli', $empresa)
                    ->where('empleado_empresas.egreso', '0000-00-00')
                    ->count();
                $egresadoter = Empleado::withTrashed()
                    ->join("empleado_empresas", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->join('empresats', 'empleado_empresas.id_ter', '=', 'empresats.id')
                    ->join('empresas', 'empresas.id', '=', 'empresats.id_cli')
                    ->select("empleados.id AS ID_EMPLEADO", "empleados.nombre AS NOMBRE", "empleados.deleted_at", "empleados.apellido AS APELLIDO", "empleados.ci AS CI", "empresats.id AS ID_EMPRESA", "empresats.nombre AS NOMBRE_EMPRESA", "empresas.id as ID_CLIENTE", "empresas.id as ID_CLIENTE", "empresas.nombre AS NOMBRE_CLIENTE", "empleado_empresas.ingreso AS INGRESO", "empleado_empresas.egreso AS EGRESO")
                    ->where('empleado_empresas.id_cli', $empresa)
                    ->where('empleado_empresas.egreso', '!=', '0000-00-00')
                    ->count();
                return view("dash/dashboard", ['egresadoter'=>$egresadoter, 'empclientes'=>$empclientes, 'clitercerizadas'=>$clitercerizadas, 'empleadoter'=>$empleadoter, 'rolcode'=>$rolcode]);
            }
            elseif (Auth::user()->role_id == 3) {
                # code...Tercerizado
                $rolcode = 3;
                $empresa = Auth::user()->id_empresa;
                $empleadoter = Empleado::withTrashed()
                    ->join("empleado_empresas", "empleados.id", "=", "empleado_empresas.id_empl")
                    ->join('empresats', 'empleado_empresas.id_ter', '=', 'empresats.id')
                    ->join('empresas', 'empresas.id', '=', 'empresats.id_cli')
                    ->select("empleados.id AS ID_EMPLEADO", "empleados.nombre AS NOMBRE", "empleados.deleted_at", "empleados.apellido AS APELLIDO", "empleados.ci AS CI", "empresats.id AS ID_EMPRESA", "empresats.nombre AS NOMBRE_EMPRESA", "empresas.id as ID_CLIENTE", "empresas.id as ID_CLIENTE", "empresas.nombre AS NOMBRE_CLIENTE", "empleado_empresas.ingreso AS INGRESO", "empleado_empresas.egreso AS EGRESO")
                    ->where('empleado_empresas.id_ter', $empresa)
                    ->count();
                return view("dash/dashboard", ['users'=>$countuser, 'empclientes'=>$empclientes, 'empterceras'=>$emptercera, 'empleados'=>$empleadoter, 'rolcode'=>$rolcode]);
            }
        }
        else {
            # code...
            return view("policy");
        }

        //return view("dash/dashboard", ['users'=>$countuser, 'empclientes'=>$empclientes, 'empterceras'=>$emptercera, 'empleados'=>$empleados]);

    }

    /**
     * Enviar Mail Contacto
     *
     *
     */
    public function contacto(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
            'email' => 'required|email',
            'message' => 'required|min:3|max:150|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
        ]);
        $data = array(
            'name'      =>  $request->input('name'),
            'email'      =>  $request->input('email'),
            'message'   =>   $request->input('message')
        );
        $emailatx = 'director.general@piadox.com';
        if (Mail::to($emailatx)->send(new MessageRecievedContact($data)) instanceof SentMessage) {
            // mail sent OK
            return redirect()->to('/dashboard')->with('success', 'Mensaje enviado correctamente');
        } else {
            // fail to send
            return redirect()->to('/dashboard')->with('error', 'Mensaje no se ha enviado');
        }
        //return redirect()->to('/dashboard');
        //return redirect('/dashboard');
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}