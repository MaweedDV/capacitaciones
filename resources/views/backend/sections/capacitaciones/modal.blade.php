<div class="modal fade" id="modal-block-fromleft" tabindex="-1" role="dialog" aria-labelledby="modal-block-fromleft"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title text-center">Nueva Capacitación</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <form enctype="multipart/form-data" method="POST" action="{{ route('capacitaciones.store') }}">
                    @csrf
                    <div class="block-content">
                        @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
                        <div class="row mb-4">
                            @include('backend.sections.capacitaciones.calendario')
                            <div class="col-6">
                                <label class="form-label" for="example-ltf-email2">Nombre Capacitación</label>
                                <input type="text" class="form-control form-control" id="nombreCapacitacion" name="nombreCapacitacion"
                                    placeholder="Ingrese nombre de la capacitación">
                                @error('nombreCapacitacion')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-6">
                                <label class="form-label" for="example-ltf-email2">Lugar de Realización</label>
                                <input type="text" class="form-control form-control" id="lugarRealizacion" name="lugarRealizacion"
                                    placeholder="Ingrese lugar de realización">
                                @error('lugarRealizacion')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                             <div class="col-6">
                                <label class="form-label" for="example-ltf-email2">Fecha de Inicio</label>
                                <input type="date" class="form-control form-control" id="fechaInicio" name="fechaInicio"
                                    placeholder="Ingrese fecha de inicio">
                                @error('fechaInicio')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                             <div class="col-6">
                                <label class="form-label" for="example-ltf-email2">Fecha de Término</label>
                                <input type="date" class="form-control form-control" id="fechaTermino" name="fechaTermino"
                                    placeholder="Ingrese fecha de término">
                                @error('fechaTermino')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                             <div class="col-6">
                                <label class="form-label" for="example-ltf-email2">Cantidad de días</label>
                                <input type="number" class="form-control form-control" id="cantidadDias" name="cantidadDias"
                                    placeholder="Ingrese cantidad de días">
                                @error('cantidadDias')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                             <div class="col-6">
                                <label class="form-label" for="example-ltf-email2">Cantidad de horas pedagógicas</label>
                                <input type="number" class="form-control form-control" id="cantidadHoras" name="cantidadHoras"
                                    placeholder="Ingrese cantidad de horas">
                                @error('cantidadHoras')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                             <div class="col-6">
                                <label class="form-label" for="example-ltf-email2">Fecha de Inicio Postulación</label>
                                <input type="datetime-local" class="form-control form-control" id="fechaInicioPostulacion" name="fechaInicioPostulacion"
                                    placeholder="Ingrese fecha de inicio de postulación">
                                @error('fechaInicioPostulacion')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                             <div class="col-6">
                                <label class="form-label" for="example-ltf-email2">Fecha de Fin Postulación</label>
                                <input type="datetime-local" class="form-control form-control" id="fechaFinPostulacion" name="fechaFinPostulacion"
                                    placeholder="Ingrese fecha de fin de postulación">
                                @error('fechaFinPostulacion')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                              <div class="col-12">
                                <label class="form-label" for="example-select-floating">Seleccione horario de realización</label>
                                <select class="form-select" id="example-select-floating" name="horario"
                                    aria-label="Floating label select example">
                                    <option selected="" disabled>Seleccione un horario</option>
                                    <option value="1">Horario A.M</option>
                                    <option value="2">Horario P.M</option>
                                    <option value="3">Todo el día</option>
                                </select>
                            </div>
                             <div class="col-12">
                                <label class="form-label" for="example-select-floating">Seleccione empresa capacitante</label>
                                <select class="form-select" id="empresaCapacitante" name="empresaCapacitante" required>
                                    <option value="">Seleccione empresa capacitadora</option>
                                    @foreach ($empresas as $empresa)
                                        <option value="{{ $empresa->id }}" @selected(old('empresaCapacitante') == $empresa->id)>{{ $empresa->nombre_empresa }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label" for="example-ltf-email2">Cantidad de cupos</label>
                                <input type="number" class="form-control form-control" id="cantidadCupos" name="cantidadCupos"
                                    placeholder="Ingrese cantidad de cupos">
                                @error('cantidadCupos')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-6">
                                <label class="form-label" for="example-ltf-email2">Costo de Inscripción</label>
                                <input type="text" class="form-control form-control" id="costoInscripcion" name="costoInscripcion"
                                    placeholder="Ingrese costo de inscripción">
                                @error('costoInscripcion')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="example-ltf-email2">Adjunto PDF de Programa</label>
                                <input type="file" class="form-control form-control" id="adjuntoPrograma" name="adjuntoPrograma"
                                    placeholder="Ingrese adjunto de programa" accept="application/pdf">
                                @error('adjuntoPrograma')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="example-ltf-email2">Adjunto PDF Detalle Cupos</label>
                                <input type="file" class="form-control form-control" id="adjuntoDetalleCupos" name="adjuntoDetalleCupos"
                                    placeholder="Ingrese adjunto de detalle de cupos" accept="application/pdf">
                                @error('adjuntoDetalleCupos')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="example-ltf-email2">Adjunto PDF Decreto tramitado</label>
                                <input type="file" class="form-control form-control" id="adjuntoDecretoTramitado" name="adjuntoDecretoTramitado"
                                    placeholder="Ingrese adjunto de decreto trámitado" accept="application/pdf">
                                @error('adjuntoDecretoTramitado')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                             <div class="col-12">
                                <label class="form-label" for="example-select-floating">Modalidad de realización</label>
                                <select class="form-select" id="modalidadRealizacion" name="modalidadRealizacion"
                                    aria-label="Floating label select example" onchange="mostrarOcultarSelect()">
                                    <option selected="" disabled>Seleccione una modalidad de realización</option>
                                    <option value="1">Presencial</option>
                                    <option value="2">Virtual</option>
                                </select>
                            </div>
                             <div id="contenedor-ciudades" class="col-12" hidden>
                                <label class="form-label" for="selectCiudades">Ciudad de Realización</label>
                                <select class="form-select" id="ciudadRealizacion" name="ciudadRealizacion"
                                    aria-label="Floating label select example">
                                    <option selected="" disabled>Seleccione una ciudad de realización</option>
                                    <option value="1">Santiago</option>
                                    <option value="2">Puerto Montt</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="observaciones">Observaciones:</label>
                                <textarea class="form-control" id="observaciones" name="observaciones" rows="4" placeholder="Textarea content.."></textarea>
                                @error('observaciones')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="block-content block-content-full text-end bg-body">
                        <button type="button" class="btn btn-sm btn-alt-secondary"
                            data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-sm btn-primary">Aceptar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



