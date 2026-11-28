@extends('layouts.backend')
@section('content')
<div class="content">
    <h1 class="fs-3">Postulaciones {{ $curso ? 'a '.$curso->nombre_capacitacion : '' }}</h1>
    <p><a href="{{ route('postulacionesEnCurso.index') }}">Volver a pendientes</a></p>
    @include('backend.sections.postulaciones.avisos')
    <div class="block block-rounded"><div class="block-content">
        <div class="table-responsive"><table class="table table-bordered table-vcenter align-middle">
            <thead><tr><th>Funcionario</th><th>Correo</th><th>Jefatura</th><th>Justificación</th><th>Estado</th><th>Resolución</th></tr></thead>
            <tbody>
                @forelse ($postulaciones as $postulacion)
                    <tr>
                        <td>{{ $postulacion->funcionario->nombre ?? '' }} {{ $postulacion->funcionario->apellido_paterno ?? '' }}</td>
                        <td>{{ $postulacion->correo }}</td>
                        <td>{{ $postulacion->jefe_directo }}</td>
                        <td style="min-width:180px">{{ $postulacion->justificacion_postulacion }}</td>
                        <td>{{ [0 => 'Pendiente', 1 => 'Aprobada', 2 => 'Rechazada'][$postulacion->confirmacion_postulacion] ?? 'Sin definir' }}</td>
                        <td style="min-width:250px">
                            @if ((int) $postulacion->confirmacion_postulacion === 0)
                                <form action="{{ route('postulaciones.resolver', $postulacion) }}" method="POST" onsubmit="return confirm('¿Confirmar la resolución de esta postulación?');">
                                    @csrf
                                    <label for="observacion-{{ $postulacion->id }}" class="form-label">Observación / motivo de rechazo</label>
                                    <textarea id="observacion-{{ $postulacion->id }}" name="observacion" maxlength="2000" class="form-control mb-2" rows="2" placeholder="Obligatorio si se rechaza"></textarea>
                                    <div class="d-flex gap-2">
                                        <button type="submit" name="decision" value="aprobar" class="btn btn-success btn-sm">Aprobar</button>
                                        <button type="submit" name="decision" value="rechazar" class="btn btn-danger btn-sm">Rechazar</button>
                                    </div>
                                </form>
                            @else
                                <div>{{ $postulacion->observacion_resolucion ?: 'Sin observaciones' }}</div>
                                <small class="text-muted">{{ $postulacion->fecha_resolucion?->format('d/m/Y H:i') ?? 'Fecha no registrada' }}
                                    · {{ $postulacion->responsableResolucion->nombre ?? 'Sin responsable registrado' }}</small>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">No existen postulaciones para mostrar.</td></tr>
                @endforelse
            </tbody>
        </table></div>
    </div></div>
</div>
@endsection
