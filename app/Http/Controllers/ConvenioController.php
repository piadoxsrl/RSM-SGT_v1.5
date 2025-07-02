<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ConvenioController extends Controller
{
    public function grupos(){
        if (auth()->check()) {
            return view('dash.grupos');
        } else {
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador ConvenioController, function: grupos()');
            return redirect()->route('inicio');
        }
    }

    public function convenios(){
        if (auth()->check()) {
            return view('dash.convenios');
        } else {
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador ConvenioController, function: convenios()');
            return redirect()->route('inicio');
        }
    }
}
