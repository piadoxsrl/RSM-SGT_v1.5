<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Empresat;
use App\Models\Empresa;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class Adminempresast extends Component
{
    public $nombre, $rut, $razon, $seccion, $empresat_restaurar_id, $nro_licit, $nro_pedido, $empresa_delete_id, $id_empresa, $usuario, $id_cli, $clave, $tipo, $nro_poliza, $estado, $edit_empresat_id, $edit_empresat_name, $empresat_delete_id, $empresat_restaura_id, $empresat_config_id;

    protected $listeners = [
        'reviewSectionRefresh' => '$refresh',
    ];

    protected $rules = [
        'nombre' => 'required|min:3|max:50|unique:App\Models\Empresa,nombre|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'rut' => 'required|unique:App\Models\Empresa,rut|regex:/^[0-9]+$/u',
        'razon' => 'required|min:3|max:50|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'nro_poliza' => 'nullable|regex:/^[0-9\s]+$/u',
        'nro_pedido' => 'nullable|unique:App\Models\Empresa,nro_pedido|regex:/^[0-9\s]+$/u',
        'nro_licit' => 'nullable|unique:App\Models\Empresa,nro_licit|regex:/^[0-9\s]+$/u',
        'tipo' => 'required',
        'id_empresa' => 'required'
    ];

    protected $rulesnull = [
        'nombre' => 'required|min:3|max:50|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'rut' => 'required|regex:/^[0-9]+$/u',
        'razon' => 'required|min:3|max:50|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'nro_poliza' => 'nullable|regex:/^[0-9\s]+$/u',
        'nro_pedido' => 'nullable|regex:/^[0-9\s]+$/u',
        'nro_licit' => 'nullable|regex:/^[0-9\s]+$/u',
        'tipo' => 'required',
        'id_empresa' => 'required'
    ];

    protected $rulesnombre = [
        'nombre' => 'required|min:3|max:50|unique:App\Models\Empresa,nombre|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'rut' => 'required|regex:/^[0-9]+$/u',
        'razon' => 'required|min:3|max:50|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'nro_poliza' => 'nullable|regex:/^[0-9\s]+$/u',
        'nro_pedido' => 'nullable|regex:/^[0-9\s]+$/u',
        'nro_licit' => 'nullable|regex:/^[0-9\s]+$/u',
        'tipo' => 'required',
        'id_empresa' => 'required'
    ];

    protected $rulesrut = [
        'nombre' => 'required|min:3|max:50|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'rut' => 'required|unique:App\Models\Empresa,rut|regex:/^[0-9]+$/u',
        'razon' => 'required|min:3|max:50|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'nro_poliza' => 'nullable|regex:/^[0-9\s]+$/u',
        'nro_pedido' => 'nullable|regex:/^[0-9\s]+$/u',
        'nro_licit' => 'nullable|regex:/^[0-9\s]+$/u',
        'tipo' => 'required',
        'id_empresa' => 'required'
    ];

    protected $rulespedido = [
        'nombre' => 'required|min:3|max:50|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'rut' => 'required|regex:/^[0-9]+$/u',
        'razon' => 'required|min:3|max:50|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'nro_poliza' => 'nullable|regex:/^[0-9\s]+$/u',
        'nro_pedido' => 'nullable|unique:App\Models\Empresa,nro_pedido|regex:/^[0-9\s]+$/u',
        'nro_licit' => 'nullable|regex:/^[0-9\s]+$/u',
        'tipo' => 'required',
        'id_empresa' => 'required'
    ];

    protected $ruleslicit = [
        'nombre' => 'required|min:3|max:50|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'rut' => 'required|regex:/^[0-9]+$/u',
        'razon' => 'required|min:3|max:50|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'nro_poliza' => 'nullable|regex:/^[0-9\s]+$/u',
        'nro_pedido' => 'nullable|regex:/^[0-9\s]+$/u',
        'nro_licit' => 'nullable|unique:App\Models\Empresa,nro_licit|regex:/^[0-9\s]+$/u',
        'tipo' => 'required',
        'id_empresa' => 'required'
    ];

    protected $rulespedlic = [
        'nombre' => 'required|min:3|max:50|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'rut' => 'required|regex:/^[0-9]+$/u',
        'razon' => 'required|min:3|max:50|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'nro_poliza' => 'nullable|regex:/^[0-9\s]+$/u',
        'nro_pedido' => 'nullable|unique:App\Models\Empresa,nro_pedido|regex:/^[0-9\s]+$/u',
        'nro_licit' => 'nullable|unique:App\Models\Empresa,nro_licit|regex:/^[0-9\s]+$/u',
        'tipo' => 'required',
        'id_empresa' => 'required'
    ];

    protected $rulesrutlic = [
        'nombre' => 'required|min:3|max:50|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'rut' => 'required|unique:App\Models\Empresa,rut|regex:/^[0-9]+$/u',
        'razon' => 'required|min:3|max:50|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'nro_poliza' => 'nullable|regex:/^[0-9\s]+$/u',
        'nro_pedido' => 'nullable|regex:/^[0-9\s]+$/u',
        'nro_licit' => 'nullable|unique:App\Models\Empresa,nro_licit|regex:/^[0-9\s]+$/u',
        'tipo' => 'required',
        'id_empresa' => 'required'
    ];

    protected $rulesrutpedido = [
        'nombre' => 'required|min:3|max:50|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'rut' => 'required|unique:App\Models\Empresa,rut|regex:/^[0-9]+$/u',
        'razon' => 'required|min:3|max:50|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'nro_poliza' => 'nullable|regex:/^[0-9\s]+$/u',
        'nro_pedido' => 'nullable|unique:App\Models\Empresa,nro_pedido|regex:/^[0-9\s]+$/u',
        'nro_licit' => 'nullable|regex:/^[0-9\s]+$/u',
        'tipo' => 'required',
        'id_empresa' => 'required'
    ];

    protected $rulesrutpedlic = [
        'nombre' => 'required|min:3|max:50|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'rut' => 'required|unique:App\Models\Empresa,rut|regex:/^[0-9]+$/u',
        'razon' => 'required|min:3|max:50|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'nro_poliza' => 'nullable|regex:/^[0-9\s]+$/u',
        'nro_pedido' => 'nullable|unique:App\Models\Empresa,nro_pedido|regex:/^[0-9\s]+$/u',
        'nro_licit' => 'nullable|unique:App\Models\Empresa,nro_licit|regex:/^[0-9\s]+$/u',
        'tipo' => 'required',
        'id_empresa' => 'required'
    ];

    protected $rulesnombrelic = [
        'nombre' => 'required|min:3|max:50|unique:App\Models\Empresa,nombre|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'rut' => 'required|regex:/^[0-9]+$/u',
        'razon' => 'required|min:3|max:50|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'nro_poliza' => 'nullable|regex:/^[0-9\s]+$/u',
        'nro_pedido' => 'nullable|regex:/^[0-9\s]+$/u',
        'nro_licit' => 'nullable|unique:App\Models\Empresa,nro_licit|regex:/^[0-9\s]+$/u',
        'tipo' => 'required',
        'id_empresa' => 'required'
    ];

    protected $rulesnombreped = [
        'nombre' => 'required|min:3|max:50|unique:App\Models\Empresa,nombre|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'rut' => 'required|regex:/^[0-9]+$/u',
        'razon' => 'required|min:3|max:50|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'nro_poliza' => 'nullable|regex:/^[0-9\s]+$/u',
        'nro_pedido' => 'nullable|unique:App\Models\Empresa,nro_pedido|regex:/^[0-9\s]+$/u',
        'nro_licit' => 'nullable|regex:/^[0-9\s]+$/u',
        'tipo' => 'required',
        'id_empresa' => 'required'
    ];

    protected $rulesnombrepedlic = [
        'nombre' => 'required|min:3|max:50|unique:App\Models\Empresa,nombre|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'rut' => 'required|regex:/^[0-9]+$/u',
        'razon' => 'required|min:3|max:50|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'nro_poliza' => 'nullable|regex:/^[0-9\s]+$/u',
        'nro_pedido' => 'nullable|unique:App\Models\Empresa,nro_pedido|regex:/^[0-9\s]+$/u',
        'nro_licit' => 'nullable|unique:App\Models\Empresa,nro_licit|regex:/^[0-9\s]+$/u',
        'tipo' => 'required',
        'id_empresa' => 'required'
    ];

    protected $rulesnombrerut = [
        'nombre' => 'required|min:3|max:50|unique:App\Models\Empresa,nombre|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'rut' => 'required|unique:App\Models\Empresa,rut|regex:/^[0-9]+$/u',
        'razon' => 'required|min:3|max:50|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'nro_poliza' => 'nullable|regex:/^[0-9\s]+$/u',
        'nro_pedido' => 'nullable|unique:App\Models\Empresa,nro_pedido|regex:/^[0-9\s]+$/u',
        'nro_licit' => 'nullable|unique:App\Models\Empresa,nro_licit|regex:/^[0-9\s]+$/u',
        'tipo' => 'required',
        'id_empresa' => 'required'
    ];

    protected $rulesusuario = [
        'nombre' => 'required|min:3|max:50|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'rut' => 'required|regex:/^[0-9]+$/u',
        'razon' => 'required|min:3|max:50|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'nro_poliza' => 'nullable|regex:/^[0-9\s]+$/u',
        'nro_pedido' => 'nullable|regex:/^[0-9\s]+$/u',
        'nro_licit' => 'nullable|regex:/^[0-9\s]+$/u',
        'tipo' => 'required',
        'id_empresa' => 'required'
    ];

    protected $message = [
        'nombre.required' => 'Campo Nombre es requerido.',
        'nombre.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos.',
        'nombre.unique' => 'El Nombre de Empresa ya existe.',
        'rut.required' => 'Campo RUT es requerido.',
        'rut.unique' => 'El RUT ya existe.',
        'rut.alfanumeric' => 'Solamente pueden ser caracteres numéricos.',
        'razon.required' => 'Campo Razón es requerido.',
        'razon.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos.',
        'nro_poliza.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos.',
        'nro_pedido.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos.',
        'nro_pedido.unique' => 'El Nro Pedido de Empresa ya existe.',
        'nro_licit.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos.',
        'nro_licit.unique' => 'El Nro Licitación de Empresa ya existe.',
        'tipo.required' => 'Campo Tipo es requerido.',
        'id_empresa.required' => 'Campo Empresa es requerido.',
    ];

    //Limpiar datos
    public function cleanVars()
    {
        $this->id = null;
        $this->id_cli = null;
        $this->nombre = null;
        $this->rut = null;
        $this->razon = null;
        $this->seccion = null;
        $this->usuario = null;
        $this->clave = null;
        $this->tipo = null;
        $this->nro_poliza = null;
        $this->nro_pedido = null;
        $this->nro_licit = null;
        $this->estado = null;
        $this->id_empresa = null;
    }

    //ValidateOnly
    public function updated($fields)
    {
        $message = [ 'nombre.required' => 'Campo Nombre es requerido.',
        'nombre.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos.',
        'nombre.unique' => 'El Nombre de Empresa ya existe.',
        'rut.required' => 'Campo RUT es requerido.',
        'rut.unique' => 'El RUT ya existe.',
        'rut.alfanumeric' => 'Solamente pueden ser caracteres numéricos.',
        'razon.required' => 'Campo Razón es requerido.',
        'razon.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos.',
        'nro_poliza.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos.',
        'nro_pedido.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos.',
        'nro_licit.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos.',
        'nro_pedido.unique' => 'El Nro Pedido de Empresa ya existe.',
        'nro_licit.unique' => 'El Nro Licitación de Empresa ya existe.',
        'tipo.required' => 'Campo Tipo es requerido.',
        'id_empresa.required' => 'Campo Empresa es requerido.',
        ];
        $this->validateOnly($fields, [
            'nombre' => 'required|min:3|max:50|unique:App\Models\Empresa,nombre|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
            'rut' => 'required|unique:App\Models\Empresa,rut|regex:/^[0-9]+$/u',
            'razon' => 'required|min:3|max:50|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
            'nro_poliza' => 'nullable|regex:/^[0-9\s]+$/u',
            'nro_pedido' => 'nullable|unique:App\Models\Empresa,nro_pedido|regex:/^[0-9\s]+$/u',
            'nro_licit' => 'nullable|unique:App\Models\Empresa,nro_licit|regex:/^[0-9\s]+$/u',
            'tipo' => 'required',
            'id_empresa' => 'required'
        ], $message);
    }

    //Reset inputs
    public function resetInputs()
    {
        $this->nombre = '';
        $this->rut = '';
        $this->razon = '';
        $this->seccion = '';
        $this->usuario = '';
        $this->clave = '';
        $this->tipo = '';
        $this->nro_poliza = '';
        $this->nro_pedido = '';
        $this->nro_licit = '';
        $this->estado = '';
        $this->id_empresa = '';
    }

    //Render inicio
    public function render()
    {
        if (auth()->check()) {
            # code...
            if (Auth::user()->role_id == 0) {
                # code...
                $empresas = DB::table('empresas')
                    ->where('tipo', 0)
                    ->whereNull('deleted_at')
                    ->get();
                $data = Empresat::withTrashed()
                    ->join("empresas", "empresas.id", "=", "empresats.id_cli")
                    ->select("empresats.*", "empresas.id as idclie", "empresas.nombre as nombreclie")
                    ->orderby('empresats.id')
                    ->get();
                return view('livewire.adminempresast', ['empresast'=>$data, 'empresas'=>$empresas])->layout('livewire.layouts.base');
            }
            else {
                # code...
                return view('error.403');
            }
        }
        else {
            # code...
            return view('/');
        }
    }

    //Registrar Empresa
    public function storeEmpresatData()
    {
        $data = [
            $this->nombre,
            $this->rut,
            $this->razon,
            $this->tipo,
            $this->nro_poliza,
            $this->nro_pedido,
            $this->nro_licit,
            $this->estado,
            $this->id_empresa
        ];

        $this->validate($this->rules, $this->message, $data);
        //Registrar datos de Empresa
        $this->estado = 1;
        Empresa::create( [
            'nombre' =>  mb_strtoupper($this->nombre),
            'rut' =>  $this->rut,
            'razon' =>  mb_strtoupper($this->razon),
            'tipo' =>  $this->tipo,
            'nro_poliza' =>  $this->nro_poliza,
            'nro_pedido' =>  $this->nro_pedido,
            'nro_licit' =>  $this->nro_licit,
            'estado' =>  $this->estado,
        ]);
        $empresa = Empresa::where('rut', $this->rut)->first();

        Empresat::create( [
            'id' => $empresa->id,
            'nombre' =>  mb_strtoupper($this->nombre),
            'rut' =>  $this->rut,
            'razon' =>  mb_strtoupper($this->razon),
            'tipo' =>  $this->tipo,
            'nro_poliza' =>  $this->nro_poliza,
            'nro_pedido' =>  $this->nro_pedido,
            'nro_licit' =>  $this->nro_licit,
            'estado' =>  $this->estado,
            'id_cli' =>  $this->id_empresa,

        ]);
        //LOG DE SISTEMA
        /*$name = 'AdminClientes';
        $descrip = auth()->user()->name.' ha creado el Cliente '.$this->name.', Dirección - '.$this->direccion.', Teléfono - '.$this->telefono.', Representante - '.$this->representante;
        $datoact = '';
        $datoupd = '';
        $oper = 'INSERTAR DATOS';
        $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
        //
        session()->flash('message', 'Empresa Tercerizada ha sido registrada correctamente !!!');
        //Limpiar
        $this->cleanVars();
        //Para ocultar la modal
        $this->dispatchBrowserEvent('close-modal-empresat');
        return redirect()->to('/admempresast');
    }

    public function crearempresa()
    {
        $this->resetValidation();
        $this->cleanVars();
        $this->dispatchBrowserEvent('show-crear-empresat-modal');
    }
    public function cancelcrear()
    {
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal-empresat');
        return redirect()->to('/admempresast');
    }
    //Fin crear Empresa

    //Editar Empresa
    public function editEmpresat($id)
    {
        $empresa = Empresat::where('id', $id)->first();
        $this->edit_empresat_id = $empresa->id;
        $this->edit_empresat_name = $empresa->nombre;
        $this->nombre =  $empresa->nombre;
        $this->rut =  $empresa->rut;
        $this->razon =  $empresa->razon;
        $this->tipo =  $empresa->tipo;
        $this->nro_poliza =  $empresa->nro_poliza;
        $this->nro_pedido =  $empresa->nro_pedido;
        $this->nro_licit =  $empresa->nro_licit;
        $this->id_cli = $empresa->id_cli;
        $this->id_empresa = $empresa->id_cli;

        if($empresa->estado == 1)
        {
            $this->estado = true;
        }
        else{
            $this->estado = false;
        }
        $this->dispatchBrowserEvent('show-edit-empresat-modal');
    }

    public function editEmpresatData()
    {
        $empresa = Empresat::where('id', $this->edit_empresat_id)->first();
        if($this->estado){
            $estado = '1';
        }
        else{
            $estado = '0';
        }
        if ($empresa->nombre === $this->nombre) {
            # code...
            if ($empresa->rut === $this->rut) {
                # code...
                if($empresa->nro_pedido === $this->nro_pedido)
                {
                    if($empresa->nro_licit === $this->nro_licit)
                    {
                        $this->validate($this->rulesusuario, $this->message);
                    }
                    else
                    {
                        $this->validate($this->ruleslicit, $this->message);
                    }
                }
                else
                {
                    if($empresa->nro_licit === $this->nro_licit)
                    {
                        $this->validate($this->rulespedido, $this->message);
                    }
                    else
                    {
                        $this->validate($this->rulespedlic, $this->message);
                    }
                }
            }
            else {
                # code...
                if($empresa->nro_pedido === $this->nro_pedido)
                {
                    if($empresa->nro_licit === $this->nro_licit)
                    {
                        $this->validate($this->rulesrut, $this->message);
                    }
                    else
                    {
                        $this->validate($this->rulesrutlic, $this->message);
                    }
                }
                else
                {
                    if($empresa->nro_licit === $this->nro_licit)
                    {
                        $this->validate($this->rulesrutpedido, $this->message);
                    }
                    else
                    {
                        $this->validate($this->rulesrutpedlic, $this->message);
                    }
                }
            }
        }
        else {
            # code...
            if ($empresa->rut === $this->rut) {
                # code...
                if ($empresa->nro_pedido === $this->nro_pedido){
                    # code ...
                    if($empresa->nro_licit === $this->nro_licit){
                        # code ...
                        $this->validate($this->rulesnombre, $this->message);
                    }
                    else{
                        $this->validate($this->rulesnombrelic, $this->message);
                    }
                }
                else{
                    if ($empresa->nro_licit === $this->nro_licit) {
                        # code...
                        $this->validate($this->rulesnombreped, $this->message);
                    }
                    else{
                        $this->validate($this->rulesnombrepedidolic, $this->message);
                    }

                }
            }
            else {
                # code...
                if ($empresa->nro_pedido === $this->nro_pedido) {
                    # code...
                    if ($empresa->nro_licit === $this->nro_licit) {
                        # code...
                        $this->validate($this->rulesnombrerut, $this->message);
                    }
                    else {
                        # code...
                        $this->validate($this->rulesnombrerutlic, $this->message);
                    }
                }
                else {
                    # code...
                    if ($empresa->nro_licit === $this->nro_licit) {
                        # code...
                        $this->validate($this->rulesnombrerutped, $this->message);
                    }
                    else {
                        # code...
                        $this->validate($this->rules, $this->message);
                    }
                }
            }
        }
        $empresa->id_cli = $this->id_empresa;
        $empresa->nombre = $this->nombre;
        $empresa->razon = $this->razon;
        $empresa->rut = $this->rut;
        $empresa->tipo = $this->tipo;
        $empresa->nro_poliza = $this->nro_poliza;
        $empresa->nro_pedido = $this->nro_pedido;
        $empresa->nro_licit = $this->nro_licit;
        $empresa->estado = $estado;

        //Registrar datos de Empresa
        $empresa->save();

        //PARA Empresa
        $empresac = Empresa::where('id', $this->edit_empresat_id)->first();
        $empresac->nombre = $this->nombre;
        $empresac->rut = $this->rut;
        $empresac->razon = $this->razon;
        $empresac->tipo = $this->tipo;
        $empresac->nro_poliza = $this->nro_poliza;
        $empresac->nro_pedido = $this->nro_pedido;
        $empresac->nro_licit = $this->nro_licit;
        $empresac->estado = $estado;
        $empresac->save();
        session()->flash('message', 'Se ha actualizado correctamente Empresa Tercerizada !!!');
        //Limpiar
        $this->resetInputs();
        //Para ocultar la modal
        $this->dispatchBrowserEvent('close-modal_empresat');
        return redirect()->to('/admempresast');
    }

    public function editEmpresatData1()
    {
        $empresa = Empresat::where('id', $this->edit_empresat_id)->first();
        if($this->estado){
            $estado = '1';
        }
        else{
            $estado = '0';
        }
        if ($empresa->nombre === $this->nombre) {
            # code...
            if ($empresa->rut === $this->rut) {
                # code...
                if ($empresa->razon === $this->razon) {
                    # code...
                    if ($empresa->seccion === $this->seccion) {
                        # code...
                        if ($empresa->usuario === $this->usuario) {
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->id_cli === $this->id_empresa) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            session()->flash('message', 'No se han cambido datos del Empresa !!!');
                                            goto f;
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->estado = $estado;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $this->validate($this->rulesnull, $this->message);
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            session()->flash('message', 'Se ha actualizado correctamente el Cliente de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Cliente de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesnull, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza de Empresa !!!');
                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                        else {
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->usuario = $this->usuario;
                                            $this->validate($this->rulesusuario, $this->message);
                                            session()->flash('message', 'Se ha actualizado datos Usuario de la Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesusuario, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Usuario de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $this->validate($this->rulesusuario, $this->message);
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesusuario, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Usuario de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesusuario, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Usuario de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesusuario, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Usuario de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesusuario, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->usuario = mb_strtoupper($this->usuario);
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Usuario de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesusuario, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Usuario de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesusuario, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Usuario de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesusuario, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Usuario de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesusuario, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Usuario de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesusuario, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Usuario de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesusuario, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Usuario de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesusuario, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Usuario de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesusuario, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Usuario de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                    }
                    else {
                        # code...
                        if ($empresa->usuario === $this->usuario) {
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            $this->validate($this->rulesnull, $this->message);
                                            session()->flash('message', 'Se ha actualizado datos de Sección Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $empresa->estado = $estado;
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            $this->validate($this->rulesnull, $this->message);
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Sección de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            $this->validate($this->rulesnull, $this->message);
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Sección de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            $this->validate($this->rulesnull, $this->message);
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Sección de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            $this->validate($this->rulesnull, $this->message);
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Sección de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Sección de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesnull, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->seccion = mb_strtoupper($this->seccion);
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Sección de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->clave = $this->clave;
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            $this->validate($this->rulesnull, $this->message);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Sección de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Sección de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Sección de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Sección de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Sección de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Sección de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Sección de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Sección de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                        else {
                            # code...
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            $this->validate($this->rulesnull, $this->message);
                                            session()->flash('message', 'Se ha actualizado datos Usuario de la Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $empresa->estado = $estado;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            $this->validate($this->rulesnull, $this->message);
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Usuario de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $this->validate($this->rulesnull, $this->message);
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            $this->validate($this->rulesnull, $this->message);
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Usuario de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            $this->validate($this->rulesnull, $this->message);
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Usuario de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            $this->validate($this->rulesnull, $this->message);
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Usuario de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->usuario = mb_strtoupper($this->usuario);
                                        $this->validate($this->rulesnull, $this->message);
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Usuario de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->clave = $this->clave;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            $this->validate($this->rulesnull, $this->message);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Usuario de Empresa !!!');
                                        }
                                        else {
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            $this->validate($this->rulesnull, $this->message);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Usuario de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            $this->validate($this->rulesnull, $this->message);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Usuario de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            $this->validate($this->rulesnull, $this->message);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Usuario de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Usuario de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Usuario de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Usuario de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Usuario de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
                else {
                    # code...
                    if ($empresa->seccion === $this->seccion) {
                        # code...
                        if ($empresa->usuario === $this->usuario) {
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->razon = $this->razon;
                                            session()->flash('message', 'Se ha actualizado datos de Razón Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Razón de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Razón de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Razón de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Razón de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Razón de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesnull, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->razon = mb_strtoupper($this->razon);
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Razón de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Razón de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Razón de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Razón de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Razón de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Razón de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Razón de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Razón de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Razón de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                        else {
                            # code...
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado datos Usuario, Razón de la Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Usuario, Razón de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Razón de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Usuario, Razón de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Usuario, Razón de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Usuario, Razón de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesnull, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->usuario = mb_strtoupper($this->usuario);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Usuario, Razón de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Usuario, Razón de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Usuario, Razón de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Usuario, Razón de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Usuario, Razón de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Usuario, Razón de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Usuario, Razón de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Usuario, Razón de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Usuario, Razón de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                    }
                    else {
                        # code...
                        if ($empresa->usuario === $this->usuario) {
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se han actualizado datos de Sección, Razón de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Sección, Razón de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Sección, Razón de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Sección, Razón de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Sección, Razón de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Sección, Razón de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesnull, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->seccion = mb_strtoupper($this->seccion);
                                        $empresa->razon = mb_strtoupper($this->razon);
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Sección, Razón de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Sección, Razón de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Sección, Razón de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Sección, Razón de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Sección, Razón de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Sección, Razón de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Sección, Razón de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Sección, Razón de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = mb_strtoupper($this->seccion);
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Sección, Razón de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                        else {
                            # code...
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado datos Usuario, Razón de la Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Usuario, Razón de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Razón de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Usuario, Razón de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Usuario, Razón de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Usuario, Razón de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesnull, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->razon = mb_strtoupper($this->razon);
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Usuario, Razón de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Usuario, Razón de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Usuario, Razón de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Usuario, Razón de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Usuario, Razón de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Usuario, Razón de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Usuario, Razón de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Usuario, Razón de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnull, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = mb_strtoupper($this->razon);
                                            $empresa->usuario = mb_strtoupper($this->usuario);
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Usuario, Razón de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
            else {
                # code...
                if ($empresa->razon === $this->razon) {
                    # code...
                    if ($empresa->seccion === $this->seccion) {
                        # code...
                        if ($empresa->usuario === $this->usuario) {
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->rut = $this->rut;
                                            $this->validate($this->rulesrut, $this->message);
                                            session()->flash('message', 'Se ha actualizado datos Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $empresa->estado = $estado;
                                            $empresa->rut = $this->rut;
                                            $this->validate($this->rulesrut, $this->message);
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->rut = $this->rut;
                                            $this->validate($this->rulesrut, $this->message);
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Rut de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesrut, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->rut = $this->rut;
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Rut de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Rut de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Rut de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Rut de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                        else {
                            # code...
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado datos Usuario, Rut de la Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Usuario, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Usuario, Rut de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Usuario, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Usuario, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesrut, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->usuario = $this->usuario;
                                        $empresa->rut = $this->rut;
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Usuario, Rut de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Usuario, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Usuario, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Usuario, Rut de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Usuario, Rut de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Usuario, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Usuario, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Usuario, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Usuario, Rut de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                    }
                    else {
                        # code...
                        if ($empresa->usuario === $this->usuario) {
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->seccion = $this->seccion;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado datos de Sección, Rut Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Sección, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Sección, Rut de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Sección, Rut de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Sección, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Sección, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesrut, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->seccion = $this->seccion;
                                        $empresa->rut = $this->rut;
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Sección, Rut de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Sección, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Sección, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Sección, Rut de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Sección, Rut de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->seccion = $this->seccion;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Sección, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Sección, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Sección, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Sección, Rut de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                        else {
                            # code...
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado datos Usuario, Rut de la Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Usuario, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Rut de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Usuario, Rut de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Usuario, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Usuario, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesrut, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->usuario = $this->usuario;
                                        $empresa->rut = $this->rut;
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Usuario, Rut de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Usuario, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Usuario, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Usuario, Rut de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Usuario, Rut de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Usuario, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Usuario, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Usuario, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Usuario, Rut de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
                else {
                    # code...
                    if ($empresa->seccion === $this->seccion) {
                        # code...
                        if ($empresa->usuario === $this->usuario) {
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado datos de Razón, Rut Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Razón, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Razón, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesrut, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->razon = $this->razon;
                                        $empresa->rut = $this->rut;
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Razón, Rut de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Razón, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Razón, Rut de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Razón, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Razón, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                        else {
                            # code...
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado datos Usuario, Razón, Rut de la Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Usuario, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Razón, Rut de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Usuario, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Usuario, Razón, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Usuario, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesrut, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->usuario = $this->usuario;
                                        $empresa->razon = $this->razon;
                                        $empresa->rut = $this->rut;
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Usuario, Razón, Rut de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Usuario, Razón, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Usuario, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Usuario, Razón, Rut de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Usuario, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Usuario, Razón, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Usuario, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Usuario, Razón, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Usuario, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                    }
                    else {
                        # code...
                        if ($empresa->usuario === $this->usuario) {
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se han actualizado datos de Sección, Razón, Rut de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Sección, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Sección, Razón, Rut de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Sección, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Sección, Razón, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Sección, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesrut, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->seccion = $this->seccion;
                                        $empresa->razon = $this->razon;
                                        $empresa->rut = $this->rut;
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Sección, Razón, Rut de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Sección, Razón, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Sección, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Sección, Razón, Rut de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Sección, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Sección, Razón, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Sección, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Sección, Razón, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Sección, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                        else {
                            # code...
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado datos Usuario, Razón, Rut de la Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Usuario, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Razón, Rut de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Usuario, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Usuario, Razón, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Usuario, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesrut, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->usuario = $this->usuario;
                                        $empresa->razon = $this->razon;
                                        $empresa->rut = $this->rut;
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Usuario, Razón, Rut de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Usuario, Razón, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Usuario, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Usuario, Razón, Rut de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Usuario, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Usuario, Razón, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Usuario, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Usuario, Razón, Rut de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesrut, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Usuario, Razón, Rut de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
        else {
            # code...
            if ($empresa->rut === $this->rut) {
                # code...
                if ($empresa->razon === $this->razon) {
                    # code...
                    if ($empresa->seccion === $this->seccion) {
                        # code...
                        if ($empresa->usuario === $this->usuario) {
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado datos Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Nombre, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesnombre, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->nombre = $this->nombre;
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Nombre de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                        else {
                            # code...
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->usuario = $this->usuario;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado datos Usuario, Nombre de la Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Usuario, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Usuario, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Usuario, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Usuario, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesnombre, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->usuario = $this->usuario;
                                        $empresa->nombre = $this->nombre;
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Usuario, Nombre de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Usuario, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Usuario, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Usuario, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Usuario, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Usuario, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Usuario, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Usuario, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Usuario, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                    }
                    else {
                        # code...
                        if ($empresa->usuario === $this->usuario) {
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->seccion = $this->seccion;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado datos de Sección, Nombre Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Sección, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Sección, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Sección, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Sección, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Sección, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesnombre, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->seccion = $this->seccion;
                                        $empresa->nombre = $this->nombre;
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Sección, Nombre de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Sección, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Sección, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Sección, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Sección, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Sección, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Sección, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Sección, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Sección, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                        else {
                            # code...
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->usuario = $this->usuario;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado datos Usuario de la Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Usuario, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Usuario, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Usuario, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Usuario, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesnombre, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->usuario = $this->usuario;
                                        $empresa->nombre = $this->nombre;
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Usuario, Nombre de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Usuario, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Usuario, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Usuario, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Usuario, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Usuario, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Usuario, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Usuario, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Usuario, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
                else {
                    # code...
                    if ($empresa->seccion === $this->seccion) {
                        # code...
                        if ($empresa->usuario === $this->usuario) {
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado datos de Razón, Nombre Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Razón, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Razón, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesnombre, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->razon = $this->razon;
                                        $empresa->nombre = $this->nombre;
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Razón, Nombre de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Razón, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Razón, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Razón, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Razón, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                        else {
                            # code...
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado datos Usuario, Razón, Nombre de la Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Usuario, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Razón, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Usuario, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Usuario, Razón, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Usuario, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesnombre, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->usuario = $this->usuario;
                                        $empresa->razon = $this->razon;
                                        $empresa->nombre = $this->nombre;
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Usuario, Razón, Nombre de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Usuario, Razón, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Usuario, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Usuario, Razón, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Usuario, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Usuario, Razón, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Usuario, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Usuario, Razón, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Usuario, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                    }
                    else {
                        # code...
                        if ($empresa->usuario === $this->usuario) {
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se han actualizado datos de Sección, Razón, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Sección, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Sección, Razón, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Sección, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Sección, Razón, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Sección, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesnombre, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->seccion = $this->seccion;
                                        $empresa->razon = $this->razon;
                                        $empresa->nombre = $this->nombre;
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Sección, Razón, Nombre de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Sección, Razón, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Sección, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Sección, Razón, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Sección, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Sección, Razón, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Sección, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Sección, Razón, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Sección, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                        else {
                            # code...
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado datos Usuario, Razón de la Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Usuario, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Razón, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Usuario, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Usuario, Razón, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Usuario, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesnombre, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->usuario = $this->usuario;
                                        $empresa->razon = $this->razon;
                                        $empresa->nombre = $this->nombre;
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Usuario, Razón, Nombre de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Usuario, Razón, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Usuario, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Usuario, Razón, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Usuario, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Usuario, Razón, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Usuario, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Usuario, Razón, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Usuario, Razón, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
            else {
                # code...
                if ($empresa->razon === $this->razon) {
                    # code...
                    if ($empresa->seccion === $this->seccion) {
                        # code...
                        if ($empresa->usuario === $this->usuario) {
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado datos Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesnombre, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->rut = $this->rut;
                                        $empresa->nombre = $this->nombre;
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Rut, Nombre de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Rut, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                        else {
                            # code...
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado datos Usuario, Rut de la Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Usuario, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Usuario, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Usuario, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Usuario, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesnombre, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->usuario = $this->usuario;
                                        $empresa->rut = $this->rut;
                                        $empresa->nombre = $this->nombre;
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Usuario, Rut, Nombre de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Usuario, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Usuario, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Usuario, Rut, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Usuario, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Usuario, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Usuario, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Usuario, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Usuario, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                    }
                    else {
                        # code...
                        if ($empresa->usuario === $this->usuario) {
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->seccion = $this->seccion;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado datos de Sección, Rut Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Sección, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Sección, Rut, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Sección, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Sección, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Sección, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesnombre, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->seccion = $this->seccion;
                                        $empresa->rut = $this->rut;
                                        $empresa->nombre = $this->nombre;
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Sección, Rut, Nombre de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Sección, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Sección, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Sección, Rut, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Sección, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Sección, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Sección, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Sección, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Sección, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                        else {
                            # code...
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado datos Usuario, Rut de la Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Usuario, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Rut, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Usuario, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Usuario, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Usuario, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesnombre, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->usuario = $this->usuario;
                                        $empresa->rut = $this->rut;
                                        $empresa->nombre = $this->nombre;
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Usuario, Rut, Nombre de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Usuario, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Usuario, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Usuario, Rut, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Usuario, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Usuario, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Usuario, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Usuario, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Usuario, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
                else {
                    # code...
                    if ($empresa->seccion === $this->seccion) {
                        # code...
                        if ($empresa->usuario === $this->usuario) {
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado datos de Razón, Rut Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesnombre, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->razon = $this->razon;
                                        $empresa->rut = $this->rut;
                                        $empresa->nombre = $this->nombre;
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Razón, Rut, Nombre de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Razón, Rut, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                        else {
                            # code...
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado datos Usuario, Razón, Rut de la Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Usuario, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Razón, Rut, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Usuario, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Usuario, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Usuario, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesnombre, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->usuario = $this->usuario;
                                        $empresa->razon = $this->razon;
                                        $empresa->rut = $this->rut;
                                        $empresa->nombre = $this->nombre;
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Usuario, Razón, Rut, Nombre de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Usuario, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Usuario, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Usuario, Razón, Rut, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Usuario, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Usuario, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Usuario, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Usuario, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Usuario, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                    }
                    else {
                        # code...
                        if ($empresa->usuario === $this->usuario) {
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se han actualizado datos de Sección, Razón, Rut, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Sección, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Sección, Razón, Rut, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Sección, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Sección, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Sección, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesnombre, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->seccion = $this->seccion;
                                        $empresa->razon = $this->razon;
                                        $empresa->rut = $this->rut;
                                        $empresa->nombre = $this->nombre;
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Sección, Razón, Rut, Nombre de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Sección, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Sección, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Sección, Razón, Rut, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Sección, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Sección, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Sección, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Sección, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->seccion = $this->seccion;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Sección, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                        else {
                            # code...
                            # code...
                            if ($empresa->clave === $this->clave) {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado datos Usuario, Razón, Rut de la Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Usuario, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Nro Póliza, Razón, Rut, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            //LOG DE SISTEMA - ESTADO DIFF
                                            /*$name = 'AdminUser';
                                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                                            $datoact = 'Estado - '.$estadoaa;
                                            $datoupd = 'Estado - '.$estadoa;
                                            $oper = 'ACTUALIZAR DATOS';
                                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                                            //
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado y Nro Póliza, Usuario, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Tipo, Usuario, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->estado = $estado;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Usuario, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        $this->validate($this->rulesnombre, $this->message);
                                        $empresa->estado = $estado;
                                        $empresa->id_cli = $this->id_empresa;
                                        $empresa->nro_poliza = $this->nro_poliza;
                                        $empresa->usuario = $this->usuario;
                                        $empresa->razon = $this->razon;
                                        $empresa->rut = $this->rut;
                                        $empresa->nombre = $this->nombre;
                                        session()->flash('message', 'Se ha actualizado correctamente el Estado, Tipo, Nro Póliza, Usuario, Razón, Rut, Nombre de Empresa !!!');

                                    }
                                }
                            }
                            else {
                                # code...
                                if ($empresa->tipo === $this->tipo) {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Usuario, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Estado, Usuario, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Usuario, Razón, Rut, Nombre de Empresa !!!');

                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Nro Póliza, Estado, Usuario, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                                else {
                                    # code...
                                    if ($empresa->nro_poliza === $this->nro_poliza) {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Usuario, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Usuario, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                    else {
                                        # code...
                                        if ($empresa->estado == $estado) {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Nro Póliza, Usuario, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                        else {
                                            # code...
                                            $this->validate($this->rulesnombre, $this->message);
                                            $empresa->clave = $this->clave;
                                            $empresa->id_cli = $this->id_empresa;
                                            $empresa->estado = $estado;
                                            $empresa->nro_poliza = $this->nro_poliza;
                                            $empresa->usuario = $this->usuario;
                                            $empresa->razon = $this->razon;
                                            $empresa->rut = $this->rut;
                                            $empresa->nombre = $this->nombre;
                                            session()->flash('message', 'Se ha actualizado correctamente Clave, Tipo, Estado, Nro Póliza, Usuario, Razón, Rut, Nombre de Empresa !!!');
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }

        //Registrar datos de Empresa
        f:
        $empresa->id_cli = $this->id_empresa;
        $empresa->save();
        //PARA Empresa
        $empresac = Empresa::where('id', $this->edit_empresat_id)->first();
        $empresac->nombre = $this->nombre;
        $empresac->rut = $this->rut;
        $empresac->razon = $this->razon;
        $empresac->tipo = $this->tipo;
        $empresac->nro_poliza = $this->nro_poliza;
        $empresac->estado = $estado;
        $empresac->save();

        //Limpiar
        $this->resetInputs();
        //Para ocultar la modal
        $this->dispatchBrowserEvent('close-modal_empresat');
        return redirect()->to('/admempresast');
    }

    //Cerrar Modal
    public function close_edit_empresa()
    {
        $this->resetValidation();
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_empresat');
        $this->emit('reviewSectionRefresh');
        return redirect()->to('/admempresast');
    }
    //Fin editar Empresa

    //Borrar Empresa
    //Delete Confirmation
    public function deleteConfirmation($id)
    {
        $this->empresat_delete_id = $id; //Empresa id
        $this->dispatchBrowserEvent('show-deleteempresat-confirmation-modal');
    }

    public function delete()
    {
        $empresa = Empresat::where('id', $this->empresat_delete_id)->first();
        $empresac = Empresa::where('id', $this->empresat_delete_id)->first();
        //REVISAR PARA COMPROBAR EFECTIVIDAD DE BORRADO DE TERCERIZADA.
           $empresa->delete();
           $empresac->delete();
           /*
           //LOG DE SISTEMA
           $name = 'AdminUser';
           $descrip = auth()->user()->name.' ha borrado el usuario '.$usuario->name.' con id de usuario '.$usuario->id;
           $datoact = '';
           $datoupd = '';
           $oper = 'BORRAR DATOS';
           $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);
           //
           */
           session()->flash('message', 'Empresa Borrada Correctamente.');

        $this->dispatchBrowserEvent('close-modal_empresat');
        $this->empresa_delete_id = '';
        return redirect()->to('/admempresast');
    }

    public function cancel()
    {
        $this->empresat_delete_id = '';
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_empresat');
        return redirect()->to('/admempresast');
    }
    //Fin borrar Empresa

    //Restaurar Empresa
    public function restaurarConfirmation($id)
    {
        $this->empresat_restaurar_id = $id; //usuario id
        $this->dispatchBrowserEvent('show-restaurarempresat-confirmation-modal');
    }

    public function restaurar()
    {
        $empresa = Empresat::withTrashed()
            ->where('id', $this->empresat_restaurar_id)->first();
        $empresac = Empresa::withTrashed()
            ->where('id', $this->empresat_restaurar_id)->first();
           $empresa->restore();
           $empresac->restore();
           /*
           //LOG DE SISTEMA
           $name = 'AdminUser';
           $descrip = auth()->user()->name.' ha borrado el usuario '.$usuario->name.' con id de usuario '.$usuario->id;
           $datoact = '';
           $datoupd = '';
           $oper = 'BORRAR DATOS';
           $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);
           //
           */
           session()->flash('message', 'Empresa Restaurada Correctamente.');

        $this->dispatchBrowserEvent('close-modal_empresat');
        $this->empresat_restaurar_id = '';
        return redirect()->to('/admempresast');
    }

    public function canceli()
    {
        $this->empresat_restaurar_id = '';
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_empresat');
        return redirect()->to('/admempresast');
    }

    //Fin restaurar Empresa

    //LOG SISTEMA
    public function logSystem($name, $descrip, $datoact, $datoupd, $oper)
    {
       /* Logsystem::create( [
            'name' =>  $name,
            'descrip' =>  $descrip,
            'datoact' => $datoact,
            'datoupd' => $datoupd,
            'oper' =>$oper,
            'id_usuario' => auth()->user()->id,
        ]);  */
    }

    //

}