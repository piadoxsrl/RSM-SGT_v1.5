<?php

namespace App\Http\Livewire;

use App\Models\Role;
use App\Models\User;
use Livewire\Component;
use App\Models\Empresa;
use App\Models\Security;
use App\Models\Transaccione;
use App\Mail\MessageExceptionSystem;
use Illuminate\Console\View\Components\Alert;
use Illuminate\Mail\SentMessage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Actions\Fortify\CreateNewUser;
use Illuminate\Support\Facades\Validator;
use PhpParser\Node\Stmt\TryCatch;

class Adminusers extends Component
{
    public $user_id, $name, $email, $password, $rol, $estado, $usuario_incluir_id, $edit_usuario_id, $edit_usuario_name, $usuario_delete_id, $usuario_restaurar_id;
    public $role_id = null, $id_empresa = null;
    public $password_confirmation;

    protected $listeners = [
        'reviewSectionRefresh' => '$refresh',
    ];
    protected $rulesadd = [
        'name' => 'required|min:3|max:150|unique:App\Models\User,name|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'role_id' => 'required',
        'email' => 'required|email|min:3|max:150|unique:App\Models\User,email',
        'id_empresa' => 'required',
    ];
    protected $rulesname = [
        'name' => 'required|min:3|max:150|unique:App\Models\User,name|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'email' => 'required|email|min:3|max:150',
        'role_id' => 'required',
        'id_empresa' => 'required',
    ];
    protected $rulesedit = [
        'name' => 'required|min:3|max:150|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'email' => 'required|min:3|max:150|email|unique:App\Models\User,email',
        'role_id' => 'required',
        'id_empresa' => 'required',
    ];
    protected $ruleseditmail = [
        'name' => 'required|min:3|max:150|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'email' => 'required|email|min:3|max:150',
        'role_id' => 'required',
        'id_empresa' => 'required',
    ];
    protected $rulespass = [
        'password' => 'min:8|max:150|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
    ];
    protected $message = [
        'name.required' => 'Campo Nombre es requerido.',
        'name.regex' => 'Solamente pueden ser caracteres válidos.',
        'name.unique' => 'El Nombre de usuario ya existe.',
        'name.min' => 'Nombre debe tener mínimo 3 caracteres',
        'name.max' => 'Nombre debe tener máximo 150 caracteres',
        'email.required' => 'Campo Email es requerido.',
        'email.unique' => 'El Email ya existe.',
        'email.email' => 'Campo Email no tiene un formato establecido.',
        'email.max' => 'Email debe tener máximo 150 caracteres',
        'password.required' => 'Contraseña es requerido.',
        'password.min' => 'Contraseña debe tener mínimo 8 caracteres',
        'password.max' => 'Contraseña debe tener máximo 150 caracteres',
        'password.regex' => 'Solamente pueden ser caracteres válidos.',
        'password.confirmed' => 'Las Contraseñas no coinciden',
        'role_id.required' => 'Campo Rol es requerido.',
        'id_empresa.required' => 'Campo Empresa es requerido.',
    ];

    protected $rulesregister = [
        'name' => 'required|min:3|max:150|unique:App\Models\User,name|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
        'rol' => 'required',
        'email' => 'required|email|min:3|max:150|unique:App\Models\User,email',
        'password' => 'required|min:8|max:150|confirmed|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
    ];

    public function cleanVars()
    {
        $this->name = null;
        $this->role_id = null;
        $this->email = null;
        $this->id_empresa = null;
    }

