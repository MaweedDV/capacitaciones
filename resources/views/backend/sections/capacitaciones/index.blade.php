@extends('layouts.backend')

@section('content')
    <div class="bg-body-light">
        <div class="content content-full">

            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <div>
                    <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">Capacitaciones</h1>

                </div>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">Capacitaciones</li>

                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="content">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert alert-danger"><strong>Revisa los datos:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <div class="row items-push">
            <div class="col-md-12">
                <div class="block block-rounded">
                    <div class="block-header block-header-default">
                        <button type="button" class="btn btn-primary push mb-md-0" data-bs-toggle="modal"
                            data-bs-target="#modal-block-fromleft">Agregar Nueva Capacitación</button>
                    </div>
                    <div class="col-md-12">
                        <div class="block-content">
                            <table class="table table-bordered table-vcenter">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 50px;">ID</th>
                                        <th>Capacitacitación</th>
                                        <th>Modalidad</th>
                                        <th>Lugar de realización</th>
                                        <th>Fecha de Inicio</th>
                                        <th>Fecha de Término</th>
                                        <th>Seguimiento</th>
                                        <th class="d-none d-sm-table-cell" style="width: 15%;">Postulaciones / Cupos</th>
                                        <th class="text-center" style="width: 100px;">Editar / QR</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($capacitaciones as $capacitacion)
                                        <tr>
                                            <th class="text-center" scope="row">{{ $capacitacion->id }}</th>
                                            <td class="fw-semibold">
                                                <a href="{{ route('verPostulaciones', ['id' => $capacitacion->id]) }}">
                                                    {{ $capacitacion->nombre_capacitacion }}
                                                </a>
                                            </td>
                                            <td>{{ $capacitacion->modalidad }}</td>
                                            <td>{{ $capacitacion->lugar_realizacion }}</td>
                                            <td>{{ $capacitacion->fecha_inicio }}</td>
                                            <td>{{ $capacitacion->fecha_termino }}</td>
                                            <td style="min-width: 240px;">
                                                <strong>{{ ['programada' => 'Programada', 'en_ejecucion' => 'En ejecución', 'finalizada' => 'Finalizada', 'cancelada' => 'Cancelada'][$capacitacion->estado_ejecucion ?? 'programada'] ?? 'Sin definir' }}</strong>
                                                @if($capacitacion->observacion_seguimiento)
                                                    <div class="small text-muted">{{ $capacitacion->observacion_seguimiento }}</div>
                                                @endif
                                                <form method="POST" action="{{ route('capacitaciones.seguimiento', $capacitacion) }}" class="mt-2">
                                                    @csrf @method('PATCH')
                                                    <label class="form-label" for="estado-{{ $capacitacion->id }}">Estado</label>
                                                    <select class="form-select form-select-sm mb-1" id="estado-{{ $capacitacion->id }}" name="estado_ejecucion" required>
                                                        @foreach(['programada'=>'Programada', 'en_ejecucion'=>'En ejecución', 'finalizada'=>'Finalizada', 'cancelada'=>'Cancelada'] as $valor=>$nombre)
                                                            <option value="{{ $valor }}" @selected(($capacitacion->estado_ejecucion ?? 'programada') === $valor)>{{ $nombre }}</option>
                                                        @endforeach
                                                    </select>
                                                    <label class="form-label" for="obs-{{ $capacitacion->id }}">Observación</label>
                                                    <textarea class="form-control form-control-sm mb-1" id="obs-{{ $capacitacion->id }}" name="observacion_seguimiento" rows="2" maxlength="2000">{{ $capacitacion->observacion_seguimiento }}</textarea>
                                                    <button class="btn btn-sm btn-primary" type="submit">Guardar estado</button>
                                                </form>
                                            </td>
                                            <td>{{ $capacitacion->postulaciones_count ?? 0 }} / {{ $capacitacion->cantidad_cupos }}</td>
                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <a class="btn btn-sm btn-alt-primary" title="QR de asistencia" href="{{ route('admin.capacitaciones.qr', $capacitacion) }}"><i class="fa fa-qrcode"></i> QR</a>
                                                    <a type="button" href="{{ route('capacitaciones.edit', ['id' => $capacitacion->id]) }}"
                                                        class="btn btn-sm btn-alt-secondary js-bs-tooltip-enabled">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                    {{-- <tr>
                                        <th class="text-center" scope="row">1</th>
                                        <td class="fw-semibold">
                                            <a href="be_pages_generic_profile.html">Excel Básico</a>
                                        </td>
                                        <td>Presencial</td>
                                        <td>Instituto Profesional AIEP</td>
                                        <td>01-09-2026</td>
                                        <td>30-09-2026</td>
                                        <td>12 / 20</td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <a type="button" href="{{ route('verPostulaciones') }}"
                                                    class="btn btn-sm btn-alt-secondary js-bs-tooltip-enabled">
                                                    <i class="fa fa-inbox"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr> --}}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@include('backend.sections.capacitaciones.modal')

@push('scripts')
    <script>
        function mostrarOcultarSelect() {
            const modalidadRealizacion = document.getElementById('modalidadRealizacion').value;
            const contenedorCiudades = document.getElementById('contenedor-ciudades');

            // Condición: Mostrar el segundo select solo si elige 'opcion1'
            if (modalidadRealizacion === '1') {
                contenedorCiudades.hidden = false;
            } else {
                contenedorCiudades.hidden = true;
                // Opcional: Reiniciar el valor del segundo select si se oculta
                document.getElementById('ciudadRealizacion').value = '';
            }
        }
    </script>
@endpush

{{-- @push('scripts')
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}
@endpush --}}
