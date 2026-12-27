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
use App\Http\Controllers\AntecedentesController;
use App\Http\Controllers\PreguntasController;
use App\Http\Controllers\PagosController;
use App\Http\Controllers\ArchivosController;
use App\Http\Controllers\HorariosController;
use App\Http\Controllers\MedicamentosController;
use App\Http\Controllers\CuponesController;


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

// ! Consultas y horarios
// ! horarios de los medicos (fase 4)
Route::get('reportehorarios', [HorariosController::class,'reportehorarios'])->name('reportehorarios');
Route::get('horarios/{id}', [HorariosController::class,'horarios'])->name('horarios');
Route::get('altahorario/{id}', [HorariosController::class,'altahorario'])->name('altahorario');
Route::post('guardarhorario', [HorariosController::class,'guardarhorario'])->name('guardarhorario');
Route::get('borrarhorario/{id}', [HorariosController::class,'borrarhorario'])->name('borrarhorario');

// ! Recetas y medicamentos
// Catalogo de medicamentos (alta, reporte, activar/desactivar, borrar, modificar)
Route::get('altamedicamento', [MedicamentosController::class,'altamedicamento'])->name('altamedicamento');
Route::post('guardarmedicamento', [MedicamentosController::class,'guardarmedicamento'])->name('guardarmedicamento');
Route::get('reportemedicamentos', [MedicamentosController::class,'reportemedicamentos'])->name('reportemedicamentos');
Route::get('desactivamedicamento/{id}', [MedicamentosController::class,'desactivamedicamento'])->name('desactivamedicamento');
Route::get('activamedicamento/{id}', [MedicamentosController::class,'activamedicamento'])->name('activamedicamento');
Route::get('borrarmedicamento/{id}', [MedicamentosController::class,'borrarmedicamento'])->name('borrarmedicamento');
Route::get('modificamedicamento/{id}', [MedicamentosController::class,'modificamedicamento'])->name('modificamedicamento');
Route::post('guardacambiosmedicamento', [MedicamentosController::class,'guardacambiosmedicamento'])->name('guardacambiosmedicamento');

// ! Pacientes y medicos

// ! Encuesta y cupones
// Encuesta COVID: guardar, reporte y borrar
Route::post('guardar_encuesta', [EncuestaController::class,'guardar_encuesta'])->name('guardar_encuesta');
Route::get('reporte_encuestas', [EncuestaController::class,'reporte_encuestas'])->name('reporte_encuestas');
Route::get('borrar_encuesta/{id}', [EncuestaController::class,'borrar_encuesta'])->name('borrar_encuesta');
// Cupones
Route::get('altacupon',[CuponesController::class,'altacupon'])->name('altacupon');
Route::post('guardarcupon',[CuponesController::class,'guardarcupon'])->name('guardarcupon');
Route::get('reportecupones',[CuponesController::class,'reportecupones'])->name('reportecupones');
Route::get('desactivacupon/{id}',[CuponesController::class,'desactivacupon'])->name('desactivacupon');
Route::get('activacupon/{id}',[CuponesController::class,'activacupon'])->name('activacupon');
Route::get('borrarcupon/{id}',[CuponesController::class,'borrarcupon'])->name('borrarcupon');
Route::get('modificacupon/{id}',[CuponesController::class,'modificacupon'])->name('modificacupon');
Route::post('guardacambioscupon',[CuponesController::class,'guardacambioscupon'])->name('guardacambioscupon');

// ! Historial clinico (antecedentes del paciente)
Route::get('antecedentes/{id_paciente}',[AntecedentesController::class,'antecedentes'])->name('antecedentes');
Route::get('altaantecedente/{id_paciente}',[AntecedentesController::class,'altaantecedente'])->name('altaantecedente');
Route::post('guardarantecedente',[AntecedentesController::class,'guardarantecedente'])->name('guardarantecedente');
Route::get('desactivaantecedente/{id}',[AntecedentesController::class,'desactivaantecedente'])->name('desactivaantecedente');
Route::get('activaantecedente/{id}',[AntecedentesController::class,'activaantecedente'])->name('activaantecedente');
Route::get('borrarantecedente/{id}',[AntecedentesController::class,'borrarantecedente'])->name('borrarantecedente');
Route::get('modificaantecedente/{id}',[AntecedentesController::class,'modificaantecedente'])->name('modificaantecedente');
Route::post('guardacambiosantecedente',[AntecedentesController::class,'guardacambiosantecedente'])->name('guardacambiosantecedente');

// ! Estudios y archivos de cada consulta
Route::post('archivo_guardar', [ArchivosController::class,'archivo_guardar'])->name('archivo_guardar');
Route::get('archivo_borrar/{id}', [ArchivosController::class,'archivo_borrar'])->name('archivo_borrar');

// ! Pagos
Route::get('reportepagos',[PagosController::class,'reportepagos'])->name('reportepagos');
Route::get('altapago/{id_receta}',[PagosController::class,'altapago'])->name('altapago');
Route::post('guardarpago',[PagosController::class,'guardarpago'])->name('guardarpago');
Route::get('borrarpago/{id}',[PagosController::class,'borrarpago'])->name('borrarpago');
Route::get('pdfpago/{id}',[PagosController::class,'pdfpago'])->name('pdfpago');

// ! Encuesta covid: detalle y preguntas
// Detalle de una encuesta
Route::get('ver_encuesta/{id}', [EncuestaController::class,'ver_encuesta'])->name('ver_encuesta');
// Preguntas de la encuesta COVID
Route::get('altapregunta',[PreguntasController::class,'altapregunta'])->name('altapregunta');
Route::post('guardarpregunta',[PreguntasController::class,'guardarpregunta'])->name('guardarpregunta');
Route::get('reportepreguntas',[PreguntasController::class,'reportepreguntas'])->name('reportepreguntas');
Route::get('desactivapregunta/{id}',[PreguntasController::class,'desactivapregunta'])->name('desactivapregunta');
Route::get('activapregunta/{id}',[PreguntasController::class,'activapregunta'])->name('activapregunta');
Route::get('borrarpregunta/{id}',[PreguntasController::class,'borrarpregunta'])->name('borrarpregunta');
Route::get('modificapregunta/{id}',[PreguntasController::class,'modificapregunta'])->name('modificapregunta');
Route::post('guardacambiospregunta',[PreguntasController::class,'guardacambiospregunta'])->name('guardacambiospregunta');

// ! Calendario
Route::name('Calendar/event')->get('Calendar/event',[EventosController::class, 'index']);
Route::name('Calendar/event')->get('Calendar/event/{month}',[EventosController::class, 'index_month']);
Route::name('Evento/details')->get('Evento/details/{idconsulta}',[EventosController::Class, 'details']);
Route::name('/Evento/index')->get('Evento/index',[EventosController::class, 'index']);
Route::name('Evento/index')->get('Evento/index/{month}',[EventosController::class, 'index_month']);
Route::name('Evento/calendario')->post('Evento/calendario',[EventosController::class, 'calendario']);