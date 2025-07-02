<?php

namespace App\Http\Controllers;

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
            return view('dash.security');
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador securityController, function: index()');
            return redirect()->route('inicio');
        }
    }
}
