<?php

namespace App\Http\Livewire;

use App\Models\Control_empleado;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Empleado;
use App\Models\Empleado_empresa;
use App\Models\Empleado_standby;
use App\Models\Empresat;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Cache;

class Adminempleados extends Component
{
    public function __construct()
    {
        set_time_limit(0);
        ini_set("memory_limit",-1);
        ini_set('max_execution_time', 0);
    }

    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $Buscar = '';

    protected $queryString = ['Buscar'];

    public function updatingSearch()
    {
        $this->resetPage('page');
        $this->emit('refreshComponent');
    }

    public  $empleado, $edit_empleado_id, $edit_empleado_nombre, $empleado_restaurar_id, $empleado_delete_id, $ci, $nombre, $apellido, $sug_laudo, $sug_carne_salud, $sug_lic_conducir, $fecha_ingreso, $fecha_egreso, $cargo, $id_empresa;

    protected $listeners = [
        'reviewSectionRefresh' => '$refresh',
        'links' => 'render',
    ];



    protected $rules = [
        'ci' => 'required|min:3|max:30|unique:App\Models\Empleado,ci|regex:/^[0-9\s]+$/u',
        'nombre' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'apellido' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'cargo' => 'max:30|nullable|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'sug_laudo' => 'max:30|nullable|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'sug_carne_salud' => 'max:30|nullable|regex:/^[0-9\s]+$/u',
        'sug_lic_conducir' => 'max:30|nullable|regex:/^[[0-9\s]+$/u',
        'fecha_ingreso' => 'required',
        'id_empresa' => 'required',
    ];

    protected $rulesci = [
        'ci' => 'required|min:3|max:30|regex:/^[0-9\s]+$/u',
        'nombre' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'apellido' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'cargo' => 'max:30|nullable|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'sug_laudo' => 'max:30|nullable|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
        'sug_carne_salud' => 'max:30|nullable|regex:/^[0-9\s]+$/u',
        'sug_lic_conducir' => 'max:30|nullable|regex:/^[[0-9\s]+$/u',
        'fecha_ingreso' => 'required',
        'id_empresa' => 'required',
    ];

    protected $message = [
        'ci.required' => 'Campo Cédula Identidad es requerido.',
        'ci.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
        'ci.unique' => 'Cédula Identidad ya existe.',
        'nombre.required' => 'Campo Nombre es requerido.',
        'nombre.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
        'apellido.required' => 'Campo Apellidos es requerido.',
        'apellido.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
        'cargo.required' => 'Campo Apellidos es requerido.',
        'cargo.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
        'sug_laudo.required' => 'Campo Laudo es requerido.',
        'sug_laudo.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
        'sug_carne_salud.required' => 'Campo Carné Salud es requerido.',
        'sug_carne_salud.numeric' => 'Solamente pueden ser caracteres numéricos',
        'sug_lic_conducir.required' => 'Campo Carné Conducir es requerido.',
        'sug_lic_conducir.numeric' => 'Solamente pueden ser caracteres numéricos',
        'fecha_ingreso.required' => 'Campo Fecha Ingreso es requerido.',
        'id_empresa.required' => 'Campo Fecha Ingreso es requerido.',
    ];

    public function cleanVars()
    {
        $this->ci = null;
        $this->nombre = null;
        $this->apellido = null;
        $this->sug_laudo = null;
        $this->sug_carne_salud = null;
        $this->sug_lic_conducir = null;
        $this->fecha_ingreso = null;
        $this->cargo = null;
        $this->id_empresa = null;
    }

    //ValidateOnly
    public function updated($fields)
    {
        $message = [
            'ci.required' => 'Campo Cédula Identidad es requerido.',
            'ci.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
            'ci.unique' => 'Cédula Identidad ya existe.',
            'nombre.required' => 'Campo Nombre es requerido.',
            'nombre.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
            'apellido.required' => 'Campo Apellidos es requerido.',
            'apellido.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
            'cargo.required' => 'Campo Apellidos es requerido.',
            'cargo.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
            'sug_laudo.required' => 'Campo Laudo es requerido.',
            'sug_laudo.alfanumeric' => 'Solamente pueden ser caracteres alfanuméricos',
            'sug_carne_salud.required' => 'Campo Carné Salud es requerido.',
            'sug_carne_salud.numeric' => 'Solamente pueden ser caracteres numéricos',
            'sug_lic_conducir.required' => 'Campo Carné Conducir es requerido.',
            'sug_lic_conducir.numeric' => 'Solamente pueden ser caracteres numéricos',
            'fecha_ingreso.required' => 'Campo Fecha Ingreso es requerido.',
            'id_empresa.required' => 'Campo Fecha Ingreso es requerido.',
        ];
        $this->validateOnly($fields, [
            'ci' => 'required|min:3|max:30|unique:App\Models\Empleado,ci|regex:/^[0-9\s]+$/u',
            'nombre' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
            'apellido' => 'required|min:3|max:30|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
            'cargo' => 'max:30|nullable|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
            'sug_laudo' => 'max:30|nullable|regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u',
            'sug_carne_salud' => 'max:30|nullable|regex:/^[0-9\s]+$/u',
            'sug_lic_conducir' => 'max:30|nullable|regex:/^[[0-9\s]+$/u',
            'fecha_ingreso' => 'required',
            'id_empresa' => 'required',
        ], $message);
    }

