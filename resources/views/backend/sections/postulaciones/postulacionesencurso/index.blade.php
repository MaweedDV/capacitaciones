@extends('layouts.backend')
@section('content')
<div class="content">
    <h1 class="fs-3">Postulaciones pendientes</h1>
    @include('backend.sections.postulaciones.avisos')
    <div class="block block-rounded"><div class="block-content">
        <div class="table-responsive"><table class="table table-bordered table-vcenter">
            <thead><tr><th>N.º</th><th>Funcionario</th><th>Capacitación</th><th>Fecha de postulación</th><th>Estado</th><th>Revisar</th></tr></thead>
            <tbody>
                @forelse ($postulaciones as $postulacion)
                    <tr>
                        <td>{{ $postulacion->id }}</td>
                        <td>{{ $postulacion->funcionario->nombre ?? '' }} {{ $postulacion->funcionario->apellido_paterno ?? '' }}</td>
                        <td><a href="{{ route('verPostulaciones', ['id' => $postulacion->id_capacitacion]) }}">{{ $postulacion->capacitacion->nombre_capacitacion ?? 'No disponible' }}</a></td>
                        <td>{{ $postulacion->created_at }}</td>
                        <td>Pendiente</td>
                        <td><a class="btn btn-primary btn-sm" href="{{ route('verPostulaciones', ['id' => $postulacion->id_capacitacion]) }}">Revisar</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6">No hay postulaciones pendientes.</td></tr>
                @endforelse
            </tbody>
        </table></div>
    </div></div>
</div>
@endsection
