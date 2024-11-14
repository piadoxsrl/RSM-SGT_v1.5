<?php

namespace App\Http\Livewire;

use App\Models\Categoria_cliente;
use App\Models\Permiso;
use App\Models\Relacion_cliente_categoria;
use App\Models\Security;
use App\Models\Terceriza;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use App\Mail\MessageExceptionSystem;
use App\Models\Convenio;
use App\Models\Grupo;
use Illuminate\Mail\SentMessage;
use Illuminate\Support\Facades\Mail;
use PhpParser\Node\Stmt\TryCatch;

class Categorias extends Component
{
    public $tipo_categoria, $borrar, $tipo_categoria_del, $descrip, $estado, $edit_categoria, $valor, $color, $nombre, $edit_tipo_categoria_id, $permiso, $tipo_categoria_restaurar_id, $tipo_categoria_delete_id;

    protected $listeners = [
        'reviewSectionRefresh' => '$refresh',
    ];

    protected $rules = [
        'valor' => 'required|numeric|unique:App\Models\Categoria_cliente,valor',
        'estado' => 'required|min:3|max:100|unique:App\Models\Categoria_cliente,estado|regex:/^[a-zA-Z0-9-\/_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'descrip' => 'required|min:3|max:300|regex:/^[a-zA-Z0-9-\/_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u'
    ];

    protected $rulesedit = [
        'estado' => 'required|min:3|max:100|unique:App\Models\Categoria_cliente,estado|regex:/^[a-zA-Z0-9-\/_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'descrip' => 'required|min:3|max:300|regex:/^[a-zA-Z0-9-\/_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u'
    ];

    protected $rulesedit2 = [
        'descrip' => 'required|min:3|max:300|regex:/^[a-zA-Z0-9-\/_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u'
    ];

    protected $message = [
        'valor.required' => 'Campo Valor es requerido.',
        'valor.numeric' => 'Solamente pueden ser caracteres numéricos.',
        'valor.unique' => 'Este valor ya existe.',
        'estado.required' => 'Campo Categoría es requerido.',
        'estado.min' => 'Campo Categoría no puede tener menos de 3 caracteres.',
        'estado.max' => 'Campo Categoría no puede tener más de 20 caracteres.',
        'estado.regex' => 'Existen caracteres no permitidos.',
        'estado.unique' => 'Esta Categoría ya existe.',
        'descrip.required' => 'Campo Descripción es requerido.',
        'descrip.min' => 'Campo Descripción no puede tener menos de 3 caracteres.',
        'descrip.max' => 'Campo Descripción no puede tener más de 100 caracteres.',
        'descrip.regex' => 'Existen caracteres no permitidos.',
        'color.required' => 'El campo Color es requerido',
    ];

    public function cleanVars()
    {
        $this->tipo_categoria = null;
        $this->estado = null;
        $this->valor = null;
        $this->color = null;
        $this->descrip = null;
        $this->permiso = null;
        $this->edit_categoria = null;
        $this->tipo_categoria_restaurar_id = null;
        $this->tipo_categoria_delete_id = null;
    }

    //ValidateOnly
    public function updated($fields)
    {
        $message = [
            'valor.required' => 'Campo Valor es requerido.',
            'valor.numeric' => 'Solamente pueden ser caracteres numéricos.',
            'valor.unique' => 'Este valor ya existe.',
            'estado.required' => 'Campo Categoría es requerido.',
            'estado.min' => 'Campo Categoría no puede tener menos de 3 caracteres.',
            'estado.max' => 'Campo Categoría no puede tener más de 20 caracteres.',
            'estado.regex' => 'Existen caracteres no permitidos.',
            'estado.unique' => 'Esta Categoría ya existe.',
            'descrip.required' => 'Campo Categoría es requerido.',
            'descrip.min' => 'Campo Descripción no puede tener menos de 3 caracteres.',
            'descrip.max' => 'Campo Descripción no puede tener más de 100 caracteres.',
            'descrip.regex' => 'Existen caracteres no permitidos.',
            'color.required' => 'El campo Color es requerido',
        ];
        $this->validateOnly($fields, [
            'valor' => 'required|numeric|unique:App\Models\Categoria_cliente,valor',
            'estado' => 'required|min:3|max:100|unique:App\Models\Categoria_cliente,estado|regex:/^[a-zA-Z0-9-\/_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
            'descrip' => 'required|min:3|max:300|regex:/^[a-zA-Z0-9-\/_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u'
        ], $message);
    }

    public function render()
    {
        if (auth()->check()) {
            # code...
            if (Auth::user()->role_id == 0) {
                # code...
                $id_user = Auth::user()->id;
                $date = Carbon::now();
                $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
                session(['hoy' => $hoy]);
                $permiso = Permiso::where('id_usuario', $id_user)
                            ->where('permiso', 'EDT')
                            ->first();
                if (empty($permiso)) {
                    # code...
                    $perm = 'N';
                }
                else{
                    $perm = $permiso->permiso;
                }
                $data = Categoria_cliente::all();
                return view('livewire.categorias', ['categorias'=>$data, 'perm'=>$perm]);
            } else {
                # code...
                Log::warning('Error 403. '. Auth::user()->role_id.' No es Administrador.');
                return view('error.403');
            }

        } else {
            # code...
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador Categorias.');
            return view('/');
        }
    }

    //Registrar Categoría
    public function storeCategoriaData()
    {
        $data = [
            $this->valor,
            $this->estado,
            $this->descrip,
            $this->color
        ];
        $this->validate($this->rules, $this->message, $data);
        //Registrar datos de tipo de categoría
        try {
            DB::beginTransaction();
            Categoria_cliente::create( [
                'valor' =>  $this->valor,
                'estado' =>  $this->estado,
                'descrip' => $this->descrip,
                'color' =>  $this->color,
            ]);
            $date = Carbon::now();
            $id_user = Auth::user()->id;
            $fecha = $date->format('Y-m-d');
            $hora = $date->format('h:i:s');
            $oper = 'REGISTRAR';
            $modulo = 'CONTROLES';
            $descrips = 'Registrado Categoría: '. $this->estado;
            Security::create( [
                'id_user' =>  $id_user,
                'fecha' => $fecha,
                'hora' => $hora,
                'operacion' => $oper,
                'modulo' => $modulo,
                'descrip' =>  $descrips,
            ]);
            DB::commit();
            Log::info('Se ha creado una Categoría.',
            [
                'módulo' => 'CONTROLES',
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('message', 'Nueva Categoría ha sido registrada correctamente !!!');
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 1: (Categorias). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'code' =>  $e->getCode(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('messaged', 'Error # 1: (Categorias). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 1: (Categorias). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage()
            );
            $emailexception = 'regis.cacerest@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
            /* Transaction failed. */
        }
        //Limpiar
        $this->cleanVars();
        //Para ocultar la modal
        $this->dispatchBrowserEvent('close-modal-categoria');
        return redirect()->to('/categorias');
    }

    public function crearcategorias()
    {
        $this->resetValidation();
        $this->cleanVars();
        $this->dispatchBrowserEvent('show-crear-categoria-modal');
    }

    public function cancelcrear()
    {
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal-categoria');
        return redirect()->to('/categorias');
    }
    //Fin Registrar Categoría

    //Editar Categoría
    public function editCategoria($id)
    {
        $categoria = Categoria_cliente::where('valor', $id)->first();
        $this->valor = $categoria->valor;
        $this->estado = $categoria->estado;
        $this->descrip = $categoria->descrip;
        $this->color =  $categoria->color;

        $this->dispatchBrowserEvent('show-edit-categoria-modal');
    }

    public function editCategoriaData()
    {
        $categoria = Categoria_cliente::where('valor', $this->valor)->first();
        $date = Carbon::now();
        $id_user = Auth::user()->id;
        $fecha = $date->format('Y-m-d');
        $hora = $date->format('h:i:s');
        $oper = 'UPDATE';
        $modulo = 'CONTROLES';
        try {
            DB::beginTransaction();
            if ($categoria->estado === $this->estado) {
                # code...
                if ($categoria->color === $this->color) {
                    # code...
                    if ($categoria->descrip === $this->descrip) {
                        # code...
                        session()->flash('message', 'No se han realizado cambios en la Categoría !!!');
                        //goto f;
                    } else {
                        # code...
                        $this->validate($this->rulesedit2, $this->message);
                        $categoria->descrip = $this->descrip;
                        session()->flash('message', 'Se ha actualizado correctamente Descripción de la Categoría !!!');
                    }
                } else {
                    # code...
                    if ($categoria->descrip === $this->descrip) {
                        # code...
                        $this->validate($this->rulesedit2, $this->message);
                        $categoria->color = $this->color;
                        session()->flash('message', 'Se ha actualizado correctamente Color de la Categoría !!!');
                    } else {
                        # code...
                        $this->validate($this->rulesedit, $this->message);
                        $categoria->descrip = $this->descrip;
                        $categoria->color = $this->color;
                        session()->flash('message', 'Se ha actualizado correctamente Descripción y Color de la Categoría !!!');
                    }
                }
            } else {
                # code...
                if ($categoria->color === $this->color) {
                    # code...
                    if ($categoria->descrip === $this->descrip) {
                        # code...
                        $this->validate($this->rulesedit, $this->message);
                        $categoria->estado = $this->estado;
                        session()->flash('message', 'Se ha actualizado correctamente Nombre de la Categoría !!!');
                    } else {
                        # code...
                        $this->validate($this->rulesedit, $this->message);
                        $categoria->estado = $this->estado;
                        $categoria->descrip = $this->descrip;
                        session()->flash('message', 'Se ha actualizado correctamente Nombre y Descripción de la Categoría !!!');
                    }
                } else {
                    # code...
                    if ($categoria->descrip === $this->descrip) {
                        # code...
                        $this->validate($this->rulesedit, $this->message);
                        $categoria->estado = $this->estado;
                        $categoria->color = $this->color;
                        session()->flash('message', 'Se ha actualizado correctamente Nombre y Color de la Categoría !!!');
                    } else {
                        # code...
                        $this->validate($this->rulesedit, $this->message);
                        $categoria->estado = $this->estado;
                        $categoria->descrip = $this->descrip;
                        $categoria->color = $this->color;
                        session()->flash('message', 'Se ha actualizado correctamente la Categoría !!!');
                    }
                }
            }
            //Adicionar datos de Tipo de Control
            $categoria->save();
            $descrips = 'Se ha actualizado Categoría: '. $categoria->estado.' -> '.$this->estado;
            Security::create( [
                'id_user' =>  $id_user,
                'fecha' => $fecha,
                'hora' => $hora,
                'operacion' => $oper,
                'modulo' => $modulo,
                'descrip' =>  $descrips,
            ]);
            DB::commit();
            Log::info('Se ha actualizado una Categoría.',
            [
                'módulo' => 'CONTROLES',
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 2: (Categorias). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'code' =>  $e->getCode(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('messaged', 'Error # 2: (Categorias). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 2: (Categorias). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage()
            );
            $emailexception = 'regis.cacerest@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
            /* Transaction failed. */
        }
        //Limpiar
        $this->resetInputs();
        //Para ocultar la modal
        $this->dispatchBrowserEvent('close-modal_categoria');
        return redirect()->to('/categorias');
    }

    //Cerrar Modal
    public function close_edit_categoria()
    {
        $this->resetValidation();
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_categoria');
        $this->emit('reviewSectionRefresh');
        return redirect()->to('/categorias');
    }

    //Reset inputs
    public function resetInputs()
    {
        $this->valor = '';
        $this->estado = '';
        $this->descrip = '';
        $this->color = '';
    }
    //Fin Editar

    //Delete Confirmation
    public function deleteConfirmation($id)
    {
        $this->tipo_categoria_delete_id = $id;
        $this->dispatchBrowserEvent('show-deletecategoria-confirmation-modal');
    }

    public function delete()
    {
        $categoria = Categoria_cliente::where('valor', $this->tipo_categoria_delete_id)->first();
        $categoriaact = Terceriza::where('estado', $this->tipo_categoria_delete_id)->first();
        $categoriarel = Relacion_cliente_categoria::where('id_estado', $this->tipo_categoria_delete_id)->get();
        try {
            //code...
            DB::beginTransaction();
            if (isset($categoriaact) ) {
                # code...
                $this->borrar = 1;
                session()->flash('messaged', 'Categoría activa, no puede borrarse. !!!');
            }
            else{
                $categoria->delete();
                if (isset($categoriarel)) {
                    # code...
                    Relacion_cliente_categoria::where('id_estado', $this->tipo_categoria_delete_id)->forceDelete();
                }
                $date = Carbon::now();
                $id_user = Auth::user()->id;
                $fecha = $date->format('Y-m-d');
                $hora = $date->format('h:i:s');
                $oper = 'DELETE';
                $modulo = 'CONTROLES';
                $descrips = 'Se ha borrado Categoría: '. $categoria->estado;
                Security::create( [
                    'id_user' =>  $id_user,
                    'fecha' => $fecha,
                    'hora' => $hora,
                    'operacion' => $oper,
                    'modulo' => $modulo,
                    'descrip' =>  $descrips,
                ]);
                session()->flash('message', 'Categoría se ha Borrado Correctamente.');
            }
            DB::commit();
            if ($this->borrar == 0) {
                # code...
                Log::info('Se ha eliminado una Categoría.',
                [
                    'módulo' => 'CONTROLES',
                    'user_id' => Auth::user()->id,
                    'user_name' => Auth::user()->name
                ]);
                $this->borrar = 0;
            }

        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 3: (Categorias). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'code' =>  $e->getCode(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('messaged', 'Error # 3: (Categorias). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 3: (Categorias). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage()
            );
            $emailexception = 'regis.cacerest@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
            /* Transaction failed. */
        }

        $this->dispatchBrowserEvent('close-modal_categoria');
        $this->tipo_categoria_delete_id = '';
        return redirect()->to('/categorias');
    }

    public function cancel()
    {
        $this->tipo_categoria_delete_id = '';
        $this->tipo_categoria_restaurar_id = '';
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_categoria');
        return redirect()->to('/categorias');
    }
}
