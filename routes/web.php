<?php

//use App\Http\Controllers\Admin\PacienteController;

use App\Models\Historia_clinica;
use Illuminate\Support\Facades\Auth;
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

Auth::routes();

Route::get('/', function(){
    return redirect()->route('login');
    
});
//se agrega una ruta cuando hay un boton que tiene una funcion en la controladora. sirve para conectar la controladora(dando funcion) con la vista.
Route::get('admin/cirugias/calendario', [App\Http\Controllers\Admin\CirugiaController::class, 'calendario'] )->name('admin.cirugias.calendario')->middleware('auth');
Route::get('admin/cirugias/fullcalendarAjax', [App\Http\Controllers\Admin\CirugiaController::class, 'fullcalendarAjax'] )->name('admin.cirugias.fullcalendarAjax')->middleware('auth');
Route::get('admin/cirugias/fullcalendar', [App\Http\Controllers\Admin\CirugiaController::class, 'fullcalendar'] )->name('admin.cirugias.fullcalendar')->middleware('auth');
Route::get('admin/cirugias/resourcescalendar', [App\Http\Controllers\Admin\CirugiaController::class, 'resourcescalendar'] )->name('admin.cirugias.resourcescalendar')->middleware('auth');


Route::get('admin/cirugias/cronograma', [App\Http\Controllers\Admin\CirugiaController::class, 'cronograma'] )->name('admin.cirugias.cronograma')->middleware('auth');

Route::get('admin/cirugias/createCirugiaPaciente/{id}', [App\Http\Controllers\Admin\CirugiaController::class, 'createCirugiaPaciente'] )->name('admin.cirugias.createCirugiaPaciente')->middleware('auth');
Route::get('admin/cirugias/{id}/pdf', [App\Http\Controllers\Admin\CirugiaController::class, 'export_pdf'])->name('admin.cirugias.pdf')->middleware('auth');
Route::post('admin/cirugias/{id}/protocolos/{type}', [App\Http\Controllers\Admin\CirugiaController::class, 'uploadProtocol'])
    ->where('type', 'quirurgico|anestesico')->name('admin.cirugias.protocolos.upload')->middleware('auth');
Route::get('admin/cirugias/{id}/protocolos/{type}', [App\Http\Controllers\Admin\CirugiaController::class, 'downloadProtocol'])
    ->where('type', 'quirurgico|anestesico')->name('admin.cirugias.protocolos.download')->middleware('auth');
//Route::get('admin/pacientes/createPDF', [PacienteController::class, 'createPDF'] )->name('admin.pacientes.createPDF')->middleware('auth');
Route::resource('admin/users', App\Http\Controllers\Admin\UserController::class)->names('admin.users')->middleware('auth');
 
Route::post('admin/pacientes/store_files_contenedor_files/{id}/{i}', [App\Http\Controllers\Admin\PacienteController::class],'store_files_contenedor_files')->name('admin.pacientes.store_files_contenedor_files');
Route::get('admin/pacientes/delete_file/{id}/{file_name}', [App\Http\Controllers\Admin\PacienteController::class, 'delete_file'] )->name('admin.pacientes.delete_file')->middleware('auth');
Route::get('admin/pacientes/delete_hc/{id}', [App\Http\Controllers\Admin\PacienteController::class, 'delete_hc'] )->name('admin.pacientes.delete_hc')->middleware('auth');
Route::get('admin/pacientes/download/{id}/{file_name}', [App\Http\Controllers\Admin\PacienteController::class, 'download'] )->where('file_name', '.*')->name('admin.pacientes.download')->middleware('auth');


Route::get('admin/pacientes/archivos/{id}', [App\Http\Controllers\Admin\PacienteController::class, 'archivos'] )->name('admin.pacientes.archivos')->middleware('auth');
Route::resource('admin/pacientes', App\Http\Controllers\Admin\PacienteController::class)->names('admin.pacientes')->middleware('auth');

Route::resource('admin/cirugias', App\Http\Controllers\Admin\CirugiaController::class)->names('admin.cirugias')->middleware('auth');
Route::resource('admin/profesionales', App\Http\Controllers\Admin\ProfesionalController::class)->names('admin.profesionales')->middleware('auth');

