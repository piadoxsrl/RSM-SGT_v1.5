<?php

namespace App\Http\Controllers;

use App\Models\Mensaje;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use SplFileObject;

class LogController extends Controller
{
    public function __construct()
    {
        set_time_limit(0);
        ini_set("memory_limit",-1);
        ini_set('max_execution_time', 0);
    }

    public function index(Request $request)
    {
        if (auth()->check()) {
            # code...
            $date = Carbon::now();
            $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
            session(['hoy' => $hoy]);
            $linesPerPage = 1000; // Número de líneas por página
            $page = $request->get('page', 1); // Obtén el número de página desde la solicitud
            $logContent = $this->readLogFileFragment($linesPerPage, $page);
            $hasMorePages = $this->hasMoreLogPages($linesPerPage, $page);
            $hasManyPages = $this->hasManyLogPages($linesPerPage, $page);
            return view('/dash.logsview', ['logContent' => $logContent, 'page' => $page, 'hasMorePages' => $hasMorePages, 'hasManyPages' => $hasManyPages]);

        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador InfoController, function: index()');
            return view('/');
        }
    }

    private function readLogFileFragment($linesPerPage, $page)
    {
        $filePath = storage_path('logs/laravel.log');
        if (!file_exists($filePath)) {
            return "El archivo de log no existe.";
        }
        $logLines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $totalLines = count($logLines);
        // Calcular posición inicial y fragmento
        $startLine = max(0, $totalLines - ($page * $linesPerPage));
        // Ajustar el número de líneas para obtenerlas en orden inverso
        $endLine = $totalLines - (($page - 1) * $linesPerPage);
        $fragment = array_slice($logLines, $startLine, $endLine - $startLine);

        // Invertir el fragmento para que muestre desde la última línea hacia atrás
        return implode("\n", array_reverse($fragment));
    }

    private function hasMoreLogPages($linesPerPage, $page)
    {
        $filePath = storage_path('logs/laravel.log');
        $logLines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $totalLines = count($logLines);
        // Calcula si quedan más páginas hacia atrás
        return ($page * $linesPerPage) < $totalLines;
    }

    private function hasManyLogPages($linesPerPage, $page)
    {
        $filePath = storage_path('logs/laravel.log');
        $logLines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $totalLines = count($logLines);
        $totalpage = $totalLines/$linesPerPage;
        // Calcula si quedan más páginas hacia atrás
        return round($totalpage);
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
