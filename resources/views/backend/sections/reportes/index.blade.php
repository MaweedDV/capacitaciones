@extends('layouts.backend')
@section('content')
<div class="bg-body-light"><div class="content content-full">
<h1 class="fs-3 fw-semibold mb-1">Reportes de postulaciones</h1>
<p class="text-muted mb-0">Consulte y exporte la información registrada en el sistema.</p>
</div></div>
<div class="content">
    @if($errors->any())<div class="alert alert-danger"><strong>Revise los filtros:</strong><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <div class="block block-rounded"><div class="block-content block-content-full">
        <form method="GET" action="{{ route('reportes.index') }}">
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label" for="capacitacion">Capacitación</label>
                    <select class="form-select" id="capacitacion" name="capacitacion"><option value="">Todas</option>
                    @foreach($capacitaciones as $curso)<option value="{{ $curso->id }}" @selected(request('capacitacion') == $curso->id)>{{ $curso->nombre_capacitacion }}</option>@endforeach
                    </select></div>
                <div class="col-md-2"><label class="form-label" for="estado">Estado</label><select class="form-select" id="estado" name="estado">
                    <option value="">Todos</option><option value="0" @selected(request('estado') === '0')>Pendiente</option><option value="1" @selected(request('estado') === '1')>Aprobada</option><option value="2" @selected(request('estado') === '2')>Rechazada</option>
                </select></div>
                <div class="col-md-3"><label class="form-label" for="desde">Postulaciones desde</label><input type="date" name="desde" id="desde" class="form-control" value="{{ request('desde') }}"></div>
                <div class="col-md-3"><label class="form-label" for="hasta">Hasta</label><input type="date" name="hasta" id="hasta" class="form-control" value="{{ request('hasta') }}"></div>
                <div class="col-md-5"><label class="form-label" for="buscar">Funcionario (nombre, apellido o RUT)</label><input type="text" class="form-control" id="buscar" name="buscar" maxlength="100" value="{{ request('buscar') }}"></div>
                <div class="col-md-7 d-flex align-items-end gap-2 flex-wrap">
                    <button class="btn btn-primary" type="submit">Filtrar</button>
                    <a href="{{ route('reportes.index') }}" class="btn btn-alt-secondary">Limpiar</a>
                    <a href="{{ route('reportes.exportar', request()->only(['capacitacion','estado','desde','hasta','buscar'])) }}" class="btn btn-success">Exportar CSV para Excel</a>
                </div>
            </div>
        </form>
    </div></div>
    <div class="row g-3 mb-3">
        @foreach([['Pendientes',0,'warning'],['Aprobadas',1,'success'],['Rechazadas',2,'danger']] as [$etiqueta,$estado,$color])
        <div class="col-md-4"><div class="block block-rounded mb-0"><div class="block-content block-content-full"><span class="text-muted">{{ $etiqueta }}</span><div class="fs-3 fw-bold text-{{ $color }}">{{ $resumen[$estado] ?? 0 }}</div></div></div></div>
        @endforeach
    </div>
    <div class="block block-rounded"><div class="block-header block-header-default"><h2 class="block-title">Resultados ({{ $postulaciones->total() }} registros)</h2></div>
        <div class="block-content"><div class="table-responsive"><table class="table table-striped table-vcenter">
            <thead><tr><th>Fecha</th><th>Funcionario</th><th>RUT</th><th>Capacitación</th><th>Estado</th><th>Resolución</th></tr></thead>
            <tbody>@forelse($postulaciones as $p)
                <tr><td>{{ $p->created_at?->format('d/m/Y') }}</td>
                <td>{{ trim(($p->funcionario->nombre ?? '').' '.($p->funcionario->apellido_paterno ?? '')) ?: 'Sin registro' }}</td>
                <td>{{ $p->funcionario->rut ?? '—' }}</td>
                <td>{{ $p->capacitacion->nombre_capacitacion ?? 'Sin registro' }}</td>
                <td><span class="badge bg-{{ [0=>'warning',1=>'success',2=>'danger'][(int)$p->confirmacion_postulacion] ?? 'secondary' }}">{{ [0=>'Pendiente',1=>'Aprobada',2=>'Rechazada'][(int)$p->confirmacion_postulacion] ?? 'Sin definir' }}</span></td>
                <td>{{ $p->fecha_resolucion?->format('d/m/Y') ?? '—' }}</td></tr>
            @empty<tr><td colspan="6">No se encontraron postulaciones con estos filtros.</td></tr>@endforelse</tbody>
        </table></div><div class="mt-3">{{ $postulaciones->links() }}</div></div>
    </div>
</div>
@endsection