    /*
   AJAX request
   */
   public function getEmployees(Request $request){

    ## Read value
    $draw = $request->get('draw');
    $start = $request->get("start");
    $rowperpage = $request->get("length"); // Rows display per page

    $columnIndex_arr = $request->get('order');
    $columnName_arr = $request->get('columns');
    $order_arr = $request->get('order');
    $search_arr = $request->get('search');

    $columnIndex = $columnIndex_arr[0]['column']; // Column index
    $columnName = $columnName_arr[$columnIndex]['data']; // Column name
    $columnSortOrder = $order_arr[0]['dir']; // asc or desc
    $searchValue = $search_arr['value']; // Search value

    // Total records
    $totalRecords = Empleado::select('count(*) as allcount')->count();
    $totalRecordswithFilter = Empleado::select('count(*) as allcount')->where('name', 'like', '%' .$searchValue . '%')->count();

    // Fetch records
    $records = Empleado::withTrashed()
                ->where('empleados.nombre', 'like', '%' .$searchValue . '%')
                ->join("empleado_empresas", "empleados.id", "=", "empleado_empresas.id_empl")
                ->join('empresats', 'empleado_empresas.id_ter', '=', 'empresats.id')
                ->select("empleados.id AS ID_EMPLEADO", "empleados.nombre AS NOMBRE", "empleados.deleted_at",
                "empleados.apellido AS APELLIDO", "empleados.ci AS CI", "empresats.id AS ID_EMPRESA",
                "empresats.nombre AS NOMBRE_EMPRESA", "empleado_empresas.ingreso AS INGRESO",
                "empleado_empresas.egreso AS EGRESO")
                ->orderby($columnName,$columnSortOrder)
                ->skip($start)
                ->take($rowperpage)
                ->get();

    /*$records = Employees::orderBy($columnName,$columnSortOrder)
      ->where('employees.name', 'like', '%' .$searchValue . '%')
      ->select('employees.*')
      ->skip($start)
      ->take($rowperpage)
      ->get();*/

    $data_arr = array();

    foreach($records as $record){
       $ID_EMPLEADO = $record->ID_EMPLEADO;
       $NOMBRE = $record->NOMBRE;
       $APELLIDO = $record->APELLIDO;
       $CI = $record->CI;
       $INGRESO = $record->INGRESO;
       $EGRESO = $record->EGRESO;

       $data_arr[] = array(
         "ID_EMPLEADO" => $ID_EMPLEADO,
         "NOMBRE" => $NOMBRE,
         "APELLIDO" => $APELLIDO,
         "CI" => $CI,
         "INGRESO" => $INGRESO,
         "EGRESO" => $EGRESO
       );
    }

    $response = array(
       "draw" => intval($draw),
       "iTotalRecords" => $totalRecords,
       "iTotalDisplayRecords" => $totalRecordswithFilter,
       "aaData" => $data_arr
    );

    echo json_encode($response);
    exit;
  }

