<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EncuestaController extends Controller
{
    public function encuesta_covid ()
    {
        return view('encuesta_covid/encuesta_covid');
    }
}
