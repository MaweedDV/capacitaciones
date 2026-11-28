@extends('layouts.backend')
@section('content')
<div class="content">
    <a href="{{ route('historial.index') }}" class="btn btn-outline-secondary mb-3">Volver al historial</a>
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2"><h1 class="h3">{{ $curso->nombre }}</h1><a class="btn btn-primary" href="{{ route('historial.editar', $curso) }}">Editar información del curso</a></div>
    @if($curso->jornadas)<p><strong>Jornadas:</strong> {{ implode(', ', array_map(fn($x) => date('d/m/Y', strtotime($x)), $curso->jornadas)) }}</p>@endif
    <p><strong>Estado de revisión:</strong> {{ $curso->estado_revision === 'revisado' ? 'Revisado' : 'Pendiente' }}</p>
    <p><strong>Horas pedagógicas:</strong> {{ $curso->horas_pedagogicas ?? 'Sin información' }}</p>
    @if($curso->observaciones) <div class="alert alert-warning"><strong>Observaciones del histórico:</strong> {!! nl2br(e($curso->observaciones)) !!}</div> @endif
    <p>Institución: {{ $curso->institucion ?: 'Sin información' }} · Inicio: {{ optional($curso->fecha_inicio)->format('d/m/Y') ?? 'Pendiente de revisión' }} · Término: {{ optional($curso->fecha_termino)->format('d/m/Y') ?? 'Pendiente de revisión' }}</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="block block-rounded"><div class="block-content pb-3">
        <h2 class="h5">Adjuntar documentos PDF que faltan</h2>
        <form action="{{ route('historial.adjuntar', $curso) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @foreach(['programa'=>'Programa', 'detalle_cupos'=>'Detalle de cupos', 'decreto'=>'Decreto'] as $tipo=>$nombre)
                @php($campo = $tipo === 'programa' ? 'programa_pdf' : ($tipo === 'detalle_cupos' ? 'detalle_cupos_pdf' : 'decreto_pdf'))
                <div class="mb-3"><label class="form-label">{{ $nombre }} (PDF)</label>
                    @if($curso->$campo)<a href="{{ route('historial.documento', [$curso, $tipo]) }}" target="_blank" rel="noopener">Ver PDF actual</a>@endif
                    <input class="form-control" type="file" name="{{ $tipo }}" accept="application/pdf"></div>
            @endforeach
            <button type="submit" class="btn btn-primary">Guardar documentos</button>
        </form>
    </div></div>
    <div class="block block-rounded"><div class="block-content pb-3">
        <h2 class="h5">Añadir participante histórico</h2>
        <form class="row g-2" method="POST" action="{{ route('historial.participantes.agregar', $curso) }}">@csrf
            <div class="col-md-3"><label class="form-label">RUT</label><input required class="form-control" name="rut"></div>
            <div class="col-md-5"><label class="form-label">Nombre</label><input required class="form-control" name="nombre_funcionario"></div>
            <div class="col-md-4"><label class="form-label">Dirección</label><input class="form-control" name="direccion"></div>
            <div class="col-md-9"><label class="form-label">Motivo de incorporación</label><input required minlength="5" class="form-control" name="motivo_cambio"></div>
            <div class="col-md-3 d-flex align-items-end"><button class="btn btn-primary" type="submit">Agregar participante</button></div>
        </form>
    </div></div>
    <div class="block block-rounded"><div class="block-content pb-3">
        <h2 class="h5">Participantes ({{ $curso->participantes->count() }})</h2>
        <div class="table-responsive"><table class="table table-striped"><thead><tr><th>Funcionario</th><th>RUT</th><th>Dirección</th><th>Asistió</th><th>Certificado (Excel)</th><th>Editar</th></tr></thead><tbody>
        @foreach($curso->participantes as $p)<tr><td>{{ $p->nombre_funcionario }}</td><td>{{ $p->rut }}</td><td>{{ $p->direccion }}</td><td>{{ $p->asistio_original }}</td><td>{{ $p->certificado_original }}</td><td><details><summary>Corregir</summary>
        <form method="POST" action="{{ route('historial.participantes.actualizar', [$curso, $p]) }}" style="min-width:280px">@csrf @method('PUT')
            <label>Nombre</label><input class="form-control form-control-sm" name="nombre_funcionario" value="{{ $p->nombre_funcionario }}" required>
            <label>Dirección</label><input class="form-control form-control-sm" name="direccion" value="{{ $p->direccion }}">
            <label>Motivo</label><input class="form-control form-control-sm" name="motivo_cambio" minlength="5" required>
            <button class="btn btn-sm btn-primary mt-2" type="submit">Guardar</button>
        </form></details></td></tr>@endforeach
        </tbody></table></div>
    </div></div>
</div>
@endsection
