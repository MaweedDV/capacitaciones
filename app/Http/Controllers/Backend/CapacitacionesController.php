<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Capacitacion;
use App\Models\Empresa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CapacitacionesController extends Controller
{
    public function index()
    {
        $capacitaciones = Capacitacion::withCount('postulaciones')->orderByDesc('created_at')->get();
        return view('backend.sections.capacitaciones.index', ['capacitaciones' => $capacitaciones, 'empresas' => Empresa::where('estado', 1)->orderBy('nombre_empresa')->get()]);
    }

    private function validar(Request $request): array
    {
        $v = $request->validate([
            'nombreCapacitacion' => ['required', 'string', 'max:100'],
            'lugarRealizacion' => ['required', 'string', 'max:100'],
            'tipoFechas' => ['required', Rule::in(['corridos', 'individuales'])],
            'fechaInicio' => ['required_if:tipoFechas,corridos', 'nullable', 'date'],
            'fechaTermino' => ['required_if:tipoFechas,corridos', 'nullable', 'date', 'after_or_equal:fechaInicio'],
            'fechasIndividuales' => ['required_if:tipoFechas,individuales', 'nullable', 'array', 'min:1', 'max:90'],
            'fechasIndividuales.*' => ['required_if:tipoFechas,individuales', 'date_format:Y-m-d', 'distinct'],
            'cantidadDias' => ['nullable', 'integer', 'min:1'],
            'cantidadHoras' => ['required', 'integer', 'min:1'],
            'horario' => ['required', Rule::in([1, 2, 3])],
            'empresaCapacitante' => ['required', 'integer', 'exists:empresa,id'],
            'cantidadCupos' => ['required', 'integer', 'min:1'],
            'costoInscripcion' => ['required', 'integer', 'min:0'],
            'adjuntoPrograma' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'adjuntoDetalleCupos' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'adjuntoDecretoTramitado' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'modalidadRealizacion' => ['required', Rule::in([1, 2])],
            'ciudadRealizacion' => ['required_if:modalidadRealizacion,1', 'nullable', 'integer', Rule::in([1, 2])],
            'observaciones' => ['nullable', 'string', 'max:500'],
            'fechaInicioPostulacion' => ['required', 'date_format:Y-m-d\TH:i', 'before_or_equal:fechaFinPostulacion'],
            'fechaFinPostulacion' => ['required', 'date_format:Y-m-d\TH:i', 'after_or_equal:fechaInicioPostulacion'],
        ]);

        if ($v['tipoFechas'] === 'individuales') {
            $fechas = $v['fechasIndividuales'];
            sort($fechas, SORT_STRING);
            $v['fechaInicio'] = $fechas[0];
            $v['fechaTermino'] = end($fechas);
            $v['cantidadDias'] = count($fechas);
            $v['fechasIndividuales'] = $fechas;
        } else {
            $v['fechasIndividuales'] = null;
            $v['cantidadDias'] = \Carbon\Carbon::parse($v['fechaInicio'])->diffInDays(\Carbon\Carbon::parse($v['fechaTermino'])) + 1;
        }
        // Como el horario de realización no tiene una hora exacta de inicio,
        // se permite postular hasta cualquier hora del día de inicio del curso.
        if (\Carbon\Carbon::parse($v['fechaFinPostulacion'])->toDateString() > $v['fechaInicio']) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'fechaFinPostulacion' => 'La postulación debe cerrar como máximo el día de inicio de la capacitación.',
            ]);
        }
        return $v;
    }

    private function datos(Request $request, array $v): array
    {
        return [
            'nombre_capacitacion' => $v['nombreCapacitacion'],
            'lugar_realizacion' => $v['lugarRealizacion'],
            'fecha_inicio' => $v['fechaInicio'],
            'fecha_termino' => $v['fechaTermino'],
            'tipo_fechas' => $v['tipoFechas'],
            'fechas_individuales' => $v['fechasIndividuales'],
            'cantidad_dias' => $v['cantidadDias'],
            'cantidad_horas' => $v['cantidadHoras'],
            'horario' => $v['horario'],
            'id_empresa' => $v['empresaCapacitante'],
            'cantidad_cupos' => $v['cantidadCupos'],
            'costo_inscripcion' => $v['costoInscripcion'],
            'modalidad' => $v['modalidadRealizacion'],
            'id_ciudad' => (int) $v['modalidadRealizacion'] === 2 ? 0 : $v['ciudadRealizacion'],
            'observaciones' => $v['observaciones'] ?? null,
            'fecha_inicio_postulacion' => \Carbon\Carbon::parse($v['fechaInicioPostulacion']),
            'fecha_fin_postulacion' => \Carbon\Carbon::parse($v['fechaFinPostulacion']),
        ];
    }

    private function adjuntar(Request $request, Capacitacion $capacitacion): void
    {
        foreach (['adjuntoPrograma' => 'programa_pdf', 'adjuntoDetalleCupos' => 'detalle_cupos_pdf', 'adjuntoDecretoTramitado' => 'decreto_pdf'] as $input => $campo) {
            if ($request->hasFile($input)) {
                $nuevo = $request->file($input)->store('capacitaciones', 'local');
                $anterior = $capacitacion->$campo;
                $capacitacion->$campo = $nuevo;
                $capacitacion->save();
                if ($anterior) {
                    // Archivos anteriores pueden estar en disco público (etapas previas).
                    foreach (['local', 'public'] as $disco) {
                        if (Storage::disk($disco)->exists($anterior)) Storage::disk($disco)->delete($anterior);
                    }
                }
            }
        }
    }

    public function store(Request $request)
    {
        $v = $this->validar($request);
        $capacitacion = Capacitacion::create($this->datos($request, $v));
        $this->adjuntar($request, $capacitacion);
        return redirect()->route('capacitaciones.index')->with('success', 'Capacitación registrada correctamente.');
    }

    public function edit(string $id)
    {
        $capacitacion = Capacitacion::findOrFail($id);
        return view('backend.sections.capacitaciones.edit', ['capacitacion' => $capacitacion, 'empresas' => Empresa::where('estado', 1)->orderBy('nombre_empresa')->get()]);
    }

    public function update(Request $request, string $id)
    {
        $capacitacion = Capacitacion::findOrFail($id);
        $v = $this->validar($request);
        $capacitacion->update($this->datos($request, $v));
        $this->adjuntar($request, $capacitacion);
        return redirect()->route('capacitaciones.index')->with('success', 'Capacitación actualizada correctamente.');
    }
    public function documento(Capacitacion $capacitacion, string $tipo)
    {
        $mapa = [
            'programa' => 'programa_pdf',
            'cupos' => 'detalle_cupos_pdf',
            'decreto' => 'decreto_pdf',
        ];
        abort_unless(isset($mapa[$tipo]), 404);
        $campo = $mapa[$tipo];
        $ruta = $capacitacion->$campo;
        abort_unless($ruta, 404);
        // Si un documento fue cargado en etapas anteriores, se admite el disco público.
        foreach (['local', 'public'] as $disco) {
            if (Storage::disk($disco)->exists($ruta)) {
                return Storage::disk($disco)->response($ruta, $tipo.'-capacitacion-'.$capacitacion->id.'.pdf', [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'inline',
                    'X-Content-Type-Options' => 'nosniff',
                ]);
            }
        }
        abort(404);
    }

}
