@extends('layouts.backend')
@section('content')
<div class="content">
    <a class="btn btn-outline-secondary mb-3" href="{{ route('historial.ver', $curso) }}">Volver al curso</a>
    <h1 class="h3 mb-2">Editar curso histórico #{{ $curso->id }}</h1>
    <p class="text-muted">Los datos originales del Excel se conservan como referencia; los cambios quedan registrados con usuario, fecha y motivo.</p>
    @if($errors->any())<div class="alert alert-danger"><strong>Revise los campos:</strong><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form action="{{ route('historial.actualizar', $curso) }}" method="POST" class="block block-rounded">
        @csrf @method('PUT')
        <div class="block-content pb-4">
            <h2 class="h5">Datos del curso</h2>
            <div class="row g-3">
                <div class="col-12"><label class="form-label">Nombre del curso *</label><input class="form-control" name="nombre" required maxlength="500" value="{{ old('nombre', $curso->nombre) }}"></div>
                <div class="col-md-4"><label class="form-label">Tipo</label><input class="form-control" name="tipo" maxlength="100" value="{{ old('tipo', $curso->tipo) }}"></div>
                <div class="col-md-4"><label class="form-label">Institución</label><input class="form-control" name="institucion" maxlength="250" value="{{ old('institucion', $curso->institucion) }}"></div>
                <div class="col-md-4"><label class="form-label">Ciudad</label><input class="form-control" name="ciudad" maxlength="150" value="{{ old('ciudad', $curso->ciudad) }}"></div>
                <div class="col-md-4"><label class="form-label">Horas pedagógicas</label><input class="form-control" type="number" name="horas_pedagogicas" min="0" value="{{ old('horas_pedagogicas', $curso->horas_pedagogicas) }}"></div>
                <div class="col-md-4"><label class="form-label">Valor por persona</label><input class="form-control" type="number" step="0.01" min="0" name="valor_por_persona" value="{{ old('valor_por_persona', $curso->valor_por_persona) }}"></div>
                <div class="col-md-4"><label class="form-label">Valor total</label><input class="form-control" type="number" step="0.01" min="0" name="valor_total" value="{{ old('valor_total', $curso->valor_total) }}"></div>
            </div>
            <hr>
            <h2 class="h5">Calendario de ejecución</h2>
            <div class="alert alert-info">El Excel registró: <strong>Inicio:</strong> {{ $curso->fecha_inicio_original ?: 'Sin dato' }} · <strong>Término:</strong> {{ $curso->fecha_termino_original ?: 'Sin dato' }}. Estos valores no se sobrescriben.</div>
            @php($tipo = old('tipo_fechas', !empty($curso->jornadas) ? 'individuales' : 'corridos'))
            <div class="mb-3">
                <label class="form-label">Tipo de calendario *</label>
                <div class="form-check"><input class="form-check-input" type="radio" id="corridos" name="tipo_fechas" value="corridos" @checked($tipo === 'corridos')><label for="corridos" class="form-check-label">Días corridos (desde / hasta)</label></div>
                <div class="form-check"><input class="form-check-input" type="radio" id="individuales" name="tipo_fechas" value="individuales" @checked($tipo === 'individuales')><label for="individuales" class="form-check-label">Jornadas individuales (fechas específicas)</label></div>
            </div>
            <div id="fechas-corridas" class="row g-3 mb-3">
                <div class="col-md-6"><label class="form-label">Inicio</label><input type="date" class="form-control" name="fecha_inicio" value="{{ old('fecha_inicio', optional($curso->fecha_inicio)->format('Y-m-d')) }}"></div>
                <div class="col-md-6"><label class="form-label">Término</label><input type="date" class="form-control" name="fecha_termino" value="{{ old('fecha_termino', optional($curso->fecha_termino)->format('Y-m-d')) }}"></div>
            </div>
            <div id="fechas-individuales" class="mb-3">
                <label class="form-label">Jornadas del curso</label>
                <div id="lista-jornadas" class="row g-2">
                    @foreach(old('jornadas', $curso->jornadas ?: ['']) as $jornada)
                        <div class="col-md-4 jornada"><div class="input-group"><input type="date" class="form-control" name="jornadas[]" value="{{ $jornada }}"><button type="button" class="btn btn-outline-danger quitar-jornada" aria-label="Quitar jornada">×</button></div></div>
                    @endforeach
                </div>
                <button class="btn btn-outline-primary btn-sm mt-2" type="button" id="agregar-jornada">Agregar jornada</button>
                <p class="text-muted small mt-1">Al guardar, el sistema toma la primera y última jornada para el período del curso.</p>
            </div>
            <hr>
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Estado de revisión</label><select class="form-select" name="estado_revision"><option value="pendiente" @selected(old('estado_revision', $curso->estado_revision) === 'pendiente')>Pendiente de revisión</option><option value="revisado" @selected(old('estado_revision', $curso->estado_revision) === 'revisado')>Revisado</option></select></div>
                <div class="col-12"><label class="form-label">Observaciones</label><textarea name="observaciones" class="form-control" rows="3">{{ old('observaciones', $curso->observaciones) }}</textarea></div>
                <div class="col-12"><label class="form-label">Motivo del cambio *</label><textarea name="motivo_cambio" class="form-control" rows="2" required minlength="5" maxlength="1000" placeholder="Ejemplo: Corrección de jornadas según consolidado histórico">{{ old('motivo_cambio') }}</textarea></div>
            </div>
            <button class="btn btn-primary mt-3" type="submit">Guardar modificaciones</button>
        </div>
    </form>
    <div class="block block-rounded"><div class="block-content pb-3">
        <h2 class="h5">Últimos cambios registrados</h2>
        @forelse($curso->cambios as $cambio)
            <div class="border-bottom py-2"><strong>{{ $cambio->accion }}</strong> · {{ optional($cambio->created_at)->format('d/m/Y H:i') }} · Usuario #{{ $cambio->user_id ?? 'eliminado' }}
            <div class="text-muted small">{{ $cambio->motivo }}</div><details><summary>Ver cambios</summary><pre class="small" style="white-space:pre-wrap">{{ json_encode($cambio->cambios, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre></details></div>
        @empty <p>No hay modificaciones registradas todavía.</p> @endforelse
    </div></div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const corridos = document.getElementById('fechas-corridas');
    const individuales = document.getElementById('fechas-individuales');
    const lista = document.getElementById('lista-jornadas');
    function actualizar() {
        const simple = document.getElementById('corridos').checked;
        corridos.style.display = simple ? '' : 'none';
        individuales.style.display = simple ? 'none' : '';
        corridos.querySelectorAll('input').forEach(x => x.disabled = !simple);
        individuales.querySelectorAll('input').forEach(x => x.disabled = simple);
    }
    document.querySelectorAll('input[name="tipo_fechas"]').forEach(x => x.addEventListener('change', actualizar));
    document.getElementById('agregar-jornada').addEventListener('click', function () {
        const col = document.createElement('div'); col.className = 'col-md-4 jornada';
        col.innerHTML = '<div class="input-group"><input type="date" class="form-control" name="jornadas[]"><button type="button" class="btn btn-outline-danger quitar-jornada" aria-label="Quitar jornada">×</button></div>';
        lista.appendChild(col);
    });
    lista.addEventListener('click', function(e) { if (e.target.closest('.quitar-jornada')) e.target.closest('.jornada').remove(); });
    actualizar();
});
</script>
@endsection
