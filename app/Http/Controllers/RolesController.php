<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;
use Illuminate\Mail\SentMessage;
use App\Mail\MessageExceptionSystem;
use App\Models\Role;
use Exception;
use Throwable;

class RolesController extends Controller
{
    /**
     * Asignar usuarios a Roles.
     */
    public function rolesassignusers($id): View|RedirectResponse
    {
        try {
            //code...
            DB::beginTransaction();
            $date = Carbon::now();
            $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
            session(['hoy' => $hoy]);
            $date = $date->format('Y-m-d');
            $fecha = Carbon::parse($date);
            $anio = $fecha->year;
            $anioa = $anio - 1;
            session(['anio' => $anio]);
            session(['anioa' => $anioa]);
            $user = Auth::user();
            $role = Role::find($id);
            $roleId = $role->id;
            $roleName = $role->name;
            if ($role->name == 'Cliente') {
                # code...
                $tipo = '0';
            }
            elseif ($role->name == 'Tercerizado') {
                # code...
                $tipo = '1';
            }
            else {
                # code...
                $tipo = '3';
            }
            DB::commit();
            return view("dash.roleassingusers", compact('user', 'roleId', 'tipo', 'roleName'));
        }
        catch(QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 1001: (RolesController). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'sql' => $e->getSql(),
                    'bindings' => $e->getBindings(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
            session()->flash('error', 'Error # 1001: (RolesController). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 1001: (RolesController). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage(),
                    'sql' => $e->getSql(),
                    'bindings' => $e->getBindings(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
            );
            $emailexception = 'piadoxsrl@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
        }
        catch (ValidationException $e) {
            DB::rollBack();
            Log::error('Error # 1002: (RolesController). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'errors' => $e->errors()
            ]);
            session()->flash('error', 'Error # 1002: (RolesController). Ha ocurrido un error inesperado.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 1002: (RolesController). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            );
            $emailexception = 'piadoxsrl@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
        }
        catch (Throwable $e) {
            DB::rollBack();
            Log::critical('Error # 1003: (RolesController). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            session()->flash('error', 'Error # 1003: (RolesController). Ha ocurrido un error inesperado.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 1003: (RolesController). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            );
            $emailexception = 'piadoxsrl@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
        }
        catch (Exception $e) {
            Log::error('Error # 1004: (RolesController). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
            session()->flash('error', 'Error # 1004: (RolesController). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 1004: (RolesController). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
            );
            $emailexception = 'piadoxsrl@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
        }
        catch(\Illuminate\Http\Request $e)
        {
            Log::error('Error # 1005: (RolesController). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
            session()->flash('error', 'Error # 1005: (RolesController). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 1005: (RolesController). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
            );
            $emailexception = 'piadoxsrl@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
        }
    }

    public function rolesassignpermissions($id): View|RedirectResponse
    {
        try {
            //code...
            DB::beginTransaction();
            $date = Carbon::now();
            $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
            session(['hoy' => $hoy]);
            $date = $date->format('Y-m-d');
            $fecha = Carbon::parse($date);
            $anio = $fecha->year;
            $anioa = $anio - 1;
            session(['anio' => $anio]);
            session(['anioa' => $anioa]);
            $role = Role::find($id);
            $roleId = $role->id;
            $roleName = $role->name;
            DB::commit();
            return view("dash.rolesassignpermissions", compact('roleId', 'roleName'));
        }
        catch(QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 2001: (RolesController). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'sql' => $e->getSql(),
                    'bindings' => $e->getBindings(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
            session()->flash('error', 'Error # 2001: (RolesController). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 2001: (RolesController). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage(),
                    'sql' => $e->getSql(),
                    'bindings' => $e->getBindings(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
            );
            $emailexception = 'piadoxsrl@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
        }
        catch (ValidationException $e) {
            DB::rollBack();
            Log::error('Error # 2002: (RolesController). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'errors' => $e->errors()
            ]);
            session()->flash('error', 'Error # 2002: (RolesController). Ha ocurrido un error inesperado.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 2002: (RolesController). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            );
            $emailexception = 'piadoxsrl@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
        }
        catch (Throwable $e) {
            DB::rollBack();
            Log::critical('Error # 2003: (RolesController). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            session()->flash('error', 'Error # 2003: (RolesController). Ha ocurrido un error inesperado.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 2003: (RolesController). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            );
            $emailexception = 'piadoxsrl@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
        }
        catch (Exception $e) {
            Log::error('Error # 2004: (RolesController). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
            session()->flash('error', 'Error # 2004: (RolesController). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 2004: (RolesController). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
            );
            $emailexception = 'piadoxsrl@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
        }
        catch(\Illuminate\Http\Request $e)
        {
            Log::error('Error # 2005: (RolesController). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
            session()->flash('error', 'Error # 2005: (RolesController). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 2005: (RolesController). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
            );
            $emailexception = 'piadoxsrl@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
        }
    }
}
