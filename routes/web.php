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
use App\Http\Controllers\StatusController;
use App\Http\Controllers\MunicipiosController;
use App\Http\Controllers\EspecialidadesController;


/* Route::get('/', function () {
    return view('welcome');
});
 */

Route::get('/',[LoginController::class,'pagina'])->name('/');
Route::get('vista_login',[LoginController::class,'vista_login'])->name('vista_login');
Route::post('valida',[LoginController::class,'valida'])->name('valida');
Route::get('principal',[LoginController::class,'principal'])->name('principal');
Route::get('logout',[LoginController::class,'logout'])->name('logout');
Route::get('recuperar_contrasena',[LoginController::class,'recuperar_contrasena'])->name('recuperar_contrasena');
Route::get('restaurar_contrasena',[LoginController::class,'restaurar_contrasena'])->name('restaurar_contrasena');
Route::get('alta_usuarios',[UsuariosController::class,'alta_usuarios'])->name('alta_usuarios');
Route::post('guarda_usuarios',[UsuariosController::class,'guarda_usuarios'])->name('guarda_usuarios');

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
Route::get('alta_pacientes',[UsuariosController::class,'alta_pacientes'])->name('alta_pacientes');
Route::post('guardar_pacientes',[UsuariosController::class,'guardar_pacientes'])->name('guardar_pacientes');
Route::get('modificar_paciente/{idusuario}',[UsuariosController::class,'modificar_paciente'])->name('modificar_paciente');
Route::post('guardar_cambios_paciente',[UsuariosController::class,'guardar_cambios_paciente'])->name('guardar_cambios_paciente');
Route::get('desactivar_paciente/{idusuario}',[UsuariosController::class,'desactivar_paciente'])->name('desactivar_paciente');
Route::get('activar_paciente/{idusuario}',[UsuariosController::class,'activar_paciente'])->name('activar_paciente');
Route::get('borrar_paciente/{idusuario}',[UsuariosController::class,'borrar_paciente'])->name('borrar_paciente');

// ! Mi perfil (paciente y administrador)
Route::get('mi_perfil',[UsuariosController::class,'mi_perfil'])->name('mi_perfil');
Route::post('guardar_mi_perfil',[UsuariosController::class,'guardar_mi_perfil'])->name('guardar_mi_perfil');

// ! Encuesta COVID
Route::get('encuesta_covid', [EncuestaController::class,'encuesta_covid'])->name('encuesta_covid');

// ! Recetas
Route::get('vista_receta', [RecetasController::class,'vista_receta'])->name('vista_receta');
Route::post('guardar_receta', [RecetasController::class,'guardar_receta'])->name('guardar_receta');
Route::get('reporte_recetas', [RecetasController::class,'reporte_recetas'])->name('reporte_recetas');
Route::get('borrar_receta/{idreceta}', [RecetasController::class,'borrar_receta'])->name('borrar_receta');
Route::get('recetas_pdf', [RecetasController::class,'recetas_pdf'])->name('recetas_pdf');
Route::get('recetas_export', [RecetasController::class,'recetas_export'])->name('recetas_export');
Route::get('receta_pdf/{idreceta}', [RecetasController::class,'receta_pdf'])->name('receta_pdf');

// ! Tipos de sangre
Route::get('alta_tipo_sangre',[TipoSangreController::class,'alta_tipo_sangre'])->name('alta_tipo_sangre');
Route::post('guardar_tipo_sangre',[TipoSangreController::class,'guardar_tipo_sangre'])->name('guardar_tipo_sangre');
Route::get('reporte_tipos_sangre',[TipoSangreController::class,'reporte_tipos_sangre'])->name('reporte_tipos_sangre');
Route::get('desactivar_tipo_sangre/{id}',[TipoSangreController::class,'desactivar_tipo_sangre'])->name('desactivar_tipo_sangre');
Route::get('activar_tipo_sangre/{id}',[TipoSangreController::class,'activar_tipo_sangre'])->name('activar_tipo_sangre');
Route::get('borrar_tipo_sangre/{id}',[TipoSangreController::class,'borrar_tipo_sangre'])->name('borrar_tipo_sangre');
Route::get('modificar_tipo_sangre/{id}',[TipoSangreController::class,'modificar_tipo_sangre'])->name('modificar_tipo_sangre');
Route::post('guardar_cambios_tipo_sangre',[TipoSangreController::class,'guardar_cambios_tipo_sangre'])->name('guardar_cambios_tipo_sangre');

// ! Medicos
Route::get('consulta_medicos', [MedicosController::class,'consulta_medicos'])->name('consulta_medicos');
Route::get('modificar_medicos/{idmedico}', [MedicosController::class,'modificar_medicos'])->name('modificar_medicos');
Route::post('cambio_medicos', [MedicosController::class,'cambio_medicos'])->name('cambio_medicos');
Route::get('desactivar_medicos/{idmedico}', [MedicosController::class,'desactivar_medicos'])->name('desactivar_medicos');
Route::get('activar_medicos/{idmedico}', [MedicosController::class,'activar_medicos'])->name('activar_medicos');
Route::get('eliminar_medicos/{idmedico}', [MedicosController::class,'eliminar_medicos'])->name('eliminar_medicos');
Route::get('descarga_imagen/{img}', [MedicosController::class,'descarga_imagen'])->name('descarga_imagen');

