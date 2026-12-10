<?php

namespace Database\Seeders;

/**
 * Datos de ejemplo compartidos por los seeders (10 registros cada lista).
 */
class DatosDemo
{
    public const PASSWORD = '12345';

    public const NOMBRES = ['Juan', 'María', 'Carlos', 'Ana', 'Luis', 'Laura', 'José', 'Sofía', 'Miguel', 'Fernanda'];

    public const SEXOS = ['M', 'F', 'M', 'F', 'M', 'F', 'M', 'F', 'M', 'F'];

    public const APELLIDOS_PATERNOS = ['García', 'Hernández', 'Martínez', 'López', 'González', 'Pérez', 'Rodríguez', 'Sánchez', 'Ramírez', 'Torres'];

    public const APELLIDOS_MATERNOS = ['Flores', 'Rivera', 'Gómez', 'Díaz', 'Cruz', 'Morales', 'Reyes', 'Ortiz', 'Jiménez', 'Vargas'];

    public const COLONIAS = ['Centro', 'Del Valle', 'Las Américas', 'San José', 'La Joya', 'El Carmen', 'Jardines', 'Lomas Verdes', 'Santa Fe', 'Reforma'];

    public const CALLES = ['Av. Juárez', 'Hidalgo', 'Morelos', 'Allende', 'Zaragoza', 'Independencia', 'Madero', 'Guerrero', 'Aldama', 'Reforma'];

    public static function telefono(int $i): string
    {
        return '722'.str_pad((string) (1000000 + $i * 111111), 7, '0', STR_PAD_LEFT);
    }
}
