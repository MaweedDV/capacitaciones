@extends('layouts.backend')
@section('content')
<style>
.hist-head { display:flex; align-items:flex-start; justify-content:space-between; flex-wrap:wrap; gap:1rem; }
.hist-subtitle { color:#66788b; font-size:.94rem; max-width:800px; }
.hist-filter-card { border:1px solid #e4eaf0; border-radius:12px; background:#f8fafc; padding:1rem; }
.hist-table { width:100%; border-collapse:separate; border-spacing:0; }
.hist-table thead th { background:#f2f6fa; color:#445b72; font-size:.76rem; letter-spacing:.035em; font-weight:700; text-transform:uppercase; border-bottom:1px solid #dde5ed; padding:.85rem .75rem; white-space:nowrap; }
.hist-table tbody td { padding:.85rem .75rem; border-bottom:1px solid #e9eef3; vertical-align:middle; }
.hist-table tbody tr:hover { background:#f8fbff; }
.hist-course { font-weight:650; color:#183b5c; text-decoration:none; line-height:1.35; display:block; max-width:420px; }
.hist-course:hover { color:#176eac; text-decoration:underline; }
.hist-meta { color:#66788b; font-size:.8rem; margin-top:.25rem; }
.hist-status { display:inline-flex; align-items:center; padding:.3rem .6rem; font-size:.76rem; font-weight:650; border-radius:999px; white-space:nowrap; }
.hist-status-ok { background:#e8f7ef; color:#176b43; }
.hist-status-warn { background:#fff4df; color:#865a12; }
.hist-nowrap { white-space:nowrap; }
.hist-muted { color:#6b7d8f; font-size:.85rem; }
.hist-actions { display:flex; gap:.35rem; flex-wrap:wrap; justify-content:flex-end; }
.hist-pager { display:flex; justify-content:space-between; flex-wrap:wrap; align-items:center; gap:1rem; padding-top:1rem; }
.hist-pager .pagination { margin-bottom:0; }
@media(max-width:767px) { .hist-table { min-width:830px; } .hist-filter-card { padding:.75rem; } }
</style>
<div class="content">
    <div class="hist-head mb-4">
        <div>
            <h1 class="h3 mb-2">Historial de capacitaciones municipales</h1>
            <p class="hist-subtitle mb-0">Consulta, filtra y actualiza cursos históricos y participantes. Estos cursos no se publican para postulación.</p>
        </div>
        <a class="btn btn-outline-warning btn-sm" href="{{ route('historial.index', ['filtro' => 'fechas']) }}">
            Fechas por corregir: <strong>{{ $sinFechas }}</strong>
        </a>
    </div>

    @if(session('success')) <div class="alert alert-success" role="alert">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif

    <div class="block block-rounded mb-4">
        <div class="block-content pb-3">
            <h2 class="h5 mb-3">Importar consolidado Excel</h2>
            <form method="POST" enctype="multipart/form-data" action="{{ route('historial.importar') }}" class="d-flex flex-wrap align-items-end gap-2">
                @csrf
                <div><label class="form-label" for="archivo-historial">Archivo .xlsx (máximo 10 MB)</label><input class="form-control" id="archivo-historial" type="file" name="archivo" accept=".xlsx" required></div>
                <button class="btn btn-primary" type="submit">Importar historial</button>
            </form>
            <p class="hist-muted mt-2 mb-0">Los cursos históricos se conservan separados de las capacitaciones abiertas a postulación.</p>
        </div>
    </div>

    <div class="block block-rounded">
        <div class="block-content pb-3">
            <div class="d-flex justify-content-between flex-wrap align-items-center gap-2 mb-3">
                <h2 class="h5 mb-0">Cursos registrados</h2>
                <span class="hist-muted">{{ number_format($cursos->total(), 0, ',', '.') }} resultados</span>
            </div>
            <form id="filtros-historial" class="hist-filter-card mb-3" method="GET" action="{{ route('historial.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-4 col-md-6">
                        <label for="buscar-historial" class="form-label">Buscar curso o funcionario</label>
                        <input type="search" class="form-control" id="buscar-historial" name="buscar" maxlength="150" value="{{ $busqueda }}" placeholder="Nombre, RUT, institución o ciudad">
                    </div>
                    <div class="col-lg-2 col-md-3 col-6">
                        <label for="estado-historial" class="form-label">Estado</label>
                        <select id="estado-historial" name="filtro" class="form-select">
                            <option value="todos" @selected($filtro==='todos')>Todos</option>
                            <option value="fechas" @selected($filtro==='fechas')>Fechas incompletas</option>
                            <option value="pendientes" @selected($filtro==='pendientes')>Pendientes</option>
                            <option value="revisados" @selected($filtro==='revisados')>Revisados</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-3 col-6">
                        <label for="anio-historial" class="form-label">Año de inicio</label>
                        <select id="anio-historial" name="anio" class="form-select">
                            <option value="">Todos los años</option>
                            @foreach($anios as $year)
                                <option value="{{ $year }}" @selected($anio === (string)$year)>{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-6 col-6">
                        <label for="orden-historial" class="form-label">Orden</label>
                        <select id="orden-historial" name="orden" class="form-select">
                            <option value="recientes" @selected($orden==='recientes')>Más recientes</option>
                            <option value="antiguos" @selected($orden==='antiguos')>Más antiguos</option>
                            <option value="nombre" @selected($orden==='nombre')>Nombre A–Z</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-6 col-6">
                        <label for="pagina-historial" class="form-label">Por página</label>
                        <select id="pagina-historial" name="por_pagina" class="form-select">
                            @foreach([10,25,50,100] as $cantidad)
                                <option value="{{ $cantidad }}" @selected($porPagina===$cantidad)>{{ $cantidad }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 d-flex flex-wrap gap-2">
                        <button class="btn btn-primary" type="submit">Aplicar filtros</button>
                        <a class="btn btn-outline-secondary" href="{{ route('historial.index') }}">Limpiar</a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="hist-table" aria-label="Listado de capacitaciones históricas">
                    <thead>
                        <tr>
                            <th scope="col">Capacitación</th>
                            <th scope="col">Fechas</th>
                            <th scope="col">Horas</th>
                            <th scope="col">Participantes</th>
                            <th scope="col">Revisión</th>
                            <th scope="col">PDF</th>
                            <th scope="col" class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($cursos as $curso)
                        @php $pdf = (int)(bool)$curso->programa_pdf + (int)(bool)$curso->detalle_cupos_pdf + (int)(bool)$curso->decreto_pdf; @endphp
                        <tr>
                            <td>
                                <a class="hist-course" href="{{ route('historial.ver', $curso) }}">{{ $curso->nombre }}</a>
                                <div class="hist-meta">{{ $curso->institucion ?: 'Institución sin registrar' }}@if($curso->ciudad) · {{ $curso->ciudad }} @endif</div>
                            </td>
                            <td class="hist-nowrap">
                                <div><span class="hist-muted">Inicio:</span> {{ $curso->fecha_inicio ? $curso->fecha_inicio->format('d/m/Y') : 'Por corregir' }}</div>
                                <div><span class="hist-muted">Término:</span> {{ $curso->fecha_termino ? $curso->fecha_termino->format('d/m/Y') : 'Por corregir' }}</div>
                            </td>
                            <td class="hist-nowrap">{{ $curso->horas_pedagogicas ?? '—' }}</td>
                            <td>{{ $curso->participantes_count }}</td>
                            <td><span class="hist-status {{ $curso->estado_revision === 'revisado' ? 'hist-status-ok' : 'hist-status-warn' }}">{{ $curso->estado_revision === 'revisado' ? 'Revisado' : 'Pendiente' }}</span></td>
                            <td class="hist-nowrap">{{ $pdf }} / 3</td>
                            <td><div class="hist-actions">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('historial.ver', $curso) }}" aria-label="Ver detalles de {{ $curso->nombre }}">Ver</a>
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('historial.editar', $curso) }}" aria-label="Editar {{ $curso->nombre }}">Editar</a>
                            </div></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 hist-muted">No se encontraron cursos para los filtros seleccionados.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="hist-pager">
                <p class="hist-muted mb-0">@if($cursos->total() > 0)Mostrando {{ $cursos->firstItem() }}–{{ $cursos->lastItem() }} de {{ number_format($cursos->total(), 0, ',', '.') }} cursos @else 0 cursos @endif</p>
                {{ $cursos->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection
