# Health Server

Sistema web para la gestión de una clínica médica, desarrollado con **Laravel**.

> **Proyecto universitario.** Este sistema se desarrolló como proyecto de la universidad para practicar desarrollo web con Laravel: migraciones, modelos, controladores, vistas Blade, sesiones, reportes en PDF/Excel y diseño de bases de datos relacionales. Es un proyecto de prácticas y aprendizaje, no un sistema en producción.

## ¿De qué trata?

Health Server nació como un sistema pensado en tiempos de pandemia para cuidar la salud de los pacientes de una clínica. Permite que:

1. **Los pacientes** se registren, inicien sesión, consulten el directorio de médicos y **pidan una consulta** en los horarios disponibles de cada médico.
2. **Los médicos** atiendan sus consultas: registran signos vitales (peso, talla, temperatura, presión), el diagnóstico y cambian el estatus de la consulta.
3. De cada consulta se genere una **receta** con uno o varios medicamentos y el total a pagar.
4. Los pacientes contesten una **encuesta COVID** que indica si son aptos para asistir.
5. Se registre el **pago** de cada receta, aplicando un cupón de descuento si el paciente tiene uno.
6. Cada paciente tenga su **historial clínico** (alergias, enfermedades, cirugías…) y cada consulta pueda guardar **archivos de estudios**.

El proyecto se migró de una versión anterior (Laravel antiguo) a una versión reciente de Laravel, rediseñando la base de datos para que todas las tablas queden relacionadas.

## Módulos

| Módulo | Qué hace |
|---|---|
| Inicio de sesión | Un solo login para pacientes, médicos y administrador (la tabla `usuarios` guarda el tipo), registro y recuperación de contraseña por correo |
| Pacientes | Alta, consulta, modificación, activar/desactivar y borrar; historial clínico (antecedentes); reportes en PDF y Excel |
| Médicos | Directorio, alta, modificación, activar/desactivar, precio de consulta y horarios de atención |
| Consultas | Solicitud de consulta, signos vitales, diagnóstico, estatus, archivos de estudios y aviso por correo al paciente cuando se confirma o cancela; reportes en PDF y Excel |
| Recetas | Receta por consulta con varios medicamentos; receta individual en PDF y reportes |
| Medicamentos | Catálogo de medicamentos con su precio |
| Calendario | Consultas por día y eventos de la clínica (campañas, pláticas…) |
| Encuesta COVID | Preguntas administrables, guarda cada respuesta y el resultado (apto / no apto) |
| Pagos | Pago de cada receta con cupón de descuento opcional y comprobante en PDF |
| Cupones | Cupones de descuento para los pacientes |
| Catálogos (solo administrador) | Especialidades, municipios, estatus de consulta, tipos de sangre, medicamentos, cupones y preguntas: alta, modificar, activar/desactivar y borrar (no deja borrar si ya se usan) |
| Mi perfil | El paciente y el administrador editan sus datos; el médico tiene su perfil |
| Ubicación con Google Maps | El domicilio del paciente y el consultorio del médico se eligen en el mapa: se llenan solos la dirección, el municipio y las coordenadas |

## Tecnologías

- **PHP 8.3** y **Laravel 13**
- **MySQL** (con XAMPP)
- **Blade** para las vistas, con plantillas de Bootstrap
- **barryvdh/laravel-dompdf** para generar PDF
- **maatwebsite/excel** para exportar a Excel
- **Google Maps JavaScript API** (Places y Geocoding) para elegir direcciones
- Diseño **responsivo** (celular, tablet, computadora y pantallas grandes, en vertical u horizontal) y mensajes de validación en español

## Base de datos

| Grupo | Tablas |
|---|---|
| Catálogos | `municipios`, `especialidades`, `status`, `tipos_sangre`, `medicamentos` |
| Personas | `usuarios` (pacientes, médicos y administrador), `medicos`, `horarios_medico`, `antecedentes` |
| Operación | `consultas`, `archivos`, `recetas`, `receta_detalles`, `pagos`, `cupones`, `eventos` |
| Encuesta | `preguntas`, `encuestas_covid`, `respuestas` |
| Sistema | `notifications` |

Relaciones principales:

