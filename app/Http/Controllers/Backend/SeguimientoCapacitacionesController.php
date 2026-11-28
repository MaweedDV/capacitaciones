<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Capacitacion;
use App\Models\Postulacion;
use App\Notifications\AvisoCapacitacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SeguimientoCapacitacionesController extends Controller
{
    public function actualizar(Request $request, Capacitacion $capacitacion)
    {
        $datos = $request->validate([
            'estado_ejecucion' => ['required', 'in:programada,en_ejecucion,finalizada,cancelada'],
            'observacion_seguimiento' => ['nullable', 'string', 'max:2000'],
        ]);

        $resultado = DB::transaction(function () use ($capacitacion, $datos) {
            $curso = Capacitacion::whereKey($capacitacion->id)->lockForUpdate()->firstOrFail();
            $anterior = $curso->estado_ejecucion ?? 'programada';
            $nuevo = $datos['estado_ejecucion'];
            if ($nuevo === 'cancelada' && trim($datos['observacion_seguimiento'] ?? '') === '') {
                throw ValidationException::withMessages(['observacion_seguimiento' => 'Debe indicar el motivo de cancelación.']);
            }
            if ($anterior === 'cancelada' && $nuevo !== 'cancelada') {
                throw ValidationException::withMessages(['estado_ejecucion' => 'Una capacitación cancelada no se puede reactivar desde este formulario.']);
            }
            if ($anterior === 'finalizada' && $nuevo !== 'finalizada') {
                throw ValidationException::withMessages(['estado_ejecucion' => 'Una capacitación finalizada no se puede reabrir desde este formulario.']);
            }
            if ($anterior === 'en_ejecucion' && $nuevo === 'programada') {
                throw ValidationException::withMessages(['estado_ejecucion' => 'Una capacitación en ejecución no puede volver a programada.']);
            }
            $curso->update([
                'estado_ejecucion' => $nuevo,
                'observacion_seguimiento' => trim($datos['observacion_seguimiento'] ?? '') ?: null,
                'fecha_actualizacion_estado' => now(),
                'estado_actualizado_por' => auth()->id(),
            ]);
            $destinatarios = $anterior !== $nuevo
                ? Postulacion::with('funcionario')->where('id_capacitacion', $curso->id)
                    ->where('confirmacion_postulacion', 1)->get()->pluck('funcionario')->filter()->unique('id')->values()
                : collect();
            return [$curso, $destinatarios, $anterior !== $nuevo];
        }, 3);

        [$curso, $destinatarios, $cambioEstado] = $resultado;
        if ($cambioEstado) {
            $nombres = ['programada' => 'programada', 'en_ejecucion' => 'en ejecución', 'finalizada' => 'finalizada', 'cancelada' => 'cancelada'];
            $mensaje = 'La capacitación «'.$curso->nombre_capacitacion.'» está '.$nombres[$curso->estado_ejecucion].'.';
            if ($curso->observacion_seguimiento) $mensaje .= ' Observación: '.$curso->observacion_seguimiento;
            foreach ($destinatarios as $funcionario) {
                $funcionario->notify(new AvisoCapacitacion('Actualización de capacitación', $mensaje, $curso->id));
            }
        }
        return back()->with('success', 'Estado de capacitación actualizado correctamente.');
    }
}
