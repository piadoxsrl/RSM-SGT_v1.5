<?php

namespace App\Http\Livewire;

use App\Mail\MessageExceptionSystem;
use App\Models\Archivo;
use App\Models\Empresa;
use App\Models\Empresat;
use App\Models\Security;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Throwable;
use Livewire\Component;

class BandejaPpal extends Component
{
    public $empresa, $empresat, $counteliminar, $mostrar, $mostrarD, $documento, $periodo, $mes, $anio, $empresa_c, $empresa_t;
    public $empresas = [];
    public $empresast = [];
    public $documentos = [];
    public $searchTerm = '';
    public $selectedItem = null;

    // Asegúrate de que estos listeners estén en la vista donde se usan los emits de JS.
    protected $listeners = ['bandejasecond', 'noconfirmar', 'confirmarbp', 'eliminar', 'datossec', 'refresh'];

    public function mount()
    {
        $this->empresas = Empresa::where('tipo', 0)->get();
        $this->empresast = collect();
        $this->periodo = '';
        $this->counteliminar = 1;
        // Inicializar documentos para que no haya error en el render inicial si no se ha buscado
        $this->documentos = collect();
    }

    // --- Métodos de actualización de propiedades ---
    public function updatedEmpresa($value)
    {
        $this->empresat = null;
        $this->searchTerm = '';
        $this->empresast = Empresat::where('id_cli', $value)->get();
        $this->mostrar = 1;
        $this->mostrarD = 1;
        $this->documentos = collect(); // Limpiar documentos al cambiar la empresa principal
    }

    public function updatedEmpresat($value)
    {
        $this->buscarEmpresasTercerizadas();
        $this->DocumentData(); // Si al seleccionar la empresa tercerizada quieres cargar los documentos
    }

    public function updatedSearchTerm()
    {
        if ($this->empresa) {
            $this->buscarEmpresasTercerizadas();
        } else {
            $this->empresast = collect();
        }
    }

    public function buscarEmpresasTercerizadas()
    {
        $this->empresast = Empresat::where('id_cli', $this->empresa)
            ->where('razon', 'like', '%' . $this->searchTerm . '%')
            ->get();
    }

    // --- Lógica Principal del Componente ---