    //Render
    public function render()
    {
        if (auth()->check()) {
            # code...
            if (Auth::user()->role_id == 0) {
                # code...
                $date = Carbon::now();
                $hoy = $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
                session(['hoy' => $hoy]);
                //$data = Empleado::all();
                //$empresas = Empresat::all();
                $empresas = DB::table('empresats')->get();
                $data = Empleado::withTrashed()
                ->join("empleado_empresas", "empleados.id", "=", "empleado_empresas.id_empl")
                ->join('empresats', 'empleado_empresas.id_ter', '=', 'empresats.id')
                ->select("empleados.id AS ID_EMPLEADO", "empleados.nombre AS NOMBRE", "empleados.deleted_at", "empleados.apellido AS APELLIDO", "empleados.ci AS CI", "empresats.id AS ID_EMPRESA", "empresats.nombre AS NOMBRE_EMPRESA", "empleado_empresas.ingreso AS INGRESO", "empleado_empresas.egreso AS EGRESO")
                ->orderby('empleado_empresas.id')
                ->paginate(10);

                return view('livewire.adminempleados', ['empleados'=>$data, 'empresas'=>$empresas])->layout('livewire.layouts.base');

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

    //Registrar Empleado
    public function storeEmpleadoData()
    {
        $fecha = Carbon::parse($this->fecha_ingreso);
        $fechaing = $fecha->format('Y-m-d');
        $date = Carbon::now();
        $hoy = $date->format('Y-m-d');
        $data = [
            $this->ci,
            $this->nombre,
            $this->apellido,
            $this->sug_laudo,
            $this->sug_carne_salud,
            $this->sug_lic_conducir,
            $this->cargo,
            $this->fecha_ingreso = $fechaing,
            $this->id_empresa
        ];
        $this->validate($this->rules, $this->message, $data);
        $empresacliente = Empresat::where('id', $this->id_empresa)->first();
        //Registrar datos de Empleado
        Empleado::create( [
            'ci' => $this->ci,
            'nombre' => mb_strtoupper($this->nombre),
            'apellido' => mb_strtoupper($this->apellido),
            'sug_laudo' => mb_strtoupper($this->sug_laudo),
            'sug_carne_salud' => mb_strtoupper($this->sug_carne_salud),
            'sug_lic_conducir' => mb_strtoupper($this->sug_lic_conducir),
        ]);
        $empleado = Empleado::where('ci', $this->ci)->first();
        //Registrar Empleado a empresa_empleado
        Empleado_empresa::create( [
            'cargo' => mb_strtoupper($this->cargo),
            'ingreso' => $this->fecha_ingreso,
            'egreso' => '0000-00-00',
            'id_cli' => $empresacliente->id_cli,
            'id_ter' => $this->id_empresa,
            'id_empl' => $empleado->id,
        ]);
        Empleado_standby::create( [
            'id_cli' => $empresacliente->id_cli,
            'id_ter' => $this->id_empresa,
            'id_empl' => $empleado->id,
            'subseccion' => '',
            'ingreso' => $this->fecha_ingreso,
            'fecha' => $hoy,
            'accion' => '-1',
        ]);
        //LOG DE SISTEMA
        /*$name = 'AdminClientes';
        $descrip = auth()->user()->name.' ha creado el Cliente '.$this->name.', Dirección - '.$this->direccion.', Teléfono - '.$this->telefono.', Representante - '.$this->representante;
        $datoact = '';
        $datoupd = '';
        $oper = 'INSERTAR DATOS';
        $this->logSystem($name, $descrip, $datoact, $datoupd, $oper);*/
        //
        session()->flash('message', 'Nuevo Empleado ha sido registrado correctamente !!!');
        //Limpiar
        $this->cleanVars();
        //Para ocultar la modal
        $this->dispatchBrowserEvent('close-modal-empleado');
        return redirect()->to('/admempleados');
    }

    public function crearempleado()
    {

        $this->dispatchBrowserEvent('show-crear-empleado-modal');
    }

    public function cancelcrear()
    {
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal-empleado');
        return redirect()->to('/admempleados');
    }
    //Fin Registrar Empleado

    //Editar Empleado
    public function editEmpleado($id)
    {
        //$empleado = Empleado::where('id', $id)->first();
        $sqlempleado = "SELECT e.id, e.ci, e.nombre, e.apellido, e.sug_laudo, e.sug_carne_salud, e.sug_lic_conducir, ee.cargo, ee.egreso, ee.ingreso, ee.id_ter
        FROM empleados e INNER JOIN empleado_empresas ee ON e.id=ee.id_empl
        INNER JOIN empresas em ON ee.id_cli=em.id
        WHERE e.id='$id'";
        $empleado = DB::select($sqlempleado);
        $this->edit_empleado_id = $empleado[0]->id;
        $this->edit_empleado_nombre = $empleado[0]->nombre;
        $this->ci =  $empleado[0]->ci;
        $this->nombre = mb_strtoupper($empleado[0]->nombre);
        $this->apellido =  mb_strtoupper($empleado[0]->apellido);
        $this->sug_laudo =  mb_strtoupper($empleado[0]->sug_laudo);
        $this->sug_carne_salud =  mb_strtoupper($empleado[0]->sug_carne_salud);
        $this->sug_lic_conducir = mb_strtoupper($empleado[0]->sug_lic_conducir);
        //
        $this->cargo = mb_strtoupper($empleado[0]->cargo);
        $this->fecha_ingreso = $empleado[0]->ingreso;
        $this->fecha_egreso = $empleado[0]->egreso;
        $this->id_empresa = $empleado[0]->id_ter;
        //
        /*$empleado_emp = Empleado_empresa::where('id_empl', $id)->first();
        $this->cargo = mb_strtoupper($empleado_emp->cargo);
        $this->fecha_ingreso = $empleado_emp->ingreso;
        $this->fecha_egreso = $empleado_emp->egreso;
        $this->id_empresa = $empleado_emp->id_ter;*/
        $this->dispatchBrowserEvent('show-edit-empleado-modal');
    }

    public function editEmpleadoData()
    {
        $empleado = Empleado::where('id', $this->edit_empleado_id)->first();

            # code...
            $empleado->ci = $this->ci;
            $empleado->nombre = $this->nombre;
            $empleado->apellido = $this->apellido;
            $empleado->sug_laudo = $this->sug_laudo;
            $empleado->sug_carne_salud = $this->sug_carne_salud;
            $empleado->sug_lic_conducir = $this->sug_lic_conducir;
            $empleado_emp = Empleado_empresa::where('id_empl', $this->edit_empleado_id)->first();
            $empleado_emp->cargo = $this->cargo;
            $empleado_emp->ingreso = $this->fecha_ingreso;
            $empleado_emp->egreso = $this->fecha_egreso;
            $empleado_emp->id_ter = $this->id_empresa;
            $empresacliente = Empresat::where('id', $this->id_empresa)->first();
            $empleado_emp->id_cli = $empresacliente->id_cli;
            $empleadostb = Empleado_standby::where('id_empl', $this->edit_empleado_id)->first();
            $empleadostb->id_cli = $empresacliente->id_cli;
            $empleadostb->id_ter = $this->id_empresa;
            $empleadostb->ingreso = $this->fecha_ingreso;
            $this->validate($this->rulesci, $this->message);

        session()->flash('message', 'Se ha actualizado correctamente datos del Empleado!!!');
        //Actualizar datos de Empleado
        $empleado->save();
        $empleado_emp->save();
        $empleadostb->save();
        //Limpiar
        $this->resetInputs();
        //Para ocultar la modal
        $this->dispatchBrowserEvent('close-modal_empleado');
        return redirect()->to('/admempleados');
    }

    //Cerrar Modal
    public function close_edit_empleado()
    {
        $this->resetValidation();
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_empleado');
        $this->emit('reviewSectionRefresh');
        return redirect()->to('/admempleados');
    }

    //Reset inputs
    public function resetInputs()
    {
        $this->ci = '';
        $this->nombre = '';
        $this->apellido = '';
        $this->sug_laudo = '';
        $this->sug_carne_salud = '';
        $this->sug_lic_conducir = '';
        $this->cargo = '';
        $this->fecha_ingreso = '';
        $this->fecha_egreso = '';
        $this->id_empresa = '';
    }
    //Fin Editar

    //Borrar Empleado
    //Delete Confirmation
    public function deleteConfirmation($id)
    {
        $this->empleado_delete_id = $id; //empleado id
        $this->dispatchBrowserEvent('show-deleteempleado-confirmation-modal');
    }

    public function delete()
    {
        $empleado = Empleado::where('id', $this->empleado_delete_id)->first();
        $empleadoact = Control_empleado::where('id_empl', $empleado->id)->first();
        if (isset($empleadoact)) {
            # code...
            session()->flash('messaged', 'Este empleado tiene controles ingresados. No puede ser eliminado !!!');

        }
        else{
            $empleado->delete();
            session()->flash('message', 'Empleado Borrado Correctamente.');
        }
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


        $this->dispatchBrowserEvent('close-modal_empleado');
        $this->empleado_delete_id = '';
        return redirect()->to('/admempleados');
    }

    public function cancel()
    {
        $this->empleado_delete_id = '';
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_empleado');
        return redirect()->to('/admempleados');
    }
    //
    //Restaurar Empleado
    public function restaurarConfirmation($id)
    {
        $this->empleado_restaurar_id = $id; //usuario id
        $this->dispatchBrowserEvent('show-restaurarempleado-confirmation-modal');
    }

    public function restaurar()
    {
        $empleado = Empleado::withTrashed()
            ->where('id', $this->empleado_restaurar_id)->first();

           $empleado->restore();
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
           session()->flash('message', 'Empleado Restaurado Correctamente.');

        $this->dispatchBrowserEvent('close-modal_empleado');
        $this->empleado_restaurar_id = '';
        return redirect()->to('/admempleados');
    }

    public function canceli()
    {
        $this->empleado_restaurar_id = '';
        $this->cleanVars();
        $this->dispatchBrowserEvent('close-modal_empleado');
        return redirect()->to('/admempleados');
    }
    //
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