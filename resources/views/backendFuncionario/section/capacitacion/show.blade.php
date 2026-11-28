@extends('layouts.backendFuncionario')

@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <div>
                    <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">Información de Capacitación</h1>

                </div>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">Inicio</li>
                        <li class="breadcrumb-item active" aria-current="page">Capacitación</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $curso->nombre_capacitacion }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="content">
        {{-- CONSTRUIR ARREGLO PARA MOSTRAR RESUMEN DE LOS CURSOS CON PEQUEÑO DETALLE --}}
        <!-- Hero -->
        <div class="bg-dark bg-image" style="background-image: url('assets/media/photos/photo23@2x.jpg');">
          <div class="bg-black-75">
            <div class="content content-full content-top">
              <div class="py-4 text-center">
                <h1 class="fw-bold text-white mb-2">
                  Curso {{ $curso->nombre_capacitacion }}
                </h1>
                <h2 class="h3 fw-normal text-white-75">
                    Modalidad: {{ $curso->modalidad }} <br>
                    Lugar de realización: {{ $curso->lugar_realizacion }} <br>
                </h2>
                @include('backendFuncionario.section.capacitacion.estadoPostulacion')
              </div>
            </div>
          </div>
        </div>
        <!-- END Hero -->

        <!-- Page Content -->
        <div class="content content-boxed">
          <!-- Meta -->
          <div class="row items-push">
            <div class="col-md-6">
              <a class="block block-rounded block-bordered block-link-shadow h-100 mb-0" href="javascript:void(0)">
                <div class="block-content block-content-full text-center bg-body-light">
                  <div class="mt-2">
                  </div>
                </div>
                <div class="block-content block-content-full text-center">
                  <div class="row g-sm">
                    <div class="col-6">
                      <div class="item item-circle mx-auto">
                        <i class="fa fa-fw fa-hourglass-half fa-2x text-dark"></i>
                      </div>
                      <p class="text-muted mb-0">
                        Horas pedagógicas: {{ $curso->cantidad_horas }}
                      </p>
                    </div>
                    <div class="col-6">
                      <div class="item item-circle mx-auto">
                        <i class="fa fa-fw fa-users fa-2x text-dark"></i>
                      </div>
                      <p class="text-muted mb-0">
                        Cupos disponibles: {{ $curso->cantidad_cupos }}
                      </p>
                    </div>
                  </div>
                </div>
              </a>
            </div>
            <div class="col-md-6">
              <div class="block block-rounded block-bordered block-link-shadow h-100 mb-0">
                <div class="block-content">
                  <table class="table table-borderless table-striped">
                    <tbody>
                      <tr>
                        <td class="fw-medium text-muted">
                          <i class="fa fa-fw fa-calendar me-1"></i> {{$curso->fecha_inicio}}
                        </td>
                      </tr>
                      <tr>
                        <td class="fw-medium text-muted">
                          <i class="fa fa-fw fa-calendar me-1"></i>{{$curso->fecha_termino}}
                        </td>
                      </tr>
                      <tr>
                        <td class="fw-medium text-muted">
                          <i class="fa fa-clock fa-shopping-basket me-1"></i>Horario: {{$curso->horario}}
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
          <!-- END Meta -->
        </div>
        <div class="content content-boxed">
          <div class="block block-rounded"><div class="block-content pb-3">
            <h3 class="fs-5">Documentos de la capacitación</h3>
            <p class="text-muted">Archivos PDF proporcionados por la Sección de Capacitaciones.</p>
            @foreach(['programa' => ['campo'=>'programa_pdf','nombre'=>'Programa de capacitación'], 'cupos' => ['campo'=>'detalle_cupos_pdf','nombre'=>'Detalle de cupos'], 'decreto' => ['campo'=>'decreto_pdf','nombre'=>'Decreto tramitado']] as $tipo => $documento)
              <div class="mb-2">
                @if($curso->{$documento['campo']})
                  <a class="btn btn-outline-primary btn-sm" href="{{ route('capacitaciones.documento', [$curso, $tipo]) }}" target="_blank" rel="noopener noreferrer"><i class="fa fa-file-pdf"></i> Ver {{ $documento['nombre'] }}</a>
                @else
                  <span class="text-muted">{{ $documento['nombre'] }}: no disponible</span>
                @endif
              </div>
            @endforeach
          </div></div>
        </div>
        <!-- END Page Content -->
    </div>
@endsection
