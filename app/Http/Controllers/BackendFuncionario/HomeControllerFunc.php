<?php

namespace App\Http\Controllers\BackendFuncionario;

use App\Http\Controllers\Controller;
use App\Models\Capacitacion;
use App\Models\Postulacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class HomeControllerFunc extends Controller
{
    private function disponibles()
    {
        return Capacitacion::where('fecha_inicio_postulacion', '<=', now())
            ->where('fecha_fin_postulacion', '>=', now())
            ->whereDate('fecha_inicio', '>=', today())
            ->where('estado_ejecucion', 'programada');
    }

    private function postulacionesDeCursos($cursos)
    {
        return Postulacion::where('id_funcionario', auth()->id())
            ->whereIn('id_capacitacion', $cursos->pluck('id'))
            ->get()
            ->keyBy('id_capacitacion');
    }

    public function index()
    {
        $cursos = $this->disponibles()->orderBy('fecha_inicio_postulacion')->get();
        $postulaciones = $this->postulacionesDeCursos($cursos);
        return view('backendFuncionario.section.dashboard', compact('cursos', 'postulaciones'));
    }

    public function cursosPostulados()
    {
        $funcionario = Postulacion::with('capacitacion')
            ->where('id_funcionario', auth()->id())
            ->orderByDesc('created_at')->get();
        return view('backendFuncionario.section.capacitacion.cursosPostulados', compact('funcionario'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'curso_id' => ['required', 'integer', 'exists:capacitacion,id'],
            'observaciones' => ['required', 'string', 'max:2000'],
            'jefe_directo' => ['required', 'string', 'max:100'],
        ]);

        DB::transaction(function () use ($data) {
            $curso = Capacitacion::whereKey($data['curso_id'])->lockForUpdate()->firstOrFail();
            if (!$this->disponibles()->whereKey($curso->id)->exists()) {
                throw ValidationException::withMessages(['curso_id' => 'La capacitación no está disponible para postular.']);
            }
            if (Postulacion::where('id_capacitacion', $curso->id)->where('id_funcionario', auth()->id())->exists()) {
                throw ValidationException::withMessages(['curso_id' => 'Ya registró una postulación a esta capacitación.']);
            }
            // Los cupos se reservan al aprobar, no al enviar solicitudes pendientes.
            $aprobadas = Postulacion::where('id_capacitacion', $curso->id)->where('confirmacion_postulacion', 1)->count();
            if ($aprobadas >= (int) $curso->cantidad_cupos) {
                throw ValidationException::withMessages(['curso_id' => 'No quedan cupos disponibles.']);
            }
            Postulacion::create([
                'id_funcionario' => auth()->id(),
                'id_capacitacion' => $curso->id,
                'confirmacion_postulacion' => 0,
                'lugarde_trabajo' => (string) auth()->user()->id_area,
                'jefe_directo' => $data['jefe_directo'],
                'correo' => auth()->user()->email,
                'justificacion_postulacion' => $data['observaciones'],
            ]);
        });

        return redirect()->route('cursos.postulados')->with('success', 'Postulación enviada. Queda pendiente de revisión.');
    }

    public function show(string $id)
    {
        $curso = Capacitacion::findOrFail($id);
        $postulacion = Postulacion::where('id_capacitacion', $curso->id)
            ->where('id_funcionario', auth()->id())->first();
        $disponible = $this->disponibles()->whereKey($curso->id)->exists();
        $cuposOcupados = Postulacion::where('id_capacitacion', $curso->id)
            ->where('confirmacion_postulacion', 1)->count();
        $quedanCupos = $cuposOcupados < (int) $curso->cantidad_cupos;
        return view('backendFuncionario.section.capacitacion.show', compact('curso', 'postulacion', 'disponible', 'quedanCupos'));
    }

    public function cursosDisponibles()
    {
        $cursos = $this->disponibles()->orderBy('fecha_inicio')->get();
        $postulaciones = $this->postulacionesDeCursos($cursos);
        return view('backendFuncionario.section.capacitacion.capacitacionesDisponibles', compact('cursos', 'postulaciones'));
    }

    public function inscribirse(string $id)
    {
        $curso = $this->disponibles()->findOrFail($id);
        if (Postulacion::where('id_capacitacion', $curso->id)->where('id_funcionario', auth()->id())->exists()) {
            return redirect()->route('cursos.postulados')->with('error', 'Ya registró una postulación a esta capacitación. Puede consultar su estado en Mis cursos.');
        }
        $funcionario = auth()->user();
        return view('backendFuncionario.section.capacitacion.formularioPost', compact('curso', 'funcionario'));
    }

    public function cursosFinalizados()
    {
        $cursos = Postulacion::with(['capacitacion', 'evaluacion'])
            ->where('id_funcionario', auth()->id())
            ->where('confirmacion_postulacion', 1)
            ->whereHas('capacitacion', fn ($q) => $q->where('estado_ejecucion', 'finalizada'))
            ->get();
        return view('backendFuncionario.section.postulacion.index', compact('cursos'));
    }
}
