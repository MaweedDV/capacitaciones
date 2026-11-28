<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Capacitacion;
use App\Models\Postulacion;
use App\Notifications\AvisoCapacitacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ResultadosCapacitacionesController extends Controller
{
    public function index()
    {
        $capacitaciones = Capacitacion::withCount(['postulaciones as participantes_aprobados' => fn ($q) => $q->where('confirmacion_postulacion', 1),
            'postulaciones as resultados_registrados' => fn ($q) => $q->where('confirmacion_postulacion', 1)->where('resultado_capacitacion', '!=', 'pendiente')])
            ->whereIn('estado_ejecucion', ['en_ejecucion', 'finalizada', 'cancelada'])
            ->orderByDesc('fecha_inicio')->paginate(20);
        return view('backend.sections.resultados.index', compact('capacitaciones'));
    }

    public function participantes(Capacitacion $capacitacion)
    {
        $postulaciones = $capacitacion->postulaciones()->with(['funcionario', 'responsableResultado'])
            ->where('confirmacion_postulacion', 1)->orderBy('id')->get();
        return view('backend.sections.resultados.participantes', compact('capacitacion', 'postulaciones'));
    }

    public function guardar(Request $request, Capacitacion $capacitacion, Postulacion $postulacion)
    {
        $datos = $request->validate([
            'estado_asistencia' => ['required', Rule::in(['sin_registrar', 'asistio', 'no_asistio'])],
            'resultado_capacitacion' => ['required', Rule::in(['pendiente', 'aprobado', 'reprobado', 'no_completo'])],
            'observacion_resultado' => ['nullable', 'string', 'max:2000'],
            'certificado' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'eliminar_certificado' => ['nullable', 'boolean'],
        ]);

        // Los documentos se guardan de forma privada y nunca se exponen con storage:link.
        $nuevo = null;
        if ($request->hasFile('certificado')) {
            $nuevo = $request->file('certificado')->store('certificados-capacitaciones', 'local');
        }

        try {
            [$funcionario, $anterior] = DB::transaction(function () use ($capacitacion, $postulacion, $datos, $nuevo) {
                $curso = Capacitacion::whereKey($capacitacion->id)->lockForUpdate()->firstOrFail();
                $registro = Postulacion::whereKey($postulacion->id)->lockForUpdate()->firstOrFail();
                if ((int) $registro->id_capacitacion !== (int) $curso->id || (int) $registro->confirmacion_postulacion !== 1) {
                    throw ValidationException::withMessages(['resultado_capacitacion' => 'Solo se registran resultados de funcionarios aprobados para esta capacitación.']);
                }
                if (!in_array($curso->estado_ejecucion, ['en_ejecucion', 'finalizada'], true)) {
                    throw ValidationException::withMessages(['resultado_capacitacion' => 'La capacitación debe estar en ejecución o finalizada.']);
                }
                if ($curso->estado_ejecucion !== 'finalizada' && $datos['resultado_capacitacion'] !== 'pendiente') {
                    throw ValidationException::withMessages(['resultado_capacitacion' => 'Solo se puede definir un resultado cuando la capacitación esté finalizada.']);
                }
                if ($datos['resultado_capacitacion'] === 'aprobado' && $datos['estado_asistencia'] !== 'asistio') {
                    throw ValidationException::withMessages(['estado_asistencia' => 'Para aprobar una capacitación debe registrar asistencia.']);
                }
                if ($datos['resultado_capacitacion'] === 'reprobado' && $datos['estado_asistencia'] !== 'asistio') {
                    throw ValidationException::withMessages(['estado_asistencia' => 'Para registrar reprobación debe indicar que el funcionario asistió.']);
                }
                if ($datos['estado_asistencia'] === 'no_asistio' && !in_array($datos['resultado_capacitacion'], ['pendiente', 'no_completo'], true)) {
                    throw ValidationException::withMessages(['resultado_capacitacion' => 'Una persona que no asistió no puede figurar aprobada ni reprobada.']);
                }
                if ($nuevo && ($curso->estado_ejecucion !== 'finalizada' || $datos['resultado_capacitacion'] !== 'aprobado')) {
                    throw ValidationException::withMessages(['certificado' => 'Solo se adjuntan certificados a capacitaciones finalizadas y aprobadas.']);
                }
                if ($datos['resultado_capacitacion'] !== 'aprobado' && $registro->certificado_pdf && !$nuevo && empty($datos['eliminar_certificado'])) {
                    throw ValidationException::withMessages(['certificado' => 'Elimine el certificado antes de cambiar el resultado a uno distinto de aprobado.']);
                }
                $anterior = $registro->certificado_pdf;
                $registro->update([
                    'estado_asistencia' => $datos['estado_asistencia'],
                    'resultado_capacitacion' => $datos['resultado_capacitacion'],
                    'observacion_resultado' => trim($datos['observacion_resultado'] ?? '') ?: null,
                    'certificado_pdf' => $nuevo ?: (empty($datos['eliminar_certificado']) ? $anterior : null),
                    'fecha_registro_resultado' => now(),
                    'resultado_registrado_por' => auth()->id(),
                ]);
                return [$registro->funcionario, $anterior];
            }, 3);
        } catch (\Throwable $e) {
            if ($nuevo) Storage::disk('local')->delete($nuevo);
            throw $e;
        }
        if ($anterior && ($nuevo || !empty($datos['eliminar_certificado']))) Storage::disk('local')->delete($anterior);
        if ($funcionario) {
            $funcionario->notify(new AvisoCapacitacion('Registro de participación',
                'Se actualizó tu asistencia o resultado en «'.$capacitacion->nombre_capacitacion.'». Puedes revisarlo en Capacitaciones realizadas.', $capacitacion->id));
        }
        return back()->with('success', 'Asistencia y resultado guardados correctamente.');
    }

    public function exportar(Capacitacion $capacitacion)
    {
        $postulaciones = $capacitacion->postulaciones()->with('funcionario')
            ->where('confirmacion_postulacion', 1)->orderBy('id')->get();

        return response()->streamDownload(function () use ($postulaciones, $capacitacion) {
            $salida = fopen('php://output', 'w');
            // BOM UTF-8 para compatibilidad con Excel en Windows.
            fwrite($salida, "\xEF\xBB\xBF");
            fputcsv($salida, ['Capacitación', 'RUT', 'Funcionario', 'Correo', 'Asistencia', 'Resultado', 'Observaciones', 'Fecha registro'], ';');
            foreach ($postulaciones as $registro) {
                $limpiar = static function ($valor) {
                    $valor = (string) ($valor ?? '');
                    // Evita la ejecución de fórmulas al abrir el CSV con Excel.
                    return preg_match('/^[\s]*[=+@\-]/u', $valor) ? "'".$valor : $valor;
                };
                fputcsv($salida, array_map($limpiar, [
                    $capacitacion->nombre_capacitacion,
                    $registro->funcionario->rut ?? '',
                    trim(($registro->funcionario->nombre ?? '').' '.($registro->funcionario->apellido_paterno ?? '').' '.($registro->funcionario->apellido_materno ?? '')),
                    $registro->funcionario->email ?? '',
                    ['sin_registrar'=>'Sin registrar', 'asistio'=>'Asistió', 'no_asistio'=>'No asistió'][$registro->estado_asistencia] ?? 'Sin registrar',
                    ['pendiente'=>'Pendiente', 'aprobado'=>'Aprobado', 'reprobado'=>'Reprobado', 'no_completo'=>'No completó'][$registro->resultado_capacitacion] ?? 'Pendiente',
                    $registro->observacion_resultado,
                    optional($registro->fecha_registro_resultado)->format('d/m/Y H:i'),
                ]), ';');
            }
            fclose($salida);
        }, 'participacion-capacitacion-'.$capacitacion->id.'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function certificado(Postulacion $postulacion)
    {
        $esAdministrador = auth()->user()->role === 'admin';
        if (!$esAdministrador && (int) $postulacion->id_funcionario !== (int) auth()->id()) abort(403);
        if (!$esAdministrador && !$postulacion->evaluacion()->exists()) abort(403, 'Debe completar la evaluación antes de descargar su certificado.');
        if ((int) $postulacion->confirmacion_postulacion !== 1 || $postulacion->resultado_capacitacion !== 'aprobado' || !$postulacion->certificado_pdf ||
            !Storage::disk('local')->exists($postulacion->certificado_pdf)) abort(404);
        return Storage::disk('local')->download($postulacion->certificado_pdf,
            'certificado-capacitacion-'.$postulacion->id.'.pdf');
    }
}
