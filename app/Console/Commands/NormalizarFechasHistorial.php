<?php
namespace App\Console\Commands;

use App\Models\HistorialCurso;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class NormalizarFechasHistorial extends Command
{
    protected $signature = 'historial:normalizar-fechas {--aplicar : Guardar correcciones (por defecto solo muestra simulación)}';
    protected $description = 'Convierte fechas de Excel almacenadas en columnas originales a fechas SQL, sin eliminar registros';

    private function convertir(?string $valor): ?string
    {
        $valor = trim((string) $valor);
        if ($valor === '') return null;
        if (preg_match('/^\d+(?:\.\d+)?$/', $valor)) {
            $numero = (float) $valor;
            if ($numero < 20000 || $numero > 85000) return null;
            return CarbonImmutable::create(1899, 12, 30)->addDays((int) floor($numero))->toDateString();
        }
        foreach (['!Y-m-d', '!d/m/Y', '!d-m-Y'] as $formato) {
            $fecha = \DateTimeImmutable::createFromFormat($formato, $valor);
            if ($fecha && $fecha->format(substr($formato, 1)) === $valor) return $fecha->format('Y-m-d');
        }
        return null;
    }

    public function handle(): int
    {
        $aplicar = (bool) $this->option('aplicar');
        $this->info($aplicar ? 'Aplicando normalización de fechas...' : 'SIMULACIÓN: no se modificará la base de datos.');
        $reparables = 0; $ambiguas = 0; $coincidencias = 0; $diferencias = 0;
        HistorialCurso::query()->orderBy('id')->chunkById(200, function ($cursos) use ($aplicar, &$reparables, &$ambiguas, &$coincidencias, &$diferencias) {
            foreach ($cursos as $curso) {
                $cambios = [];
                foreach (['fecha_inicio' => 'fecha_inicio_original', 'fecha_termino' => 'fecha_termino_original'] as $campo => $original) {
                    $convertida = $this->convertir($curso->$original);
                    if ($convertida === null) { if (trim((string) $curso->$original) !== '') $ambiguas++; continue; }
                    $actual = $curso->$campo ? $curso->$campo->format('Y-m-d') : null;
                    if ($actual === null) { $cambios[$campo] = $convertida; $reparables++; }
                    elseif ($actual !== $convertida) {
                        $diferencias++;
                        $this->warn("Curso {$curso->id}: {$campo} = {$actual}, pero Excel {$curso->$original} = {$convertida}. No se sobrescribe.");
                    } else $coincidencias++;
                }
                if ($cambios) {
                    $this->line("Curso {$curso->id}: " . json_encode($cambios, JSON_UNESCAPED_UNICODE));
                    if ($aplicar) DB::table('historial_cursos')->where('id', $curso->id)->update($cambios);
                }
            }
        });
        $this->info("Fechas por completar: {$reparables}; ya correctas: {$coincidencias}; originales no reconocidos: {$ambiguas}; diferencias para revisión: {$diferencias}.");
        if (!$aplicar) $this->comment('Para aplicar únicamente las fechas vacías recuperables: php artisan historial:normalizar-fechas --aplicar');
        return self::SUCCESS;
    }
}
