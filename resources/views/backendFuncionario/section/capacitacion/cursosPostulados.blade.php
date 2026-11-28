@extends('layouts.backendFuncionario')

@section('content')
    <div class="bg-body-light">
        <div class="content content-full">

            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <div>
                    <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">Mis cursos</h1>

                </div>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">Mis cursos</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="row items-push">
            <div class="col-md-12">
                <div class="block block-rounded">
            <div class="block-header block-header-default">
              <h3 class="block-title">Mis postulaciones en curso</h3>
              <div class="block-options">
              </div>
            </div>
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
                    <th>Estado de postulación</th>
                    <th>Seguimiento de capacitación</th>
                    <th>Observación de resolución</th>
                    <th class="text-center" style="width: 100px;">Ver</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach ($funcionario as $curso)
                        <tr>
                        <th class="text-center" scope="row">{{ $curso->id }}</th>
                        <td class="fw-semibold">
                            <a href="{{ route('cursos.show', $curso->capacitacion->id) }}">{{ $curso->capacitacion->nombre_capacitacion }}</a>
                        </td>
                        <td>{{ $curso->capacitacion->modalidad }}</td>
                        <td>{{ $curso->capacitacion->lugar_realizacion }}</td>
                        <td>{{ $curso->capacitacion->fecha_inicio }}</td>
                        <td>{{ $curso->capacitacion->fecha_termino }}</td>
                        <td>{{ [0 => 'Pendiente', 1 => 'Aprobada', 2 => 'Rechazada'][$curso->confirmacion_postulacion] ?? 'Sin definir' }}</td>
                        <td>{{ ['programada' => 'Programada', 'en_ejecucion' => 'En ejecución', 'finalizada' => 'Finalizada', 'cancelada' => 'Cancelada'][$curso->capacitacion->estado_ejecucion ?? 'programada'] ?? 'Sin definir' }}</td>
                        <td>{{ (int) $curso->confirmacion_postulacion === 0 ? 'Aún no se resuelve' : ($curso->observacion_resolucion ?: 'Sin observaciones') }}</td>
                        <td class="text-center">
                            <div class="btn-group">
                            <a type="button" href="{{ route('cursos.show', $curso->capacitacion->id) }}" class="btn btn-sm btn-alt-secondary js-bs-tooltip-enabled">
                                <i class="fa fa-inbox"></i>
                            </a>
                            </div>
                        </td>
                        </tr>
                    @endforeach
                </tbody>
              </table>
            </div>
          </div>
            </div>
        </div>
    </div>
@endsection

{{-- @include('backend.sections.users.modal') --}}

{{-- @push('scripts')
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}
@endpush --}}
