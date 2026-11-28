@extends('layouts.backendFuncionario')
@section('content')
<div class="content">
    <h1 class="h3">Evaluación de capacitación</h1>
    <h2 class="h5">{{ $postulacion->capacitacion->nombre_capacitacion }}</h2>
    <p>Complete esta evaluación de satisfacción para habilitar la descarga del certificado de aprobación, cuando esté disponible.</p>
    @if($postulacion->evaluacion)
        <div class="alert alert-success">Ya registró la evaluación de esta capacitación.</div>
        <a class="btn btn-primary" href="{{ route('cursos.finalizados') }}">Volver al historial</a>
    @else
        @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
        <div class="block block-rounded"><div class="block-content pb-3">
            <form method="POST" action="{{ route('evaluaciones.guardar', $postulacion) }}">@csrf
                @foreach(['contenido'=>'Calidad del contenido','relator'=>'Desempeño del relator o equipo','organizacion'=>'Organización de la capacitación','utilidad'=>'Utilidad para el trabajo'] as $campo=>$titulo)
                    <div class="mb-3"><label class="form-label" for="{{ $campo }}">{{ $titulo }}</label>
                        <select class="form-select" required name="{{ $campo }}" id="{{ $campo }}"><option value="">Seleccione una valoración</option>
                        @foreach([1=>'Muy deficiente',2=>'Deficiente',3=>'Regular',4=>'Buena',5=>'Excelente'] as $valor=>$etiqueta)
                            <option value="{{ $valor }}" @selected(old($campo) == $valor)>{{ $valor }} - {{ $etiqueta }}</option>
                        @endforeach</select></div>
                @endforeach
                <div class="mb-3"><label for="comentarios" class="form-label">Comentarios (opcional)</label><textarea class="form-control" name="comentarios" id="comentarios" rows="3" maxlength="2000">{{ old('comentarios') }}</textarea></div>
                <button type="submit" class="btn btn-primary">Enviar evaluación</button>
            </form>
        </div></div>
    @endif
</div>
@endsection
