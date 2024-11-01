<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ConvenioController extends Controller
{
    //
    public function grupos(){
        if (auth()->check()) {
            # code...
            return view('/dash.grupos');
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador ConvenioController, function: grupos()');
            return view('/');
        }
    }

    public function convenios(){
        if (auth()->check()) {
            # code...
            return view('/dash.convenios');
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador ConvenioController, function: convenios()');
            return view('/');
        }
    }

    public function partidas(){
        if (auth()->check()) {
            # code...
            return view('/dash.partidas');
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador ConvenioController, function: partidas()');
            return view('/');
        }
    }
}
