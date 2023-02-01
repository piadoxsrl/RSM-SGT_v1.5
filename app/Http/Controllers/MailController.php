<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\MailNotify;
use Exception;

class MailController extends Controller
{
    //
    public function index(){
        $data = [
            'subject' => 'RSM-UY SISTEMA CONTROL TERCERIZACIONES',
            'body' => 'RSM-UY SISTEMA CONTROL TERCERIZACIONES',
            'title' => 'NOTIFICACIONES EMAIL'
        ];
        try {
            //code...
        } catch (Exception $th) {
            //throw $th;

        }
    }
    
}
