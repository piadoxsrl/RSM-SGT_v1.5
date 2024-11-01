<?php

use App\Http\Controllers\BandejaController;
use App\Http\Livewire\Adminusers;
use App\Http\Livewire\Adminempresas;
use App\Http\Livewire\Adminempresast;
use App\Http\Livewire\Permisos;
use App\Http\Livewire\Roles;
use App\Http\Livewire\Admincontrol;
use App\Http\Livewire\Admindocum;
use App\Http\Livewire\Adminempleados;
use App\Http\Controllers\ConfigempresaController;
use App\Http\Controllers\ConvenioController;
use App\Http\Controllers\PermisosController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\CtrlController;
use App\Http\Controllers\EmpleadoController;

use App\Http\Controllers\DashController;
use App\Http\Controllers\RolUsuarioController;
use App\Http\Controllers\RolClienteController;
use App\Http\Controllers\RolTercerController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\SecurityController;
use App\Http\Controllers\SubControlController;
use App\Http\Controllers\LogController;
use App\Http\Livewire\AdminConveniosController;
use App\Http\Livewire\BandejaPpal;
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

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {

    //Rutas para controladores
    Route::get('/dashboard', [DashController::class, 'dashboard'])->name('dashboard');
    Route::post('contacto', [DashController::class, 'contacto'])->name('contacto');
    Route::get('/mailadm', [DashController::class, 'mail'])->name('mail');
    Route::get('/redactar', [DashController::class, 'redactar'])->name('redactar');
    Route::get('/enviados', [DashController::class, 'enviados'])->name('enviados');
    Route::get('/basura', [DashController::class, 'basura'])->name('basura');
    Route::get('/destacado/{id_mens}/{destacado}', [DashController::class, 'destacado'])->name('destacado');
    Route::get('/destacados', [DashController::class, 'destacados'])->name('destacados');
    Route::get('/enviados', [DashController::class, 'enviados'])->name('enviados');
    Route::get('/leermensaje/{id_mens}', [DashController::class, 'leermensaje'])->name('leermensaje');
    Route::get('/basuramail/{id_mens}', [DashController::class, 'basuramail'])->name('basuramail');
    Route::get('/restoremail/{id_mens}', [DashController::class, 'restoremail'])->name('restoremail');
    Route::get('/destruir/{id_mens}', [DashController::class, 'destruir'])->name('destruir');
    Route::post('/storemensaje', [DashController::class, 'storemensaje'])->name('storemensaje');
    Route::get('/reenviar/{id_destinatario}/{subject}', [DashController::class, 'reenviar'])->name('reenviar');
    Route::post('/storemensajer', [DashController::class, 'storemensajer'])->name('storemensajer');


    //Rutas para Admin utilizando componentes livewire
    Route::group(['middleware' => ['admin']], function() {
        Route::group(['middleware' => ['XssSanitizer']], function () {
            //Rutas Livewire
            Route::get('/adminusers', Adminusers::class)->name('adminusers');
            Route::get('/roles', Roles::class)->name('roles');
            Route::get('/permisos', Permisos::class)->name('permisos');
            Route::get('/admempresas', Adminempresas::class)->name('admempresas');
            Route::get('/admempresast', Adminempresast::class)->name('admempresast');
            Route::get('/admdocum', Admindocum::class)->name('admdocum');
            Route::get('/admcontrol', Admincontrol::class)->name('admcontrol');
            Route::get('/admempleados', Adminempleados::class)->name('admempleados');
            //RUTAS PARA AJAX
            Route::get('/empleados-data', [Adminempleados::class, 'getData']);
            Route::get('/empleados-datos', [Adminempleados::class, 'getEmpleados']);

            //Otras Rutas
            Route::get('/configempresac/{id}', [ConfigempresaController::class, 'index'])->name('configempresac');
            Route::get('/permiso/{id}', [PermisosController::class, 'index'])->name('permiso');
            Route::get('/bandent', [DocumentoController::class, 'index'])->name('bandent');
            Route::get('/documentos', [DocumentoController::class, 'documentos'])->name('documentos');
            Route::get('/document', [DocumentoController::class, 'document'])->name('document');
            Route::get('/documento/{id}/{id_t}', [DocumentoController::class, 'documento'])->name('documento');
            Route::get('/documentoad/{id}', [DocumentoController::class, 'documentoad'])->name('documentoad');
            Route::get('/confirmar/{id}', [DocumentoController::class, 'confirmar'])->name('confirmar');
            Route::get('/noconfirmar/{id}', [DocumentoController::class, 'noconfirmar'])->name('noconfirmar');
            Route::get('/confirmarad/{id}', [DocumentoController::class, 'confirmarad'])->name('confirmarad');
            Route::get('/noconfirmarad/{id}', [DocumentoController::class, 'noconfirmarad'])->name('noconfirmarad');
            Route::get('/eliminar/{id}', [DocumentoController::class, 'eliminar'])->name('eliminar');
            Route::get('/eliminarbe/{id}', [DocumentoController::class, 'eliminarbe'])->name('eliminarbe');
            Route::get('/documempter/{id}', [DocumentoController::class, 'documempter'])->name('documempter');
            Route::post('/periododoc',[DocumentoController::class,'periododoc'])->name('periododoc');
            Route::get('/tercdoc/{id}', [DocumentoController::class, 'tercdoc'])->name('tercdoc');
            Route::get('/archivoview/{id_tipo_doc}', [DocumentoController::class, 'archivoview'])->name('archivoview');
            Route::post('/storeformdocument', [DocumentoController::class, 'storeformdocument'])->name('storeformdocument');
            Route::post('/storeformvencim', [DocumentoController::class, 'storeformvencim'])->name('storeformvencim');
            Route::post('/bpsvencimiento', [DocumentoController::class, 'bpsvencimiento'])->name('bpsvencimiento');
            Route::post('/dgivencimiento', [DocumentoController::class, 'dgivencimiento'])->name('dgivencimiento');
            Route::get('/empleadosvencim/{id_cli}/{id_ter}/{id_tipo_doc}', [DocumentoController::class, 'empleadosvencim'])->name('empleadosvencim');
            Route::get('/controles', [CtrlController::class, 'index'])->name('controles');
            Route::get('/controlempter/{id}', [CtrlController::class, 'controlempter'])->name('controlempter');
            Route::post('/periodocon',[CtrlController::class,'periodo'])->name('periodocon');
            Route::get('/tercempl/{id}', [CtrlController::class, 'tercempl'])->name('tercempl');
            Route::post('/storeformhab', [CtrlController::class, 'storeformhab'])->name('storeformhab');
            Route::post('/storeformhabe', [CtrlController::class, 'storeformhabe'])->name('storeformhabe');
            Route::get('/storeformhaball', [CtrlController::class, 'storeformhaball'])->name('storeformhaball');
            Route::get('/storeformhabnot', [CtrlController::class, 'storeformhabnot'])->name('storeformhabnot');
            Route::get('/empleadocont/{id}', [CtrlController::class, 'empleadocont'])->name('empleadocont');
            Route::get('/categorias', [CtrlController::class, 'categorias'])->name('categorias');

            Route::get('/configcontrol/{id}', [CtrlController::class, 'configcontrol'])->name('configcontrol');

            Route::get('/empleados', [EmpleadoController::class, 'index'])->name('empleados');
            Route::get('/empresateremp/{idempresa}', [EmpleadoController::class, 'empresateremp'])->name('empresateremp');
            Route::get('/empleadosadmcli/{idempresa}', [EmpleadoController::class, 'empleadosadmcli'])->name('empleadosadmcli');
            Route::get('/empleadosadmter/{idempresa}', [EmpleadoController::class, 'empleadosadmter'])->name('empleadosadmter');

            Route::get('/adminfo', [InfoController::class, 'index'])->name('adminfo');
            Route::get('/newinfo', [InfoController::class,'newinfo'])->name('newinfo');
            Route::get('/infoempresa/{id}', [InfoController::class, 'infoempresa'])->name('infoempresa');
            Route::get('/mensajeper/{id}', [InfoController::class, 'mensajeper'])->name('mensajeper');
            Route::post('/storeDoc', [InfoController::class,'store'])->name('storeDoc');
            Route::post('/periodoinfo', [InfoController::class,'periodo'])->name('periodoinfo');
            Route::post('/periodonewinfo', [InfoController::class,'periodoinfo'])->name('periodonewinfo');
            Route::get('/refresh', [InfoController::class,'refresh'])->name('refresh');
            Route::get('/infoview/{id}', [InfoController::class,'infoview'])->name('infoview');
            Route::get('/infoper/{id}', [InfoController::class,'infoper'])->name('infoper');
            Route::get('/infodocumento/{id}/{id_doc}', [InfoController::class,'infodocumento'])->name('infodocumento');
            Route::get('/inforanexos/{id_cli}', [InfoController::class,'inforanexos'])->name('inforanexos');

            //BITÁCORA Y LOGS
            Route::get('/adminsegur', [SecurityController::class, 'index'])->name('adminsegur');
            Route::get('/logsview', [LogController::class, 'index'])->name('logsview');
            Route::get('/downloadlog', [LogController::class, 'downloadLog'])->name('downloadlog');

            // INFORME PDF
            Route::get('/informe', [InfoController::class, 'informeForm'])->name('informe');
            Route::get('/deleteimg/{name}', [InfoController::class, 'deleteImg'])->name('deleteimg');
            Route::get('/deletepdf/{name}', [InfoController::class, 'deletePdf'])->name('deletepdf');
            //

            //Rutas de Formularios
            Route::post('/storeformdoc', [ConfigempresaController::class, 'storeformdoc'])->name('storeformdoc');
            Route::post('/storeformcon', [ConfigempresaController::class, 'storeformcon'])->name('storeformcon');
            Route::post('/storeperempresa', [ConfigempresaController::class, 'storeperempresa'])->name('storeperempresa');
            Route::post('/storeformcat', [ConfigempresaController::class, 'storeformcat'])->name('storeformcat');
            Route::post('/storeformper', [PermisosController::class, 'storeformper'])->name('storeformper');
            Route::post('/storeformempcont', [CtrlController::class, 'storeformempcont'])->name('storeformempcont');
            Route::post('/storeformempconting', [CtrlController::class, 'storeformempconting'])->name('storeformempconting');
            Route::post('/storecomentestad', [CtrlController::class, 'storeformcomentestad'])->name('storecomentestad');
            Route::post('/storeformcontrol', [CtrlController::class, 'storeformcontrol'])->name('storeformcontrol');
            Route::post('/storeformuploadImage', [InfoController::class, 'storeformuploadImage'])->name('storeformuploadImage');
            Route::post('/storedsecurity', [SecurityController::class, 'storedsecurity'])->name('storedsecurity');

            //MARCO
            Route::post('/storeimage', [InfoController::class, 'subImagen'])->name('storeimage');
            Route::post('/generarinfo', [InfoController::class, 'generarInfo'])->name('generarinfo');

            //Ruta PDF
            Route::get('/createpdf', [InfoController::class, 'createPDF'])->name('createpdf');

            Route::get('/bandppal', [BandejaController::class, 'bandppal'])->name('bandppal');
            /* Route::get('/bandsecond', [BandejaController::class, 'bandsecond'])->name('bandsecond');
            Route::get('/bandsecondppal/{empresa}/{empresat}/{periodo}', [BandejaController::class, 'bandsecondppal'])->name('bandsecondppal');
             */Route::get('/confirmarbp/{empresa}/{empresat}/{periodo}/{id}', [BandejaController::class, 'confirmarbp'])->name('confirmarbp');
            Route::get('/subcontrol', [CtrlController::class, 'subcontrol'])->name('subcontrol');

            //Convenios Colectivos
            Route::get('/grupos', [ConvenioController::class, 'grupos'])->name('grupos');
            Route::get('/convenios', [ConvenioController::class, 'convenios'])->name('convenios');
            Route::get('/partidas', [ConvenioController::class, 'partidas'])->name('partidas');
        });

    });

    //Rutas para Usuario
    Route::group(['middleware' => ['user']], function() {
        Route::get('usersview', [RolUsuarioController::class, 'usuarios'])->name('usersview');
        Route::get('rolesview', [RolUsuarioController::class, 'roles'])->name('rolesview');
        Route::get('permisosview', [RolUsuarioController::class, 'permisos'])->name('permisosview');
        Route::get('empresasview', [RolUsuarioController::class, 'empresa'])->name('empresasview');
        Route::get('empresastview', [RolUsuarioController::class, 'empresat'])->name('empresastview');
        Route::get('empleadosview', [RolUsuarioController::class, 'empleados'])->name('empleadosview');
        Route::get('bandentview', [RolUsuarioController::class, 'bandent'])->name('bandentview');
        Route::get('documentosview', [RolUsuarioController::class, 'documentos'])->name('documentosview');
        Route::get('documentovi/{id}', [RolUsuarioController::class, 'documento'])->name('documentovi');
        Route::get('documentoadvi/{id}', [RolUsuarioController::class, 'documentoad'])->name('documentoadvi');
        Route::get('/controlview', [RolUsuarioController::class,'controlview'])->name('controlview');
        Route::get('/controlesview', [RolUsuarioController::class,'controlesview'])->name('controlesview');
        Route::get('/controlempterview/{id}', [RolUsuarioController::class, 'controlempterview'])->name('controlempterview');
        Route::post('/periodoconv',[RolUsuarioController::class,'periodo'])->name('periodoconv');
        Route::get('/tercemplview/{id}', [RolUsuarioController::class, 'tercemplview'])->name('tercemplview');
        Route::get('/informeview', [RolUsuarioController::class,'informeview'])->name('informeview');
        Route::get('/infoperview/{id}', [RolUsuarioController::class,'infoperview'])->name('infoperview');
        Route::get('/infoviewusuario/{id}', [RolUsuarioController::class,'infoviewusuario'])->name('infoviewusuario');
        Route::post('/periodoinfoview', [RolUsuarioController::class,'periodoinfoview'])->name('periodoinfoview');
        Route::get('/infodocumentoview/{id}/{id_doc}', [RolUsuarioController::class,'infodocumento'])->name('infodocumentoview');
        Route::get('/empleadoscliu/{idcli}', [RolUsuarioController::class,'empleadoscliu'])->name('empleadoscliu');
        Route::get('/empleadosteru/{idter}', [RolUsuarioController::class,'empleadosteru'])->name('empleadosteru');
    });

    //Rutas para Cliente
    Route::group(['middleware' => ['client']], function() {
        Route::get('empresastcli', [RolClienteController::class, 'empresat'])->name('empresastcli');
        Route::get('empleadoscli', [RolClienteController::class, 'empleados'])->name('empleadoscli');
        Route::get('empresastdoc', [RolClienteController::class, 'empresastdoc'])->name('empresastdoc');
        Route::get('documentoscli', [RolClienteController::class, 'documentos'])->name('documentoscli');
        Route::get('bandejent/{id}', [RolClienteController::class, 'bandejent'])->name('bandejent');
        Route::get('documentoter/{id}', [RolClienteController::class, 'documento'])->name('documentoter');
        Route::get('infocliview/{idcli}', [RolClienteController::class, 'infocliview'])->name('infocliview');
        Route::post('/periodoinfocli', [RolClienteController::class,'periodoinfocli'])->name('periodoinfocli');
        Route::get('/controlemptercli', [RolClienteController::class, 'controlemptercli'])->name('controlemptercli');
        Route::post('/periodoconcli',[RolClienteController::class,'periodo'])->name('periodoconcli');
        Route::get('/tercemplcli/{id}', [RolClienteController::class, 'tercemplcli'])->name('tercemplcli');
        Route::get('/empleadosterc/{idter}', [RolClienteController::class,'empleadoster'])->name('empleadosterc');
        Route::get('/infodocumentocli/{id}/{id_doc}/{mes}/{anio}', [RolClienteController::class,'infodocumento'])->name('infodocumentocli');
    });

    //Rutas para Terceriza RolTercerController
    Route::group(['middleware' => ['tercer']], function() {
        Route::group(['middleware' => ['XssSanitizer']], function () {
            Route::get('/subdocumentos',[RolTercerController::class,'subirDocumentos'])->name('subdocumentos');
            Route::post('/storeDoc',[RolTercerController::class,'store'])->name('storeDoc');
            Route::post('/periodo',[RolTercerController::class,'periodo'])->name('periodo');
            Route::get('/refresh',[RolTercerController::class,'refresh'])->name('refresh');
            Route::get('/ctremperterceriza',[RolTercerController::class,'ctremperterceriza'])->name('ctremperterceriza');
            Route::get('/documenter',[RolTercerController::class,'documenter'])->name('documenter');
            Route::post('/periodoconter',[RolTercerController::class,'periodoconter'])->name('periodoconter');
            Route::get('/tercempltercer/{id}', [RolTercerController::class, 'tercempl'])->name('tercempltercer');
            Route::get('documentoadter/{id}', [RolTercerController::class, 'documento'])->name('documentoadter');
            Route::get('documentxter/{id}', [RolTercerController::class, 'documentos'])->name('documentxter');
        });
    });


});
