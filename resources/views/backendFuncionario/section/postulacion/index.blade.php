@extends('layouts.backendFuncionario')
@section('content')
<div class="content">
    <h1 class="fs-3">Mi historial de capacitaciones</h1>
    <p class="text-muted">Capacitaciones finalizadas en las que su postulación fue aprobada.</p>
    <div class="block block-rounded"><div class="block-content">
        <div class="table-responsive"><table class="table table-bordered table-vcenter">
            <thead><tr><th>Capacitación</th><th>Fecha de término</th><th>Asistencia</th><th>Resultado</th><th>Observación</th><th>Certificado</th></tr></thead>
            <tbody>
            @forelse($cursos as $postulacion)
                <tr>
                    <td>{{ $postulacion->capacitacion->nombre_capacitacion }}</td>
                    <td>{{ $postulacion->capacitacion->fecha_termino }}</td>
                    <td>{{ ['sin_registrar'=>'Sin registrar','asistio'=>'Asistió','no_asistio'=>'No asistió'][$postulacion->estado_asistencia] ?? 'Sin registrar' }}</td>
                    <td>{{ ['pendiente'=>'Pendiente','aprobado'=>'Aprobado','reprobado'=>'Reprobado','no_completo'=>'No completó'][$postulacion->resultado_capacitacion] ?? 'Pendiente' }}</td>
                    <td>{{ $postulacion->observacion_resultado ?: 'Sin observaciones' }}</td>
                    <td>@if($postulacion->resultado_capacitacion === 'aprobado' && !$postulacion->evaluacion)
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('evaluaciones.formulario', $postulacion) }}">Evaluar curso</a>
                    @elseif($postulacion->certificado_pdf && $postulacion->resultado_capacitacion === 'aprobado')<a class="btn btn-sm btn-primary" href="{{ route('certificados.descargar', $postulacion) }}">Descargar PDF</a>@else Sin certificado @endif</td>
                </tr>
            @empty <tr><td colspan="6">Aún no hay capacitaciones finalizadas en su historial.</td></tr> @endforelse
            </tbody>
        </table></div>
    </div></div>
</div>
@endsection
