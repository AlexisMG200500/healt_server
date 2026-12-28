<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Idioma español para los mensajes de validación (carpeta lang/es).
        // Se pone aquí porque el .env ya trae APP_LOCALE y ese valor ganaría en config/app.php.
        App::setLocale('es');

        // Fechas de Carbon en español (ej. "lunes", "enero")
        Carbon::setLocale('es');
    }
}
