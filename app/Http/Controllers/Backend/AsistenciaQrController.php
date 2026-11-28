<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Capacitacion;
use App\Models\Postulacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AsistenciaQrController extends Controller
{
    public function mostrar(Capacitacion $capacitacion)
    {
        // El identificador del QR es aleatorio y específico de cada curso.
        if (!$capacitacion->asistencia_qr_token) {
            DB::transaction(function () use ($capacitacion) {
                $curso = Capacitacion::whereKey($capacitacion->id)->lockForUpdate()->firstOrFail();
                if (!$curso->asistencia_qr_token) {
                    $curso->asistencia_qr_token = (string) Str::uuid();
                    $curso->save();
                }
            });
            $capacitacion->refresh();
        }
        $url = route('asistencia.qr.acceso', ['capacitacion' => $capacitacion->id, 'token' => $capacitacion->asistencia_qr_token]);
        return view('backend.sections.capacitaciones.qr', compact('capacitacion', 'url'));
    }

    public function renovar(Capacitacion $capacitacion)
    {
        $capacitacion->update(['asistencia_qr_token' => (string) Str::uuid()]);
        return redirect()->route('admin.capacitaciones.qr', $capacitacion)->with('success', 'El QR anterior quedó invalidado.');
    }

    private function revisar(Capacitacion $capacitacion, string $token): Postulacion
    {
        abort_unless($capacitacion->asistencia_qr_token && hash_equals($capacitacion->asistencia_qr_token, $token), 404);
        $registro = Postulacion::where('id_capacitacion', $capacitacion->id)
            ->where('id_funcionario', auth()->id())
            ->where('confirmacion_postulacion', 1)->first();
        if (!$registro) {
            throw ValidationException::withMessages(['asistencia' => 'No tiene una postulación aprobada para esta capacitación.']);
        }
        return $registro;
    }

    private function estaHabilitada(Capacitacion $curso): bool
    {
        return $curso->estado_ejecucion === 'en_ejecucion'
            && ($curso->tipo_fechas === 'individuales'
                ? in_array(now()->toDateString(), $curso->fechas_individuales ?? [], true)
                : (now()->toDateString() >= $curso->fecha_inicio && now()->toDateString() <= $curso->fecha_termino));
    }

    public function confirmar(Capacitacion $capacitacion, string $token)
    {
        $postulacion = $this->revisar($capacitacion, $token);
        $habilitada = $this->estaHabilitada($capacitacion);
        return view('backendFuncionario.section.capacitacion.registrarAsistenciaQr', compact('capacitacion', 'postulacion', 'token', 'habilitada'));
    }

    public function registrar(Request $request, Capacitacion $capacitacion, string $token)
    {
        $this->revisar($capacitacion, $token);
        $resultado = DB::transaction(function () use ($capacitacion, $token) {
            $curso = Capacitacion::whereKey($capacitacion->id)->lockForUpdate()->firstOrFail();
            abort_unless($curso->asistencia_qr_token && hash_equals($curso->asistencia_qr_token, $token), 404);
            $registro = Postulacion::where('id_capacitacion', $curso->id)
                ->where('id_funcionario', auth()->id())
                ->where('confirmacion_postulacion', 1)->lockForUpdate()->firstOrFail();
            if ($registro->estado_asistencia === 'asistio') return 'ya';
            if ($registro->estado_asistencia === 'no_asistio') {
                throw ValidationException::withMessages(['asistencia' => 'La administración registró una ausencia. Solicite la corrección al encargado.']);
            }
            if (!$this->estaHabilitada($curso)) {
                throw ValidationException::withMessages(['asistencia' => 'El registro QR solo está disponible durante las fechas del curso y mientras esté en ejecución.']);
            }
            $registro->update(['estado_asistencia' => 'asistio', 'fecha_asistencia_qr' => now()]);
            return 'registrado';
        }, 3);
        return redirect()->route('asistencia.qr.acceso', [$capacitacion, $token])
            ->with('success', $resultado === 'ya' ? 'Su asistencia ya estaba registrada.' : 'Asistencia registrada correctamente.');
    }
}
