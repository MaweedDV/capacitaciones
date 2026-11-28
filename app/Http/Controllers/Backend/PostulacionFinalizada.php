<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Postulacion;

class PostulacionFinalizada extends Controller
{
    public function index()
    {
        $postulaciones = Postulacion::with(['capacitacion', 'funcionario', 'responsableResolucion'])
            ->whereIn('confirmacion_postulacion', [1, 2])
            ->orderByDesc('fecha_resolucion')
            ->get();

        return view('backend.sections.postulaciones.postulacionesfinalizadas.index', compact('postulaciones'));
    }
}
