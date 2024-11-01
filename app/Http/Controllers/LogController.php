<?php

namespace App\Http\Controllers;

use App\Models\Mensaje;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;

class LogController extends Controller
{
    public function index()
    {
        if (auth()->check()) {
            # code...
            $date = Carbon::now();
            $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
            session(['hoy' => $hoy]);
            // Ruta al archivo de logs
            $logFile = storage_path('logs/laravel.log');

            // Leer el contenido del archivo
            if (file_exists($logFile)) {
                $logs = file($logFile); // Obtener líneas del archivo como un array
                // Invertir el array para mostrar los logs más recientes primero
                $logs = array_reverse($logs);
            } else {
                $logs = [];
            }
            // Pasar los logs a la vista
            return view('/dash.logsview', compact('logs'));
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador InfoController, function: index()');
            return view('/');
        }
    }
    public function downloadLogg()
    {
        if (auth()->check()) {
            # code...
            // Definir la ruta del archivo de log
            $filePath = storage_path('logs/laravel.log');

            // Verificar si el archivo existe
            if (File::exists($filePath)) {
                // Generar la respuesta de descarga con el archivo
                return Response::download($filePath, 'laravel.log');
            }
            // En caso de no encontrar el archivo, regresar un error 404
            return abort(404, 'El archivo de log no se encontró.');
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador InfoController, function: index()');
            return view('/');
        }
    }

    public function downloadLog($date = null)
    {
        if (auth()->check()) {
            # code...
            // Si no se pasa ninguna fecha, usar el archivo por defecto 'laravel.log'
            $filename = $date ? "laravel-{$date}.log" : 'laravel.log';
            $filePath = storage_path("logs/{$filename}");
            if (File::exists($filePath)) {
                return Response::download($filePath, $filename);
            }
            return abort(404, 'El archivo de log no se encontró.');
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador InfoController, function: index()');
            return view('/');
        }
    }
}
