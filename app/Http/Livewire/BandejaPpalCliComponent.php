<?php

namespace App\Http\Livewire;

use App\Models\Empresa_tipo_documento;
use App\Models\Empresat;
use App\Models\Tipo_documento;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Throwable;

class BandejaPpalCliComponent extends Component
{
    public $id_cli, $empresat, $mostrar, $mostrarD, $mes, $anio, $mostrarTipo, $mostrarGuardar;
    public $empresas = [];
    public $empresast = [];
    public $tipo_docs = [];
    public $mesin, $mesout;
    public $anioin, $anioout;
    public $mesint, $mesoutt;
    public $anioint, $aniooutt;
    public $documentos = [];
    public $documentosT = [];
    public $searchTerm = '';
    public $fechaInicio;
    public $fechaFin;
    public $fechaInicioT;
    public $fechaFinT;
    public $fechainT, $fechaoutT;
    public $empresater;
    public $tipodoc;
    public $modo = true;

    public function mount($id)
    {
        $this->id_cli = $id;
        $this->empresat = null;
        $this->tipo_docs = null;
        $this->searchTerm = '';
        $this->empresast = Empresat::where('id_cli', $this->id_cli)->get();
        $this->mostrar = 1;
        $this->documentos = collect();
        $this->documentosT = collect();
        $this->tipo_docs = collect();
    }

    public function updatedEmpresat($value)
    {
        $this->mostrarD = 1;
        $this->mostrar = 1;
        $this->empresater = $value;
        $this->reset(['fechaInicioT', 'fechaFinT', 'fechaInicio', 'fechaFin', 'tipodoc', 'documentosT', 'documentos']);

    }

    public function updatedFechaInicio($value)
    {
        $this->fechaInicio = $value;
        $this->reset(['fechaInicioT', 'fechaFinT']);
    }

    public function updatedFechaFin($value)
    {
        $this->fechaFin = $value;
        $this->mostrarTipo = 1;
        $this->tipodoc = null;
        $this->modo = true;
        $this->reset(['fechaInicioT', 'fechaFinT']);
        $this->tipo_documentos();
    }

    public function updatedFechaInicioT($value)
    {
        $this->fechaInicioT = $value;
        $this->reset(['fechaInicio', 'fechaFin']);
    }

    public function updatedFechaFinT($value)
    {
        $this->fechaFinT = $value;
        $this->mostrarTipo = 1;
        $this->tipodoc = null;
        $this->reset(['fechaInicio', 'fechaFin']);
        $this->modo = false; // Cambia el modo a falso para evitar conflictos
        $this->tipo_documentos();
    }

    public function updatedTipodoc($value)
    {
        if ($this->modo) {
            # code...
            $this->tipodoc = $value;
            $this->mostrar = 2;
            $this->DocumentData();
        }
        else {
            # code...
            $this->tipodoc = $value;
            $this->mostrar = 3;
            $this->DocumentDataT();
        }
    }

