<?php

namespace App\Http\Livewire;

use App\Mail\MessageExceptionSystem;
use App\Models\Archivo;
use App\Models\Empresa;
use App\Models\Empresat;
use App\Models\Security;
use Carbon\Carbon;
use Illuminate\Console\View\Components\Alert;
use Illuminate\Mail\SentMessage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class BandejaPpal extends Component
{
    public $empresa, $empresat, $counteliminar, $mostrar, $mostrarD, $documento, $periodo, $permisos, $mes, $anio, $empresa_c, $empresa_t;
    public $empresas = [];
    public $empresast = [];
    public $documentos = [];

    protected $listeners = ['bandejasecond', 'noconfirmar', 'confirmarbp', 'eliminar', 'datossec', 'refresh'];

    public function mount()
    {
        $this->empresas = Empresa::where('tipo', 0)
                                    ->get();
        $this->empresast = collect();
        $this->periodo = '';
        $this->counteliminar = 1;
    }

    public function updatedEmpresa($value)
    {
        $this->empresast = Empresat::where('id_cli', $value)->get();
        $this->mostrar = 1;
        $this->mostrarD = 1;
    }

    public function DocumentData()
    {
        if (auth()->check()) {
            # code...
            $this->mostrar = 2;
            $id_user = Auth::user()->id;
            $data = [
                $this->empresa,
                $this->empresat,
                $this->periodo
            ];
            $this->mostrarD = 2;
            $empresa = $this->empresa;
            $empresa_t = $this->empresat;
            $periodo = $this->periodo;
            $anio = substr($this->periodo,0,4);
            $mes = substr($this->periodo,5,2);
            try{
                DB::beginTransaction();
                $sqldoc ="SELECT a.id, a.extension, a.id_transaccion, d.id_documento, a.nombre_original, a.tamano,
                    e.nombre AS nombre_empresa, e.razon AS razon_empresa, d.subseccion,
                    d.mes, d.anio, a.revisado, t.tipo_documento, tr.fecha FROM archivos a
                    LEFT JOIN transacciones tr on tr.id_transaccion=a.id_transaccion
                    LEFT JOIN documento_archivos ad ON a.id=ad.id_archivo
                    LEFT JOIN documentos d ON ad.id_documento=d.id_documento
                    LEFT JOIN tipo_documentos t ON d.id_tipo_doc=t.id
                    LEFT JOIN empresas e ON d.id_ter=e.id
                    WHERE d.id_cli='$this->empresa' and d.id_ter='$this->empresat' and d.mes='$mes' and d.anio='$anio' AND a.revisado!='3' AND a.estado='1' GROUP BY a.id";
                $this->documentos = DB::select($sqldoc);
                $sqlpermisos = "SELECT * FROM permisos WHERE permisos.id_usuario='$id_user'";
                $this->permisos = DB::select($sqlpermisos);
                DB::commit();
                /* Transaction successful. */
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 1: (BandejaPpal). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 1: (BandejaPpal). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 1: (BandejaPpal). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }

        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador BandejaPpal, function: DocumentData()');
            return view('/');
        }
    }

    public function confirmarbp($id)
    {
        $id_user = Auth::user()->id;
        $anio = substr($this->periodo,0,4);
        $mes = substr($this->periodo,5,2);
        try{
            DB::beginTransaction();
            $sqldoc ="SELECT a.id, a.extension, a.id_transaccion, d.id_documento, a.nombre_original, a.tamano,
                e.nombre AS nombre_empresa, e.razon AS razon_empresa, d.subseccion,
                d.mes, d.anio, a.revisado, t.tipo_documento, tr.fecha FROM archivos a
                LEFT JOIN transacciones tr on tr.id_transaccion=a.id_transaccion
                LEFT JOIN documento_archivos ad ON a.id=ad.id_archivo
                LEFT JOIN documentos d ON ad.id_documento=d.id_documento
                LEFT JOIN tipo_documentos t ON d.id_tipo_doc=t.id
                LEFT JOIN empresas e ON d.id_ter=e.id
                WHERE d.id_cli='$this->empresa' and d.id_ter='$this->empresat' and d.mes='$mes' and d.anio='$anio' AND a.revisado!='3' AND a.estado='1' GROUP BY a.id";
            $this->documentos = DB::select($sqldoc);
            $sqlpermisos = "SELECT * FROM permisos WHERE permisos.id_usuario='$id_user'";
            $this->permisos = DB::select($sqlpermisos);
            $nombre = Archivo::find($id);
            DB::commit();
            /* Transaction successful. */
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 2: (BandejaPpal). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
            session()->flash('messaged', 'Error # 2: (BandejaPpal). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 2: (BandejaPpal). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage()
            );
            $emailexception = 'regis.cacerest@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
            /* Transaction failed. */
        }
        $id_t =  session()->get('id_t');
        $file = $nombre->id.'.'.$nombre->extension;
        if (Storage::disk('public')->exists($file)) {
            # code...
            try{
                DB::beginTransaction();
                DB::table('archivos')
                ->where('id', $id)
                ->update(['revisado' => 1]);
                $date = Carbon::now();
                $id_user = Auth::user()->id;
                $fecha = $date->format('Y-m-d');
                $hora = $date->format('h:i:s');
                $oper = 'UPDATE';
                $modulo = 'DOCUMENTOS';
                $descrip = 'Se ha verificado el Documento '.$nombre->nombre_original;
                Security::create( [
                    'id_user' =>  $id_user,
                    'fecha' => $fecha,
                    'hora' => $hora,
                    'operacion' => $oper,
                    'modulo' => $modulo,
                    'descrip' =>  $descrip,
                ]);
                DB::commit();
                /* Transaction successful. */
                Log::info('Se ha verificado el Documento '.$nombre->nombre_original,
                [
                    'módulo' => 'DOCUMENTOS',
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 3: (BandejaPpal). Ha ocurrido un error inesperado.',
                    [
                        'error' => $e->getMessage(),
                        'code' =>  $e->getCode(),
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
                session()->flash('messaged', 'Error # 3: (BandejaPpal). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 3: (BandejaPpal). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
        }
        else {
            # code...
            $this->emit('noexistFile', $nombre->nombre_original);
        }
    }

    public function noconfirmar($id)
    {
        $id_user = Auth::user()->id;
        $anio = substr($this->periodo,0,4);
        $mes = substr($this->periodo,5,2);
        try{
            DB::beginTransaction();
            $sqldoc ="SELECT a.id, a.extension, a.id_transaccion, d.id_documento, a.nombre_original, a.tamano,
                e.nombre AS nombre_empresa, e.razon AS razon_empresa, d.subseccion,
                d.mes, d.anio, a.revisado, t.tipo_documento, tr.fecha FROM archivos a
                LEFT JOIN transacciones tr on tr.id_transaccion=a.id_transaccion
                LEFT JOIN documento_archivos ad ON a.id=ad.id_archivo
                LEFT JOIN documentos d ON ad.id_documento=d.id_documento
                LEFT JOIN tipo_documentos t ON d.id_tipo_doc=t.id
                LEFT JOIN empresas e ON d.id_ter=e.id
                WHERE d.id_cli='$this->empresa' and d.id_ter='$this->empresat' and d.mes='$mes' and d.anio='$anio' AND a.revisado!='3' AND a.estado='1' GROUP BY a.id";
            $this->documentos = DB::select($sqldoc);
            $sqlpermisos = "SELECT * FROM permisos WHERE permisos.id_usuario='$id_user'";
            $this->permisos = DB::select($sqlpermisos);
            $nombre = Archivo::find($id);
            DB::commit();
            /* Transaction successful. */
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 4: (BandejaPpal). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
            session()->flash('messaged', 'Error # 4: (BandejaPpal). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 4: (BandejaPpal). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage()
            );
            $emailexception = 'regis.cacerest@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
            /* Transaction failed. */
        }

        $id_t =  session()->get('id_t');
        $file = $nombre->id.'.'.$nombre->extension;
        if (Storage::disk('public')->exists($file)) {
            # code...
            try{
                DB::beginTransaction();
                DB::table('archivos')
                    ->where('id', $id)
                    ->update(['revisado' => 2]);
                $date = Carbon::now();
                $id_user = Auth::user()->id;
                $fecha = $date->format('Y-m-d');
                $hora = $date->format('h:i:s');
                $oper = 'UPDATE';
                $modulo = 'DOCUMENTOS';
                $descrip = 'No se ha verificado el Documento '.$nombre->nombre_original;
                Security::create( [
                        'id_user' =>  $id_user,
                        'fecha' => $fecha,
                        'hora' => $hora,
                        'operacion' => $oper,
                        'modulo' => $modulo,
                        'descrip' =>  $descrip,
                ]);
                DB::commit();
                /* Transaction successful. */
                Log::info('No se ha verificado el Documento '.$nombre->nombre_original,
                [
                    'módulo' => 'DOCUMENTOS',
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 5: (BandejaPpal). Ha ocurrido un error inesperado.',
                    [
                        'error' => $e->getMessage(),
                        'code' =>  $e->getCode(),
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
                session()->flash('messaged', 'Error # 5: (BandejaPpal). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 5: (BandejaPpal). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
        }
        else {
            # code...
            $this->emit('noexistFile', $nombre->nombre_original);
        }
    }

    public function eliminar($id)
    {
        $id_user = Auth::user()->id;
        $anio = substr($this->periodo,0,4);
        $mes = substr($this->periodo,5,2);
        try{
            DB::beginTransaction();
            $sqldoc ="SELECT a.id, a.extension, a.id_transaccion, d.id_documento, a.nombre_original, a.tamano,
                e.nombre AS nombre_empresa, e.razon AS razon_empresa, d.subseccion,
                d.mes, d.anio, a.revisado, t.tipo_documento, tr.fecha FROM archivos a
                LEFT JOIN transacciones tr on tr.id_transaccion=a.id_transaccion
                LEFT JOIN documento_archivos ad ON a.id=ad.id_archivo
                LEFT JOIN documentos d ON ad.id_documento=d.id_documento
                LEFT JOIN tipo_documentos t ON d.id_tipo_doc=t.id
                LEFT JOIN empresas e ON d.id_ter=e.id
                WHERE d.id_cli='$this->empresa' and d.id_ter='$this->empresat' and d.mes='$mes' and d.anio='$anio' AND a.revisado!='3' AND a.estado='1' GROUP BY a.id";
            $this->documentos = DB::select($sqldoc);
            $sqlpermisos = "SELECT * FROM permisos WHERE permisos.id_usuario='$id_user'";
            $this->permisos = DB::select($sqlpermisos);
            $nombre = Archivo::find($id);
            DB::commit();
            /* Transaction successful. */
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 6: (BandejaPpal). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
            session()->flash('messaged', 'Error # 6: (BandejaPpal). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 6: (BandejaPpal). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage()
            );
            $emailexception = 'regis.cacerest@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
            /* Transaction failed. */
        }

        $file = $nombre->id.'.'.$nombre->extension;
        if (Storage::disk('public')->exists($file)) {
            # code...
            try{
                DB::beginTransaction();
                DB::table('archivos')
                    ->where('id', $id)
                    ->update(['revisado' => 3]);
                Storage::disk('public')->delete($file);
                $this->counteliminar = 2;
                $date = Carbon::now();
                $id_user = Auth::user()->id;
                $fecha = $date->format('Y-m-d');
                $hora = $date->format('h:i:s');
                $oper = 'DELETE';
                $modulo = 'DOCUMENTOS';
                $descrip = 'Se ha eliminado el Documento '.$nombre->nombre_original;
                Security::create( [
                    'id_user' =>  $id_user,
                    'fecha' => $fecha,
                    'hora' => $hora,
                    'operacion' => $oper,
                    'modulo' => $modulo,
                    'descrip' =>  $descrip,
                ]);
                DB::commit();
                /* Transaction successful. */
                Log::info('Se ha eliminado el Documento '.$nombre->nombre_original,
                [
                    'módulo' => 'DOCUMENTOS',
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
            }
            catch(\Illuminate\Database\QueryException $e)
            {
                DB::rollback();
                Log::error('Error # 7: (BandejaPpal). Ha ocurrido un error inesperado.',
                [
                    'error' => $e->getMessage(),
                    'code' =>  $e->getCode(),
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                session()->flash('messaged', 'Error # 7: (BandejaPpal). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                $dataexception = array(
                    'code'      =>  $e->getCode(),
                    'error'      =>  'Error # 7: (BandejaPpal). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                    'message'   =>   $e->getMessage()
                );
                $emailexception = 'regis.cacerest@gmail.com';
                Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                return redirect('/dashboard');
                /* Transaction failed. */
            }
            //$this->emit('reviewSectionRefresh');
        }
        else {
            # code...
            if ($this->counteliminar == 1) {
                # code...
                $this->emit('noexistFile', $nombre->nombre_original);

            }
            else {
                # code...
                $this->counteliminar == 1;
            }

        }
    }

    public function bandejasecond($id)
    {
        if (auth()->check()) {
            # code...
            $id_user = Auth::user()->id;
            $anio = substr($this->periodo,0,4);
            $mes = substr($this->periodo,5,2);
            $sqldoc ="SELECT a.id, a.extension, a.id_transaccion, d.id_documento, a.nombre_original, a.tamano,
                e.nombre AS nombre_empresa, e.razon AS razon_empresa, d.subseccion,
                d.mes, d.anio, a.revisado, t.tipo_documento, tr.fecha FROM archivos a
                LEFT JOIN transacciones tr on tr.id_transaccion=a.id_transaccion
                LEFT JOIN documento_archivos ad ON a.id=ad.id_archivo
                LEFT JOIN documentos d ON ad.id_documento=d.id_documento
                LEFT JOIN tipo_documentos t ON d.id_tipo_doc=t.id
                LEFT JOIN empresas e ON d.id_ter=e.id
                WHERE d.id_cli='$this->empresa' and d.id_ter='$this->empresat' and d.mes='$mes' and d.anio='$anio' AND a.revisado!='3' AND a.estado='1' GROUP BY a.id";
            $this->documentos = DB::select($sqldoc);
            $sqlpermisos = "SELECT * FROM permisos WHERE permisos.id_usuario='$id_user'";
            $this->permisos = DB::select($sqlpermisos);
            //

            $nombre = Archivo::find($id);
            $file = $nombre->id.'.'.$nombre->extension;
            if (Storage::disk('public')->exists($file)) {
                # code...
                try{
                    DB::beginTransaction();
                    DB::table('archivos')
                    ->where('id', $id)
                    ->update(['estado' => 2]);
                    $date = Carbon::now();
                    $id_user = Auth::user()->id;
                    $fecha = $date->format('Y-m-d');
                    $hora = $date->format('h:i:s');
                    $oper = 'DELETE';
                    $modulo = 'DOCUMENTOS';
                    $descrip = 'Se ha eliminado el Documento '.$nombre->nombre_original;
                    Security::create( [
                        'id_user' =>  $id_user,
                        'fecha' => $fecha,
                        'hora' => $hora,
                        'operacion' => $oper,
                        'modulo' => $modulo,
                        'descrip' =>  $descrip,
                    ]);
                    DB::commit();
                    /* Transaction successful. */
                    Log::info('Se ha eliminado el Documento '.$nombre->nombre_original,
                    [
                        'módulo' => 'DOCUMENTOS',
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
                }
                catch(\Illuminate\Database\QueryException $e)
                {
                    DB::rollback();
                    Log::error('Error # 8: (BandejaPpal). Ha ocurrido un error inesperado.',
                    [
                        'error' => $e->getMessage(),
                        'code' =>  $e->getCode(),
                        'user_id' => Auth::user()->id,
                        'user_name' => Auth::user()->name
                    ]);
                    session()->flash('messaged', 'Error # 8: (BandejaPpal). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
                    $dataexception = array(
                        'code'      =>  $e->getCode(),
                        'error'      =>  'Error # 8: (BandejaPpal). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                        'message'   =>   $e->getMessage()
                    );
                    $emailexception = 'regis.cacerest@gmail.com';
                    Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
                    return redirect('/dashboard');
                    /* Transaction failed. */
                }
            }
            else {
                # code...
                $this->emit('noexistFile', $nombre->nombre_original);
            }
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador BandejaPpal, function: bandejasecond()');
            return view('/');
        }
    }

    public function bsecondppal()
    {

        return redirect()->route('bandsecondppal', [$this->empresa, $this->empresat, $this->periodo]);
    }

    public function render()
    {
        if (auth()->check()) {
            # code...
            if (Auth::user()->role_id == 0) {
                # code...
                return view('livewire.bandeja-ppal', [
                    'documentos' => $this->documentos,
                ]);
            } else {
                # code...
                Log::warning('Error 403. '. Auth::user()->role_id.' No es Administrador.');
                return view('error.403');
            }

        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador Categorias.');
            return view('/');
        }
    }
}