    public function updated($fields)
    {
        $message = [
            'name.required' => 'Campo Nombre es requerido.',
            'name.unique' => 'El Nombre de usuario ya existe.',
            'name.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
            'name.min' => 'Nombre debe tener mínimo 3 caracteres',
            'name.max' => 'Nombre debe tener máximo 150 caracteres',
            'email.required' => 'Campo Email es requerido.',
            'email.unique' => 'El Email ya existe.',
            'email.email' => 'Campo Email no tiene un formato establecido.',
            'password.min' => 'Contraseña debe tener mínimo 8 caracteres',
            'name.required' => 'Campo Nombre es requerido.',
            'name.regex' => 'Solamente pueden ser caracteres válidos.',
            'name.unique' => 'El Nombre de usuario ya existe.',
            'name.min' => 'Nombre debe tener mínimo 3 caracteres',
            'name.max' => 'Nombre debe tener máximo 150 caracteres',
            'email.required' => 'Campo Email es requerido.',
            'email.unique' => 'El Email ya existe.',
            'email.email' => 'Campo Email no tiene un formato establecido.',
            'email.max' => 'Email debe tener máximo 150 caracteres',
            'password.required' => 'Contraseña es requerido.',
            'password.min' => 'Contraseña debe tener mínimo 8 caracteres',
            'password.max' => 'Contraseña debe tener máximo 150 caracteres',
            'password.regex' => 'Solamente pueden ser caracteres válidos.',
            'password.confirmed' => 'Las Contraseñas no coinciden',
            'role_id.required' => 'Campo Rol es requerido.',
            'id_empresa.required' => 'Campo Empresa es requerido.',
        ];
        $this->validateOnly($fields, [
            'name' => 'required|min:3|max:150|unique:App\Models\User,name|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
            'password' => 'min:8|max:150|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
            'role_id' => 'required',
            'rol' => 'required',
            'password' => 'required|min:8|max:150|confirmed|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
            'email' => 'required|min:3|max:150|email|unique:App\Models\User,email',
            'id_empresa' => 'required',
        ], $message);
    }

    public function render()
    {
        if (auth()->check()) {
            if (Auth::user()->mainRole?->id <= 5) {
                $date = Carbon::now();
                $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
                session(['hoy' => $hoy]);
                $date = $date->format('Y-m-d');
                $id_user = Auth::user()->id;

                $empresasc = null;
                $empresas = Empresa::all();
                $empresats = Empresa::all()->where('tipo', 1);
                $empresacs = Empresa::all()->where('tipo', 0);
                if (Auth::user()->mainRole?->id == 1) {
                    $roles = Role::all();
                    $data = User::leftJoin("role_user", "role_user.user_id", "=", "users.id")
                        ->leftJoin('roles', 'roles.id', '=', 'role_user.role_id')
                        ->leftJoin('empresas', 'empresas.id', '=', 'users.id_empresa')
                        ->select("users.*", "users.name", "users.email", "users.estado", "roles.id as idrol", "roles.name as nombre", "empresas.nombre as nombreemp", "empresas.razon as razonemp")
                        ->orderby('users.id')
                        ->get();
                    $data1 = User::onlyTrashed()
                        ->leftJoin("role_user", "role_user.user_id", "=", "users.id")
                        ->leftJoin('roles', 'roles.id', '=', 'role_user.role_id')
                        ->leftJoin('empresas', 'empresas.id', '=', 'users.id_empresa')
                        ->select("users.*", "users.name", "users.email", "users.estado", "roles.id as idrol", "roles.name as nombre", "empresas.nombre as nombreemp", "empresas.razon as razonemp")
                        ->orderby('users.id')
                        ->get();
                    return view('livewire.adminusers', ['usuarios'=>$data, 'usuariosr'=>$data1, 'roles'=>$roles, 'empresas'=>$empresas, 'empresacs'=>$empresacs, 'empresats'=>$empresats])->layout('livewire.layouts.base');
                }
                elseif (Auth::user()->mainRole?->id == 2) {
                    dd($id_user, session('user_main_role_id'));
                    $roles = Role::where('id', '!=', 1)->get();
                    $data = User::leftJoin("role_user", "role_user.user_id", "=", "users.id")
                        ->leftJoin('roles', 'roles.id', '=', 'role_user.role_id')
                        ->leftJoin('empresas', 'empresas.id', '=', 'users.id_empresa')
                        ->select("users.*", "users.name", "users.email", "users.estado", "roles.id as idrol", "roles.name as nombre", "empresas.nombre as nombreemp", "empresas.razon as razonemp")
                        ->where('users.id', '!=', '476')
                        ->where('roles.id', '!=', '1')
                        ->orderby('users.id')
                        ->get();
                    $data1 = User::onlyTrashed()
                        ->leftJoin("role_user", "role_user.user_id", "=", "users.id")
                        ->leftJoin('roles', 'roles.id', '=', 'role_user.role_id')
                        ->leftJoin('empresas', 'empresas.id', '=', 'users.id_empresa')
                        ->select("users.*", "users.name", "users.email", "users.estado", "roles.id as idrol", "roles.name as nombre", "empresas.nombre as nombreemp", "empresas.razon as razonemp")
                        ->where('users.id', '!=', '476')
                        ->where('roles.id', '!=', '1')
                        ->orderby('users.id')
                        ->get();
                    return view('livewire.adminusers', ['usuarios'=>$data, 'usuariosr'=>$data1, 'roles'=>$roles, 'empresas'=>$empresas, 'empresacs'=>$empresacs, 'empresats'=>$empresats])->layout('livewire.layouts.base');
                }
                else{
                    $roles = Role::where('id', '>', 2)->get();
                    $data = User::leftJoin("role_user", "role_user.user_id", "=", "users.id")
                        ->leftJoin('roles', 'roles.id', '=', 'role_user.role_id')
                        ->leftJoin('empresas', 'empresas.id', '=', 'users.id_empresa')
                        ->select("users.*", "users.name", "users.email", "users.estado", "roles.id as idrol", "roles.name as nombre", "empresas.nombre as nombreemp", "empresas.razon as razonemp")
                        ->where('users.id', '!=', '476')
                        ->where('roles.id', '>', '2')
                        ->orderby('users.id')
                        ->get();
                    $data1 = User::onlyTrashed()
                        ->leftJoin("role_user", "role_user.user_id", "=", "users.id")
                        ->leftJoin('roles', 'roles.id', '=', 'role_user.role_id')
                        ->leftJoin('empresas', 'empresas.id', '=', 'users.id_empresa')
                        ->select("users.*", "users.name", "users.email", "users.estado", "roles.id as idrol", "roles.name as nombre", "empresas.nombre as nombreemp", "empresas.razon as razonemp")
                        ->where('users.id', '!=', '476')
                        ->where('roles.id', '>', '2')
                        ->orderby('users.id')
                        ->get();
                    return view('livewire.adminusers', ['usuarios'=>$data, 'usuariosr'=>$data1, 'roles'=>$roles, 'empresas'=>$empresas, 'empresacs'=>$empresacs, 'empresats'=>$empresats])->layout('livewire.layouts.base');
                }

                //return view('livewire.adminusers', ['usuarios'=>$data, 'usuariosr'=>$data1, 'roles'=>$roles, 'empresas'=>$empresas, 'empresacs'=>$empresacs, 'empresats'=>$empresats])->layout('livewire.layouts.base');
            }
            else {
                Log::warning('Error 403. '. Auth::user()->name.' No es Administrador.');
                return view('errors.403');
            }
        }
        else {
            Log::warning('Usuario no autenticado, session caducada, intenta acceder al Controlador Adminusers.');
            return redirect()->to('/');
        }

    }

