<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empresa;

class ApiController extends Controller
{
    //
    //API FUNCTION EMPRESAS
    public function empresasId($id)
    {
        //$tipo = 1;
        $id_role = $id;
        if ($id_role == 0) {
            # code...
            $empresas = Empresa::where('tipo', 0)->get();
        }
        elseif($id_role == 1){
            $empresas = Empresa::where('tipo', 0)->get();
        }
        elseif($id_role == 2){
            $empresas = Empresa::where('tipo', 1)->get();
        }
        elseif($id_role == 3){
            $empresas = Empresa::where('tipo', 2)->get();
        }
        return $empresas;
        //return dd(json_encode($empresas));
        //return $empresas->toArray();
        //return dd ($empresas)->json_encode();
    }
}
