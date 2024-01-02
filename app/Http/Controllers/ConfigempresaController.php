<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empresa;
use App\Models\Empresat;
use App\Models\Empresa_tipo_control;
use App\Models\Tipo_documento;
use App\Models\Tipo_control;
use App\Models\Security;
use App\Models\Empresa_tipo_documento;
use App\Models\Terceriza;
use App\Models\Mensaje;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class ConfigempresaController extends Controller
{
    //
    public function index($id)
    {
        try{
            DB::beginTransaction();
            //
            $date = Carbon::now();
            $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
            session(['hoy' => $hoy]);
            $sqldoc ="SELECT t.id id, e.id_tipo_doc selec, t.tipo_documento FROM tipo_documentos t LEFT JOIN empresa_tipo_documentos e ON t.id=e.id_tipo_doc AND e.id='$id' order by t.id ASC";
            $documentos = DB::select($sqldoc);
            $sqlcon ="SELECT t.id id, e.id_tipo_control selec, t.tipo_control FROM tipo_controls t LEFT JOIN empresa_tipo_controls e ON t.id=e.id_tipo_control AND e.id='$id' order by t.id ASC";
            $controles = DB::select($sqlcon);
            $data = Empresat::where('id_cli', $id)
                        ->join("empresas", "empresas.id", "=", "empresats.id_cli")
                        ->select("empresats.*", "empresas.id as idclie", "empresas.nombre as nombreclie")
                        ->orderby('empresats.id')
                        ->get();
            $empresa = Empresa::find($id);
            $sqlanio = "SELECT MAX(anio) FROM tercerizas WHERE tercerizas.id_cli='$id'";
            $anio = Terceriza::where('id_cli', $id)
                ->max('anio');
            $mes = Terceriza::where('id_cli', $id)
                ->where('anio', $anio)
                ->max('mes');

            $sqlmes = "SELECT distinct mes FROM tercerizas WHERE tercerizas.id_cli='$id' AND tercerizas.anio='$anio'";

            $sqlper = "SELECT distinct mes, anio FROM tercerizas WHERE tercerizas.id_cli='$id'";
            $periodos = DB::select($sqlper);
            $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                    ->where('id_userR', Auth::user()->id)
                    ->where('mensajes.estado', '=', '1')
                    ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                    ->get();
            $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                    ->where('estado', '=', '1')
                    ->count();
            return view('/dash.config',['bandejas'=>$bandeja, 'emails'=>$mailcount, 'empresas'=>$empresa, 'documentos'=>$documentos, 'controles'=>$controles, 'empresasper'=>$data, 'periodos'=>$periodos, 'anio'=>$anio, 'mes'=>$mes]);
            //
            DB::commit();
        /* Transaction successful. */
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            session()->flash('messaged', 'Error # 1: (ConfigempresaControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, debe notificar al Administrador del Sistema.');
            return redirect('/dashboard');
            /* Transaction failed. */
        }
    }

    public function storeformdoc(Request $request)
    {
        $input = $request->all();
        $id_empresa = $request->empresa;
        $input['documento'] = $request->input('documento');
        //Borrar datos de empresa
        try{
            DB::beginTransaction();
            //
            DB::table('empresa_tipo_documentos')->where([
                ['id',$id_empresa]
                ])->delete();
            //
            DB::commit();
           /* Transaction successful. */
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            session()->flash('messaged', 'Error # 2: (ConfigempresaControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han eliminados los datos, debe notificar al Administrador del Sistema.');
            return redirect('/dashboard');
            /* Transaction failed. */
        }

        //Insertar documento de Empresa
        $documentos=$request->input('documento');
        if (empty($documentos)) {
            # code...
        }
        else {
            # code...
            try{
                DB::beginTransaction();
                //
                foreach($documentos as $documento){
                    $ids=new Empresa_tipo_documento();
                    $ids->id=$id_empresa;
                    $ids->id_tipo_doc=$documento;
                    $ids->save();
                }
                //
                DB::commit();
               /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                session()->flash('messaged', 'Error # 3: (ConfigempresaControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                return redirect('/dashboard');
                /* Transaction failed. */
            }
        }

        $empresa = Empresa::find($id_empresa);
        $date = Carbon::now();
        $id_user = Auth::user()->id;
        $fecha = $date->format('Y-m-d');
        $hora = $date->format('h:i:s');
        $oper = 'UPDATE';
        $modulo = 'EMPRESAS';
        $descrip = 'Se ha configurado los Tipos de Documentos a la Empresa Cliente: '. $empresa->nombre;
        try{
            DB::beginTransaction();
            //
            Security::create( [
                'id_user' =>  $id_user,
                'fecha' => $fecha,
                'hora' => $hora,
                'operacion' => $oper,
                'modulo' => $modulo,
                'descrip' =>  $descrip,
            ]);
            //
            DB::commit();
           /* Transaction successful. */
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            session()->flash('messaged', 'Error # 3: (ConfigempresaControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos de Sistema de Seguridad, debe notificar al Administrador del Sistema.');
            return redirect('/dashboard');
            /* Transaction failed. */
        }
        session()->flash('messagedoc', 'Se ha configurado los Tipos de Documentos a la Empresa Cliente: '. $empresa->nombre);
        return redirect()->to('/configempresac/'. $id_empresa);
    }

    public function storeformcon(Request $request)
    {
        $input = $request->all();
        $id_empresa = $request->empresa;
        $input['control'] = $request->input('control');
        //Borrar datos de empresa
        try{
            DB::beginTransaction();
            //
            DB::table('empresa_tipo_controls')->where([
                ['id',$id_empresa]
                ])->delete();
            //
            DB::commit();
           /* Transaction successful. */
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            session()->flash('messaged', 'Error # 4: (ConfigempresaControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han eliminado los datos, debe notificar al Administrador del Sistema.');
            return redirect('/dashboard');
            /* Transaction failed. */
        }
        //Insertar documento de Empresa
        $controls=$request->input('control');
        if (empty($controls)) {
            # code...
        }
        else {
            # code...
            try{
                DB::beginTransaction();
                //
                foreach($controls as $control){
                    $ids=new Empresa_tipo_control();
                    $ids->id=$id_empresa;
                    $ids->id_tipo_control=$control;
                    $ids->save();
                }
                //
                DB::commit();
               /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                session()->flash('messaged', 'Error # 5: (ConfigempresaControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                return redirect('/dashboard');
                /* Transaction failed. */
            }
        }

        $empresa = Empresa::find($id_empresa);
        $date = Carbon::now();
        $id_user = Auth::user()->id;
        $fecha = $date->format('Y-m-d');
        $hora = $date->format('h:i:s');
        $oper = 'UPDATE';
        $modulo = 'EMPRESAS';
        $descrip = 'Se ha configurado los Tipos de Controles a la Empresa Cliente: '. $empresa->nombre;
        try{
            DB::beginTransaction();
            //
            Security::create( [
                'id_user' =>  $id_user,
                'fecha' => $fecha,
                'hora' => $hora,
                'operacion' => $oper,
                'modulo' => $modulo,
                'descrip' =>  $descrip,
            ]);
            //
            DB::commit();
           /* Transaction successful. */
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            session()->flash('messaged', 'Error # 6: (ConfigempresaControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos del Sistema de Seguridad, debe notificar al Administrador del Sistema.');
            return redirect('/dashboard');
            /* Transaction failed. */
        }
        session()->flash('messagecon', 'Se ha configurado los Tipo de Controles a la Empresa Cliente: '. $empresa->nombre);
        return redirect()->to('/configempresac/'. $id_empresa);
    }

    public function storeperempresa(Request $request)
    {
        $input = $request->all();
        $id_empresa = $request->empresa;
        $input['empresasp'] = $request->input('empresasp');
        $fecha = $request->input('periodo');
        $anio = substr($fecha,3);
        $mes = substr($fecha,0,2);
        $empresa = Empresa::find($id_empresa);
        if ($request->desasignar) {
            # code...
            if(substr($mes,0,1)==0)
            {
                $mes = substr($mes,1);
            }
            $empresasps=$request->input('empresasp');
            foreach ($empresasps as $empresasp) {
                # code...
                $sqlperemp = "SELECT * FROM tercerizas WHERE id_cli='$id_empresa' AND id_ter='$empresasp' AND mes='$mes' AND anio='$anio'";
                $peremp = DB::select($sqlperemp);
                if (count($peremp) >= 1) {
                    # code...
                    $sqldocu = "SELECT * FROM documentos WHERE id_cli='$id_empresa' AND id_ter='$empresasp' AND mes='$mes' AND anio='$anio'";
                    $docum = DB::select($sqldocu);
                    if (count($docum) >= 1) {
                        # code...
                    }
                    else {
                        # code...
                        $borraper=Terceriza::where('id_cli', $id_empresa)
                            ->where('id_ter', $empresasp)
                            ->where('mes', $mes)
                            ->where('anio', $anio)
                            ->delete();
                        $date = Carbon::now();
                        $id_user = Auth::user()->id;
                        $fecha = $date->format('Y-m-d');
                        $hora = $date->format('h:i:s');
                        $oper = 'UPDATE';
                        $modulo = 'EMPRESAS';
                        $empresaterc = Empresat::find($empresasp);
                        $descrip = 'Se ha desasignado el Período '. $mes .'-'.$anio.' a las Empresas Tercerizadas de:  '. $empresaterc->razon;
                        try{
                            DB::beginTransaction();
                            //
                            Security::create( [
                                'id_user' =>  $id_user,
                                'fecha' => $fecha,
                                'hora' => $hora,
                                'operacion' => $oper,
                                'modulo' => $modulo,
                                'descrip' =>  $descrip,
                            ]);
                            //
                            DB::commit();
                           /* Transaction successful. */
                        }
                        catch(\Illuminate\Database\QueryException $e)
                        {
                            DB::rollback();
                            session()->flash('messaged', 'Error # 7: (ConfigempresaControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos del Sistema de Seguridad, debe notificar al Administrador del Sistema.');
                            return redirect('/dashboard');
                            /* Transaction failed. */
                        }
                    }
                }
                else {
                    # code...
                }
            }
            session()->flash('message', 'Se ha desasignado el Período '. $mes .'-'.$anio.' a la Empresa Tercerizada: '. $empresa->nombre);
            #fin desasignar
        }
        else {
            # code...
            if(substr($mes,0,1)==0)
            {
                $mes = substr($mes,1);
            }
            //Insertar periodo de Empresa
            $id_tercerizacion = Terceriza::max('id_tercerizacion');
            $empresasps=$request->input('empresasp');
            try{
                DB::beginTransaction();
                //
                foreach($empresasps as $empresasp){
                    $sqlperemp = "SELECT * FROM tercerizas WHERE id_cli='$id_empresa' AND id_ter='$empresasp' AND mes='$mes' AND anio='$anio'";
                    $peremp = DB::select($sqlperemp);
                    if (count($peremp) >= 1) {
                        # code...
                    }
                    else {
                        # code...
                        $id_tercerizacion+=1;
                        $ids=new Terceriza();
                        $ids->id_tercerizacion=$id_tercerizacion;
                        $ids->id_cli=$id_empresa;
                        $ids->id_ter=$empresasp;
                        $ids->anio=$anio;
                        $ids->mes=$mes;
                        $ids->estado=0;
                        $ids->save();

                        $date = Carbon::now();
                        $id_user = Auth::user()->id;
                        $fecha = $date->format('Y-m-d');
                        $hora = $date->format('h:i:s');
                        $oper = 'UPDATE';
                        $modulo = 'EMPRESAS';
                        $empresaterc = Empresat::find($empresasp);
                        $descrip = 'Se ha asignado el Período '. $mes .'-'.$anio.' a la Empresa Tercerizada:  '. $empresaterc->razon;
                        Security::create( [
                            'id_user' =>  $id_user,
                            'fecha' => $fecha,
                            'hora' => $hora,
                            'operacion' => $oper,
                            'modulo' => $modulo,
                            'descrip' =>  $descrip,
                        ]);
                    }
                }
                session()->flash('message', 'Se ha configurado el Período '. $mes .'-'.$anio.' a las Empresas Tercerizadas de: '. $empresa->nombre);
                //
                DB::commit();
               /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                session()->flash('messaged', 'Error # 8: (ConfigempresaControlller) - Código de error:  ' . $e->getCode() . ' - ' . $e->getMessage() . '. Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                return redirect('/dashboard');
                /* Transaction failed. */
            }
        }
        return redirect()->to('/admempresas');
    }
}