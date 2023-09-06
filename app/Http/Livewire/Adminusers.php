<?php

namespace App\Http\Livewire;

use App\Models\Role;
use App\Models\User;
use Livewire\Component;
use App\Models\Empresa;
use App\Models\Empresat;
use App\Models\Permiso;
use App\Models\Mensaje;
use App\Models\Security;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;

class Adminusers extends Component
{
    public $user_id, $name, $email, $password, $rol, $estado, $usuario_incluir_id, $edit_usuario_id, $edit_usuario_name, $usuario_delete_id, $usuario_restaurar_id;
    public $role_id = null, $id_empresa = null;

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
        'name.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
        'name.unique' => 'El Nombre de usuario ya existe.',
        'name.min' => 'Nombre debe tener mínimo 3 caracteres',
        'email.required' => 'Campo Email es requerido.',
        'email.unique' => 'El Email ya existe.',
        'email.email' => 'Campo Email no tiene un formato establecido.',
        'password.min' => 'Contraseña debe tener mínimo 8 caracteres',
        'role_id.required' => 'Campo Rol es requerido.',
        'id_empresa.required' => 'Campo Empresa es requerido.',
    ];
    public function cleanVars()
    {
        $this->name = null;
        $this->role_id = null;
        $this->email = null;
        $this->id_empresa = null;
    }

    //ValidateOnly
    public function updated($fields)
    {
        $message = [
            'name.required' => 'Campo Nombre es requerido.',
            'name.unique' => 'El Nombre de usuario ya existe.',
            'name.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
            'name.min' => 'Nombre debe tener mínimo 3 caracteres',
            'email.required' => 'Campo Email es requerido.',
            'email.unique' => 'El Email ya existe.',
            'email.email' => 'Campo Email no tiene un formato establecido.',
            'password.min' => 'Contraseña debe tener mínimo 8 caracteres',
            'role_id.required' => 'Campo Rol es requerido.',
            'id_empresa.required' => 'Campo Empresa es requerido.',
        ];
        $this->validateOnly($fields, [
            'name' => 'required|min:3|max:150|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
            'password' => 'min:8|max:150|regex:/^[a-zA-Z0-9-_.ÑñÁÉÍÓÚáéíóú#\()\s]+$/u',
            'role_id' => 'required',
            'email' => 'required|min:3|max:150|email|unique:App\Models\User,email',
            'id_empresa' => 'required',
        ], $message);
    }

    //Render function
    public function render()
    {
        if (auth()->check()) {
            # code...
            if (Auth::user()->role_id == 0) {
                # code...
                $roles = Role::all();
                $empresasc = null;
                $bandeja = Mensaje::join("users", "mensajes.id_userE", "=", "users.id")
                        ->where('id_userR', Auth::user()->id)
                        ->where('mensajes.estado', '=', '1')
                        ->select("mensajes.*", "users.id as id_usuario", "users.name as nombre")
                        ->get();
                $mailcount = Mensaje::where('id_userR', Auth::user()->id)
                    ->where('estado', '=', '1')
                    ->count();
                $empresas = Empresa::all();
                $empresats = Empresa::all()->where('tipo', 1);
                $empresacs = Empresa::all()->where('tipo', 0);
                $data = User::join("roles", "roles.id", "=", "users.role_id")
                    ->join('empresas', 'empresas.id', '=', 'users.id_empresa')
                    ->select("users.*", "roles.id as idrol", "roles.nombre", "empresas.nombre as nombreemp", "empresas.razon as razonemp")
                    ->orderby('users.id')
                    ->get();
                $data1 = User::onlyTrashed()
                    ->join("roles", "roles.id", "=", "users.role_id")
                    ->join('empresas', 'empresas.id', '=', 'users.id_empresa')
                    ->select("users.*", "roles.id as idrol", "roles.nombre", "empresas.nombre as nombreemp", "empresas.razon as razonemp")
                    ->orderby('users.id')
                    ->get();
                return view('livewire.adminusers', ['bandejas'=>$bandeja, 'emails'=>$mailcount, 'usuarios'=>$data, 'usuariosr'=>$data1, 'roles'=>$roles, 'empresas'=>$empresas, 'empresacs'=>$empresacs, 'empresats'=>$empresats])->layout('livewire.layouts.base');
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
    //

    //Editar Usuario
    public function editUsuario($id)
    {
        $usuario = User::where('id', $id)->first();
        $permiso = Permiso::Where('id', $id)->get();
        $this->edit_usuario_id = $usuario->id;
        $this->edit_usuario_name = $usuario->name;
        $this->name =  mb_strtoupper($usuario->name);
        $this->email =  $usuario->email;
        $this->role_id =  $usuario->role_id;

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
        $usuario = User::where('id', $this->edit_usuario_id)->first();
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
            # code...
            if ($usuario->name === $this->name) {
                # code...
                $this->validate($this->ruleseditmail, $this->message);
            }
            else {
                # code...
                $this->validate($this->rulesname, $this->message);
            }
        }
        else {
            # code...
            if ($usuario->name === $this->name) {
                # code...
                $this->validate($this->rulesedit, $this->message);
            }
            else {
                # code...
                $this->validate($this->rulesadd, $this->message);
            }
        }
        if (is_null($this->password)) {
            # code...
            //LOG SISTEMA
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
            $roleA = Role::where('id', $usuario->role_id)->first();
            $roleD = Role::where('id', $this->role_id)->first();
            $role = ' Rol: '. $roleA->nombre .' -> '. $roleD->nombre .' - ';
            //
            $usuario->name = mb_strtoupper($this->name);
            $usuario->email = $this->email;
            $usuario->role_id = $this->role_id;
            $usuario->id_empresa = $this->id_empresa;
            $usuario->estado = $estado;
            session()->flash('message', 'Usuario ha sido actualizado correctamente !!!');
            //Adicionar datos de usuario
            $usuario->save();
            $descrip = $email.''.$name.''.$empresa.''.$role.' Estado: '.$estadoa;
            Security::create( [
                'id_user' =>  $id_user,
                'fecha' => $fecha,
                'hora' => $hora,
                'operacion' => $oper,
                'modulo' => $modulo,
                'descrip' =>  $descrip,
            ]);
        }
        else {
            # code...

            $this->validate($this->rulespass, $this->message);
            $date = Carbon::now();
            $fecha = Carbon::parse($date);
            //LOG SISTEMA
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
            $roleA = Role::where('id', $usuario->role_id)->first();
            $roleD = Role::where('id', $this->role_id)->first();
            $role = ' Rol: '. $roleA->nombre .' -> '. $roleD->nombre .' - ';
            //

            $usuario->name = mb_strtoupper($this->name);
            $usuario->email = $this->email;
            $usuario->role_id = $this->role_id;
            $usuario->id_empresa = $this->id_empresa;
            $usuario->estado = $estado;
            $usuario->email_verified_at = $fecha;
            $usuario->password =  Hash::make($this->password);
            session()->flash('message', 'Usuario ha sido actualizado correctamente !!!');
            //Adicionar datos de usuario
            $usuario->save();
            $descrip = $email.''.$name.' Password modificado, '.$empresa.''.$role.' Estado: '.$estadoa;
            Security::create( [
                'id_user' =>  $id_user,
                'fecha' => $fechalog,
                'hora' => $hora,
                'operacion' => $oper,
                'modulo' => $modulo,
                'descrip' =>  $descrip,
            ]);
        }

        //Limpiar
        $this->resetInputs();
        //Para ocultar la modal
        $this->dispatchBrowserEvent('close-modal_usuario');
        return redirect()->to('/adminusers');
    }

    public function editUsuarioData1()
    {
        $usuario = User::where('id', $this->edit_usuario_id)->first();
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

        if($usuario->email === $this->email)
        {
            if($usuario->name === $this->name)
            {
                if($usuario->role_id === $this->role_id)
                {
                    if($usuario->id_empresa === $this->id_empresa)
                    {
                        if($usuario->estado == $estado)
                        {
                            session()->flash('message', 'No se han cambido datos del Usuario !!!');
                            goto f;
                        }
                        else{
                            //LOG DE SISTEMA - ESTADO DIFF
                            /*$name = 'AdminUser';
                            $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Estado - '.$estadoa;
                            $datoact = 'Estado - '.$estadoaa;
                            $datoupd = 'Estado - '.$estadoa;
                            $oper = 'ACTUALIZAR DATOS';
                            $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                            //
                            $this->validate($this->ruleseditmail, $this->message);
                            $usuario->estado = $estado;
                            session()->flash('message', 'Se ha actualizado correctamente el Estado de Usuario !!!');
                        }
                    }
                    else
                    {
                        //LOG DE SISTEMA - JORNADA DIFF
                        /*$name = 'AdminUser';
                        $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Jornada - '.$this->jornada.' horas, Estado - '.$estadoa;
                        $datoact = 'Jornada - '.$usuario->jornada.', Estado - '.$estadoaa;
                        $datoupd = 'Jornada - '.$this->jornada.', Estado - '.$estadoa;
                        $oper = 'ACTUALIZAR DATOS';
                        $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                        //
                        if ($this->role_id < 2) {
                            # code...
                            $this->id_empresa = 0;
                            $usuario->id_empresa = $this->id_empresa;
                        }
                        elseif ($this->role_id === 2) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 1) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Cliente no puede asociarse con una Empresa que no sea Cliente !!!');
                                goto f;
                            }
                        }
                        elseif ($this->role_id === 3) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 2) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Tercerizado no puede asociarse con una Empresa que no sea Tercerizada !!!');
                                goto f;
                            }
                        }
                        $this->validate($this->ruleseditmail, $this->message);
                        $usuario->estado = $estado;
                        session()->flash('message', 'Se ha actualizado correctamente el usuario !!!');
                    }
                }
                else
                {
                    if($usuario->id_empresa === $this->id_empresa)
                    {
                        $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                        //LOG DE SISTEMA
                        /*$name = 'AdminUser';
                        $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Rol - '.$this->role_id.', Estado - '.$estadoa;
                        $datoact = 'Rol - '.$usuario->role_id.', Estado - '.$estadoaa;
                        $datoupd = 'Rol - '.$this->role_id.', Estado - '.$estadoa;
                        $oper = 'ACTUALIZAR DATOS';
                        $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                        //
                        if ($this->role_id < 2) {
                            # code...
                            $this->id_empresa = 0;
                            $usuario->id_empresa = $this->id_empresa;
                        }
                        elseif ($this->role_id === 2) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 1) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Cliente no puede asociarse con una Empresa que no sea Cliente !!!');
                                goto f;
                            }
                        }
                        elseif ($this->role_id === 3) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 2) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Tercerizado no puede asociarse con una Empresa que no sea Tercerizada !!!');
                                goto f;
                            }
                        }
                        $this->validate($this->ruleseditmail, $this->message);
                        $usuario->role_id = $this->role_id;
                        $usuario->estado = $estado;
                        session()->flash('message', 'Se ha actualizado correctamente el usuario  !!!');
                    }
                    else
                    {
                        //LOG DE SISTEMA
                        /*$name = 'AdminUser';
                        $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Rol - '.$this->role_id.', Jornada - '.$this->jornada.', Estado - '.$estadoa;
                        $datoact = 'Rol - '.$usuario->role_id.', Jornada - '.$usuario->jornada.', Estado - '.$estadoaa;
                        $datoupd = 'Rol - '.$this->role_id.', Jornada - '.$this->jornada.', Estado - '.$estadoa;
                        $oper = 'ACTUALIZAR DATOS';
                        $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                        //
                        if ($this->role_id < 2) {
                            # code...
                            $this->id_empresa = 0;
                            $usuario->id_empresa = $this->id_empresa;
                        }
                        elseif ($this->role_id === 2) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 1) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Cliente no puede asociarse con una Empresa que no sea Cliente !!!');
                                goto f;
                            }
                        }
                        elseif ($this->role_id === 3) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 2) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Tercerizado no puede asociarse con una Empresa que no sea Tercerizada !!!');
                                goto f;
                            }
                        }
                        $this->validate($this->ruleseditmail, $this->message);
                        $usuario->role_id = $this->role_id;

                        $usuario->estado = $estado;
                        session()->flash('message', 'Se ha actualizado correctamente el usuario !!!');
                    }
                }
            }
            else
            {
                if($usuario->role_id === $this->role_id)
                {
                    if($usuario->id_empresa === $this->id_empresa)
                    {
                        //LOG DE SISTEMA
                        /*$name = 'AdminUser';
                        $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Nombre - '.$this->name.', Estado - '.$estadoa;
                        $datoact = 'Nombre - '.$usuario->name.', Estado - '.$estadoaa;
                        $datoupd = 'Nombre - '.$this->name.', Estado - '.$estadoa;
                        $oper = 'ACTUALIZAR DATOS';
                        $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                        //
                        if ($this->role_id < 2) {
                            # code...
                            $this->id_empresa = 0;
                            $usuario->id_empresa = $this->id_empresa;
                        }
                        elseif ($this->role_id === 2) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 1) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Cliente no puede asociarse con una Empresa que no sea Cliente !!!');
                                goto f;
                            }
                        }
                        elseif ($this->role_id === 3) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 2) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Tercerizado no puede asociarse con una Empresa que no sea Tercerizada !!!');
                                goto f;
                            }
                        }
                        $this->validate($this->ruleseditmail, $this->message);
                        $usuario->name = mb_strtoupper($this->name);
                        $usuario->estado = $estado;
                        session()->flash('message', 'Se ha actualizado correctamente el Usuario !!!');
                    }
                    else
                    {
                        //LOG DE SISTEMA
                        /*$name = 'AdminUser';
                        $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Nombre - '.$this->name.', Jornada - '.$this->jornada.', Estado - '.$estadoa;
                        $datoact = 'Nombre - '.$usuario->name.', Jornada - '.$usuario->jornada.', Estado - '.$estadoaa;
                        $datoupd = 'Nombre - '.$this->name.', Jornada - '.$this->jornada.', Estado - '.$estadoa;
                        $oper = 'ACTUALIZAR DATOS';
                        $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                        //
                        if ($this->role_id < 2) {
                            # code...
                            $this->id_empresa = 0;
                            $usuario->id_empresa = $this->id_empresa;
                        }
                        elseif ($this->role_id === 2) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 1) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Cliente no puede asociarse con una Empresa que no sea Cliente !!!');
                                goto f;
                            }
                        }
                        elseif ($this->role_id === 3) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 2) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Tercerizado no puede asociarse con una Empresa que no sea Tercerizada !!!');
                                goto f;
                            }
                        }
                        $this->validate($this->ruleseditmail, $this->message);
                        $usuario->name = mb_strtoupper($this->name);

                        $usuario->estado = $estado;
                        session()->flash('message', 'Se ha actualizado correctamente Nombre y Jornada de usuario !!!');
                    }
                }
                else
                {
                    if($usuario->id_empresa === $this->id_empresa)
                    {
                        //LOG DE SISTEMA
                        /*$name = 'AdminUser';
                        $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Nombre - '.$this->name.', Rol - '.$this->role_id.', Estado - '.$estadoa;
                        $datoact = 'Nombre - '.$usuario->name.', Rol - '.$usuario->role_id.', Estado - '.$estadoaa;
                        $datoupd = 'NOmbre - '.$this->name.', Rol - '.$this->role_id.', Estado - '.$estadoa;
                        $oper = 'ACTUALIZAR DATOS';
                        $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                        //
                        if ($this->role_id < 2) {
                            # code...
                            $this->id_empresa = 0;
                            $usuario->id_empresa = $this->id_empresa;
                        }
                        elseif ($this->role_id === 2) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 1) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Cliente no puede asociarse con una Empresa que no sea Cliente !!!');
                                goto f;
                            }
                        }
                        elseif ($this->role_id === 3) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 2) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Tercerizado no puede asociarse con una Empresa que no sea Tercerizada !!!');
                                goto f;
                            }
                        }
                        $this->validate($this->ruleseditmail, $this->message);
                        $usuario->name = mb_strtoupper($this->name);
                        $usuario->role_id = $this->role_id;
                        $usuario->estado = $estado;
                        session()->flash('message', 'Se ha actualizado correctamente el Usuario !!!');
                    }
                    else
                    {
                        //LOG DE SISTEMA
                        /*$name = 'AdminUser';
                        $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.', Nombre - '.$this->name.', Rol - '.$this->role_id.', Estado - '.$estadoa;
                        $datoact = 'Nombre - '.$usuario->name.', Rol - '.$usuario->role_id.', Jornada - '.$usuario->jornada.', Estado - '.$estadoaa;
                        $datoupd = 'Nombre - '.$this->name.', Rol - '.$this->role_id.', Jornada - '.$this->jornada.', Estado - '.$estadoa;
                        $oper = 'ACTUALIZAR DATOS';
                        $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                        //
                        if ($this->role_id < 2) {
                            # code...
                            $this->id_empresa = 0;
                            $usuario->id_empresa = $this->id_empresa;
                        }
                        elseif ($this->role_id === 2) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 1) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Cliente no puede asociarse con una Empresa que no sea Cliente !!!');
                                goto f;
                            }
                        }
                        elseif ($this->role_id === 3) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 2) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Tercerizado no puede asociarse con una Empresa que no sea Tercerizada !!!');
                                goto f;
                            }
                        }
                        $this->validate($this->ruleseditmail, $this->message);
                        $usuario->name = mb_strtoupper($this->name);
                        $usuario->role_id = $this->role_id;

                        $usuario->estado = $estado;
                        session()->flash('message', 'Se ha actualizado correctamente el Usuario !!!');
                    }
                }
            }
        }
        else
        {
            if($usuario->name === $this->name)
            {
                if($usuario->role_id === $this->role_id)
                {
                    if($usuario->id_empresa === $this->id_empresa)
                    {
                        //LOG DE SISTEMA
                        /*$name = 'AdminUser';
                        $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.' con id '.$usuario->id.', Email - '.$this->email.', Estado - '.$estadoa;
                        $datoact = 'Email - '.$usuario->email.', Estado - '.$estadoaa;
                        $datoupd = 'Email - '.$this->email.', Estado - '.$estadoa;
                        $oper = 'ACTUALIZAR DATOS';
                        $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                        //
                        if ($this->role_id < 2) {
                            # code...
                            $this->id_empresa = 0;
                            $usuario->id_empresa = $this->id_empresa;
                        }
                        elseif ($this->role_id === 2) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 1) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Cliente no puede asociarse con una Empresa que no sea Cliente !!!');
                                goto f;
                            }
                        }
                        elseif ($this->role_id === 3) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 2) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Tercerizado no puede asociarse con una Empresa que no sea Tercerizada !!!');
                                goto f;
                            }
                        }
                        $this->validate($this->rulesedit, $this->message);
                        $usuario->email = $this->email;
                        $usuario->estado = $estado;
                        session()->flash('message', 'Se ha actualizado correctamente el Usuario !!!');
                    }
                    else
                    {
                        //LOG DE SISTEMA
                        /*$name = 'AdminUser';
                        $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.' con id '.$usuario->id.', Email - '.$this->email.', Jornada - '.$this->jornada.', Estado - '.$estadoa;
                        $datoact = 'Email - '.$usuario->email.' Jornada - '.$usuario->jornada.', Estado - '.$estadoaa;
                        $datoupd = 'Email - '.$this->email.' Jornada - '.$this->jornada.', Estado - '.$estadoa;
                        $oper = 'ACTUALIZAR DATOS';
                        $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                        //
                        if ($this->role_id < 2) {
                            # code...
                            $this->id_empresa = 0;
                            $usuario->id_empresa = $this->id_empresa;
                        }
                        elseif ($this->role_id === 2) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 1) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Cliente no puede asociarse con una Empresa que no sea Cliente !!!');
                                goto f;
                            }
                        }
                        elseif ($this->role_id === 3) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 2) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Tercerizado no puede asociarse con una Empresa que no sea Tercerizada !!!');
                                goto f;
                            }
                        }
                        $this->validate($this->rulesedit, $this->message);
                        $usuario->email = $this->email;
                        $usuario->estado = $estado;
                        session()->flash('message', 'Se ha actualizado correctamente el Usuario !!!');
                    }
                }
                else
                {
                    if($usuario->id_empresa === $this->id_empresa)
                    {
                        //LOG DE SISTEMA
                        /*$name = 'AdminUser';
                        $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.' con id '.$usuario->id.', Email - '.$this->email.', Rol - '.$this->role_id.', Estado - '.$estadoa;
                        $datoact = 'Email - '.$usuario->email.' Rol - '.$usuario->role_id.', Estado - '.$estadoaa;
                        $datoupd = 'Email - '.$this->email.' Rol - '.$this->role_id.', Estado - '.$estadoa;
                        $oper = 'ACTUALIZAR DATOS';
                        $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                        //
                        if ($this->role_id < 2) {
                            # code...
                            $this->id_empresa = 0;
                            $usuario->id_empresa = $this->id_empresa;
                        }
                        elseif ($this->role_id === 2) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 1) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Cliente no puede asociarse con una Empresa que no sea Cliente !!!');
                                goto f;
                            }
                        }
                        elseif ($this->role_id === 3) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 2) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Tercerizado no puede asociarse con una Empresa que no sea Tercerizada !!!');
                                goto f;
                            }
                        }
                        $this->validate($this->rulesedit, $this->message);
                        $usuario->role_id = $this->role_id;
                        $usuario->email = $this->email;
                        $usuario->estado = $estado;
                        session()->flash('message', 'Se ha actualizado correctamente el Usuario !!!');
                    }
                    else
                    {
                        //LOG DE SISTEMA
                        /*$name = 'AdminUser';
                        $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.' con id '.$usuario->id.', Email - '.$this->email.', Rol - '.$this->role_id.', Jornada - '.$this->jornada.', Estado - '.$estadoa;
                        $datoact = 'Email - '.$usuario->email.' Rol - '.$usuario->role_id.' Jornada - '.$usuario->jornada.', Estado - '.$estadoaa;
                        $datoupd = 'Email - '.$this->email.' Rol - '.$this->role_id.' Jornada - '.$this->jornada.', Estado - '.$estadoa;
                        $oper = 'ACTUALIZAR DATOS';
                        $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                        //
                        if ($this->role_id < 2) {
                            # code...
                            $this->id_empresa = 0;
                            $usuario->id_empresa = $this->id_empresa;
                        }
                        elseif ($this->role_id === 2) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 1) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Cliente no puede asociarse con una Empresa que no sea Cliente !!!');
                                goto f;
                            }
                        }
                        elseif ($this->role_id === 3) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 2) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Tercerizado no puede asociarse con una Empresa que no sea Tercerizada !!!');
                                goto f;
                            }
                        }
                        $this->validate($this->rulesedit, $this->message);
                        $usuario->email = $this->email;
                        $usuario->role_id = $this->role_id;
                        $usuario->estado = $estado;
                        session()->flash('message', 'Se ha actualizado correctamente el Usuario !!!');
                    }
                }
            }
            else
            {
                //
                if($usuario->role_id === $this->role_id)
                {
                    if($usuario->id_empresa === $this->id_empresa)
                    {
                        //LOG DE SISTEMA
                        /*$name = 'AdminUser';
                        $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.' con id '.$usuario->id.', Nombre - '.$this->name.', Email - '.$this->email.', Estado - '.$estadoa;
                        $datoact = 'Nombre - '.$usuario->name.' Email - '.$usuario->email.', Estado - '.$estadoaa;
                        $datoupd = 'Nombre - '.$this->name.' Email - '.$this->email.', Estado - '.$estadoa;
                        $oper = 'ACTUALIZAR DATOS';
                        $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                        //
                        if ($this->role_id < 2) {
                            # code...
                            $this->id_empresa = 0;
                            $usuario->id_empresa = $this->id_empresa;
                        }
                        elseif ($this->role_id === 2) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 1) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Cliente no puede asociarse con una Empresa que no sea Cliente !!!');
                                goto f;
                            }
                        }
                        elseif ($this->role_id === 3) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 2) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Tercerizado no puede asociarse con una Empresa que no sea Tercerizada !!!');
                                goto f;
                            }
                        }
                        $this->validate($this->rulesedit, $this->message);
                        $usuario->name = mb_strtoupper($this->name);
                        $usuario->email = $this->email;
                        $usuario->estado = $estado;
                        session()->flash('message', 'Se ha actualizado correctamente Nombre y Email de Usuario !!!');
                    }
                    else
                    {
                        //LOG DE SISTEMA
                        /*$name = 'AdminUser';
                        $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.' con id '.$usuario->id.', Nombre - '.$this->name.', Email - '.$this->email.', Jornada - '.$this->jornada.', Estado - '.$estadoa;
                        $datoact = 'Nombre - '.$usuario->name.' Email - '.$usuario->email.' Jornada - '.$usuario->jornada.', Estado - '.$estadoaa;
                        $datoupd = 'Nombre - '.$this->name.' Email - '.$this->email.' Jornada - '.$this->jornada.', Estado - '.$estadoa;
                        $oper = 'ACTUALIZAR DATOS';
                        $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                        //
                        if ($this->role_id < 2) {
                            # code...
                            $this->id_empresa = 0;
                            $usuario->id_empresa = $this->id_empresa;
                        }
                        elseif ($this->role_id === 2) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 1) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Cliente no puede asociarse con una Empresa que no sea Cliente !!!');
                                goto f;
                            }
                        }
                        elseif ($this->role_id === 3) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 2) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Tercerizado no puede asociarse con una Empresa que no sea Tercerizada !!!');
                                goto f;
                            }
                        }
                        $this->validate($this->rulesedit, $this->message);
                        $usuario->name = mb_strtoupper($this->name);
                        $usuario->email = $this->email;
                        $usuario->estado = $estado;
                        session()->flash('message', 'Se ha actualizado correctamente el Usuario !!!');
                    }
                }
                else
                {
                    if($usuario->id_empresa === $this->id_empresa)
                    {
                        //LOG DE SISTEMA
                        /*$name = 'AdminUser';
                        $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.' con id '.$usuario->id.', Nombre - '.$this->name.', Email - '.$this->email.', Rol - '.$this->role_id.', Estado - '.$estadoa;
                        $datoact = 'Nombre - '.$usuario->name.' Email - '.$usuario->email.' Rol - '.$usuario->role_id.', Estado - '.$estadoaa;
                        $datoupd = 'Nombre - '.$this->name.' Email - '.$this->email.' Rol - '.$this->role_id.', Estado - '.$estadoa;
                        $oper = 'ACTUALIZAR DATOS';
                        $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                        //
                        if ($this->role_id < 2) {
                            # code...
                            $this->id_empresa = 0;
                            $usuario->id_empresa = $this->id_empresa;
                        }
                        elseif ($this->role_id === 2) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 1) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Cliente no puede asociarse con una Empresa que no sea Cliente !!!');
                                goto f;
                            }
                        }
                        elseif ($this->role_id === 3) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 2) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Tercerizado no puede asociarse con una Empresa que no sea Tercerizada !!!');
                                goto f;
                            }
                        }
                        $this->validate($this->rulesedit, $this->message);
                        $usuario->name = mb_strtoupper($this->name);
                        $usuario->role_id = $this->role_id;
                        $usuario->email = $this->email;
                        $usuario->estado = $estado;
                        session()->flash('message', 'Se ha actualizado correctamente el Usuario !!!');
                    }
                    else
                    {
                        //LOG DE SISTEMA
                        /*$name = 'AdminUser';
                        $descrip = auth()->user()->name.' ha actualizado el usuario '.$usuario->name.' con id '.$usuario->id.', Nombre - '.$this->name.', Email - '.$this->email.', Rol - '.$this->role_id.', Jornada - '.$this->jornada.', Estado - '.$estadoa;
                        $datoact = 'Nombre - '.$usuario->name.' Email - '.$usuario->email.' Rol - '.$usuario->role_id.' Jornada - '.$usuario->jornada.', Estado - '.$estadoaa;
                        $datoupd = 'Nombre - '.$this->name.' Email - '.$this->email.' Rol - '.$this->role_id.' Jornada - '.$this->jornada.', Estado - '.$estadoa;
                        $oper = 'ACTUALIZAR DATOS';
                        $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
                        //
                        if ($this->role_id < 2) {
                            # code...
                            $this->id_empresa = 0;
                            $usuario->id_empresa = $this->id_empresa;
                        }
                        elseif ($this->role_id === 2) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 1) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Cliente no puede asociarse con una Empresa que no sea Cliente !!!');
                                goto f;
                            }
                        }
                        elseif ($this->role_id === 3) {
                            # code...
                            $empresacomp = Empresa::where('id', $this->id_empresa)->first();
                            if ($empresacomp->tipo === 2) {
                                # code...
                                $usuario->id_empresa = $this->id_empresa;
                            }
                            else{
                                session()->flash('messaged', 'Rol Tercerizado no puede asociarse con una Empresa que no sea Tercerizada !!!');
                                goto f;
                            }
                        }
                        $this->validate($this->rulesedit, $this->message);
                        $usuario->name = mb_strtoupper($this->name);
                        $usuario->email = $this->email;
                        $usuario->role_id = $this->role_id;
                        $usuario->estado = $estado;
                        session()->flash('message', 'Usuario ha sido actualizado correctamente !!!');
                    }
                }
                //
            }
        }

        //Adicionar datos de usuario
        $usuario->save();
        f:
        //Limpiar
        $this->resetInputs();
        //Para ocultar la modal
        $this->dispatchBrowserEvent('close-modal_usuario');
        return redirect()->to('/adminusers');
    }

    //Cerrar Modal
    public function close_edit_usuario()
    {
        $this->resetValidation();
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_usuario');
        $this->emit('reviewSectionRefresh');
        return redirect()->to('/adminusers');
    }

    //Reset inputs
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
        $this->usuario_delete_id = $id; //Empresa id
        $this->dispatchBrowserEvent('show-deleteusuario-confirmation-modal');
    }

    public function delete()
    {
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
        $this->usuario_restaurar_id = $id; //usuario id
        $this->dispatchBrowserEvent('show-restaurarusuario-confirmation-modal');
    }

    public function restaurar()
    {
        $usuario = User::withTrashed()
            ->where('id', $this->usuario_restaurar_id)->first();
        $comempresa = Empresa::find($usuario->id_empresa);
        if (is_null($comempresa)) {
            # code...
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