<?php

use App\Http\Livewire\Adminusers;
use App\Http\Livewire\Adminempresas;
use App\Http\Livewire\Adminempresast;
use App\Http\Livewire\Permisos;
use App\Http\Livewire\Roles;
use App\Http\Livewire\Admincontrol;
use App\Http\Livewire\Admindocum;
use App\Http\Livewire\Adminempleados;
use App\Http\Controllers\ConfigempresaController;
use App\Http\Controllers\PermisosController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\CtrlController;
use App\Http\Controllers\EmpleadoController;

use App\Http\Controllers\DashController;
use App\Http\Controllers\RolUsuarioController;
use App\Http\Controllers\RolClienteController;
use App\Http\Controllers\RolTercerController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\SegurityController;
use Illuminate\Support\Facades\Route;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*Route::get('/', function () {
    return view('welcome');
});*/
Route::get('/', function () {
    return view('inicio');
});

Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {
    /*Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');*/
    /*Route::get('/dashboard', function () {
        return view('dash.dashboard');
    })->name('dashboard');*/

    //Rutas para controladores
    Route::get('/dashboard', [DashController::class, 'dashboard']);
    Route::post('contacto', [DashController::class, 'contacto']);
    Route::get('/mailadm', [DashController::class, 'mail']);
    Route::get('/redactar', [DashController::class, 'redactar']);
    Route::get('/enviados', [DashController::class, 'enviados']);
    Route::get('/basura', [DashController::class, 'basura']);
    Route::get('/destacado/{id_mens}/{destacado}', [DashController::class, 'destacado']);
    Route::get('/destacados', [DashController::class, 'destacados']);
    Route::get('/enviados', [DashController::class, 'enviados']);
    Route::get('/leermensaje/{id_mens}', [DashController::class, 'leermensaje']);
    Route::get('/basuramail/{id_mens}', [DashController::class, 'basuramail']);
    Route::get('/restoremail/{id_mens}', [DashController::class, 'restoremail']);
    Route::get('/destruir/{id_mens}', [DashController::class, 'destruir']);
    Route::post('/storemensaje', [DashController::class, 'storemensaje']);
    Route::get('/reenviar/{id_destinatario}/{subject}', [DashController::class, 'reenviar']);
    Route::post('/storemensajer', [DashController::class, 'storemensajer']);


    //Rutas para Admin utilizando componentes livewire
    Route::group(['middleware' => ['admin']], function() {
        //Rutas Livewire
        Route::get('/adminusers', Adminusers::class);
        Route::get('/roles', Roles::class);
        Route::get('/permisos', Permisos::class);
        Route::get('/admempresas', Adminempresas::class);
        Route::get('/admempresast', Adminempresast::class);
        Route::get('/admdocum', Admindocum::class);
        Route::get('/admcontrol', Admincontrol::class);
        Route::get('/admempleados', Adminempleados::class);
        //RUTAS PARA AJAX
        Route::get('/empleados-data', [Adminempleados::class, 'getData']);
        Route::get('/empleados-datos', [Adminempleados::class, 'getEmpleados']);
        //Route::post('/editEmpleado/{id}', [Adminempleados::class, 'editEmpleado']);
        //

        //Otras Rutas
        Route::get('/configempresac/{id}', [ConfigempresaController::class, 'index']);
        Route::get('/permiso/{id}', [PermisosController::class, 'index']);
        Route::get('/bandent', [DocumentoController::class, 'index']);
        Route::get('/documentos', [DocumentoController::class, 'documentos']);
        Route::get('/document', [DocumentoController::class, 'document']);
        Route::get('/documento/{id}/{id_t}', [DocumentoController::class, 'documento']);
        Route::get('/documentoad/{id}', [DocumentoController::class, 'documentoad']);
        Route::get('/confirmar/{id}', [DocumentoController::class, 'confirmar']);
        Route::get('/noconfirmar/{id}', [DocumentoController::class, 'noconfirmar']);
        Route::get('/confirmarad/{id}', [DocumentoController::class, 'confirmarad']);
        Route::get('/noconfirmarad/{id}', [DocumentoController::class, 'noconfirmarad']);
        Route::get('/eliminar/{id}', [DocumentoController::class, 'eliminar']);
        Route::get('/eliminarbe/{id}', [DocumentoController::class, 'eliminarbe']);
        Route::get('/documempter/{id}', [DocumentoController::class, 'documempter']);
        Route::post('/periododoc',[DocumentoController::class,'periododoc']);
        Route::get('/tercdoc/{id}', [DocumentoController::class, 'tercdoc']);
        Route::get('/archivoview/{id_tipo_doc}', [DocumentoController::class, 'archivoview']);
        Route::post('/storeformdocument', [DocumentoController::class, 'storeformdocument']);
        Route::post('/storeformvencim', [DocumentoController::class, 'storeformvencim']);
        Route::post('/bpsvencimiento', [DocumentoController::class, 'bpsvencimiento']);
        Route::post('/dgivencimiento', [DocumentoController::class, 'dgivencimiento']);
        Route::get('/empleadosvencim/{id_cli}/{id_ter}/{id_tipo_doc}', [DocumentoController::class, 'empleadosvencim']);
        Route::get('/controles', [CtrlController::class, 'index']);
        Route::get('/controlempter/{id}', [CtrlController::class, 'controlempter']);
        Route::post('/periodocon',[CtrlController::class,'periodo']);
        Route::get('/tercempl/{id}', [CtrlController::class, 'tercempl']);
        Route::post('/storeformhab', [CtrlController::class, 'storeformhab']);
        Route::post('/storeformhabe', [CtrlController::class, 'storeformhabe']);
        Route::get('/storeformhaball', [CtrlController::class, 'storeformhaball']);
        Route::get('/storeformhabnot', [CtrlController::class, 'storeformhabnot']);
        Route::get('/empleadocont/{id}', [CtrlController::class, 'empleadocont']);
        Route::get('/empleados', [EmpleadoController::class, 'index']);
        Route::get('/empresateremp/{idempresa}', [EmpleadoController::class, 'empresateremp']);
        Route::get('/empleadosadmcli/{idempresa}', [EmpleadoController::class, 'empleadosadmcli']);
        Route::get('/empleadosadmter/{idempresa}', [EmpleadoController::class, 'empleadosadmter']);

        Route::get('/adminfo', [InfoController::class, 'index']);
        Route::get('/newinfo', [InfoController::class,'newinfo']);
        Route::get('/infoempresa/{id}', [InfoController::class, 'infoempresa']);
        Route::get('/mensajeper/{id}', [InfoController::class, 'mensajeper']);
        Route::post('/storeDoc', [InfoController::class,'store']);
        Route::post('/periodoinfo', [InfoController::class,'periodo']);
        Route::post('/periodonewinfo', [InfoController::class,'periodoinfo']);
        Route::get('/refresh', [InfoController::class,'refresh']);
        Route::get('/infoview/{id}', [InfoController::class,'infoview']);
        Route::get('/infoper/{id}', [InfoController::class,'infoper']);
        Route::get('/infodocumento/{id}/{id_doc}', [InfoController::class,'infodocumento']);

        Route::get('/adminsegur', [SegurityController::class, 'index']);

        // INFORME PDF
        Route::get('/informe', [InfoController::class, 'informeForm']);
        Route::get('/deleteimg/{name}', [InfoController::class, 'deleteImg']);
        //

        //Rutas de Formularios
        Route::post('/storeformdoc', [ConfigempresaController::class, 'storeformdoc']);
        Route::post('/storeformcon', [ConfigempresaController::class, 'storeformcon']);
        Route::post('/storeperempresa', [ConfigempresaController::class, 'storeperempresa']);
        Route::post('/storeformper', [PermisosController::class, 'storeformper']);
        Route::post('/storeformempcont', [CtrlController::class, 'storeformempcont']);
        Route::post('/storeformempconting', [CtrlController::class, 'storeformempconting']);
        Route::post('/storecomentestad', [CtrlController::class, 'storeformcomentestad']);
        Route::post('/storeformuploadImage', [InfoController::class, 'storeformuploadImage']);
        Route::post('/storedsecurity', [SegurityController::class, 'storedsecurity']);

        //MARCO
        Route::post('/storeimage', [InfoController::class, 'subImagen']);
        Route::post('/generarinfo', [InfoController::class, 'generarInfo']);
        //

        //Ruta PDF
        Route::get('/createpdf', [InfoController::class, 'createPDF']);
    });

    //Rutas para Usuario
    Route::group(['middleware' => ['user']], function() {
        Route::get('usersview', [RolUsuarioController::class, 'usuarios']);
        Route::get('rolesview', [RolUsuarioController::class, 'roles']);
        Route::get('permisosview', [RolUsuarioController::class, 'permisos']);
        Route::get('empresasview', [RolUsuarioController::class, 'empresa']);
        Route::get('empresastview', [RolUsuarioController::class, 'empresat']);
        Route::get('empleadosview', [RolUsuarioController::class, 'empleados']);
        Route::get('bandentview', [RolUsuarioController::class, 'bandent']);
        Route::get('documentosview', [RolUsuarioController::class, 'documentos']);
        Route::get('documentovi/{id}', [RolUsuarioController::class, 'documento']);
        Route::get('documentoadvi/{id}', [RolUsuarioController::class, 'documentoad']);
        Route::get('/controlview', [RolUsuarioController::class,'controlview']);
        Route::get('/controlesview', [RolUsuarioController::class,'controlesview']);
        Route::get('/controlempterview/{id}', [RolUsuarioController::class, 'controlempterview']);
        Route::post('/periodoconv',[RolUsuarioController::class,'periodo']);
        Route::get('/tercemplview/{id}', [RolUsuarioController::class, 'tercemplview']);
        Route::get('/informeview', [RolUsuarioController::class,'informeview']);
        Route::get('/infoperview/{id}', [RolUsuarioController::class,'infoperview']);
        Route::get('/infoviewusuario/{id}', [RolUsuarioController::class,'infoviewusuario']);
        Route::post('/periodoinfoview', [RolUsuarioController::class,'periodoinfoview']);
        Route::get('/infodocumentoview/{id}/{id_doc}', [RolUsuarioController::class,'infodocumento']);
        Route::get('/empleadoscliu/{idcli}', [RolUsuarioController::class,'empleadoscliu']);
        Route::get('/empleadosteru/{idter}', [RolUsuarioController::class,'empleadosteru']);
    });

    //Rutas para Cliente
    Route::group(['middleware' => ['client']], function() {
        Route::get('empresastcli', [RolClienteController::class, 'empresat']);
        Route::get('empleadoscli', [RolClienteController::class, 'empleados']);
        Route::get('empresastdoc', [RolClienteController::class, 'empresastdoc']);
        Route::get('documentoscli', [RolClienteController::class, 'documentos']);
        Route::get('bandejent/{id}', [RolClienteController::class, 'bandejent']);
        Route::get('documentoter/{id}', [RolClienteController::class, 'documento']);
        Route::get('infocliview/{idcli}', [RolClienteController::class, 'infocliview']);
        Route::post('/periodoinfocli', [RolClienteController::class,'periodoinfocli']);
        Route::get('/controlemptercli', [RolClienteController::class, 'controlemptercli']);
        Route::post('/periodoconcli',[RolClienteController::class,'periodo']);
        Route::get('/tercemplcli/{id}', [RolClienteController::class, 'tercemplcli']);
        Route::get('/empleadosterc/{idter}', [RolClienteController::class,'empleadoster']);
        Route::get('/infodocumentocli/{id}/{id_doc}/{mes}/{anio}', [RolClienteController::class,'infodocumento']);
    });

    //Rutas para Terceriza RolTercerController
    Route::group(['middleware' => ['tercer']], function() {
        //Route::get('/subdocumentos',[DocumentoController::class,'subirDocumentos']);
        //Route::post('/storeDoc',[DocumentoController::class,'store']);
        //Route::post('/periodo',[DocumentoController::class,'periodo']);
        Route::get('/subdocumentos',[RolTercerController::class,'subirDocumentos']);
        Route::post('/storeDoc',[RolTercerController::class,'store']);
        Route::post('/periodo',[RolTercerController::class,'periodo']);
        Route::get('/refresh',[RolTercerController::class,'refresh']);
        Route::get('/ctremperterceriza',[RolTercerController::class,'ctremperterceriza']);
        Route::get('/documenter',[RolTercerController::class,'documenter']);
        Route::post('/periodoconter',[RolTercerController::class,'periodoconter']);
        Route::get('/tercempltercer/{id}', [RolTercerController::class, 'tercempl']);
        Route::get('documentoadter/{id}', [RolClienteController::class, 'documento']);
        //
        Route::get('documentxter/{id}', [RolTercerController::class, 'documentos']);
    });


});
