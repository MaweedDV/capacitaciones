@extends('layouts.backendFuncionario')

@section('content')

    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <div>
                    <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">Confirmación de información para postulación.</h1>

                </div>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">Capacitaciones</li>
                        <li class="breadcrumb-item">Confirmación de informaación</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="row items-push">
            <div class="col-md-12">
                <div class="block block-rounded">
                    <form method="POST" action="{{ route('capacitacion.postular.confirmar') }}">
                        @csrf
                        <div class="block-content">
                            <div class="row mb-4">
                                <div class="col-6">
                                    <label class="form-label" for="example-ltf-email2">Nombre funcionario</label>
                                    <input type="text" class="form-control form-control" id="nombreFuncionario"
                                        name="nombreFuncionario" disabled="true" placeholder="Nombre Funcionario" value="{{ old('nombreFuncionario', $funcionario->nombre." ".$funcionario->apellido_paterno." ".$funcionario->apellido_materno) }}">
                                    @error('nombreFuncionario')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-6">
                                    <label class="form-label" for="example-ltf-email2">Rut</label>
                                    <input type="text" class="form-control form-control" id="rut"
                                        name="rut" disabled="true" placeholder="Rut" value="{{ old('rut', $funcionario->rut) }}">
                                    @error('rut')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-6">
                                    <label class="form-label" for="example-ltf-email2">Calidad Juridica</label>
                                    <input type="text" class="form-control form-control" id="calidadJuridica"
                                        name="calidadJuridica" disabled="true" placeholder="Calidad Juridica" value="{{ old('calidadJuridica', $funcionario->id_calidad_juridica) }}">
                                    @error('calidadJuridica')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-6">
                                    <label class="form-label" for="example-ltf-email2">Dirección/Depto.</label>
                                    <input type="text" class="form-control form-control" id="direccion"
                                        name="direccion" disabled="true" placeholder="Dirección/Depto." value="{{ old('direccion', $funcionario->id_area) }}">
                                    @error('direccion')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-6">
                                    <label class="form-label" for="example-ltf-email2">Correo</label>
                                    <input type="text" class="form-control form-control" id="correo"
                                        name="correo" disabled="true" placeholder="Correo" value="{{ old('correo', $funcionario->email) }}">
                                    @error('correo')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">Información del curso seleccionado.</h1>

                                <div class="col-12">
                                    <label class="form-label" for="example-ltf-email2">Nombre del Curso</label>
                                    <input type="text" class="form-control form-control" id="nombre_capacitacion"
                                        name="nombre_capacitacion" disabled="true" placeholder="Nombre del Curso" value="{{ old('nombre_capacitacion', $curso->nombre_capacitacion) }}">
                                    @error('nombre_capacitacion')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                 <div class="col-6">
                                    <label class="form-label" for="example-ltf-email2">Fecha Inicio</label>
                                    <input type="text" class="form-control form-control" id="fecha_inicio"
                                        name="fecha_inicio" disabled="true" placeholder="Fecha Inicio" value="{{ old('fecha_inicio', $curso->fecha_inicio) }}">
                                    @error('fecha_inicio')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                 <div class="col-6">
                                    <label class="form-label" for="example-ltf-email2">Fecha Término</label>
                                    <input type="text" class="form-control form-control" id="fecha_termino"
                                        name="fecha_termino" disabled="true" placeholder="Fecha Término" value="{{ old('fecha_termino', $curso->fecha_termino) }}">
                                    @error('fecha_termino')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="col-6">
                                    <label class="form-label" for="example-ltf-email2">Lugar de Realización</label>
                                    <input type="text" class="form-control form-control" id="lugar_realizacion"
                                        name="lugar_realizacion" disabled="true" placeholder="Lugar de Realización" value="{{ old('lugar_realizacion', $curso->lugar_realizacion) }}">
                                    @error('lugar_realizacion')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-6">
                                    <label class="form-label" for="example-ltf-email2">Ciudad</label>
                                    <input type="text" class="form-control form-control" id="ciudad"
                                        name="ciudad" disabled="true" placeholder="Ciudad" value="{{ old('ciudad', $curso->id_ciudad) }}">
                                    @error('ciudad')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-6">
                                    <label class="form-label" for="example-ltf-email2">Modalidad</label>
                                    <input type="text" class="form-control form-control" id="modalidad"
                                        name="modalidad" disabled="true" placeholder="Modalidad" value="{{ old('modalidad', $curso->modalidad) }}">
                                    @error('modalidad')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                 <div class="col-6">
                                    <label class="form-label" for="example-ltf-email2">Costo de Inscripción</label>
                                    <input type="text" class="form-control form-control" id="costo_inscripcion"
                                        name="costo_inscripcion" disabled="true" placeholder="Costo de Inscripción" value="{{ old('costo_inscripcion', $curso->costo_inscripcion) }}">
                                    @error('costo_inscripcion')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                 <div class="col-6">
                                    <label class="form-label" for="example-ltf-email2">Días de capacitación</label>
                                    <input type="text" class="form-control form-control" id="cantidad_dias"
                                        name="cantidad_dias" disabled="true" placeholder="Días de capacitación" value="{{ old('cantidad_dias', $curso->cantidad_dias) }}">
                                    @error('cantidad_dias')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-6">
                                    <label class="form-label" for="example-ltf-email2">Cantidad de Horas</label>
                                    <input type="text" class="form-control form-control" id="cantidad_horas"
                                        name="cantidad_horas" disabled="true" placeholder="Cantidad de Horas" value="{{ old('cantidad_horas', $curso->cantidad_horas) }}">
                                    @error('cantidad_horas')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-6">
                                    <label class="form-label" for="example-ltf-email2">Jefe directo</label>
                                    <input type="text" class="form-control form-control" id="jefe_directo"
                                        name="jefe_directo" required maxlength="100" placeholder="Ingrese nombre de su jefatura directa" value="{{ old('jefe_directo') }}">
                                    @error('jefe_directo')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                 <div class="col-6">
                                    <label class="form-label" for="example-ltf-email2">Correo Jefe directo</label>
                                    <input type="text" class="form-control form-control" id="correo_jefe_directo"
                                        name="correo_jefe_directo" disabled="true" placeholder="FALTA BD DE JEFATURAS ACTIVAS PARA SER INDICADAS EN FORMULARIO DE POSTULACION" value="">
                                    @error('correo_jefe_directo')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label for="observaciones">Observaciones:</label>
                                    <textarea class="form-control" id="observaciones" name="observaciones" rows="4"
                                        placeholder="Ingrese justificación de su postulación" required maxlength="2000" ></textarea>
                                    @error('observaciones')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                 <input type="hidden" name="curso_id" value="{{$curso->id}}">
                            </div>
                        </div>
                        <div class="block-content block-content-full text-end">
                            <a href="{{ route('cursos.disponibles') }}" class="btn btn-sm btn-alt-secondary">Volver</a>
                            <button type="submit" class="btn btn-sm btn-primary">Enviar postulación</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