// ! Citas y eventos
// Crear eventos del calendario
Route::name('evento_formulario')->get('evento_formulario',[EventosController::class, 'evento_formulario']);
Route::name('evento_crear')->post('evento_crear',[EventosController::class, 'evento_crear']);

// ! Consultas y horarios
// ! horarios de los medicos (fase 4)
Route::get('reporte_horarios', [HorariosController::class,'reporte_horarios'])->name('reporte_horarios');
Route::get('horarios/{id}', [HorariosController::class,'horarios'])->name('horarios');
Route::get('alta_horario/{id}', [HorariosController::class,'alta_horario'])->name('alta_horario');
Route::post('guardar_horario', [HorariosController::class,'guardar_horario'])->name('guardar_horario');
Route::get('borrar_horario/{id}', [HorariosController::class,'borrar_horario'])->name('borrar_horario');

// ! Recetas y medicamentos
// Catalogo de medicamentos (alta, reporte, activar/desactivar, borrar, modificar)
Route::get('alta_medicamento', [MedicamentosController::class,'alta_medicamento'])->name('alta_medicamento');
Route::post('guardar_medicamento', [MedicamentosController::class,'guardar_medicamento'])->name('guardar_medicamento');
Route::get('reporte_medicamentos', [MedicamentosController::class,'reporte_medicamentos'])->name('reporte_medicamentos');
Route::get('desactivar_medicamento/{id}', [MedicamentosController::class,'desactivar_medicamento'])->name('desactivar_medicamento');
Route::get('activar_medicamento/{id}', [MedicamentosController::class,'activar_medicamento'])->name('activar_medicamento');
Route::get('borrar_medicamento/{id}', [MedicamentosController::class,'borrar_medicamento'])->name('borrar_medicamento');
Route::get('modificar_medicamento/{id}', [MedicamentosController::class,'modificar_medicamento'])->name('modificar_medicamento');
Route::post('guardar_cambios_medicamento', [MedicamentosController::class,'guardar_cambios_medicamento'])->name('guardar_cambios_medicamento');

// ! Pacientes y medicos

// ! Encuesta y cupones
// Encuesta COVID: guardar, reporte y borrar
Route::post('guardar_encuesta', [EncuestaController::class,'guardar_encuesta'])->name('guardar_encuesta');
Route::get('reporte_encuestas', [EncuestaController::class,'reporte_encuestas'])->name('reporte_encuestas');
Route::get('borrar_encuesta/{id}', [EncuestaController::class,'borrar_encuesta'])->name('borrar_encuesta');
// Cupones
Route::get('alta_cupon',[CuponesController::class,'alta_cupon'])->name('alta_cupon');
Route::post('guardar_cupon',[CuponesController::class,'guardar_cupon'])->name('guardar_cupon');
Route::get('reporte_cupones',[CuponesController::class,'reporte_cupones'])->name('reporte_cupones');
Route::get('desactivar_cupon/{id}',[CuponesController::class,'desactivar_cupon'])->name('desactivar_cupon');
Route::get('activar_cupon/{id}',[CuponesController::class,'activar_cupon'])->name('activar_cupon');
Route::get('borrar_cupon/{id}',[CuponesController::class,'borrar_cupon'])->name('borrar_cupon');
Route::get('modificar_cupon/{id}',[CuponesController::class,'modificar_cupon'])->name('modificar_cupon');
Route::post('guardar_cambios_cupon',[CuponesController::class,'guardar_cambios_cupon'])->name('guardar_cambios_cupon');

// ! Historial clinico (antecedentes del paciente)
Route::get('antecedentes/{id_paciente}',[AntecedentesController::class,'antecedentes'])->name('antecedentes');
Route::get('alta_antecedente/{id_paciente}',[AntecedentesController::class,'alta_antecedente'])->name('alta_antecedente');
Route::post('guardar_antecedente',[AntecedentesController::class,'guardar_antecedente'])->name('guardar_antecedente');
Route::get('desactivar_antecedente/{id}',[AntecedentesController::class,'desactivar_antecedente'])->name('desactivar_antecedente');
Route::get('activar_antecedente/{id}',[AntecedentesController::class,'activar_antecedente'])->name('activar_antecedente');
Route::get('borrar_antecedente/{id}',[AntecedentesController::class,'borrar_antecedente'])->name('borrar_antecedente');
Route::get('modificar_antecedente/{id}',[AntecedentesController::class,'modificar_antecedente'])->name('modificar_antecedente');
Route::post('guardar_cambios_antecedente',[AntecedentesController::class,'guardar_cambios_antecedente'])->name('guardar_cambios_antecedente');

// ! Estudios y archivos de cada consulta
Route::post('archivo_guardar', [ArchivosController::class,'archivo_guardar'])->name('archivo_guardar');
Route::get('archivo_borrar/{id}', [ArchivosController::class,'archivo_borrar'])->name('archivo_borrar');

