@extends('layouts.backend')
@section('content')
<div class="content">
    <a href="{{ route('resultados.index') }}" class="btn btn-alt-secondary mb-3">Volver al listado</a>
    <h1 class="fs-3 fw-semibold">Participación: {{ $capacitacion->nombre_capacitacion }}</h1>
    <a class="btn btn-primary mb-3 ms-2" href="{{ route('admin.capacitaciones.qr', $capacitacion) }}">Mostrar QR de asistencia</a>
    <a class="btn btn-success mb-3" href="{{ route('resultados.exportar', $capacitacion) }}">Exportar participantes a CSV</a>
    <p>Estado: <strong>{{ ['en_ejecucion'=>'En ejecución','finalizada'=>'Finalizada','cancelada'=>'Cancelada','programada'=>'Programada'][$capacitacion->estado_ejecucion] ?? $capacitacion->estado_ejecucion }}</strong></p>
    @if($errors->any()) <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @forelse($postulaciones as $postulacion)
      <div class="block block-rounded"><div class="block-content pb-3">
      <h2 class="fs-5">{{ $postulacion->funcionario->nombre ?? '' }} {{ $postulacion->funcionario->apellido_paterno ?? '' }} {{ $postulacion->funcionario->apellido_materno ?? '' }}</h2>
      @if($postulacion->fecha_asistencia_qr)<div class="text-success small">Asistencia registrada mediante QR el {{ $postulacion->fecha_asistencia_qr->format('d/m/Y H:i') }}</div>@endif
      <p class="text-muted small">RUT: {{ $postulacion->funcionario->rut ?? 'No disponible' }} · Postulación N.° {{ $postulacion->id }}</p>
      <form method="POST" action="{{ route('resultados.guardar', [$capacitacion, $postulacion]) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="row">
          <div class="col-md-4 mb-3"><label class="form-label">Asistencia</label>
            <select name="estado_asistencia" class="form-select" required @disabled(!in_array($capacitacion->estado_ejecucion, ['en_ejecucion','finalizada']))>
              @foreach(['sin_registrar'=>'Sin registrar','asistio'=>'Asistió','no_asistio'=>'No asistió'] as $valor=>$nombre)
                <option value="{{ $valor }}" @selected($postulacion->estado_asistencia===$valor)>{{ $nombre }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4 mb-3"><label class="form-label">Resultado</label>
            <select name="resultado_capacitacion" class="form-select" required @disabled(!in_array($capacitacion->estado_ejecucion, ['en_ejecucion','finalizada']))>
              @foreach(['pendiente'=>'Pendiente','aprobado'=>'Aprobado','reprobado'=>'Reprobado','no_completo'=>'No completó'] as $valor=>$nombre)
                <option value="{{ $valor }}" @selected($postulacion->resultado_capacitacion===$valor)>{{ $nombre }}</option>
              @endforeach
            </select>
            <small class="text-muted">El resultado definitivo solo se guarda al finalizar la capacitación.</small>
          </div>
          <div class="col-md-4 mb-3"><label class="form-label">Certificado (PDF, máximo 5 MB)</label>
            <input type="file" name="certificado" class="form-control" accept="application/pdf" @disabled($capacitacion->estado_ejecucion !== 'finalizada')>
            @if($postulacion->certificado_pdf)
              <a href="{{ route('certificados.descargar', $postulacion) }}">Descargar certificado existente</a>
              <label class="d-block"><input type="checkbox" name="eliminar_certificado" value="1"> Eliminar certificado</label>
            @endif
          </div>
          <div class="col-12 mb-3"><label class="form-label">Observación</label><textarea name="observacion_resultado" class="form-control" rows="2" maxlength="2000" @disabled(!in_array($capacitacion->estado_ejecucion, ['en_ejecucion','finalizada']))>{{ $postulacion->observacion_resultado }}</textarea></div>
        </div>
        @if(in_array($capacitacion->estado_ejecucion, ['en_ejecucion','finalizada']))
            <button class="btn btn-primary" type="submit">Guardar participación</button>
        @else <div class="alert alert-warning">Esta capacitación no permite registrar asistencia ni resultados.</div> @endif
        @if($postulacion->fecha_registro_resultado)
          <span class="text-muted small ms-2">Última actualización: {{ $postulacion->fecha_registro_resultado->format('d/m/Y H:i') }}</span>
        @endif
      </form>
      </div></div>
    @empty <div class="alert alert-info">No hay postulaciones aprobadas para esta capacitación.</div> @endforelse
</div>
@endsection
