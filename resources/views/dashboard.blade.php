@extends('layouts.backend')
@section('content')
<div class="bg-body-light"><div class="content content-full">
    <h1 class="fs-3 fw-semibold mb-1">Panel de Capacitaciones</h1>
    <p class="text-muted mb-0">Municipalidad de Puerto Montt · Sección de Capacitaciones</p>
</div></div>
<div class="content">
    <div class="row g-3 mb-4">
        @foreach ([
            ['Capacitaciones', $totalCapacitaciones, 'primary', 'fa-graduation-cap', 'capacitaciones.index'],
            ['Funcionarios', $totalFuncionarios, 'info', 'fa-users', 'funcionarios.index'],
            ['Postulaciones pendientes', $pendientes, 'warning', 'fa-clock', 'postulacionesEnCurso.index'],
            ['Aprobadas', $aprobadas, 'success', 'fa-check-circle', 'reportes.index'],
            ['Rechazadas', $rechazadas, 'danger', 'fa-times-circle', 'reportes.index'],
            ['Cupos asignados', $cuposAsignados, 'secondary', 'fa-chair', 'reportes.index'],
        ] as [$titulo, $cantidad, $color, $icono, $ruta])
        <div class="col-sm-6 col-xl-4">
            <a href="{{ route($ruta) }}" class="block block-rounded block-link-shadow h-100 mb-0">
                <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                    <div><div class="fs-2 fw-bold text-{{ $color }}">{{ number_format($cantidad, 0, ',', '.') }}</div>
                    <div class="fw-semibold text-muted">{{ $titulo }}</div></div>
                    <i class="fa {{ $icono }} fa-2x text-{{ $color }} opacity-50"></i>
                </div>
            </a>
        </div>
        @endforeach
    </div>
    <div class="alert alert-info">Cupos totales registrados: <strong>{{ $cuposTotales }}</strong>. Cupos asignados a postulaciones aprobadas: <strong>{{ $cuposAsignados }}</strong>. Estas cifras consideran todas las capacitaciones registradas, incluidas las finalizadas.</div>
    <div class="row">
        <div class="col-xl-7">
            <div class="block block-rounded"><div class="block-header block-header-default"><h2 class="block-title">Últimas postulaciones</h2><a class="btn btn-sm btn-primary" href="{{ route('reportes.index') }}">Ver reportes</a></div>
                <div class="block-content"><div class="table-responsive"><table class="table table-striped align-middle">
                    <thead><tr><th>Fecha</th><th>Funcionario</th><th>Capacitación</th><th>Estado</th></tr></thead>
                    <tbody>@forelse($ultimasPostulaciones as $p)
                        <tr><td>{{ $p->created_at?->format('d/m/Y') }}</td>
                        <td>{{ trim(($p->funcionario->nombre ?? '').' '.($p->funcionario->apellido_paterno ?? '')) ?: 'Sin registro' }}</td>
                        <td>{{ $p->capacitacion->nombre_capacitacion ?? 'Sin registro' }}</td>
                        <td><span class="badge bg-{{ [0=>'warning',1=>'success',2=>'danger'][(int)$p->confirmacion_postulacion] ?? 'secondary' }}">{{ [0=>'Pendiente',1=>'Aprobada',2=>'Rechazada'][(int)$p->confirmacion_postulacion] ?? 'Sin definir' }}</span></td></tr>
                    @empty<tr><td colspan="4">Aún no se registran postulaciones.</td></tr>@endforelse</tbody>
                </table></div></div>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="block block-rounded"><div class="block-header block-header-default"><h2 class="block-title">Cupos por capacitación</h2></div>
                <div class="block-content"><div class="table-responsive"><table class="table table-striped align-middle">
                    <thead><tr><th>Capacitación</th><th>Aprobados / cupos</th><th>Pendientes</th></tr></thead>
                    <tbody>@forelse($cursos as $curso)
                        <tr><td>{{ $curso->nombre_capacitacion }}</td><td>{{ $curso->aprobadas_count }} / {{ $curso->cantidad_cupos }}</td><td>{{ $curso->pendientes_count }}</td></tr>
                    @empty<tr><td colspan="3">Aún no hay capacitaciones.</td></tr>@endforelse</tbody>
                </table></div></div>
            </div>
        </div>
    </div>
</div>
@endsection
