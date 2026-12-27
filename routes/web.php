<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LoginMedicosController;
use App\Http\Controllers\ConsultasController;
use App\Http\Controllers\EventosController;
use App\Http\Controllers\EncuestaController;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\MedicosController;
use App\Http\Controllers\RecetasController;
use App\Http\Controllers\TipoSangreController;


/* Route::get('/', function () {
    return view('welcome');
});
 */

Route::get('/',[LoginController::class,'pagina'])->name('/');
Route::get('vistalogin',[LoginController::class,'vistalogin'])->name('vistalogin');
Route::post('valida',[LoginController::class,'valida'])->name('valida');
Route::get('principal',[LoginController::class,'principal'])->name('principal');
Route::get('logout',[LoginController::class,'logout'])->name('logout');
Route::get('restaurar',[LoginController::class,'restaurar'])->name('restaurar');
Route::get('restaurarc',[LoginController::class,'restaurarc'])->name('restaurarc');
Route::get('alta_usuarios',[UsuariosController::class,'alta_usuarios'])->name('alta_usuarios');
Route::post('guarda_usuarios',[UsuariosController::class,'guarda_usuarios'])->name('guarda_usuarios');
Route::get('plantilla',[LoginController::class,'plantilla'])->name('plantilla');

Route::get('login_medico',[LoginMedicosController::class,'login_medico'])->name('login_medico');
Route::post('valida_medico',[LoginMedicosController::class,'valida_medico'])->name('valida_medico');
Route::get('perfil',[LoginMedicosController::class,'perfil'])->name('perfil');
Route::get('cerrar_sesion',[LoginMedicosController::class,'cerrar_sesion'])->name('cerrar_sesion');

Route::get('modificar_usuario/{id}',[LoginMedicosController::class,'modificar_usuario'])->name('modificar_usuario');
Route::put('usuario_modificado',[LoginMedicosController::class,'usuario_modificado'])->name('usuario_modificado');
Route::get('desactivar_usuario/{id}',[LoginMedicosController::class,'desactivar_usuario'])->name('desactivar_usuario');
Route::get('activar_usuario/{id}',[LoginMedicosController::class,'activar_usuario'])->name('activar_usuario');
Route::get('eliminar_usuario/{id}',[LoginMedicosController::class,'eliminar_usuario'])->name('eliminar_usuario');
Route::get('pacientes_export',[LoginMedicosController::class,'pacientes_export'])->name('pacientes_export');
Route::get('pacientes_pdf',[LoginMedicosController::class,'pacientes_pdf'])->name('pacientes_pdf');
Route::get('reporte_medicos',[LoginMedicosController::class,'reporte_medicos'])->name('reporte_medicos');
Route::get('alta_medicos',[LoginMedicosController::class,'alta_medicos'])->name('alta_medicos');
Route::post('guardar_medico',[LoginMedicosController::class,'guardar_medico'])->name('guardar_medico');
Route::get('medicos_pdf',[LoginMedicosController::class,'medicos_pdf'])->name('medicos_pdf');
Route::get('medicos_export',[LoginMedicosController::class,'medicos_export'])->name('medicos_export');


// ! consultas
Route::get('reporte_consultas', [ConsultasController::class,'reporte_consultas'])->name('reporte_consultas');
Route::get('consulta_alta/{id}', [ConsultasController::class,'consulta_alta'])->name('consulta_alta');
Route::post('consulta_guardar', [ConsultasController::class,'consulta_guardar'])->name('consulta_guardar');
Route::get('desactivar_consulta/{id}', [ConsultasController::class,'desactivar_consulta'])->name('desactivar_consulta');
Route::get('activar_consulta/{id}', [ConsultasController::class,'activar_consulta'])->name('activar_consulta');
Route::get('borrar_consulta/{id}', [ConsultasController::class,'borrar_consulta'])->name('borrar_consulta');
Route::get('ver_consulta/{id}', [ConsultasController::class,'ver_consulta'])->name('ver_consulta');
Route::get('modificar_consulta/{id}', [ConsultasController::class,'modificar_consulta'])->name('modificar_consulta');
Route::put('consulta_modificada', [ConsultasController::class,'consulta_modificada'])->name('consulta_modificada');
Route::get('consultas_pdf', [ConsultasController::class,'consultas_pdf'])->name('consultas_pdf');
Route::get('consultas_export', [ConsultasController::class,'consultas_export'])->name('consultas_export');

