<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Capacitacion;
use App\Models\Postulacion;
use App\Notifications\AvisoCapacitacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PostulacionEnCurso extends Controller
{
    public function index()
    {
        $postulaciones = Postulacion::with(['capacitacion', 'funcionario'])
            ->where('confirmacion_postulacion', 0)
            ->orderBy('created_at')->get();
        return view('backend.sections.postulaciones.postulacionesencurso.index', compact('postulaciones'));
    }

    public function verPostulaciones(Request $request)
    {
        $curso = $request->filled('id') ? Capacitacion::findOrFail($request->integer('id')) : null;
        $postulaciones = Postulacion::with(['capacitacion', 'funcionario', 'responsableResolucion'])
            ->when($curso, fn ($query) => $query->where('id_capacitacion', $curso->id))
            ->orderByDesc('created_at')->get();
        return view('backend.sections.postulaciones.postulacionesencurso.revisaPostulacion', compact('postulaciones', 'curso'));
    }

    public function resolver(Request $request, Postulacion $postulacion)
    {
        $datos = $request->validate([
            'decision' => ['required', 'in:aprobar,rechazar'],
            'observacion' => ['required_if:decision,rechazar', 'nullable', 'string', 'max:2000'],
        ], [
            'observacion.required_if' => 'Debe indicar el motivo del rechazo.',
        ]);

        $solicitudResuelta = DB::transaction(function () use ($postulacion, $datos) {
            // El bloqueo de la capacitación serializa la asignación de sus cupos.
            $curso = Capacitacion::whereKey($postulacion->id_capacitacion)->lockForUpdate()->firstOrFail();
            $solicitud = Postulacion::whereKey($postulacion->id)->lockForUpdate()->firstOrFail();
            if ((int) $solicitud->confirmacion_postulacion !== 0) {
                throw ValidationException::withMessages([
                    'decision' => 'Esta postulación ya fue resuelta y no puede procesarse nuevamente.',
                ]);
            }

            if ($datos['decision'] === 'aprobar') {
                if (($curso->estado_ejecucion ?? 'programada') !== 'programada') {
                    throw ValidationException::withMessages(['decision' => 'Solo se pueden aprobar postulaciones de capacitaciones programadas.']);
                }
                $aprobadas = Postulacion::where('id_capacitacion', $curso->id)
                    ->where('confirmacion_postulacion', 1)->count();
                if ($aprobadas >= (int) $curso->cantidad_cupos) {
                    throw ValidationException::withMessages([
                        'decision' => 'No quedan cupos disponibles para aprobar esta postulación.',
                    ]);
                }
            }

            $solicitud->update([
                'confirmacion_postulacion' => $datos['decision'] === 'aprobar' ? 1 : 2,
                'observacion_resolucion' => trim($datos['observacion'] ?? '') ?: null,
                'resuelto_por' => auth()->id(),
                'fecha_resolucion' => now(),
            ]);
            return $solicitud->load('funcionario', 'capacitacion');
        }, 3);

        if ($solicitudResuelta->funcionario) {
            $estado = $datos['decision'] === 'aprobar' ? 'aprobada' : 'rechazada';
            $texto = 'Tu postulación a «'.$solicitudResuelta->capacitacion->nombre_capacitacion.'» fue '.$estado.'.';
            if ($estado === 'rechazada') {
                $texto .= ' Motivo: '.$solicitudResuelta->observacion_resolucion;
            }
            $solicitudResuelta->funcionario->notify(new AvisoCapacitacion(
                'Postulación '.$estado, $texto, $solicitudResuelta->id_capacitacion
            ));
        }

        return redirect()->back()->with('success', 'Postulación ' .
            ($datos['decision'] === 'aprobar' ? 'aprobada' : 'rechazada') . ' correctamente.');
    }
}
