<?php

namespace App\Http\Controllers;

use App\Models\Empleado_standby;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Empresa;
use App\Models\Empresat;
use App\Models\Terceriza;
use App\Models\Users;
use App\Models\Control_empleado;
use App\Models\Mensaje;
use App\Models\Security;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Log;

class SecurityController extends Controller
{
    public function __construct()
    {
        set_time_limit(0);
        ini_set("memory_limit",-1);
        ini_set('max_execution_time', 0);
    }

    public function index()
    {
        if (auth()->check()) {
            # code...
            return view('/dash.security');
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador securityController, function: index()');
            return view('/');
        }
    }
}