    // Método auxiliar para el manejo centralizado de excepciones
    private function handleException(Throwable $e, string $errorCode, string $context): void
    {
        // Solo hacer rollback si una transacción está activa
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        Log::error("Error # {$errorCode}: ({$context}). Ha ocurrido un error inesperado.", [
            'error_message' => $e->getMessage(),
            'error_code' => $e->getCode(),
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->name ?? 'Guest',
            'context' => $context,
            'trace' => $e->getTraceAsString(),
        ]);

        session()->flash('messaged', "Error # {$errorCode}: ({$context}). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.");

        $dataexception = [
            'code' => $e->getCode(),
            'error' => "Error # {$errorCode}: ({$context}). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.",
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ];
        $emailexception = 'regis.cacerest@gmail.com';
        try {
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception));
        } catch (Throwable $mailException) {
            Log::error("Fallo al enviar correo de excepción desde {$context}.", [
                'original_error' => $e->getMessage(),
                'mail_error' => $mailException->getMessage(),
                'user_id' => Auth::id(),
            ]);
        }
        // No redirigir directamente en Livewire a menos que sea una navegación completa.
        // El flash de sesión se mostrará en la próxima renderización del componente.
        // Si necesitas redireccionar a /dashboard, hazlo explícitamente con $this->redirect('/dashboard');
        // Pero para un error, es mejor mostrar el mensaje y dejar al usuario en la página.
    }

    public function DocumentData()
    {
        if (!Auth::check()) {
            Log::warning('Usuario no autenticado, sesión caducada, intenta acceder a BandejaPpal::DocumentData()');
            $this->redirect('/'); // Livewire redirect helper
            return;
        }

        // Validación básica de los datos de búsqueda
        if (empty($this->empresa) || empty($this->empresat) || empty($this->periodo)) {
            session()->flash('messaged', 'Debe seleccionar una Empresa Principal, una Empresa Tercerizada y un Periodo.');
            $this->documentos = collect(); // Asegurarse de que no se muestren documentos anteriores
            return;
        }

        $this->mostrar = 2;
        $this->mostrarD = 2;
        $anio = substr($this->periodo, 0, 4);
        $mes = substr($this->periodo, 5, 2);

        try {
            // No se necesita una transacción para una SELECT, a menos que sea para bloqueo.
            // Es preferible usar Eloquent para construir la consulta de forma más segura.
            $this->documentos = DB::select(
                "SELECT a.id, a.extension, a.id_transaccion, d.id_documento, a.nombre_original, a.tamano,
                e.nombre AS nombre_empresa, e.razon AS razon_empresa, d.subseccion,
                d.mes, d.anio, a.revisado, t.tipo_documento, tr.fecha
                FROM archivos a
                LEFT JOIN transacciones tr on tr.id_transaccion = a.id_transaccion
                LEFT JOIN documento_archivos ad ON a.id = ad.id_archivo
                LEFT JOIN documentos d ON ad.id_documento = d.id_documento
                LEFT JOIN tipo_documentos t ON d.id_tipo_doc = t.id
                LEFT JOIN empresas e ON d.id_ter = e.id
                WHERE d.id_cli = ? AND d.id_ter = ? AND d.mes = ? AND d.anio = ? AND a.revisado != '3' AND a.estado = '1'
                GROUP BY a.id",
                [$this->empresa, $this->empresat, $mes, $anio] // Usar bindings para seguridad
            );
        } catch (Throwable $e) { // Capturar cualquier tipo de error
            $this->handleException($e, '1', 'BandejaPpal::DocumentData');
            $this->documentos = collect(); // Limpiar documentos en caso de error
        }
    }

    public function confirmarbp(int $id)
    {
        if (!Auth::check()) {
            Log::warning('Usuario no autenticado, sesión caducada, intenta acceder a BandejaPpal::confirmarbp()');
            $this->redirect('/');
            return;
        }

        // No es ideal hacer estas consultas de nuevo aquí, podrían ser propiedades del componente
        // o pasarse como parámetros si vienen de una tabla interactiva.
        $anio = substr($this->periodo, 0, 4);
        $mes = substr($this->periodo, 5, 2);
        $id_user = Auth::id();

        try {
            // Bloque para obtener el nombre del archivo (lectura). No requiere transacción.
            // Considerar cargar Archivo::find($id) una sola vez si se usan en múltiples lugares.
            // Usar findOrFail para que lance ModelNotFoundException si no existe.
            $nombreArchivo = Archivo::findOrFail($id);
            $file = $nombreArchivo->id . '.' . $nombreArchivo->extension;

            // Transacción para la actualización y registro de seguridad
            DB::beginTransaction();

            if (Storage::disk('public')->exists($file)) {
                DB::table('archivos')
                    ->where('id', $id)
                    ->update(['revisado' => 1]);

                Security::create([
                    'id_user' => $id_user,
                    'fecha' => Carbon::now()->format('Y-m-d'),
                    'hora' => Carbon::now()->format('H:i:s'),
                    'operacion' => 'UPDATE',
                    'modulo' => 'DOCUMENTOS',
                    'descrip' => 'Se ha verificado el Documento ' . $nombreArchivo->nombre_original,
                ]);

                DB::commit();
                Log::info('Documento verificado: ' . $nombreArchivo->nombre_original, [
                    'módulo' => 'DOCUMENTOS',
                    'user_id' => $id_user,
                    'user_name' => Auth::user()->name,
                ]);
                session()->flash('message', 'Documento "' . $nombreArchivo->nombre_original . '" verificado correctamente.');
            } else {
                DB::rollBack(); // Si se inició una transacción y el archivo no existe, hacer rollback.
                $this->emit('noexistFile', $nombreArchivo->nombre_original);
                Log::warning('Intento de verificar documento inexistente en storage: ' . $nombreArchivo->nombre_original, [
                    'document_id' => $id,
                    'user_id' => $id_user,
                ]);
                session()->flash('messaged', 'El archivo "' . $nombreArchivo->nombre_original . '" no existe en el almacenamiento.');
            }
        } catch (ModelNotFoundException $e) {
            $this->handleException($e, '2A', 'BandejaPpal::confirmarbp (Archivo no encontrado)');
            // Podrías emitir un mensaje más específico si quieres
            session()->flash('messaged', 'Error: El documento solicitado no fue encontrado.');
        } catch (Throwable $e) { // Capturar cualquier otro tipo de error
            $this->handleException($e, '2B', 'BandejaPpal::confirmarbp');
        } finally {
            // Asegurarse de refrescar la lista de documentos después de la operación
            $this->DocumentData();
        }
    }

    public function noconfirmar(int $id)
    {
        if (!Auth::check()) {
            Log::warning('Usuario no autenticado, sesión caducada, intenta acceder a BandejaPpal::noconfirmar()');
            $this->redirect('/');
            return;
        }

        $anio = substr($this->periodo, 0, 4);
        $mes = substr($this->periodo, 5, 2);
        $id_user = Auth::id();

        try {
            $nombreArchivo = Archivo::findOrFail($id);
            $file = $nombreArchivo->id . '.' . $nombreArchivo->extension;

            DB::beginTransaction();

            if (Storage::disk('public')->exists($file)) {
                DB::table('archivos')
                    ->where('id', $id)
                    ->update(['revisado' => 2]);

                Security::create([
                    'id_user' => $id_user,
                    'fecha' => Carbon::now()->format('Y-m-d'),
                    'hora' => Carbon::now()->format('H:i:s'),
                    'operacion' => 'UPDATE',
                    'modulo' => 'DOCUMENTOS',
                    'descrip' => 'No se ha verificado el Documento ' . $nombreArchivo->nombre_original,
                ]);

                DB::commit();
                Log::info('Documento NO verificado: ' . $nombreArchivo->nombre_original, [
                    'módulo' => 'DOCUMENTOS',
                    'user_id' => $id_user,
                    'user_name' => Auth::user()->name,
                ]);
                session()->flash('message', 'Documento "' . $nombreArchivo->nombre_original . '" marcado como NO verificado.');
            } else {
                DB::rollBack();
                $this->emit('noexistFile', $nombreArchivo->nombre_original);
                Log::warning('Intento de marcar como no verificado documento inexistente en storage: ' . $nombreArchivo->nombre_original, [
                    'document_id' => $id,
                    'user_id' => $id_user,
                ]);
                session()->flash('messaged', 'El archivo "' . $nombreArchivo->nombre_original . '" no existe en el almacenamiento.');
            }
        } catch (ModelNotFoundException $e) {
            $this->handleException($e, '4A', 'BandejaPpal::noconfirmar (Archivo no encontrado)');
            session()->flash('messaged', 'Error: El documento solicitado no fue encontrado.');
        } catch (Throwable $e) {
            $this->handleException($e, '4B', 'BandejaPpal::noconfirmar');
        } finally {
            $this->DocumentData();
        }
    }

    public function eliminar(int $id)
    {
        if (!Auth::check()) {
            Log::warning('Usuario no autenticado, sesión caducada, intenta acceder a BandejaPpal::eliminar()');
            $this->redirect('/');
            return;
        }

        $id_user = Auth::id();

        try {
            $nombreArchivo = Archivo::findOrFail($id);
            $file = $nombreArchivo->id . '.' . $nombreArchivo->extension;

            DB::beginTransaction();

            // Lógica para marcar en DB y eliminar del storage
            DB::table('archivos')
                ->where('id', $id)
                ->update(['revisado' => 3]); // Marcar como eliminado lógicamente

            // Eliminar físicamente solo si existe, pero la operación de DB es la crítica aquí.
            // Si el archivo no existe, la operación de DB debería ser suficiente para "eliminar" lógicamente.
            if (Storage::disk('public')->exists($file)) {
                Storage::disk('public')->delete($file);
            } else {
                Log::warning('Intento de eliminar archivo inexistente en storage: ' . $nombreArchivo->nombre_original . ' (ID: ' . $id . ')', [
                    'user_id' => $id_user,
                ]);
                // Podrías emitir un mensaje al usuario aquí si el archivo no existía físicamente
                // $this->emit('noexistFile', $nombreArchivo->nombre_original);
            }

            Security::create([
                'id_user' => $id_user,
                'fecha' => Carbon::now()->format('Y-m-d'),
                'hora' => Carbon::now()->format('H:i:s'),
                'operacion' => 'DELETE',
                'modulo' => 'DOCUMENTOS',
                'descrip' => 'Se ha eliminado el Documento ' . $nombreArchivo->nombre_original,
            ]);

            DB::commit();
            Log::info('Documento eliminado: ' . $nombreArchivo->nombre_original, [
                'módulo' => 'DOCUMENTOS',
                'user_id' => $id_user,
                'user_name' => Auth::user()->name,
            ]);
            session()->flash('message', 'Documento "' . $nombreArchivo->nombre_original . '" eliminado correctamente.');

        } catch (ModelNotFoundException $e) {
            $this->handleException($e, '6A', 'BandejaPpal::eliminar (Archivo no encontrado)');
            session()->flash('messaged', 'Error: El documento solicitado no fue encontrado para eliminar.');
        } catch (Throwable $e) {
            $this->handleException($e, '6B', 'BandejaPpal::eliminar');
        } finally {
            $this->DocumentData();
        }
    }

    public function bandejasecond(int $id)
    {
        if (!Auth::check()) {
            Log::warning('Usuario no autenticado, sesión caducada, intenta acceder a BandejaPpal::bandejasecond()');
            $this->redirect('/');
            return;
        }

        $id_user = Auth::id();
        $anio = substr($this->periodo, 0, 4);
        $mes = substr($this->periodo, 5, 2);

        try {
            // Re-obtener documentos (similar a otros métodos, refactorizar si es posible)
            $this->documentos = DB::select(
                "SELECT a.id, a.extension, a.id_transaccion, d.id_documento, a.nombre_original, a.tamano,
                e.nombre AS nombre_empresa, e.razon AS razon_empresa, d.subseccion,
                d.mes, d.anio, a.revisado, t.tipo_documento, tr.fecha
                FROM archivos a
                LEFT JOIN transacciones tr on tr.id_transaccion = a.id_transaccion
                LEFT JOIN documento_archivos ad ON a.id = ad.id_archivo
                LEFT JOIN documentos d ON ad.id_documento = d.id_documento
                LEFT JOIN tipo_documentos t ON d.id_tipo_doc = t.id
                LEFT JOIN empresas e ON d.id_ter = e.id
                WHERE d.id_cli = ? AND d.id_ter = ? AND d.mes = ? AND d.anio = ? AND a.revisado != '3' AND a.estado = '1'
                GROUP BY a.id",
                [$this->empresa, $this->empresat, $mes, $anio]
            );
            $nombreArchivo = Archivo::findOrFail($id);
            $file = $nombreArchivo->id . '.' . $nombreArchivo->extension;

            DB::beginTransaction();

            if (Storage::disk('public')->exists($file)) {
                DB::table('archivos')
                    ->where('id', $id)
                    ->update(['estado' => 2]); // Marcar como "estado 2" (¿qué significa?)

                Security::create([
                    'id_user' => $id_user,
                    'fecha' => Carbon::now()->format('Y-m-d'),
                    'hora' => Carbon::now()->format('H:i:s'),
                    'operacion' => 'DELETE', // Operación de seguridad "DELETE" aunque es un update de estado
                    'modulo' => 'DOCUMENTOS',
                    'descrip' => 'Se ha cambiado el estado del Documento ' . $nombreArchivo->nombre_original . ' a 2.', // Descripción más precisa
                ]);

                DB::commit();
                Log::info('Documento con estado cambiado a 2: ' . $nombreArchivo->nombre_original, [
                    'módulo' => 'DOCUMENTOS',
                    'user_id' => $id_user,
                    'user_name' => Auth::user()->name,
                ]);
                session()->flash('message', 'Documento "' . $nombreArchivo->nombre_original . '" cambiado de estado a 2.');
            } else {
                DB::rollBack();
                $this->emit('noexistFile', $nombreArchivo->nombre_original);
                Log::warning('Intento de cambiar estado de documento inexistente en storage: ' . $nombreArchivo->nombre_original, [
                    'document_id' => $id,
                    'user_id' => $id_user,
                ]);
                session()->flash('messaged', 'El archivo "' . $nombreArchivo->nombre_original . '" no existe en el almacenamiento.');
            }
        } catch (ModelNotFoundException $e) {
            $this->handleException($e, '8A', 'BandejaPpal::bandejasecond (Archivo no encontrado)');
            session()->flash('messaged', 'Error: El documento solicitado no fue encontrado.');
        } catch (Throwable $e) {
            $this->handleException($e, '8B', 'BandejaPpal::bandejasecond');
        } finally {
            $this->DocumentData();
        }
    }

    public function getFilteredOptionsProperty()
    {
        return Empresat::where('razon', 'like', '%' . $this->searchTerm . '%')->get();
    }

    public function render()
    {
        if (!Auth::check()) {
            Log::warning('Usuario no autenticado, sesión caducada, intenta acceder al componente BandejaPpal render().');
            $this->redirect('/'); // Redirigir al inicio de sesión
            return view('auth.login'); // O una vista de error/login
        }
        return view('livewire.bandeja-ppal', [
            'documentos' => $this->documentos,
        ]);
    }
}