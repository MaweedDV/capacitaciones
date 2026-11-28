<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Capacitacion;
use App\Models\Postulacion;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportesController extends Controller
{
    private function filtros(Request $request): array
    {
        return $request->validate([
            'capacitacion' => ['nullable', 'integer', 'exists:capacitacion,id'],
            'estado' => ['nullable', 'in:0,1,2'],
            'desde' => ['nullable', 'date_format:Y-m-d'],
            'hasta' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:desde'],
            'buscar' => ['nullable', 'string', 'max:100'],
        ]);
    }

    private function consulta(array $filtros): Builder
    {
        return Postulacion::query()->with(['funcionario', 'capacitacion', 'responsableResolucion'])
            ->when(isset($filtros['capacitacion']), fn ($q) => $q->where('id_capacitacion', $filtros['capacitacion']))
            ->when(isset($filtros['estado']), fn ($q) => $q->where('confirmacion_postulacion', $filtros['estado']))
            ->when(!empty($filtros['desde']), fn ($q) => $q->whereDate('created_at', '>=', $filtros['desde']))
            ->when(!empty($filtros['hasta']), fn ($q) => $q->whereDate('created_at', '<=', $filtros['hasta']))
            ->when(!empty($filtros['buscar']), function ($q) use ($filtros) {
                $busqueda = $filtros['buscar'];
                $q->whereHas('funcionario', function ($u) use ($busqueda) {
                    $u->where('nombre', 'like', '%'.$busqueda.'%')
                        ->orWhere('apellido_paterno', 'like', '%'.$busqueda.'%')
                        ->orWhere('rut', 'like', '%'.$busqueda.'%');
                });
            });
    }

    public function index(Request $request)
    {
        $filtros = $this->filtros($request);
        $postulaciones = $this->consulta($filtros)->latest()->paginate(20)->withQueryString();
        $resumen = $this->consulta($filtros)->selectRaw('confirmacion_postulacion, COUNT(*) as cantidad')
            ->groupBy('confirmacion_postulacion')->pluck('cantidad', 'confirmacion_postulacion');
        $capacitaciones = Capacitacion::orderBy('nombre_capacitacion')->get(['id', 'nombre_capacitacion']);
        return view('backend.sections.reportes.index', compact('postulaciones', 'resumen', 'capacitaciones', 'filtros'));
    }

    private static function celda(?string $valor): string
    {
        $valor = trim((string) $valor);
        // Evitar ejecución de fórmulas al abrir archivos CSV en Excel o similares.
        if (preg_match('/^[=+@\-\t\r]/u', $valor)) {
            $valor = "'".$valor;
        }
        return $valor;
    }

    public function exportar(Request $request): StreamedResponse
    {
        $filtros = $this->filtros($request);
        $nombre = 'reporte_postulaciones_'.now()->format('Ymd_His').'.csv';
        return response()->streamDownload(function () use ($filtros) {
            echo "\xEF\xBB\xBF"; // UTF-8 compatible con Excel
            $salida = fopen('php://output', 'w');
            fputcsv($salida, ['ID', 'Fecha postulación', 'Funcionario', 'RUT', 'Correo', 'Capacitación', 'Estado', 'Fecha resolución', 'Observación', 'Resuelto por'], ';');
            $this->consulta($filtros)->chunkById(200, function ($postulaciones) use ($salida) {
                foreach ($postulaciones as $p) {
                $estado = [0 => 'Pendiente', 1 => 'Aprobada', 2 => 'Rechazada'][(int) $p->confirmacion_postulacion] ?? 'Sin definir';
                $funcionario = $p->funcionario;
                $responsable = $p->responsableResolucion;
                $campos = [
                    (string) $p->id,
                    optional($p->created_at)->format('d/m/Y H:i'),
                    trim(($funcionario->nombre ?? '').' '.($funcionario->apellido_paterno ?? '').' '.($funcionario->apellido_materno ?? '')),
                    $funcionario->rut ?? '',
                    $p->correo ?? '',
                    $p->capacitacion->nombre_capacitacion ?? '',
                    $estado,
                    optional($p->fecha_resolucion)->format('d/m/Y H:i'),
                    $p->observacion_resolucion ?? '',
                    trim(($responsable->nombre ?? '').' '.($responsable->apellido_paterno ?? '')),
                ];
                fputcsv($salida, array_map(fn ($v) => self::celda($v), $campos), ';');
                }
            });
            fclose($salida);
        }, $nombre, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