Route::resource('admin/profesionales_afines', App\Http\Controllers\Admin\ProfesionalAfinController::class)->names('admin.profesionales_afines')->middleware('auth');
Route::resource('admin/especialidades', App\Http\Controllers\Admin\EspecialidadController::class)->names('admin.especialidades')->middleware('auth');
Route::resource('admin/quirofanos', App\Http\Controllers\Admin\QuirofanoController::class)->names('admin.quirofanos')->middleware('auth');
Route::resource('admin/convenios', App\Http\Controllers\Admin\ConvenioController::class)->names('admin.convenios')->middleware('auth');
Route::resource('admin/tipos_convenio', App\Http\Controllers\Admin\TipoConvenioController::class)->except(['show'])->names('admin.tipos_convenio')->middleware('auth');
Route::resource('admin/medicamentos', App\Http\Controllers\Admin\MedicamentoController::class)->except(['show'])->names('admin.medicamentos')->middleware('auth');
Route::post('admin/medicamentos/{medicamento}/movimientos', [App\Http\Controllers\Admin\MovimientoInventarioController::class, 'medicamento'])->name('admin.medicamentos.movimientos.store')->middleware('auth');
Route::resource('admin/insumos', App\Http\Controllers\Admin\InsumoController::class)->except(['show'])->names('admin.insumos')->middleware('auth');
Route::post('admin/insumos/{insumo}/movimientos', [App\Http\Controllers\Admin\MovimientoInventarioController::class, 'insumo'])->name('admin.insumos.movimientos.store')->middleware('auth');
Route::resource('admin/tipos_cirugia', App\Http\Controllers\Admin\TipoCirugiaController::class)->parameters(['tipos_cirugia' => 'tipo_cirugia'])->names('admin.tipos_cirugia')->middleware('auth');
Route::resource('admin/contactos', App\Http\Controllers\Admin\ContactoController::class)->names('admin.contactos')->middleware('auth');
Route::get('admin/cirugias/cambiar_estado/{id}/{id_estado}', [App\Http\Controllers\Admin\CirugiaController::class, 'cambiar_estado'] )->name('admin.cirugias.cambiar_estado')->middleware('auth');
Route::resource('admin/valores', App\Http\Controllers\Admin\ValorController::class)->names('admin.valores')->middleware('auth');
Route::resource('admin/practicas', App\Http\Controllers\Admin\PracticaController::class)->names('admin.practicas')->middleware('auth');
Route::resource('admin/vacaciones', App\Http\Controllers\Admin\VacacionController::class)->names('admin.vacaciones')->middleware('auth');

Route::get('admin/evaluaciones_anestesicas/delete_file/{id}/{file_name}', [App\Http\Controllers\Admin\EvaluacionAnestesicaController::class, 'delete_file'] )->name('admin.evaluaciones_anestesicas.delete_file')->middleware('auth');

Route::get('admin/evaluaciones_anestesicas/asociar/{id}', [App\Http\Controllers\Admin\EvaluacionAnestesicaController::class, 'asociar'] )->name('admin.evaluaciones_anestesicas.asociar')->middleware('auth');
Route::get('admin/evaluaciones_anestesicas/export_evaluacion_pdf/{id}/{mode}', [App\Http\Controllers\Admin\EvaluacionAnestesicaController::class, 'export_evaluacion_pdf'] )->name('admin.evaluaciones_anestesicas.export_evaluacion_pdf')->middleware('auth');
Route::get('admin/evaluaciones_anestesicas/download/{id}/{file_name}', [App\Http\Controllers\Admin\EvaluacionAnestesicaController::class, 'download'] )->where('file_name', '.*')->name('admin.evaluaciones_anestesicas.download')->middleware('auth');
Route::get('admin/evaluaciones_anestesicas/archivos/{id}', [App\Http\Controllers\Admin\EvaluacionAnestesicaController::class, 'archivos'] )->name('admin.evaluaciones_anestesicas.archivos')->middleware('auth');
Route::resource('admin/evaluaciones_anestesicas', App\Http\Controllers\Admin\EvaluacionAnestesicaController::class)->names('admin.evaluaciones_anestesicas')->middleware('auth');

Route::get('admin/contactos/index_2/{id}', [App\Http\Controllers\Admin\ContactoController::class, 'index_2'] )->name('admin.contactos.index_2')->middleware('auth');
Route::get('admin/contactos/create_2/{id}', [App\Http\Controllers\Admin\ContactoController::class, 'create_2'] )->name('admin.contactos.create_2')->middleware('auth');
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home')->middleware('auth');

Route::get('admin/cirugias/create_fecha/{hora}/{minuto}/{fecha}', [App\Http\Controllers\Admin\CirugiaController::class, 'create_fecha'] )->name('admin.cirugias.create_fecha')->middleware('auth');