    public function tipo_documentos()
    {
        if ($this->modo) {
            # code...
            $this->anioin = substr($this->fechaInicio, 3);
            $this->mesin = substr($this->fechaInicio, 1, 1);
            $this->anioout = substr($this->fechaFin, 3);
            $this->mesout = substr($this->fechaFin, 1, 1);
        }
        else {
            # code...
            $this->anioin = substr($this->fechaInicioT, 6);
            $this->mesin = substr($this->fechaInicioT, 3, 2);
            $this->anioout = substr($this->fechaFinT, 6);
            $this->mesout = substr($this->fechaFinT, 3, 2);
            if (!empty($this->fechaInicioT)) {
                $this->fechainT = Carbon::createFromFormat('d-m-Y', $this->fechaInicioT)->format('Y-m-d');
            } else {
                $this->fechainT = null;
            }

            if (!empty($this->fechaFinT)) {
                $this->fechaoutT = Carbon::createFromFormat('d-m-Y', $this->fechaFinT)->format('Y-m-d');
            } else {
                $this->fechaoutT = null;
            }
        }
        try{
            $this->tipo_docs = Empresa_tipo_documento::select(
                                        'empresa_tipo_documentos.*',
                                        'tipo_documentos.tipo_documento',
                                        'tipo_documentos.prioridad'
                                    )
                                    ->join('tipo_documentos', 'empresa_tipo_documentos.id_tipo_doc', '=', 'tipo_documentos.id')
                                    ->where('empresa_tipo_documentos.id', $this->id_cli)
                                    ->whereBetween('empresa_tipo_documentos.mes', [$this->mesin, $this->mesout])
                                    ->whereBetween('empresa_tipo_documentos.anio', [$this->anioin, $this->anioout])
                                    ->groupBy('empresa_tipo_documentos.id_tipo_doc')
                                    ->orderBy('tipo_documentos.prioridad')
                                    ->get();
        }
        catch (Throwable $e) { // Capturar cualquier tipo de error
            $this->handleException($e, '1', 'BandejaPpalCliComponent::tipo_documentos');
            $this->tipo_docs = collect(); // Limpiar documentos en caso de error
        }

    }

