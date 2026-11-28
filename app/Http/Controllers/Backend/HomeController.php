<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Capacitacion;
use App\Models\Postulacion;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $totalCapacitaciones = Capacitacion::count();
        $totalFuncionarios = User::where('role', 'funcionario')->count();
        $totales = Postulacion::select('confirmacion_postulacion', DB::raw('COUNT(*) as cantidad'))
            ->groupBy('confirmacion_postulacion')->pluck('cantidad', 'confirmacion_postulacion');
        $pendientes = (int) ($totales[0] ?? 0);
        $aprobadas = (int) ($totales[1] ?? 0);
        $rechazadas = (int) ($totales[2] ?? 0);
        $cuposTotales = (int) Capacitacion::sum('cantidad_cupos');
        $cuposAsignados = $aprobadas;
        $ultimasPostulaciones = Postulacion::with(['funcionario', 'capacitacion'])
            ->latest()->limit(8)->get();
        $cursos = Capacitacion::withCount([
            'postulaciones as aprobadas_count' => fn ($q) => $q->where('confirmacion_postulacion', 1),
            'postulaciones as pendientes_count' => fn ($q) => $q->where('confirmacion_postulacion', 0),
        ])->orderByDesc('fecha_inicio')->limit(8)->get();

        return view('dashboard', compact('totalCapacitaciones', 'totalFuncionarios',
            'pendientes', 'aprobadas', 'rechazadas', 'cuposTotales', 'cuposAsignados',
            'ultimasPostulaciones', 'cursos'));
    }
}
