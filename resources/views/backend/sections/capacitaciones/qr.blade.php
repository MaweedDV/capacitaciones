@extends('layouts.backend')
@section('content')
<div class="content">
    <a href="{{ route('capacitaciones.index') }}" class="btn btn-alt-secondary mb-3">Volver a capacitaciones</a>
    <h1 class="fs-3">Código QR de asistencia: {{ $capacitacion->nombre_capacitacion }}</h1>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    <div class="alert alert-info">Comparta o proyecte este QR durante la capacitación. El funcionario debe iniciar sesión con sus propias credenciales, tener su postulación aprobada y confirmar su asistencia. Solo se permite registrar durante las fechas del curso y cuando está «En ejecución».</div>
    <div class="block block-rounded"><div class="block-content text-center pb-4">
        <div id="qr-curso" data-url="{{ $url }}" class="d-inline-block p-3 bg-white border" aria-label="Código QR del curso"></div>
        <p class="mt-3"><a href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ $url }}</a></p>
        <button class="btn btn-outline-primary" type="button" onclick="window.print()">Imprimir código QR</button>
    </div></div>
    <form method="POST" action="{{ route('admin.capacitaciones.qr.renovar', $capacitacion) }}" onsubmit="return confirm('¿Renovar el QR? El anterior dejará de funcionar.');">
        @csrf
        <button type="submit" class="btn btn-outline-danger">Renovar código QR</button>
    </form>
</div>
@endsection
@push('scripts')
<script src="{{ asset('js/qr-capacitaciones.js') }}"></script>
<script>
 document.addEventListener('DOMContentLoaded', function () {
    const target = document.getElementById('qr-curso');
    if (target && window.renderCapacitacionQR) window.renderCapacitacionQR(target, target.dataset.url);
 });
</script>
@endpush
