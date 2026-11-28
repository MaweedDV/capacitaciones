@extends('layouts.backend')
@section('content')
<div class="content">
    <h1 class="fs-3">Postulaciones resueltas</h1>
    @include('backend.sections.postulaciones.avisos')
    <div class="block block-rounded"><div class="block-content">
        <div class="table-responsive"><table class="table table-bordered table-vcenter">
            <thead><tr><th>Funcionario</th><th>Capacitación</th><th>Resultado</th><th>Fecha de resolución</th><th>Resuelto por</th><th>Observación</th><th>Detalle</th></tr></thead>
            <tbody>
            @forelse ($postulaciones as $postulacion)
                <tr>
                    <td>{{ $postulacion->funcionario->nombre ?? '' }} {{ $postulacion->funcionario->apellido_paterno ?? '' }}</td>
                    <td>{{ $postulacion->capacitacion->nombre_capacitacion ?? 'No disponible' }}</td>
                    <td><span class="badge {{ (int) $postulacion->confirmacion_postulacion === 1 ? 'bg-success' : 'bg-danger' }}">{{ (int) $postulacion->confirmacion_postulacion === 1 ? 'Aprobada' : 'Rechazada' }}</span></td>
                    <td>{{ $postulacion->fecha_resolucion?->format('d/m/Y H:i') ?? 'Sin fecha registrada' }}</td>
                    <td>{{ $postulacion->responsableResolucion->nombre ?? 'Sin registrar' }}</td>
                    <td>{{ $postulacion->observacion_resolucion ?: 'Sin observaciones' }}</td>
                    <td><a href="{{ route('verPostulaciones', ['id' => $postulacion->id_capacitacion]) }}" class="btn btn-sm btn-primary">Ver</a></td>
                </tr>
            @empty
                <tr><td colspan="7">Aún no hay postulaciones resueltas.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </div></div>
</div>
@endsection
