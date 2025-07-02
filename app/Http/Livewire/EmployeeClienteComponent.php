<?php

namespace App\Http\Livewire;

use App\Models\Empleado_empresa;
use App\Models\Control_empleado;
use App\Models\Empleado;
use Livewire\Component;
use Carbon\Carbon;

class EmployeeClienteComponent extends Component
{
    public $clientId;
    public $selectedDate;
    public $employees = [];
    public $employeese = [];

    protected $rules = [
        'selectedDate' => 'required|date',
    ];

    public function mount($clientId)
    {
        $this->clientId = $clientId;
        $this->selectedDate = Carbon::now()->format('Y-m-d'); // O cualquier fecha por defecto
        $this->loadEmployees();
    }

    public function updatedSelectedDate()
    {
        $this->validate(); // Validar la fecha
        $this->loadEmployees(); // Recargar los empleados para la nueva fecha
    }

    public function loadEmployees()
    {
        // Obtener todos los empleados asociados al cliente activos
        $fechaFiltro = $this->selectedDate; // Fecha seleccionada por el usuario
        $mes = date('m', strtotime($fechaFiltro)); // Obtener el mes de la fecha
        $anio = date('Y', strtotime($fechaFiltro)); // Obtener el año de la fecha
        $fechacomp = $anio . '-' . $mes . '-01'; // Fecha de comparación para el mes y año
        $this->employees = Empleado_empresa::query()
                        ->from('empleado_empresas', 'ee') // Specify alias for the base table
                        ->leftJoin('empleado_standbies as s', function ($join) use ($fechacomp) {
                            $join->on('ee.id_cli', '=', 's.id_cli')
                                ->on('ee.id_ter', '=', 's.id_ter')
                                ->on('ee.subseccion', '=', 's.subseccion')
                                ->on('s.id_empl', '=', 'ee.id_empl')
                                ->whereRaw('s.fecha = (SELECT MAX(s1.fecha) FROM empleado_standbies s1 WHERE s.id_empl = s1.id_empl AND s.id_cli = s1.id_cli AND s.id_ter = s1.id_ter AND s.subseccion = s1.subseccion AND s1.fecha <= ?)', [$fechacomp]);
                        })
                        ->leftJoin('empleados as e', 'e.id', '=', 'ee.id_empl')
                        ->leftJoin('empresats as em', 'em.id', '=', 'ee.id_ter')
                        ->leftJoin('tercerizas as t', function ($join) {
                            $join->on('t.id_cli', '=', 'em.id_cli')
                                ->on('t.id_ter', '=', 'em.id');
                        })
                        ->where('ee.id_cli', $this->clientId)
                        ->where('t.mes', $mes)
                        ->where('t.anio', $anio)
                        ->whereNull('e.deleted_at') // ISNULL(e.deleted_at)
                        ->whereNull('em.deleted_at') // ISNULL(em.deleted_at)
                        ->where('ee.subseccion', '')
                        ->where(function ($query) use ($fechacomp) {
                            $query->where('ee.egreso', '0000-00-00')
                                ->orWhere('ee.egreso', '>', Carbon::parse($fechacomp)->addMonth());
                        })
                        ->where('ee.ingreso', '<=', Carbon::parse($fechacomp)->addMonth())
                        ->where('s.accion', '1')
                        ->orderBy('ee.id_ter')
                        ->select('ee.id_empl',
                                'e.nombre',
                                'e.apellido',
                                'em.razon')
                        ->get();
        $this->employeese = Empleado_empresa::query()
                        ->from('empleado_empresas', 'ee') // Specify alias for the base table
                        ->leftJoin('empleado_standbies as s', function ($join) use ($fechacomp) {
                            $join->on('ee.id_cli', '=', 's.id_cli')
                                ->on('ee.id_ter', '=', 's.id_ter')
                                ->on('ee.subseccion', '=', 's.subseccion')
                                ->on('s.id_empl', '=', 'ee.id_empl')
                                ->whereRaw('s.fecha = (SELECT MAX(s1.fecha) FROM empleado_standbies s1 WHERE s.id_empl = s1.id_empl AND s.id_cli = s1.id_cli AND s.id_ter = s1.id_ter AND s.subseccion = s1.subseccion AND s1.fecha <= ?)', [$fechacomp]);
                        })
                        ->leftJoin('empleados as e', 'e.id', '=', 'ee.id_empl')
                        ->leftJoin('empresats as em', 'em.id', '=', 'ee.id_ter')
                        ->leftJoin('tercerizas as t', function ($join) {
                            $join->on('t.id_cli', '=', 'em.id_cli')
                                ->on('t.id_ter', '=', 'em.id');
                        })
                        ->where('ee.id_cli', $this->clientId)
                        ->where('t.mes', $mes)
                        ->where('t.anio', $anio)
                        ->whereNull('e.deleted_at') // ISNULL(e.deleted_at)
                        ->whereNull('em.deleted_at') // ISNULL(em.deleted_at)
                        ->where('ee.subseccion', '')
                        ->where(function ($query) use ($fechacomp) {
                            $query->where('ee.egreso', '!=', '0000-00-00')
                                ->orWhere('ee.egreso', '>', Carbon::parse($fechacomp)->addMonth());
                        })
                        ->where('ee.ingreso', '<=', Carbon::parse($fechacomp)->addMonth())
                        ->where('s.accion', '1')
                        ->orderBy('ee.id_ter')
                        ->select('ee.id_empl',
                                'e.nombre',
                                'e.apellido',
                                'em.razon')
                        ->get();
        $this->emit('tables-updated');
    }

    public function render()
    {
        return view('livewire.employee-cliente-component');
    }
}