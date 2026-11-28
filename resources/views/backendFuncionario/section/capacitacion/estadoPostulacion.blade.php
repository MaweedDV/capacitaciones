{{-- Reutilizado en catálogo, portada y ficha de capacitación. --}}
@if ($postulacion)
    @php
        $estado = (int) $postulacion->confirmacion_postulacion;
        $etiqueta = [0 => 'Postulación pendiente', 1 => 'Postulación aprobada', 2 => 'Postulación rechazada'][$estado] ?? 'Postulación registrada';
        $clase = [0 => 'bg-warning text-dark', 1 => 'bg-success text-white', 2 => 'bg-danger text-white'][$estado] ?? 'bg-secondary text-white';
    @endphp
    <span class="badge {{ $clase }} fs-sm px-3 py-2" role="status">{{ $etiqueta }}</span>
    <span class="d-block small mt-2 text-white">Ya postulaste a esta capacitación.</span>
    <a class="btn btn-sm btn-light mt-2" href="{{ route('cursos.postulados') }}">Consultar en Mis cursos</a>
@elseif ($disponible ?? true)
    @if ($quedanCupos ?? true)
        <a class="btn btn-primary" href="{{ route('capacitacion.postular', $curso->id) }}">Postular a este curso</a>
    @else
        <span class="badge bg-secondary fs-sm px-3 py-2">Sin cupos disponibles</span>
    @endif
@else
    <span class="badge bg-secondary fs-sm px-3 py-2">Postulación no disponible</span>
@endif
