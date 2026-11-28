@extends('layouts.backendFuncionario')

@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <div>
                    <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">Capacitaciones Disponibles</h1>

                </div>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">Inicio</li>
                        <li class="breadcrumb-item active" aria-current="page">Capacitaciones Disponibles</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="content">
        {{-- CONSTRUIR ARREGLO PARA MOSTRAR RESUMEN DE LOS CURSOS CON PEQUEÑO DETALLE --}}
        <div class="row items-push">
            {{-- EJEMPLO DE CURSO, SE UTILIZARÁ CUADRO PARA LA MUESTRA DE LOS CURSOS, SE DEFINIRÁ UNA VEZ Y SE IMPRIMIRÁ CON UN CICLO --}}
            @foreach($cursos as $curso)
            <div class="col-md-4">
                <div class="block block-rounded block-transparent d-md-flex align-items-md-stretch bg-image h-100 mb-0 js-click-ripple-enabled"
                    style="background-image: url(&quot;assets/media/photos/photo24.jpg&quot;); overflow: hidden; position: relative; z-index: 1;"
                    >
                    <div class="block-content block-content-full bg-black-50">
                        <span class="d-inline-block py-1 px-2 rounded bg-black-75 fs-sm fw-bold text-uppercase text-white">
                            Modalidad de curso
                        </span>
                        <div class="py-6">
                            <h3 class="fw-bold text-white mb-1"><a class="text-white" href="{{ route('cursos.show', $curso->id) }}">{{ $curso->nombre_capacitacion }}</a></h3>
                        </div>
                        <span class="fs-sm fw-bold text-uppercase text-white-75">
                            fecha de inicio: {{ $curso->fecha_inicio}} <br>
                            fecha de término: {{ $curso->fecha_termino}}
                        </span>
                        <div class="mt-3">
                            @php($postulacion = $postulaciones->get($curso->id))
                            @include('backendFuncionario.section.capacitacion.estadoPostulacion')
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
@endsection
