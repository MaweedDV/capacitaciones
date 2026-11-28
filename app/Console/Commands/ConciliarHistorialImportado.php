<?php

namespace App\Console\Commands;

use App\Models\HistorialCurso;
use App\Models\HistorialParticipacion;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ConciliarHistorialImportado extends Command
{
    protected $signature = 'historial:conciliar-ejemplo {--aplicar : Ejecutar los cambios (por defecto, solo simular)}';
    protected $description = 'Concilia únicamente las filas 9-11 del consolidado auditado, comprobando las condiciones antes de modificar datos.';

    public function handle(): int
    {
        $filas = HistorialParticipacion::query()->whereIn('fila_origen', [9, 10, 11])->with('curso')->get();
        if ($filas->count() !== 3 || $filas->pluck('historial_curso_id')->unique()->count() !== 2) {
            $this->warn('No hay exactamente tres participaciones de las filas 9-11 distribuidas en dos cursos. No se modifica nada.');
            return self::FAILURE;
        }
        $cursos = $filas->pluck('curso')->unique('id')->values();
        $principal = $filas->firstWhere('fila_origen', 9)->curso;
        $duplicado = $cursos->first(fn ($curso) => $curso->id !== $principal->id);
        $normalizar = static fn ($v) => mb_strtolower(preg_replace('/\s+/u', ' ', trim((string) $v)), 'UTF-8');
        foreach (['nombre', 'fecha_inicio_original', 'ciudad', 'institucion'] as $campo) {
            if ($normalizar($principal->$campo) !== $normalizar($duplicado->$campo)) {
                $this->error("Los cursos no coinciden en {$campo}. No se modifica nada.");
                return self::FAILURE;
            }
        }
        if ($filas->firstWhere('fila_origen', 10)->historial_curso_id !== $duplicado->id
            || $filas->firstWhere('fila_origen', 11)->historial_curso_id !== $principal->id) {
            $this->error('Las filas no siguen la distribución esperada. No se modifica nada.');
            return self::FAILURE;
        }
        if ($duplicado->participantes()->count() !== 1 || $principal->participantes()->count() !== 2
            || $duplicado->programa_pdf || $duplicado->detalle_cupos_pdf || $duplicado->decreto_pdf
            || $duplicado->observaciones || $principal->horas_pedagogicas !== $duplicado->horas_pedagogicas) {
            $this->error('Existen otros participantes, documentos o diferencias adicionales. Requiere revisión manual.');
            return self::FAILURE;
        }
        $this->info("Curso principal #{$principal->id}: 2 participantes. Curso duplicado #{$duplicado->id}: 1 participante.");
        if (!$this->option('aplicar')) {
            $this->info('Simulación: ejecuta el mismo comando con --aplicar para trasladar el participante y eliminar el duplicado.');
            return self::SUCCESS;
        }
        DB::transaction(function () use ($principal, $duplicado, $filas) {
            // El bloqueo permite confirmar que nada cambió desde la inspección previa.
            HistorialCurso::whereKey($principal->id)->lockForUpdate()->firstOrFail();
            HistorialCurso::whereKey($duplicado->id)->lockForUpdate()->firstOrFail();
            $participacion = HistorialParticipacion::whereKey($filas->firstWhere('fila_origen', 10)->id)->lockForUpdate()->firstOrFail();
            $participacion->historial_curso_id = $principal->id;
            $participacion->save();
            $nota = 'Fila Excel 10: fecha de término original distinta (' . $duplicado->fecha_termino_original . '). Revisar en fuente.';
            // Adoptar la nueva clave para impedir que el reimportador recree el curso.
            $normalizar = static fn ($v) => mb_strtolower(preg_replace('/\s+/u', ' ', trim((string) $v)), 'UTF-8');
            $principal->clave_importacion = hash('sha256', implode('|', [
                $normalizar($principal->nombre), $normalizar($principal->fecha_inicio_original),
                $normalizar($principal->ciudad), $normalizar($principal->institucion),
            ]));
            $principal->observaciones = trim((string) $principal->observaciones . "\n" . $nota);
            $principal->save();
            $duplicado->delete();
        });
        $this->info('Conciliación terminada: 1 curso con 3 participantes. La fecha discordante queda documentada.');
        return self::SUCCESS;
    }
}
