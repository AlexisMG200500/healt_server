<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use App\Models\Medico;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class MedicosExport implements FromView, ShouldAutoSize
{
    use Exportable;

    public function view(): View
    {
        $medicos = Medico::withTrashed()
        // leftJoin porque el municipio del medico puede venir vacio
        ->leftJoin('municipios','municipios.id','=','medicos.id_municipio')
        ->join('especialidades','especialidades.id','=','medicos.id_especialidad')
        ->select('medicos.*','especialidades.especialidad','municipios.municipio')->get();

        return view('medicos.medicos_export')->with('medicos',$medicos);

    }
}
