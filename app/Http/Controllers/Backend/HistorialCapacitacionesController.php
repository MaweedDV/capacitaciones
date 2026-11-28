<?php
namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\HistorialCurso;
use App\Models\HistorialParticipacion;
use App\Models\HistorialCursoCambio;
use App\Models\User;
use App\Services\LectorConsolidadoXlsx;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class HistorialCapacitacionesController extends Controller
{
    public function index(Request $request)
    {
        // Los filtros se aplican en SQL antes de paginar; no se carga el historial completo.
        $filtro = in_array($request->query('filtro'), ['todos', 'fechas', 'pendientes', 'revisados'], true)
            ? $request->query('filtro') : 'todos';
        $busqueda = trim((string) $request->query('buscar', ''));
        $busqueda = mb_substr($busqueda, 0, 150);
        $porPagina = (int) $request->query('por_pagina', 25);
        if (!in_array($porPagina, [10, 25, 50, 100], true)) $porPagina = 25;
        $orden = in_array($request->query('orden'), ['recientes', 'antiguos', 'nombre'], true)
            ? $request->query('orden') : 'recientes';
        $anio = (string) $request->query('anio', '');
        if ($anio !== '' && !preg_match('/^(19|20)\d{2}$/', $anio)) $anio = '';

        $consulta = HistorialCurso::query()->withCount('participantes');
        if ($filtro === 'fechas') {
            $consulta->where(fn ($q) => $q->whereNull('fecha_inicio')->orWhereNull('fecha_termino'));
        } elseif ($filtro === 'pendientes') {
            $consulta->where('estado_revision', 'pendiente');
        } elseif ($filtro === 'revisados') {
            $consulta->where('estado_revision', 'revisado');
        }
        if ($anio !== '') {
            $consulta->whereYear('fecha_inicio', (int) $anio);
        }
        if ($busqueda !== '') {
            $consulta->where(function ($q) use ($busqueda) {
                $q->where('nombre', 'like', '%'.$busqueda.'%')
                    ->orWhere('institucion', 'like', '%'.$busqueda.'%')
                    ->orWhere('ciudad', 'like', '%'.$busqueda.'%')
                    ->orWhereHas('participantes', function ($participantes) use ($busqueda) {
                        $participantes->where('nombre_funcionario', 'like', '%'.$busqueda.'%')
                            ->orWhere('rut', 'like', '%'.$busqueda.'%');
                    });
            });
        }
        if ($orden === 'nombre') {
            $consulta->orderBy('nombre')->orderBy('id');
        } elseif ($orden === 'antiguos') {
            $consulta->orderByRaw('fecha_inicio IS NULL ASC')
                ->orderBy('fecha_inicio')->orderBy('id');
        } else {
            $consulta->orderByRaw('fecha_inicio IS NULL DESC')
                ->orderByDesc('fecha_inicio')->orderByDesc('id');
        }
        $cursos = $consulta->paginate($porPagina)->withQueryString();
        $sinFechas = HistorialCurso::query()->where(fn ($q) => $q->whereNull('fecha_inicio')->orWhereNull('fecha_termino'))->count();
        $anios = HistorialCurso::query()->whereNotNull('fecha_inicio')
            ->selectRaw('YEAR(fecha_inicio) AS anio')->distinct()->orderByDesc('anio')
            ->pluck('anio');
        return view('backend.sections.historial.index', compact(
            'cursos', 'sinFechas', 'filtro', 'busqueda', 'porPagina', 'orden', 'anio', 'anios'
        ));
    }

    private function normalizar(?string $cadena): string
    {
        return mb_strtolower(preg_replace('/\s+/u', ' ', trim((string) $cadena)), 'UTF-8');
    }

    private function fecha(?string $valor): ?string
    {
        $valor = trim((string)$valor);
        if ($valor === '') return null;
        if (preg_match('/^\d+(\.\d+)?$/', $valor)) {
            $numero = (float)$valor;
            if ($numero < 20000 || $numero > 85000) return null;
            return CarbonImmutable::create(1899, 12, 30)->addDays((int)floor($numero))->toDateString();
        }
        foreach (['!Y-m-d', '!d/m/Y', '!d-m-Y'] as $formato) {
            $fecha = \DateTimeImmutable::createFromFormat($formato, $valor);
            if ($fecha && $fecha->format(substr($formato, 1)) === $valor) return $fecha->format('Y-m-d');
        }
        // Fechas ambiguas (p.ej. «11, 12 y 13 de ...») se conservan como texto.
        return null;
    }

    private function numero($valor): ?float
    {
        $valor = str_replace(['$', ' '], '', trim((string)$valor));
        if ($valor === '') return null;
        if (!is_numeric($valor)) return null;
        return max(0, (float)$valor);
    }

    public function importar(Request $request, LectorConsolidadoXlsx $lector)
    {
        $request->validate(['archivo' => ['required', 'file', 'mimes:xlsx', 'max:10240']]);
        try {
            $filas = $lector->leer($request->file('archivo')->getRealPath());
        } catch (\RuntimeException $e) {
            throw ValidationException::withMessages(['archivo' => $e->getMessage()]);
        }
        $usuarios = User::all(['id','rut'])->mapWithKeys(fn ($u) => [preg_replace('/[^0-9k]/i', '', mb_strtolower($u->rut)) => $u->id]);
        $creados = 0; $participantes = 0; $omitidos = 0; $fechasPendientes = 0;
        // La importación es idempotente: no crea cursos o participaciones duplicadas.
        foreach (array_chunk($filas, 150, true) as $bloque) {
            DB::transaction(function () use ($bloque, $usuarios, &$creados, &$participantes, &$omitidos, &$fechasPendientes) {
                foreach ($bloque as $fila => $r) {
                    if (empty($r[0]) || empty($r[5]) || empty($r[6])) { $omitidos++; continue; }
                    $rut = preg_replace('/[^0-9k]/i', '', mb_strtolower((string)$r[6]));
                    if (strlen($rut) < 7) { $omitidos++; continue; }
                    // El término puede tener errores de transcripción entre participantes.
                    // Identificamos la misma edición por nombre, inicio, ciudad e institución.
                    $clave = hash('sha256', implode('|', [$this->normalizar($r[0]), $this->normalizar($r[1]), $this->normalizar($r[4]), $this->normalizar($r[18])]));
                    // Compatibilidad con claves de importaciones anteriores a esta corrección.
                    $claveAnterior = hash('sha256', implode('|', [$this->normalizar($r[0]), $this->normalizar($r[1]), $this->normalizar($r[2]), $this->normalizar($r[4]), $this->normalizar($r[18])]));
                    $cursoExistente = HistorialCurso::where('clave_importacion', $clave)->first()
                        ?? HistorialCurso::where('clave_importacion', $claveAnterior)->first();
                    $curso = $cursoExistente ?? HistorialCurso::firstOrCreate(['clave_importacion' => $clave], [
                        'nombre' => $r[0], 'tipo' => $r[3], 'ciudad' => $r[4], 'institucion' => $r[18],
                        'fecha_inicio' => $this->fecha($r[1]), 'fecha_termino' => $this->fecha($r[2]),
                        'fecha_inicio_original' => $r[1], 'fecha_termino_original' => $r[2],
                        'horas_pedagogicas' => $this->numero($r[15]),
                        'valor_por_persona' => $this->numero($r[16]), 'valor_total' => $this->numero($r[17]),
                    ]);
                    // Preservar divergencias de término sin generar una segunda edición.
                    if (!$curso->wasRecentlyCreated && $this->normalizar($curso->fecha_termino_original) !== $this->normalizar($r[2])) {
                        $nota = 'Fechas de término distintas en Excel; revisar fila ' . $fila . ': ' . (string) $r[2];
                        if (!str_contains((string) $curso->observaciones, $nota)) {
                            $curso->observaciones = trim((string) $curso->observaciones . "\n" . $nota);
                            $curso->save();
                        }
                    }
                    if ($curso->wasRecentlyCreated) {
                        $creados++;
                        if (!$curso->fecha_inicio || !$curso->fecha_termino) $fechasPendientes++;
                    }
                    $registro = HistorialParticipacion::firstOrCreate([
                        'historial_curso_id' => $curso->id, 'rut_normalizado' => $rut,
                    ], [
                        'user_id' => $usuarios[$rut] ?? null, 'rut' => $r[6], 'nombre_funcionario' => $r[5],
                        'sexo' => $r[7], 'tipo_contrato' => $r[8], 'escalafon' => $r[9],
                        'direccion' => $r[10], 'certificado_original' => $r[11],
                        'asistio_original' => $r[12], 'numero_funcionarios_original' => $r[13],
                        'mes_original' => $r[14], 'fila_origen' => $fila,
                    ]);
                    if ($registro->wasRecentlyCreated) $participantes++;
                    else $omitidos++;
                }
            }, 3);
        }
        return redirect()->route('historial.index')->with('success', "Importación terminada: {$creados} cursos nuevos, {$participantes} participaciones nuevas, {$omitidos} filas omitidas/repetidas, {$fechasPendientes} cursos con fechas por revisar.");
    }

    public function editar(HistorialCurso $curso)
    {
        $curso->load(['cambios' => fn ($q) => $q->with('usuario')->latest()->limit(20)]);
        return view('backend.sections.historial.editar', compact('curso'));
    }

    public function actualizar(Request $request, HistorialCurso $curso)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:500'],
            'tipo' => ['nullable', 'string', 'max:100'],
            'ciudad' => ['nullable', 'string', 'max:150'],
            'institucion' => ['nullable', 'string', 'max:250'],
            'fecha_inicio' => ['nullable', 'date_format:Y-m-d'],
            'fecha_termino' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:fecha_inicio'],
            'horas_pedagogicas' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'valor_por_persona' => ['nullable', 'numeric', 'min:0'],
            'valor_total' => ['nullable', 'numeric', 'min:0'],
            'observaciones' => ['nullable', 'string', 'max:15000'],
            'estado_revision' => ['required', 'in:pendiente,revisado'],
            'tipo_fechas' => ['required', 'in:corridos,individuales'],
            'jornadas' => ['nullable', 'array', 'max:100'],
            'jornadas.*' => ['required', 'date_format:Y-m-d', 'distinct'],
            'motivo_cambio' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'motivo_cambio.required' => 'Indique el motivo de la modificación para mantener la trazabilidad.',
        ]);

        if ($datos['tipo_fechas'] === 'individuales') {
            $jornadas = collect($datos['jornadas'] ?? [])->filter()->unique()->sort()->values()->all();
            if (count($jornadas) === 0) {
                throw ValidationException::withMessages(['jornadas' => 'Seleccione al menos una jornada.']);
            }
            $datos['jornadas'] = $jornadas;
            $datos['fecha_inicio'] = $jornadas[0];
            $datos['fecha_termino'] = end($jornadas);
        } else {
            if (empty($datos['fecha_inicio']) || empty($datos['fecha_termino'])) {
                throw ValidationException::withMessages(['fecha_inicio' => 'En días corridos indique fecha de inicio y término.']);
            }
            if ($datos['fecha_termino'] < $datos['fecha_inicio']) {
                throw ValidationException::withMessages(['fecha_termino' => 'La fecha de término no puede ser anterior al inicio.']);
            }
            $datos['jornadas'] = null;
        }
        unset($datos['tipo_fechas'], $datos['motivo_cambio']);

        DB::transaction(function () use ($curso, $datos, $request) {
            $curso = HistorialCurso::whereKey($curso->id)->lockForUpdate()->firstOrFail();
            $antes = $curso->only(array_keys($datos));
            $curso->fill($datos);
            $modificados = $curso->getDirty();
            if (!$modificados) return;
            $curso->save();
            $cambios = [];
            foreach ($modificados as $campo => $nuevo) {
                $anterior = $antes[$campo] ?? null;
                if ($anterior instanceof \DateTimeInterface) $anterior = $anterior->format('Y-m-d');
                $cambios[$campo] = ['antes' => $anterior, 'despues' => $nuevo];
            }
            $curso->cambios()->create([
                'user_id' => auth()->id(), 'accion' => 'actualizacion_curso',
                'cambios' => $cambios, 'motivo' => $request->input('motivo_cambio'),
            ]);
        });
        return redirect()->route('historial.ver', $curso)->with('success', 'Datos del curso actualizados y registrados en la bitácora.');
    }

    public function agregarParticipante(Request $request, HistorialCurso $curso)
    {
        $datos = $request->validate([
            'rut' => ['required','string','max:20'],
            'nombre_funcionario' => ['required','string','max:250'],
            'direccion' => ['nullable','string','max:150'],
            'asistio_original' => ['nullable','string','max:60'],
            'certificado_original' => ['nullable','string','max:60'],
            'motivo_cambio' => ['required','string','min:5','max:1000'],
        ]);
        $rut = mb_strtolower(preg_replace('/[^0-9k]/i', '', $datos['rut']));
        if (strlen($rut) < 7) {
            throw ValidationException::withMessages(['rut' => 'El RUT ingresado no es válido.']);
        }
        if ($curso->participantes()->where('rut_normalizado', $rut)->exists()) {
            throw ValidationException::withMessages(['rut' => 'Este funcionario ya está registrado en la capacitación.']);
        }
        $motivo = $datos['motivo_cambio']; unset($datos['motivo_cambio']);
        $datos['rut_normalizado'] = $rut;
        $usuario = User::whereRaw("LOWER(REPLACE(REPLACE(rut, '.', ''), '-', '')) = ?", [$rut])->first();
        $datos['user_id'] = $usuario?->id;
        DB::transaction(function () use ($curso, $datos, $motivo) {
            $participante = $curso->participantes()->create($datos);
            $curso->cambios()->create(['user_id'=>auth()->id(), 'accion'=>'agregar_participante',
                'cambios'=>['participante_id'=>$participante->id, 'datos'=>$datos], 'motivo'=>$motivo]);
        });
        return back()->with('success', 'Participante agregado al historial.');
    }

    public function actualizarParticipante(Request $request, HistorialCurso $curso, HistorialParticipacion $participante)
    {
        abort_unless($participante->historial_curso_id === $curso->id, 404);
        $datos = $request->validate([
            'nombre_funcionario' => ['required','string','max:250'],
            'direccion' => ['nullable','string','max:150'],
            'motivo_cambio' => ['required','string','min:5','max:1000'],
        ]);
        $motivo = $datos['motivo_cambio']; unset($datos['motivo_cambio']);
        DB::transaction(function () use ($curso, $participante, $datos, $motivo) {
            $participante->fill($datos);
            $diferencias = $participante->getDirty();
            if (!$diferencias) return;
            $cambios = [];
            foreach ($diferencias as $campo => $valor) {
                $cambios[$campo] = ['antes'=>$participante->getOriginal($campo), 'despues'=>$valor];
            }
            $participante->save();
            $curso->cambios()->create(['user_id'=>auth()->id(), 'accion'=>'actualizar_participante',
                'cambios'=>['participante_id'=>$participante->id, 'campos'=>$cambios], 'motivo'=>$motivo]);
        });
        return back()->with('success', 'Datos del participante actualizados.');
    }

    public function ver(HistorialCurso $curso)
    {
        $curso->load(['participantes' => fn ($q) => $q->orderBy('nombre_funcionario')]);
        return view('backend.sections.historial.ver', compact('curso'));
    }

    public function adjuntar(Request $request, HistorialCurso $curso)
    {
        $validados = $request->validate([
            'programa' => ['nullable','file','mimes:pdf','max:10240'],
            'detalle_cupos' => ['nullable','file','mimes:pdf','max:10240'],
            'decreto' => ['nullable','file','mimes:pdf','max:10240'],
        ]);
        $mapa = ['programa' => 'programa_pdf', 'detalle_cupos' => 'detalle_cupos_pdf', 'decreto' => 'decreto_pdf'];
        foreach ($mapa as $entrada => $campo) {
            if (!$request->hasFile($entrada)) continue;
            $ruta = $request->file($entrada)->store('historial-capacitaciones', 'local');
            $anterior = $curso->$campo;
            $curso->update([$campo => $ruta]);
            $curso->cambios()->create([
                'user_id' => auth()->id(), 'accion' => 'actualizar_documento',
                'cambios' => [$campo => ['antes' => $anterior ? 'Documento anterior' : 'Sin documento', 'despues' => 'PDF actualizado']],
                'motivo' => 'Documento reemplazado o incorporado desde la ficha del curso',
            ]);
            if ($anterior) Storage::disk('local')->delete($anterior);
        }
        return back()->with('success', 'Archivos del curso actualizados.');
    }

    public function documento(HistorialCurso $curso, string $tipo)
    {
        $campo = ['programa'=>'programa_pdf','detalle_cupos'=>'detalle_cupos_pdf','decreto'=>'decreto_pdf'][$tipo] ?? null;
        abort_unless($campo && $curso->$campo && Storage::disk('local')->exists($curso->$campo), 404);
        return Storage::disk('local')->response($curso->$campo, $tipo.'-'.$curso->id.'.pdf', [
            'Content-Type' => 'application/pdf', 'Content-Disposition' => 'inline', 'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
