@extends('layouts.backend')

@section('content')

    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <div>
                    <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">Editar Capacitación</h1>

                </div>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">Capacitaciones</li>
                        <li class="breadcrumb-item">Editar Capacitación</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="row items-push">
            <div class="col-md-12">
                <div class="block block-rounded">
                    <form enctype="multipart/form-data" method="POST" action="{{ route('capacitaciones.update', $capacitacion->id) }}">
                        @csrf
                        <div class="block-content">
                            @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
                        <div class="row mb-4">
                            @include('backend.sections.capacitaciones.calendario')
                                <div class="col-6">
                                    <label class="form-label" for="example-ltf-email2">Nombre Capacitación</label>
                                    <input type="text" class="form-control form-control" id="nombreCapacitacion"
                                        name="nombreCapacitacion" placeholder="Ingrese nombre de la capacitación" value="{{ old('nombreCapacitacion', $capacitacion->nombre_capacitacion) }}">
                                    @error('nombreCapacitacion')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-6">
                                    <label class="form-label" for="example-ltf-email2">Lugar de Realización</label>
                                    <input type="text" class="form-control form-control" id="lugarRealizacion"
                                        name="lugarRealizacion" placeholder="Ingrese lugar de realización" value="{{ old('lugarRealizacion', $capacitacion->lugar_realizacion) }}">
                                    @error('lugarRealizacion')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-6">
                                    <label class="form-label" for="example-ltf-email2">Fecha de Inicio</label>
                                    <input type="date" class="form-control form-control" id="fechaInicio"
                                        name="fechaInicio" placeholder="Ingrese fecha de inicio" value="{{ old('fechaInicio', $capacitacion->fecha_inicio) }}">
                                    @error('fechaInicio')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-6">
                                    <label class="form-label" for="example-ltf-email2">Fecha de Término</label>
                                    <input type="date" class="form-control form-control" id="fechaTermino"
                                        name="fechaTermino" placeholder="Ingrese fecha de término" value="{{ old('fechaTermino', $capacitacion->fecha_termino) }}">
                                    @error('fechaTermino')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-6">
                                    <label class="form-label" for="example-ltf-email2">Cantidad de días</label>
                                    <input type="number" class="form-control form-control" id="cantidadDias"
                                        name="cantidadDias" placeholder="Ingrese cantidad de días" value="{{ old('cantidadDias', $capacitacion->cantidad_dias) }}">
                                    @error('cantidadDias')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-6">
                                    <label class="form-label" for="example-ltf-email2">Cantidad de horas pedagógicas</label>
                                    <input type="number" class="form-control form-control" id="cantidadHoras"
                                        name="cantidadHoras" placeholder="Ingrese cantidad de horas" value="{{ old('cantidadHoras', $capacitacion->cantidad_horas) }}">
                                    @error('cantidadHoras')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="example-select-floating">Seleccione horario de
                                        realización</label>
                                    <select class="form-select" id="example-select-floating" name="horario"
                                        aria-label="Floating label select example" value="">
                                        <option selected="{{ old('horario', $capacitacion->horario) }}">{{ old('horario', $capacitacion->horario) }}</option>
                                        <option value="1">Horario A.M</option>
                                        <option value="2">Horario P.M</option>
                                        <option value="3">Todo el día</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="example-select-floating">Seleccione empresa
                                        capacitante</label>
                                    <select class="form-select" id="empresaCapacitante" name="empresaCapacitante" required>
                                        <option value="">Seleccione empresa capacitadora</option>
                                        @foreach ($empresas as $empresa)
                                            <option value="{{ $empresa->id }}" @selected(old('empresaCapacitante', $capacitacion->id_empresa) == $empresa->id)>{{ $empresa->nombre_empresa }}</option>
                                        @endforeach
                                        @if (!$empresas->contains('id', $capacitacion->id_empresa))
                                            @php($anterior = \App\Models\Empresa::find($capacitacion->id_empresa))
                                            @if($anterior)
                                                <option value="{{ $anterior->id }}" @selected(old('empresaCapacitante', $capacitacion->id_empresa) == $anterior->id)>{{ $anterior->nombre_empresa }} (inactiva)</option>
                                            @endif
                                        @endif
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label" for="example-ltf-email2">Cantidad de cupos</label>
                                    <input type="number" class="form-control form-control" id="cantidadCupos"
                                        name="cantidadCupos" placeholder="Ingrese cantidad de cupos" value="{{ old('cantidadCupos', $capacitacion->cantidad_cupos) }}">
                                    @error('cantidadCupos')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-6">
                                    <label class="form-label" for="example-ltf-email2">Costo de Inscripción</label>
                                    <input type="text" class="form-control form-control" id="costoInscripcion"
                                        name="costoInscripcion" placeholder="Ingrese costo de inscripción" value="{{ old('costoInscripcion', $capacitacion->costo_inscripcion) }}">
                                    @error('costoInscripcion')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="example-ltf-email2">Adjunto PDF de Programa</label>
                                    <input type="file" class="form-control" id="adjuntoPrograma" name="adjuntoPrograma" accept="application/pdf">
                                    @if($capacitacion->programa_pdf)
                                      <div class="small mt-1">PDF guardado: <a href="{{ route('capacitaciones.documento', [$capacitacion, 'programa']) }}" target="_blank" rel="noopener noreferrer">Ver programa</a>. Suba otro PDF para reemplazar el actual.</div>
                                    @endif
                                    @error('adjuntoPrograma')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="example-ltf-email2">Adjunto PDF Detalle Cupos</label>
                                    <input type="file" class="form-control" id="adjuntoDetalleCupos" name="adjuntoDetalleCupos" accept="application/pdf">
                                    @if($capacitacion->detalle_cupos_pdf)
                                      <div class="small mt-1">PDF guardado: <a href="{{ route('capacitaciones.documento', [$capacitacion, 'cupos']) }}" target="_blank" rel="noopener noreferrer">Ver detalle de cupos</a>. Suba otro PDF para reemplazar el actual.</div>
                                    @endif
                                    @error('adjuntoDetalleCupos')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="example-ltf-email2">Adjunto PDF Decreto
                                        tramitado</label>
                                    <input type="file" class="form-control" id="adjuntoDecretoTramitado" name="adjuntoDecretoTramitado" accept="application/pdf">
                                    @if($capacitacion->decreto_pdf)
                                      <div class="small mt-1">PDF guardado: <a href="{{ route('capacitaciones.documento', [$capacitacion, 'decreto']) }}" target="_blank" rel="noopener noreferrer">Ver decreto tramitado</a>. Suba otro PDF para reemplazar el actual.</div>
                                    @endif
                                    @error('adjuntoDecretoTramitado')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-6">
                                    <label class="form-label" for="fechaInicioPostulacion">Inicio de postulación</label>
                                    <input type="datetime-local" class="form-control" id="fechaInicioPostulacion" name="fechaInicioPostulacion" required
                                        value="{{ old('fechaInicioPostulacion', optional($capacitacion->fecha_inicio_postulacion)->format('Y-m-d\TH:i')) }}">
                                </div>
                                <div class="col-6">
                                    <label class="form-label" for="fechaFinPostulacion">Fin de postulación</label>
                                    <input type="datetime-local" class="form-control" id="fechaFinPostulacion" name="fechaFinPostulacion" required
                                        value="{{ old('fechaFinPostulacion', optional($capacitacion->fecha_fin_postulacion)->format('Y-m-d\TH:i')) }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="example-select-floating">Modalidad de
                                        realización</label>
                                    <select class="form-select" id="modalidadRealizacion" name="modalidadRealizacion"
                                        aria-label="Floating label select example" onchange="mostrarOcultarSelect()" value="{{ old('modalidadRealizacion', $capacitacion->modalidad) }}">
                                        
                                        <option value="1" @selected(old('modalidadRealizacion', $capacitacion->modalidad) == 1)>Presencial</option>
                                        <option value="2" @selected(old('modalidadRealizacion', $capacitacion->modalidad) == 2)>Virtual</option>
                                    </select>
                                </div>
                                <div id="contenedor-ciudades" class="col-12" @if(old('modalidadRealizacion', $capacitacion->modalidad) != 1) hidden @endif>
                                    <label class="form-label" for="selectCiudades">Ciudad de Realización</label>
                                    <select class="form-select" id="ciudadRealizacion" name="ciudadRealizacion"
                                        aria-label="Floating label select example" value="{{ old('ciudadRealizacion', $capacitacion->ciudad_realizacion) }}">
                                        
                                        <option value="1" @selected(old('ciudadRealizacion', $capacitacion->id_ciudad) == 1)>Santiago</option>
                                        <option value="2" @selected(old('ciudadRealizacion', $capacitacion->id_ciudad) == 2)>Puerto Montt</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="observaciones">Observaciones:</label>
                                    <textarea class="form-control" id="observaciones" name="observaciones" rows="4"
                                        placeholder="Textarea content.." >{{ old('observaciones', $capacitacion->observaciones) }}</textarea>
                                    @error('observaciones')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="block-content block-content-full text-end">
                            <a href="{{ route('capacitaciones.index') }}" class="btn btn-sm btn-alt-secondary">Volver</a>
                            <button type="submit" class="btn btn-sm btn-primary">Modificar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
