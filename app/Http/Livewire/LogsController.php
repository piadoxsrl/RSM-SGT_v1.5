<?php

namespace App\Http\Livewire;

use App\Models\Security;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\WithPagination;


class LogsController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $sec, $id_user, $operation, $module, $id_empresa, $fechain, $fechaout, $fecharepin, $fecharepout, $modulo, $operacion;

    protected $listeners = [
        'reviewSectionRefresh' => '$refresh',
    ];

    protected $rules = [
            'fechain' => 'required|before_or_equal:fechaout',
            'fechaout' => 'required|after_or_equal:fechain'
    ];

    protected $message = [
            'fechain.required' => 'La fecha de inicio es obligatoria.',
            'fechain.date' => 'La fecha de inicio debe ser una fecha válida.',
            'fechain.before_or_equal' => 'La fecha de inicio debe ser anterior o igual a la fecha de fin.',
            'fechaout.required' => 'La fecha de fin es obligatoria.',
            'fechaout.date' => 'La fecha de fin debe ser una fecha válida.',
            'fechaout.after_or_equal' => 'La fecha de fin debe ser posterior o igual a la fecha de inicio.',
    ];

    public function updated($fields)
    {
        $message = [
            'fechain.required' => 'La fecha de inicio es obligatoria.',
            'fechain.date' => 'La fecha de inicio debe ser una fecha válida.',
            'fechain.before_or_equal' => 'La fecha de inicio debe ser anterior o igual a la fecha de fin.',
            'fechaout.required' => 'La fecha de fin es obligatoria.',
            'fechaout.date' => 'La fecha de fin debe ser una fecha válida.',
            'fechaout.after_or_equal' => 'La fecha de fin debe ser posterior o igual a la fecha de inicio.',
        ];
        $this->validateOnly($fields, [
            'fechain' => 'required|before_or_equal:fechaout',
            'fechaout' => 'required|after_or_equal:fechain'
        ], $message);
    }

    public function mount()
    {
        $this->sec = '1';
    }

    public function render()
    {
        if (auth()->check()) {

            $date = Carbon::now();
            $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
            session(['hoy' => $hoy]);
            if ($this->sec == 1) {
                $usuarios = User::leftJoin("role_user", "role_user.user_id", "=", "users.id")
                        ->leftJoin('roles', 'roles.id', '=', 'role_user.role_id')
                        ->leftJoin('empresas', 'empresas.id', '=', 'users.id_empresa')
                        ->select("users.*", "users.name", "users.email", "users.estado", "roles.id as idrol", "roles.name as nombre", "empresas.nombre as nombreemp", "empresas.razon as razonemp")
                        ->where('users.id', '!=', '476')
                        ->where('roles.id', '>=', '2')
                        ->where('roles.id', '<=', '5')
                        ->orderby('users.id')
                        ->get();
                $operaciones = Security::select('operacion')->distinct('operacion')->get();
                $modulos = Security::select('modulo')->distinct('modulo')->get();

                $data = DB::table('securities')
                            ->join('users', 'users.id', '=', 'securities.id_user')
                            ->select('users.*', 'securities.*')
                            ->orderBy('securities.created_at', 'desc')
                            ->paginate(1000);
                return view('livewire.logs-controller', ['logs'=>$data, 'usuarios'=>$usuarios, 'operaciones'=>$operaciones, 'modulos'=>$modulos]);
            } else {
                $data = [
                    $this->id_user,
                    $this->operation,
                    $this->module,
                    $this->fechain,
                    $this->fechaout
                ];
                $this->validate($this->rules, $this->message, $data);
                $date = Carbon::now();
                $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
                session(['hoy' => $hoy]);
                $usuarios = User::leftJoin("role_user", "role_user.user_id", "=", "users.id")
                        ->leftJoin('roles', 'roles.id', '=', 'role_user.role_id')
                        ->leftJoin('empresas', 'empresas.id', '=', 'users.id_empresa')
                        ->select("users.*", "users.name", "users.email", "users.estado", "roles.id as idrol", "roles.name as nombre", "empresas.nombre as nombreemp", "empresas.razon as razonemp")
                        ->where('users.id', '!=', '476')
                        ->where('roles.id', '>=', '2')
                        ->where('roles.id', '<=', '5')
                        ->orderby('users.id')
                        ->get();
                $user = User::where('id', $this->id_user)->first();
                $operaciones = Security::select('operacion')->distinct('operacion')->get();
                $modulos = Security::select('modulo')->distinct('modulo')->get();
                $operacion = $this->operation;
                $modulo = $this->module;
                $data = DB::table('securities')
                            ->join('users', 'users.id', '=', 'securities.id_user')
                            ->select('users.*', 'securities.*')
                            ->where('id_user', $this->id_user)
                            ->whereBetween('fecha', [$this->fechain, $this->fechaout])
                            ->when(!empty($operacion), function ($query) use ($operacion) {
                                return $query->where('operacion', $operacion);
                            })
                            ->when(!empty($modulo), function ($query) use ($modulo) {
                                return $query->where('modulo', $modulo);
                            })->paginate(1000);
                return view('livewire.logs-controller', ['logs'=>$data, 'usuarios'=>$usuarios, 'user'=>$user, 'operaciones'=>$operaciones, 'modulos'=>$modulos]);
            }
        } else {

            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador securityController, function: index()');
            return view('/');
        }
    }

    public function reporte()
    {
        $this->dispatchBrowserEvent('show-reporte-Logs-modal');
    }

    public function cancel()
    {
        $this->dispatchBrowserEvent('close-modal_Logs');
        return redirect()->to('/adminsegur');
    }

    public function close_logs_modal()
    {
        $this->dispatchBrowserEvent('close-modal_Logs');
        $this->emit('reviewSectionRefresh');
        return redirect()->to('/adminsegur');
    }

    public function buscarLogsData()
    {
        $this->sec = '2';
        $this->dispatchBrowserEvent('close-modal_Logs');
        $this->emit('reviewSectionRefresh');
    }
}