// ! CRUD Pacientes (los pacientes son la tabla usuarios)
Route::get('consulta_usuarios',[UsuariosController::class,'consulta_usuarios'])->name('consulta_usuarios');
Route::get('altapacientes',[UsuariosController::class,'altausuarios'])->name('altapacientes');
Route::post('guardarusuarios',[UsuariosController::class,'guardarusuarios'])->name('guardarusuarios');
Route::get('modificausuarios/{idusuario}',[UsuariosController::class,'modificausuarios'])->name('modificausuarios');
Route::post('guardarcambios',[UsuariosController::class,'guardarcambios'])->name('guardarcambios');
Route::get('desactivausuario/{idusuario}',[UsuariosController::class,'desactivausuario'])->name('desactivausuario');
Route::get('activausuario/{idusuario}',[UsuariosController::class,'activausuario'])->name('activausuario');
Route::get('borrarusuario/{idusuario}',[UsuariosController::class,'borrarusuario'])->name('borrarusuario');

// ! Encuesta COVID
Route::get('encuesta_covid', [EncuestaController::class,'encuesta_covid'])->name('encuesta_covid');

// ! Recetas
Route::get('vistareceta', [RecetasController::class,'vistareceta'])->name('vistareceta');
Route::post('guardar_receta', [RecetasController::class,'guardar_receta'])->name('guardar_receta');
Route::get('reporte_recetas', [RecetasController::class,'reporte_recetas'])->name('reporte_recetas');
Route::get('borrarreceta/{idreceta}', [RecetasController::class,'borrarreceta'])->name('borrarreceta');
Route::get('pdfrecetas', [RecetasController::class,'getPdfRecetas'])->name('pdfrecetas');
Route::get('exportrecetas', [RecetasController::class,'exportrecetas'])->name('exportrecetas');
Route::get('unicareceta/{idreceta}', [RecetasController::class,'unicareceta'])->name('unicareceta');

// ! Tipos de sangre
Route::get('altatiposangre',[TipoSangreController::class,'altatiposangre'])->name('altatiposangre');
Route::post('guardartiposan',[TipoSangreController::class,'guardartiposan'])->name('guardartiposan');
Route::get('reportetiposan',[TipoSangreController::class,'reportetiposan'])->name('reportetiposan');
Route::get('desactivatiposangre/{id}',[TipoSangreController::class,'desactivatiposangre'])->name('desactivatiposangre');
Route::get('activatiposangre/{id}',[TipoSangreController::class,'activatiposangre'])->name('activatiposangre');
Route::get('borrartiposangre/{id}',[TipoSangreController::class,'borrartiposangre'])->name('borrartiposangre');
Route::get('modificatiposangre/{id}',[TipoSangreController::class,'modificatiposangre'])->name('modificatiposangre');
Route::post('guardacambiostiposangre',[TipoSangreController::class,'guardacambiostiposangre'])->name('guardacambiostiposangre');

// ! Medicos
Route::get('consulta_medicos', [MedicosController::class,'consulta_medicos'])->name('consulta_medicos');
Route::get('modificar_medicos/{idmedico}', [MedicosController::class,'modificar_medicos'])->name('modificar_medicos');
Route::post('cambio_medicos', [MedicosController::class,'cambio_medicos'])->name('cambio_medicos');
Route::get('desactivar_medicos/{idmedico}', [MedicosController::class,'desactivar_medicos'])->name('desactivar_medicos');
Route::get('activar_medicos/{idmedico}', [MedicosController::class,'activar_medicos'])->name('activar_medicos');
Route::get('eliminar_medicos/{idmedico}', [MedicosController::class,'eliminar_medicos'])->name('eliminar_medicos');
Route::get('descarga_imagen/{img}', [MedicosController::class,'descarga_imagen'])->name('descarga_imagen');
Route::get('restaurarconmed', [LoginMedicosController::class,'restaurarconmed'])->name('restaurarconmed');
Route::get('restaurarcmed', [LoginMedicosController::class,'restaurarcmed'])->name('restaurarcmed');

// ! Citas y eventos
// Crear eventos del calendario
Route::name('Evento/Form')->get('Evento/Form',[EventosController::class, 'form']);
Route::name('Evento/create')->post('Evento/create',[EventosController::class, 'create']);

// ! Calendario
Route::name('Calendar/event')->get('Calendar/event',[EventosController::class, 'index']);
Route::name('Calendar/event')->get('Calendar/event/{month}',[EventosController::class, 'index_month']);
Route::name('Evento/details')->get('Evento/details/{idconsulta}',[EventosController::Class, 'details']);
Route::name('/Evento/index')->get('Evento/index',[EventosController::class, 'index']);
Route::name('Evento/index')->get('Evento/index/{month}',[EventosController::class, 'index_month']);
Route::name('Evento/calendario')->post('Evento/calendario',[EventosController::class, 'calendario']);