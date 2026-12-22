<?php

use App\Models\Especialidad;
use App\Models\Medico;
use Illuminate\Foundation\Testing\RefreshDatabase;

// Cada prueba empieza con la base de datos vacía (SQLite en memoria, no toca MySQL)
uses(RefreshDatabase::class);

// Datos como los que manda el formulario de alta_medico.blade.php
function datosFormulario(array $cambios = []): array
{
    return array_merge([
        'nombre' => 'Laura',
        'apellido_paterno' => 'Pérez',
        'apellido_materno' => 'Morales',
        'localidad' => 'San Juan',
        'telefono' => '7221234567',
        'sexo' => 'F',
        'id_especialidad' => 1,
        'cedula' => '12345678',
        'hora_inicio' => '08:00',
        'hora_fin' => '14:00',
        'direccion_clinica' => 'Av. Miguel Hidalgo 1312, Vértice, Toluca de Lerdo, Méx.',
        'latitud' => '19.2897807',
        'longitud' => '-99.6373416',
        'calle' => 'Avenida Miguel Hidalgo',
        'numero_exterior' => '1312',
        'numero_interior' => '',
        'colonia' => 'Vértice',
        'email' => 'laura@health.com',
        'password' => '12345',
    ], $cambios);
}

beforeEach(function () {
    Especialidad::create(['especialidad' => 'Cardiología']);
});

test('la página de alta de médicos carga', function () {
    $this->get(route('alta_medicos'))
        ->assertOk()
        ->assertSee('Cardiología')
        ->assertSee('id="mapa"', false);
});

test('se guarda un médico con los datos del formulario', function () {
    $this->post(route('guardar_medico'), datosFormulario())
        ->assertRedirect(route('login_medico'));

    $medico = Medico::first();

    expect($medico)->not->toBeNull()
        ->and($medico->nombre)->toBe('Laura')
        ->and($medico->apellido_paterno)->toBe('Pérez')
        ->and($medico->email)->toBe('laura@health.com')
        ->and($medico->img)->toBe('sinfoto.jpg');
});

test('se guardan el horario y la dirección de la clínica', function () {
    $this->post(route('guardar_medico'), datosFormulario());

    $medico = Medico::first();

    expect($medico->hora_inicio)->toBe('08:00')
        ->and($medico->hora_fin)->toBe('14:00')
        ->and($medico->direccion_clinica)->toBe('Av. Miguel Hidalgo 1312, Vértice, Toluca de Lerdo, Méx.');
});

test('se guardan la latitud y longitud del mapa', function () {
    $this->post(route('guardar_medico'), datosFormulario());

    $medico = Medico::first();

    expect((float) $medico->latitud)->toBe(19.2897807)
        ->and((float) $medico->longitud)->toBe(-99.6373416);
});

test('se guardan calle, número y colonia de la clínica', function () {
    $this->post(route('guardar_medico'), datosFormulario());

    $medico = Medico::first();

    expect($medico->calle)->toBe('Avenida Miguel Hidalgo')
        ->and($medico->numero_exterior)->toBe('1312')
        ->and($medico->colonia)->toBe('Vértice');
});

test('la contraseña se guarda encriptada', function () {
    $this->post(route('guardar_medico'), datosFormulario());

    $medico = Medico::first();

    expect($medico->password)->not->toBe('12345')
        ->and(Hash::check('12345', $medico->password))->toBeTrue();
});