    //Registrar Usuario
    public function storeUsuarioData()
    {
        $datos = [
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
            'password_confirmation' => $this->password_confirmation,
            'rol' => $this->rol,
        ];
        $this->validate($this->rulesregister, $this->message);
        $creadorUsuario = new CreateNewUser();
        try {
            $user = $creadorUsuario->create($datos);
            if (isset($user)) {
                session()->flash("message", "El Usuario : " . $user->name . " ha sido creado correctamente.");
            } else {
                session()->flash('messaged', 'No se ha registrado el Usuario, debe notificar al Administrador del Sistema.');
            }
            $this->resetInputs();
            $this->dispatchBrowserEvent('close-modal_usuario');
            return redirect()->to('/adminusers');
        }
        catch (\Exception $e) {
            Log::error('Error # 1: (Adminusers). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'code' =>  $e->getCode(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('messaged', 'Error # 1: (Adminusers). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 1: (Adminusers). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage()
            );
            $emailexception = 'regis.cacerest@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
        }
    }

    public function crearusuario()
    {
        $this->resetValidation();
        $this->cleanVars();
        $this->dispatchBrowserEvent('show-crear-usuario-modal');
    }

    public function cancelcrear()
    {
        $this->dispatchBrowserEvent('close-modal-usuario');
        return redirect()->to('/adminusers');
    }
    //Fin Registrar Usuario

