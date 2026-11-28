<nav id="sidebar" aria-label="Main Navigation">
    <div class="bg-header-dark">
        <div class="content-header bg-white-5">
            <a class="fw-semibold text-white tracking-wide" href="/">
                <span class="smini-visible">
                    C<span class="opacity-75"></span>
                </span>
                <span class="smini-hidden">
                    Capaci<span class="opacity-75">taciones</span>
                </span>
            </a>
            <div>
                <button type="button" class="btn btn-sm btn-alt-secondary" data-toggle="class-toggle"
                    data-target="#dark-mode-toggler" data-class="far fa" onclick="Dashmix.layout('dark_mode_toggle');">
                    <i class="far fa-moon" id="dark-mode-toggler"></i>
                </button>
                <button type="button" class="btn btn-sm btn-alt-secondary d-lg-none" data-toggle="layout"
                    data-action="sidebar_close">
                    <i class="fa fa-times-circle"></i>
                </button>

            </div>
        </div>
    </div>
    <div class="js-sidebar-scroll">
        <!-- Side Navigation -->
        <div class="content-side content-side-full">
            <ul class="nav-main">
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->is('dashboard') ? ' active' : '' }}" href="/admin/dashboard">
                        <i class="nav-main-link-icon si si-home"></i>
                        <span class="nav-main-link-name">Inicio</span>
                    </a>
                </li>
                <li class="nav-main-heading">POSTULACIONES</li>
                <li class="nav-main-item">
                    <a class="nav-main-link" href="{{route('postulacionesEnCurso.index')}}">
                        <i class="nav-main-link-icon fa fa-clipboard-list"></i>
                        <span class="nav-main-link-name">Postulaciones en curso</span>
                    </a>
                </li>
                <li class="nav-main-item">
                    <a class="nav-main-link" href="{{route('postulacionesFinalizadas.index')}}">
                        <i class="nav-main-link-icon fa fa-clipboard-check"></i>
                        <span class="nav-main-link-name">Postulaciones finalizadas</span>
                    </a>
                </li>
                <li class="nav-main-heading">REPORTES</li>
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->routeIs('reportes.*') ? ' active' : '' }}" href="{{ route('reportes.index') }}">
                        <i class="nav-main-link-icon fa fa-chart-bar"></i>
                        <span class="nav-main-link-name">Reportes de postulaciones</span>
                    </a>
                </li>
                <li class="nav-main-heading">CAPACITACIONES</li>
                 <li class="nav-main-item">
                    <a class="nav-main-link" href="{{route('capacitaciones.index')}}">
                        <i class="nav-main-link-icon fa fa-file-pen"></i>
                        <span class="nav-main-link-name">Gestión de Capacitaciones</span>
                    </a>
                </li>
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->routeIs('historial.*') ? ' active' : '' }}" href="{{ route('historial.index') }}">
                        <i class="nav-main-link-icon fa fa-file-excel"></i>
                        <span class="nav-main-link-name">Historial e importación Excel</span>
                    </a>
                </li>
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->routeIs('resultados.*') ? ' active' : '' }}" href="{{ route('resultados.index') }}">
                        <i class="nav-main-link-icon fa fa-user-check"></i>
                        <span class="nav-main-link-name">Asistencia y resultados</span>
                    </a>
                </li>
                <li class="nav-main-heading">MANTENEDORES</li>
                <li class="nav-main-item">
                    <a class="nav-main-link" href="{{route('users.index')}}">
                        <i class="nav-main-link-icon fa fa-user-pen"></i>
                        <span class="nav-main-link-name">Usuarios del sistema</span>
                    </a>
                </li>
                <li class="nav-main-item">
                    <a class="nav-main-link" href="{{route('funcionarios.index')}}">
                        <i class="nav-main-link-icon fa fa-building-user"></i>
                        <span class="nav-main-link-name">Funcionarios</span>
                    </a>
                </li>
                <li class="nav-main-item">
                    <a class="nav-main-link" href="{{route('empresas-capacitadoras.index')}}">
                        <i class="nav-main-link-icon fa fa-building"></i>
                        <span class="nav-main-link-name">Empresas capacitadoras</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