    public function DocumentData()
    {
        if (!Auth::check()) {
            Log::warning('Usuario no autenticado, sesión caducada, intenta acceder a BandejaPpalCliComponent::DocumentData()');
            $this->redirect('/'); // Livewire redirect helper
            return;
        }
        // Validación básica de los datos de búsqueda
        if (empty($this->id_cli) || empty($this->empresater) || empty($this->fechaInicio) || empty($this->fechaFin) || empty($this->tipodoc)) {
            session()->flash('messaged', 'Debe seleccionar una Empresa Tercerizada, un Período y el Tipo de Documento.');
            $this->documentos = collect(); // Asegurarse de que no se muestren documentos anteriores
            return;
        }
        try {
            // No se necesita una transacción para una SELECT, a menos que sea para bloqueo.
            // Es preferible usar Eloquent para construir la consulta de forma más segura.
            if ($this->tipodoc == 1) {
                # code...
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
                    WHERE d.id_cli = ?
                    AND d.id_ter = ?
                    AND d.mes BETWEEN ? AND ?
                    AND d.anio BETWEEN ? AND ?
                    AND a.revisado != '3'
                    AND a.estado = '1'
                    GROUP BY a.id",
                    [
                        $this->id_cli,
                        $this->empresater,
                        $this->mesin, $this->mesout,
                        $this->anioin, $this->anioout
                    ]
                );
            }
            else {
                # code...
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
                    WHERE d.id_cli = ?
                    AND d.id_ter = ?
                    AND d.mes BETWEEN ? AND ?
                    AND d.anio BETWEEN ? AND ?
                    AND d.id_tipo_doc = ?
                    AND a.revisado != '3'
                    AND a.estado = '1'
                    GROUP BY a.id",
                    [
                        $this->id_cli,
                        $this->empresater,
                        $this->mesin, $this->mesout,
                        $this->anioin, $this->anioout,
                        $this->tipodoc
                    ]
                );
            }
            $this->resetExcept(['documentos', 'mostrar', 'empresast', 'id_cli']);
            $this->empresast = Empresat::where('id_cli', $this->id_cli)->get();
        } catch (Throwable $e) { // Capturar cualquier tipo de error
            $this->handleException($e, '2', 'BandejaPpalCliComponent::DocumentData');
            $this->documentos = collect(); // Limpiar documentos en caso de error
        }
    }

    public function DocumentDataT()
    {
        if (!Auth::check()) {
            Log::warning('Usuario no autenticado, sesión caducada, intenta acceder a BandejaPpalCliComponent::DocumentData()');
            $this->redirect('/'); // Livewire redirect helper
            return;
        }

        // Validación básica de los datos de búsqueda
        if (empty($this->id_cli) || empty($this->empresater) || empty($this->fechaInicioT) || empty($this->fechaFinT) || empty($this->tipodoc)) {
            session()->flash('messaged', 'Debe seleccionar una Empresa Tercerizada, un Período y el Tipo de Documento.');
            $this->documentosT = collect(); // Asegurarse de que no se muestren documentos anteriores
            return;
        }
        try {
            if ($this->tipodoc == 1) {
                # code...
                $this->documentosT = DB::select(
                    "SELECT a.id as id_doc, a.id_transaccion, a.extension, d.id_documento, a.nombre_original, a.tamano,
                    e.nombre AS nombre_empresa, e.razon AS razon_empresa, d.subseccion, d.mes, d.anio, a.revisado,
                    t.id AS id_tipo_doc, t.tipo_documento, tr.fecha
                    FROM archivos a
                    LEFT JOIN transacciones tr ON tr.id_transaccion=a.id_transaccion
                    LEFT JOIN documento_archivos ad ON a.id=ad.id_archivo
                    LEFT JOIN documentos d ON ad.id_documento=d.id_documento
                    LEFT JOIN tipo_documentos t ON d.id_tipo_doc=t.id
                    LEFT JOIN empresas e ON d.id_ter=e.id
                    WHERE d.id_cli = ?
                    AND d.id_ter = ?
                    AND tr.fecha BETWEEN ? AND ?
                    AND a.revisado < '2'
                    ORDER BY tr.fecha ASC",
                    [
                        $this->id_cli,
                        $this->empresater,
                        $this->fechainT,
                        $this->fechaoutT
                    ]
                );
            }
            else {
                # code...
                $this->documentosT = DB::select(
                    "SELECT a.id as id_doc, a.id_transaccion, a.extension, d.id_documento, a.nombre_original, a.tamano,
                    e.nombre AS nombre_empresa, e.razon AS razon_empresa, d.subseccion, d.mes, d.anio, a.revisado,
                    t.id AS id_tipo_doc, t.tipo_documento, tr.fecha
                    FROM archivos a
                    LEFT JOIN transacciones tr ON tr.id_transaccion=a.id_transaccion
                    LEFT JOIN documento_archivos ad ON a.id=ad.id_archivo
                    LEFT JOIN documentos d ON ad.id_documento=d.id_documento
                    LEFT JOIN tipo_documentos t ON d.id_tipo_doc=t.id
                    LEFT JOIN empresas e ON d.id_ter=e.id
                    WHERE d.id_cli = ?
                    AND d.id_ter = ?
                    AND tr.fecha BETWEEN ? AND ?
                    AND d.id_tipo_doc = ?
                    AND a.revisado < '2'
                    ORDER BY tr.fecha ASC",
                    [
                        $this->id_cli,
                        $this->empresater,
                        $this->fechainT,
                        $this->fechaoutT,
                        $this->tipodoc
                    ]
                );
            }
            $this->resetExcept(['documentosT', 'mostrar', 'empresast', 'id_cli']);
            $this->empresast = Empresat::where('id_cli', $this->id_cli)->get();
        } catch (Throwable $e) { // Capturar cualquier tipo de error
            $this->handleException($e, '3', 'BandejaPpalCliComponent::DocumentDataT');
            $this->documentosT = collect(); // Limpiar documentos en caso de error
        }
    }

    public function updatedSearchTerm()
    {
        $this->mostrar = 1;
        if ($this->id_cli && $this->searchTerm !== '') {
            $this->buscarEmpresasTercerizadas();
        } else {
            $this->empresast = Empresat::where('id_cli', $this->id_cli)->get();
        }
    }

    public function buscarEmpresasTercerizadas()
    {
        $this->empresast = Empresat::where('id_cli', $this->id_cli)
            ->where('razon', 'like', '%' . $this->searchTerm . '%')
            ->get();
    }

    public function render()
    {
        return view('livewire.bandeja-ppal-cli-component', [
            'id_cli' => $this->id_cli,
        ]);

    }
}