// ! Pagos
Route::get('reporte_pagos',[PagosController::class,'reporte_pagos'])->name('reporte_pagos');
Route::get('alta_pago/{id_receta}',[PagosController::class,'alta_pago'])->name('alta_pago');
Route::post('guardar_pago',[PagosController::class,'guardar_pago'])->name('guardar_pago');
Route::get('borrar_pago/{id}',[PagosController::class,'borrar_pago'])->name('borrar_pago');
Route::get('pago_pdf/{id}',[PagosController::class,'pago_pdf'])->name('pago_pdf');

// ! Encuesta covid: detalle y preguntas
// Detalle de una encuesta
Route::get('ver_encuesta/{id}', [EncuestaController::class,'ver_encuesta'])->name('ver_encuesta');
// Preguntas de la encuesta COVID
Route::get('alta_pregunta',[PreguntasController::class,'alta_pregunta'])->name('alta_pregunta');
Route::post('guardar_pregunta',[PreguntasController::class,'guardar_pregunta'])->name('guardar_pregunta');
Route::get('reporte_preguntas',[PreguntasController::class,'reporte_preguntas'])->name('reporte_preguntas');
Route::get('desactivar_pregunta/{id}',[PreguntasController::class,'desactivar_pregunta'])->name('desactivar_pregunta');
Route::get('activar_pregunta/{id}',[PreguntasController::class,'activar_pregunta'])->name('activar_pregunta');
Route::get('borrar_pregunta/{id}',[PreguntasController::class,'borrar_pregunta'])->name('borrar_pregunta');
Route::get('modificar_pregunta/{id}',[PreguntasController::class,'modificar_pregunta'])->name('modificar_pregunta');
Route::post('guardar_cambios_pregunta',[PreguntasController::class,'guardar_cambios_pregunta'])->name('guardar_cambios_pregunta');

// ! Catalogo de municipios (solo administrador)
Route::get('reporte_municipios',[MunicipiosController::class,'reporte_municipios'])->name('reporte_municipios');
Route::get('alta_municipio',[MunicipiosController::class,'alta_municipio'])->name('alta_municipio');
Route::post('guardar_municipio',[MunicipiosController::class,'guardar_municipio'])->name('guardar_municipio');
Route::get('modificar_municipio/{id}',[MunicipiosController::class,'modificar_municipio'])->name('modificar_municipio');
Route::post('guardar_cambios_municipio',[MunicipiosController::class,'guardar_cambios_municipio'])->name('guardar_cambios_municipio');
Route::get('desactivar_municipio/{id}',[MunicipiosController::class,'desactivar_municipio'])->name('desactivar_municipio');
Route::get('activar_municipio/{id}',[MunicipiosController::class,'activar_municipio'])->name('activar_municipio');
Route::get('borrar_municipio/{id}',[MunicipiosController::class,'borrar_municipio'])->name('borrar_municipio');

// ! Catalogo de especialidades (solo administrador)
Route::get('reporte_especialidades',[EspecialidadesController::class,'reporte_especialidades'])->name('reporte_especialidades');
Route::get('alta_especialidad',[EspecialidadesController::class,'alta_especialidad'])->name('alta_especialidad');
Route::post('guardar_especialidad',[EspecialidadesController::class,'guardar_especialidad'])->name('guardar_especialidad');
Route::get('modificar_especialidad/{id}',[EspecialidadesController::class,'modificar_especialidad'])->name('modificar_especialidad');
Route::post('guardar_cambios_especialidad',[EspecialidadesController::class,'guardar_cambios_especialidad'])->name('guardar_cambios_especialidad');
Route::get('desactivar_especialidad/{id}',[EspecialidadesController::class,'desactivar_especialidad'])->name('desactivar_especialidad');
Route::get('activar_especialidad/{id}',[EspecialidadesController::class,'activar_especialidad'])->name('activar_especialidad');
Route::get('borrar_especialidad/{id}',[EspecialidadesController::class,'borrar_especialidad'])->name('borrar_especialidad');

// ! Catalogo de estatus de consulta (solo administrador)
Route::get('reporte_status',[StatusController::class,'reporte_status'])->name('reporte_status');
Route::get('alta_status',[StatusController::class,'alta_status'])->name('alta_status');
Route::post('guardar_status',[StatusController::class,'guardar_status'])->name('guardar_status');
Route::get('modificar_status/{id}',[StatusController::class,'modificar_status'])->name('modificar_status');
Route::post('guardar_cambios_status',[StatusController::class,'guardar_cambios_status'])->name('guardar_cambios_status');
Route::get('desactivar_status/{id}',[StatusController::class,'desactivar_status'])->name('desactivar_status');
Route::get('activar_status/{id}',[StatusController::class,'activar_status'])->name('activar_status');
Route::get('borrar_status/{id}',[StatusController::class,'borrar_status'])->name('borrar_status');

// ! Calendario
Route::name('calendario')->get('calendario',[EventosController::class, 'calendario']);
Route::name('calendario_mes')->get('calendario_mes/{month}',[EventosController::class, 'calendario_mes']);
Route::name('evento_detalles')->get('evento_detalles/{idconsulta}',[EventosController::class, 'evento_detalles']);