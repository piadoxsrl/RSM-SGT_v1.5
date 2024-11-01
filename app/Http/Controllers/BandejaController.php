<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Empresa;
use App\Models\Empresat;
use App\Models\Empleado;
use App\Models\Empleado_standby;
use App\Models\Mensaje;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\MessageExceptionSystem;
use App\Mail\MessageRecievedContact;
use App\Mail\MessageRecievedNotification;
use App\Models\Archivo;
use App\Models\Security;
use Illuminate\Mail\SentMessage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use PhpParser\Node\Stmt\TryCatch;

class BandejaController extends Controller
{
    //
    protected $listeners = ['confirmarbpp'=> 'confirmarbp'];

    public function bandppal()
    {
        if (auth()->check()) {
            # code...
            return view('/dash.bandejappal');
        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador BandejaController, function: bandppal()');
            return view('/');
        }
    }
}
