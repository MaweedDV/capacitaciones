@extends('layouts.backendFuncionario')
@section('content')
<div class="content">
  <h1 class="fs-3">Registro de asistencia</h1>
  <div class="block block-rounded"><div class="block-content pb-4">
    <h2 class="fs-5">{{ $capacitacion->nombre_capacitacion }}</h2>
    <p>Fechas: {{ $capacitacion->fecha_inicio }} al {{ $capacitacion->fecha_termino }}</p>
    <p>Funcionario: <strong>{{ auth()->user()->name ?? auth()->user()->email }}</strong></p>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
    @if($postulacion->estado_asistencia === 'asistio')
      <div class="alert alert-success">Su asistencia ya está registrada. @if($postulacion->fecha_asistencia_qr) Fecha: {{ $postulacion->fecha_asistencia_qr->format('d/m/Y H:i') }} @endif</div>
    @elseif(!$habilitada)
      <div class="alert alert-warning">El registro QR no está habilitado. La capacitación debe estar «En ejecución» y dentro de sus fechas programadas.</div>
    @elseif($postulacion->estado_asistencia === 'no_asistio')
      <div class="alert alert-warning">La administración ha registrado una ausencia. Contacte a la Sección de Capacitaciones.</div>
    @else
      <form method="POST" action="{{ route('asistencia.qr.registrar', [$capacitacion, $token]) }}">@csrf
         <button type="submit" class="btn btn-primary">Confirmar mi asistencia</button>
      </form>
    @endif
  </div></div>
</div>
@endsection
