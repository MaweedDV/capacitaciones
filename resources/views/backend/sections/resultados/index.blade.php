@extends('layouts.backend')
@section('content')
<div class="content">
    <h1 class="fs-3 fw-semibold">Asistencia y resultados de capacitaciones</h1>
    <p class="text-muted">Seleccione una capacitación para gestionar la participación de los funcionarios aprobados.</p>
    <div class="block block-rounded"><div class="block-content table-responsive">
        <table class="table table-bordered table-vcenter">
            <thead><tr><th>Capacitación</th><th>Inicio</th><th>Estado</th><th>Aprobados para participar</th><th>Resultados registrados</th><th>Acción</th></tr></thead>
            <tbody>
            @forelse($capacitaciones as $capacitacion)
            <tr>
                <td>{{ $capacitacion->nombre_capacitacion }}</td><td>{{ $capacitacion->fecha_inicio }}</td>
                <td>{{ ['en_ejecucion'=>'En ejecución','finalizada'=>'Finalizada','cancelada'=>'Cancelada'][$capacitacion->estado_ejecucion] ?? $capacitacion->estado_ejecucion }}</td>
                <td>{{ $capacitacion->participantes_aprobados }}</td><td>{{ $capacitacion->resultados_registrados }}</td>
                <td><a href="{{ route('resultados.participantes', $capacitacion) }}" class="btn btn-sm btn-primary">Ver participantes</a></td>
            </tr>
            @empty <tr><td colspan="6">Aún no existen capacitaciones en ejecución, finalizadas o canceladas.</td></tr> @endforelse
            </tbody>
        </table>
        {{ $capacitaciones->links() }}
    </div></div>
</div>
@endsection