    //Editar Usuario
    public function editUsuario($id)
    {
        $usuario = User::where('id', $id)->first();
        $this->edit_usuario_id = $usuario->id;
        $this->edit_usuario_name = $usuario->name;
        $this->name =  mb_strtoupper($usuario->name);
        $this->email =  $usuario->email;
        $this->role_id =  $usuario->roles->first()?->id;
        $this->id_empresa =  $usuario->id_empresa;
        if($usuario->estado == 1)
        {
            $this->estado = true;
        }
        else{
            $this->estado = false;
        }
        $this->dispatchBrowserEvent('show-edit-usuario-modal');
    }

    public function editUsuarioData()
    {
        try{
            DB::beginTransaction();
            $usuario = User::where('id', $this->edit_usuario_id)->first();
            $transacc = Transaccione::where('id_usuario', $this->edit_usuario_id)->first();
            if ($usuario->id_empresa === $this->id_empresa) {
                if($this->estado){
                    $estado = '1';
                    $estadoa = 'ACTIVO';
                }
                else{
                    $estado = '0';
                    $estadoa = 'INACTIVO';
                }
                if($usuario->estado == 1){
                    $estadoaa = 'ACTIVO';
                }
                else{
                    $estadoaa = 'INACTIVO';
                }

                if ($usuario->email === $this->email) {

                    if ($usuario->name === $this->name) {

                        $this->validate($this->ruleseditmail, $this->message);
                    }
                    else {

                        $this->validate($this->rulesname, $this->message);
                    }
                }
                else {

                    if ($usuario->name === $this->name) {

                        $this->validate($this->rulesedit, $this->message);
                    }
                    else {

                        $this->validate($this->rulesadd, $this->message);
                    }
                }
                if (is_null($this->password)) {
                    $date = Carbon::now();
                    $id_user = Auth::user()->id;
                    $fecha = $date->format('Y-m-d');
                    $hora = $date->format('h:i:s');
                    $oper = 'UPDATE';
                    $modulo = 'USUARIOS';
                    $email = 'ACTUALIZADO, Email: '. $usuario->email .' -> '. $this->email .' - ';
                    $name = ' Nombre: '. $usuario->name .' -> '. $this->name .' - ';
                    $empresaA = Empresa::withTrashed()->where('id', $usuario->id_empresa)->first();
                    $empresaD = Empresa::withTrashed()->where('id', $this->id_empresa)->first();
                    $empresa = ' Empresa: '. $empresaA->nombre .' -> '. $empresaD->nombre .' - ';
                    $roleA = Role::where('id', $usuario->roles->first()?->id)->first();
                    if (!$roleA) {

                        $roleAname = 'Sin Rol';
                    }
                    else{
                        $roleAname = $roleA->name;
                    }
                    $roleD = Role::where('id', $this->role_id)->first();
                    $role = ' Rol: '. $roleAname .' -> '. $roleD->name .' - ';
                    $usuario->name = mb_strtoupper($this->name);
                    $usuario->email = $this->email;
                    $usuario->id_empresa = $this->id_empresa;
                    $usuario->estado = $estado;
                    session()->flash("message", "Usuario " . $usuario->name . " ha sido actualizado correctamente !!!");
                    $usuario->save();
                    $usuario->roles()->sync([$this->role_id]);
                    $descrip = $email.''.$name.''.$empresa.''.$role.' Estado: '.$estadoa;
                    Security::create( [
                        'id_user' =>  $id_user,
                        'fecha' => $fecha,
                        'hora' => $hora,
                        'operacion' => $oper,
                        'modulo' => $modulo,
                        'descrip' =>  $descrip,
                    ]);
                    Log::info('Usuario actualizado Correctamente.'. $descrip .'',
                        [
                            'módulo' => 'USUARIOS',
                            'user_id' => Auth::user()->id,
                            'user_name' => Auth::user()->name
                        ]);
                }
                else {

                    $this->validate($this->rulespass, $this->message);
                    $date = Carbon::now();
                    $fecha = Carbon::parse($date);
                    $id_user = Auth::user()->id;
                    $fechalog = $date->format('Y-m-d');
                    $hora = $date->format('h:i:s');
                    $oper = 'UPDATE';
                    $modulo = 'USUARIOS';
                    $email = 'ACTUALIZADO, Email: '. $usuario->email .' -> '. $this->email .' - ';
                    $name = ' Nombre: '. $usuario->name .' -> '. $this->name .' - ';
                    $empresaA = Empresa::withTrashed()->where('id', $usuario->id_empresa)->first();
                    $empresaD = Empresa::withTrashed()->where('id', $this->id_empresa)->first();
                    $empresa = ' Empresa: '. $empresaA->nombre .' -> '. $empresaD->nombre .' - ';
                    $roleA = Role::where('id', $usuario->roles->first()?->id)->first();
                    if (!$roleA) {

                        $roleAname = 'Sin Rol';
                    }
                    else{
                        $roleAname = $roleA->name;
                    }
                    $roleD = Role::where('id', $this->role_id)->first();
                    $role = ' Rol: '. $roleAname .' -> '. $roleD->name .' - ';
                    $usuario->name = mb_strtoupper($this->name);
                    $usuario->email = $this->email;
                    $usuario->id_empresa = $this->id_empresa;
                    $usuario->estado = $estado;
                    $usuario->email_verified_at = $fecha;
                    $usuario->password =  Hash::make($this->password);
                    session()->flash("message", "Usuario " . $usuario->name . " ha sido actualizado correctamente !!!");
                    $usuario->save();
                    $usuario->roles()->sync([$this->role_id]);
                    $descrip = $email.''.$name.' Password modificado, '.$empresa.''.$role.' Estado: '.$estadoa;
                    Security::create( [
                        'id_user' =>  $id_user,
                        'fecha' => $fechalog,
                        'hora' => $hora,
                        'operacion' => $oper,
                        'modulo' => $modulo,
                        'descrip' =>  $descrip,
                    ]);
                    Log::info('Usuario actualizado Correctamente.'. $descrip .'',
                        [
                            'módulo' => 'USUARIOS',
                            'user_id' => Auth::user()->id,
                            'user_name' => Auth::user()->name
                        ]);
                }
            }
            else {

                if ($transacc) {
                    session()->flash('messaged', 'Usuario ha realizado transacciones con otra Empresa, no  puede cambiar de Empresa.');
                }
                else
                {

                    if($this->estado){
                        $estado = '1';
                        $estadoa = 'ACTIVO';
                    }
                    else{
                        $estado = '0';
                        $estadoa = 'INACTIVO';
                    }
                    if($usuario->estado == 1){
                        $estadoaa = 'ACTIVO';
                    }
                    else{
                        $estadoaa = 'INACTIVO';
                    }

                    if ($usuario->email === $this->email) {

                        if ($usuario->name === $this->name) {

                            $this->validate($this->ruleseditmail, $this->message);
                        }
                        else {

                            $this->validate($this->rulesname, $this->message);
                        }
                    }
                    else {

                        if ($usuario->name === $this->name) {

                            $this->validate($this->rulesedit, $this->message);
                        }
                        else {

                            $this->validate($this->rulesadd, $this->message);
                        }
                    }
                    if (is_null($this->password)) {
                        $date = Carbon::now();
                        $id_user = Auth::user()->id;
                        $fecha = $date->format('Y-m-d');
                        $hora = $date->format('h:i:s');
                        $oper = 'UPDATE';
                        $modulo = 'USUARIOS';
                        $email = 'ACTUALIZADO, Email: '. $usuario->email .' -> '. $this->email .' - ';
                        $name = ' Nombre: '. $usuario->name .' -> '. $this->name .' - ';
                        $empresaA = Empresa::withTrashed()->where('id', $usuario->id_empresa)->first();
                        $empresaD = Empresa::withTrashed()->where('id', $this->id_empresa)->first();
                        $empresa = ' Empresa: '. $empresaA->nombre .' -> '. $empresaD->nombre .' - ';
                        $roleA = Role::where('id', $usuario->roles->first()?->id)->first();
                        if (!$roleA) {

                            $roleAname = 'Sin Rol';
                        }
                        else{
                            $roleAname = $roleA->name;
                        }
                        $roleD = Role::where('id', $this->role_id)->first();
                        $role = ' Rol: '. $roleAname .' -> '. $roleD->name .' - ';
                        $usuario->name = mb_strtoupper($this->name);
                        $usuario->email = $this->email;
                        $usuario->id_empresa = $this->id_empresa;
                        $usuario->estado = $estado;
                        session()->flash("message", "Usuario " . $usuario->name . " ha sido actualizado correctamente !!!");
                        $usuario->save();
                        $usuario->roles()->sync([$this->role_id]);
                        $descrip = $email.''.$name.''.$empresa.''.$role.' Estado: '.$estadoa;
                        Security::create( [
                            'id_user' =>  $id_user,
                            'fecha' => $fecha,
                            'hora' => $hora,
                            'operacion' => $oper,
                            'modulo' => $modulo,
                            'descrip' =>  $descrip,
                        ]);
                        Log::info('Usuario actualizado Correctamente.'. $descrip .'',
                        [
                            'módulo' => 'USUARIOS',
                            'user_id' => Auth::user()->id,
                            'user_name' => Auth::user()->name
                        ]);
                    }
                    else {

                        $this->validate($this->rulespass, $this->message);
                        $date = Carbon::now();
                        $fecha = Carbon::parse($date);
                        $id_user = Auth::user()->id;
                        $fechalog = $date->format('Y-m-d');
                        $hora = $date->format('h:i:s');
                        $oper = 'UPDATE';
                        $modulo = 'USUARIOS';
                        $email = 'ACTUALIZADO, Email: '. $usuario->email .' -> '. $this->email .' - ';
                        $name = ' Nombre: '. $usuario->name .' -> '. $this->name .' - ';
                        $empresaA = Empresa::withTrashed()->where('id', $usuario->id_empresa)->first();
                        $empresaD = Empresa::withTrashed()->where('id', $this->id_empresa)->first();
                        $empresa = ' Empresa: '. $empresaA->nombre .' -> '. $empresaD->nombre .' - ';
                        $roleA = Role::where('id', $usuario->roles->first()?->id)->first();
                        if (!$roleA) {

                            $roleAname = 'Sin Rol';
                        }
                        else{
                            $roleAname = $roleA->name;
                        }
                        $roleD = Role::where('id', $this->role_id)->first();
                        $role = ' Rol: '. $roleAname .' -> '. $roleD->name .' - ';
                        $usuario->name = mb_strtoupper($this->name);
                        $usuario->email = $this->email;
                        $usuario->id_empresa = $this->id_empresa;
                        $usuario->estado = $estado;
                        $usuario->email_verified_at = $fecha;
                        $usuario->password =  Hash::make($this->password);
                        session()->flash("message", "Usuario " . $usuario->name . " ha sido actualizado correctamente !!!");
                        $usuario->save();
                        $usuario->roles()->sync([$this->role_id]);
                        $descrip = $email.''.$name.' Password modificado, '.$empresa.''.$role.' Estado: '.$estadoa;
                        Security::create( [
                            'id_user' =>  $id_user,
                            'fecha' => $fechalog,
                            'hora' => $hora,
                            'operacion' => $oper,
                            'modulo' => $modulo,
                            'descrip' =>  $descrip,
                        ]);
                        Log::info('Usuario actualizado Correctamente.'. $descrip .'',
                        [
                            'módulo' => 'USUARIOS',
                            'user_id' => Auth::user()->id,
                            'user_name' => Auth::user()->name
                        ]);
                    }
                }
            }
            DB::commit();
            /* Transaction successful. */
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 2: (Adminusers). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'code' =>  $e->getCode(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('messaged', 'Error # 2: (Adminusers). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 2: (Adminusers). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage()
            );
            $emailexception = 'regis.cacerest@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
            /* Transaction failed. */
        }
        $this->resetInputs();
        $this->dispatchBrowserEvent('close-modal_usuario');
        return redirect()->to('/adminusers');
    }

    public function close_edit_usuario()
    {
        $this->resetValidation();
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_usuario');
        $this->emit('reviewSectionRefresh');
        return redirect()->to('/adminusers');
    }

    public function resetInputs()
    {
        $this->name = '';
        $this->email = '';
        $this->role_id = '';
        $this->id_empresa = '';
    }
    //Fin editar Usuario

    //Borrar Usuario
    //Delete Confirmation
    public function deleteConfirmation($id)
    {
        $this->usuario_delete_id = $id;
        $this->dispatchBrowserEvent('show-deleteusuario-confirmation-modal');
    }

    public function delete()
    {
        try{
            DB::beginTransaction();
            $usuario = User::where('id', $this->usuario_delete_id)->first();
            $date = Carbon::now();
            $id_user = Auth::user()->id;
            $fecha = $date->format('Y-m-d');
            $hora = $date->format('h:i:s');
            $oper = 'DELETE';
            $modulo = 'USUARIOS';
            $email = 'Se ha borrado el usuario: '. $usuario->email .' - ';
            $name = ' Nombre: '. $usuario->name .'';
            $descrip = $email.''.$name.'';
            Security::create( [
                    'id_user' =>  $id_user,
                    'fecha' => $fecha,
                    'hora' => $hora,
                    'operacion' => $oper,
                    'modulo' => $modulo,
                    'descrip' =>  $descrip,
            ]);
            $usuario->delete();
            session()->flash('message', 'Usuario Borrado Correctamente.');
            DB::commit();
            /* Transaction successful. */
            Log::info(''. $descrip .'',
            [
                'módulo' => 'USUARIOS',
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            DB::rollback();
            Log::error('Error # 3: (Adminusers). Ha ocurrido un error inesperado.',
            [
                'error' => $e->getMessage(),
                'code' =>  $e->getCode(),
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            session()->flash('messaged', 'Error # 3: (Adminusers). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.');
            $dataexception = array(
                'code'      =>  $e->getCode(),
                'error'      =>  'Error # 3: (Adminusers). Ha ocurrido un error inesperado, no se han guardado los datos, debe notificar al Administrador del Sistema.',
                'message'   =>   $e->getMessage()
            );
            $emailexception = 'regis.cacerest@gmail.com';
            Mail::to($emailexception)->send(new MessageExceptionSystem($dataexception)) instanceof SentMessage;
            return redirect('/dashboard');
            /* Transaction failed. */
        }
        $this->dispatchBrowserEvent('close-modal_usuario');
        $this->usuario_delete_id = '';
        return redirect()->to('/adminusers');
    }

    public function cancel()
    {
        $this->usuario_delete_id = '';
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_usuario');
        return redirect()->to('/adminusers');
    }

    //Restaurar Usuario
    public function restaurarConfirmation($id)
    {
        $this->usuario_restaurar_id = $id;
        $this->dispatchBrowserEvent('show-restaurarusuario-confirmation-modal');
    }

    public function restaurar()
    {
        $usuario = User::withTrashed()
            ->where('id', $this->usuario_restaurar_id)->first();
        $comempresa = Empresa::find($usuario->id_empresa);
        if (is_null($comempresa)) {

            session()->flash('messaged', 'Debe restaurar la Empresa a la que pertenece.');
            $this->dispatchBrowserEvent('close-modal_usuario');
            $this->usuario_incluir_id = '';
            return redirect()->to('/adminusers');
        }
        else{
            $date = Carbon::now();
            $id_user = Auth::user()->id;
            $fecha = $date->format('Y-m-d');
            $hora = $date->format('h:i:s');
            $oper = 'RESTAURAR';
            $modulo = 'USUARIOS';
            $email = 'Se ha restaurado el usuario: '. $usuario->email .' - ';
            $name = ' Nombre: '. $usuario->name .'';
            $descrip = $email.''.$name.'';
            Security::create( [
                    'id_user' =>  $id_user,
                    'fecha' => $fecha,
                    'hora' => $hora,
                    'operacion' => $oper,
                    'modulo' => $modulo,
                    'descrip' =>  $descrip,
            ]);
            $usuario->restore();
            session()->flash('message', 'Usuario Restaurado Correctamente.');
            Log::info(''. $descrip.'',
            [
                'módulo' => 'USUARIOS',
                'user_id' => Auth::user()->id,
                'user_name' => Auth::user()->name
            ]);
            $this->dispatchBrowserEvent('close-modal_usuario');
            $this->usuario_incluir_id = '';
            return redirect()->to('/adminusers');
        }
    }

    public function canceli()
    {
        $this->usuario_delete_id = '';
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_usuario');
        return redirect()->to('/adminusers');
    }
}
