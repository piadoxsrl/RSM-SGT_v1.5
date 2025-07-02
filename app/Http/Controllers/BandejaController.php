<?php

namespace App\Http\Controllers;


use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class BandejaController extends Controller
{
    public function bandppal(): View|RedirectResponse
    {
        if (auth()->check()) {
            return view('dash.bandejappal');
        } else {
            Log::warning('Intento de acceso no autenticado a la bandeja principal.', [
                'controller' => 'BandejaController',
                'method' => 'bandppal',
                'ip_address' => request()->ip(),
                'user_agent' => request()->header('User-Agent'),
            ]);
            return redirect()->route('inicio');

        }
    }
}