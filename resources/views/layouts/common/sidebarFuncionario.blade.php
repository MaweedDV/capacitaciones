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
                    <a class="nav-main-link{{ request()->is('funcionario.dashboard') ? ' active' : '' }}" href="{{ route('funcionario.dashboard') }}">
                        <i class="nav-main-link-icon si si-home"></i>
                        <span class="nav-main-link-name">Inicio</span>
                    </a>
                </li>
                <li class="nav-main-item">
                    <a class="nav-main-link{{ request()->routeIs('funcionario.notificaciones*') ? ' active' : '' }}" href="{{ route('funcionario.notificaciones') }}">
                        <i class="nav-main-link-icon fa fa-bell"></i>
                        <span class="nav-main-link-name">Notificaciones ({{ auth()->user()->unreadNotifications()->count() }})</span>
                    </a>
                </li>
                <li class="nav-main-heading">POSTULACIONES</li>
                <li class="nav-main-item">
                    <a class="nav-main-link" href="{{route('cursos.postulados')}}">
                        <i class="nav-main-link-icon fa fa-clipboard-list"></i>
                        <span class="nav-main-link-name">Mis Postulaciones</span>
                    </a>
                </li>
                <li class="nav-main-heading">CAPACITACIONES</li>
                 <li class="nav-main-item">
                    <a class="nav-main-link" href="{{route('cursos.disponibles')}}">
                        <i class="nav-main-link-icon fa fa-file-pen"></i>
                        <span class="nav-main-link-name">Capacitaciones disponibles</span>
                    </a>
                </li>
                <li class="nav-main-item">
                    <a class="nav-main-link" href="{{route('cursos.finalizados')}}">
                        <i class="nav-main-link-icon fa fa-clipboard-check"></i>
                        <span class="nav-main-link-name">Capacitaciones realizadas</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>