```
municipios ──< usuarios >── tipos_sangre
usuarios ──1 medicos >── especialidades      (cada médico también es un usuario)
medicos ──< horarios_medico
medicos ──< eventos
usuarios ──< antecedentes

usuarios ──< consultas >── medicos
                 │   ├── status
                 │   └──< archivos
                 └──< recetas ──< receta_detalles >── medicamentos
                          └──< pagos >── cupones

usuarios ──< encuestas_covid ──< respuestas >── preguntas
usuarios ──< cupones                         (se sabe si un cupón ya se usó porque tiene un pago)
```

Sin datos repetidos (redundancia):

- Los datos personales del médico (nombre, apellidos, sexo, fecha de nacimiento, teléfono, correo y contraseña) se guardan solo en `usuarios`; `medicos` guarda solo lo propio del médico (especialidad, cédula, precio, foto y dirección del consultorio con su ubicación en el mapa) y se une con `usuarios` por `id_usuario`.
- La edad no se guarda: se calcula con la fecha de nacimiento.
- El horario del médico se guarda por día en `horarios_medico` (ya no hay hora de entrada y salida en `medicos`).
- El cupón no guarda "usado" ni la consulta: está usado si existe un pago con ese cupón; si se borra el pago, el cupón queda libre otra vez.

## Instalación

Requisitos: PHP 8.3, Composer, MySQL (por ejemplo con XAMPP) y Node.js.

1. Clonar el repositorio e instalar dependencias:

   ```bash
   composer install
   npm install
   ```

2. Copiar el archivo de configuración y generar la llave:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Crear una base de datos en MySQL (por ejemplo `healt_server`) y configurarla en el `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=healt_server
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Crear las tablas y cargar los datos de prueba:

   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

5. Levantar el servidor:

   ```bash
   php artisan serve
   ```

   Y abrir `http://localhost:8000`.

### Google Maps

Para el mapa hay que poner una llave de Google Maps (con Maps JavaScript API, Places y Geocoding activadas) en el `.env`:

```env
GOOGLE_MAPS_API_KEY=tu_llave
```

### Correo (opcional)

La recuperación de contraseña y el aviso de consulta confirmada/cancelada envían un correo. Para que funcione hay que configurar las variables `MAIL_*` del `.env` (servidor SMTP, usuario, contraseña y remitente). Sin configurarlo, el resto del sistema funciona normal.

## Usuarios de prueba

Los seeders crean estos usuarios (contraseña `12345` para todos):

| Tipo | Dónde entrar | Correo |
|---|---|---|
| Paciente | `/vista_login` | `usuario1@health.com` … `usuario10@health.com` |
| Médico | `/vista_login` | `medico1@health.com` … `medico10@health.com` |
| Administrador | `/vista_login` | `admin@health.com` |

### Roles

Cada usuario ve un menú distinto según su `tipo_usuario`. Los permisos se revisan con un `if` al inicio de cada método del controlador; si no tiene permiso, regresa a `principal` con un aviso.

| Rol | Qué puede hacer |
|---|---|
| Paciente | Ver el directorio de médicos y pedir consulta; ver **solo sus** consultas, recetas, pagos e historial clínico; contestar la encuesta COVID |
| Médico | Su perfil, calendario y eventos; ver y atender **solo sus** consultas (signos vitales, diagnóstico, archivos); hacer recetas; ver pacientes y su historial; sus horarios; ver medicamentos |
| Administrador | Todo: médicos, pacientes, cupones, pagos, catálogos, preguntas, reportes de encuestas y PDF/Excel |

## Estructura principal

```
app/Http/Controllers   Controladores de cada módulo
app/Models             Modelos (uno por tabla)
app/Exports            Exportaciones a Excel
database/migrations    Estructura de la base de datos
database/seeders       Datos de prueba
resources/views        Vistas Blade, una carpeta por módulo
resources/views/partials  Pedazos de vista que se repiten (mensajes, estilos de PDF…)
public/css, public/js  CSS y JS compartidos
storage/app/public     Archivos de estudios subidos (php artisan storage:link)
routes/web.php         Rutas del sistema
```

## Trabajo futuro

- Validaciones y mensajes de error en español.
- Pruebas automatizadas.
