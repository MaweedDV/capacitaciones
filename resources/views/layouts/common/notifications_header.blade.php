{{-- Campana de notificaciones del funcionario autenticado. --}}
@auth
    @if(auth()->user()->role === 'funcionario')
        @php
            $avisosRecientes = auth()->user()->notifications()->latest()->limit(5)->get();
            $avisosSinLeer = auth()->user()->unreadNotifications()->count();
        @endphp
        <div class="dropdown d-inline-block" data-notificaciones-url="{{ route('funcionario.notificaciones.resumen') }}" id="notificaciones-campana">
            <button type="button" class="btn btn-alt-secondary position-relative"
                id="page-header-notifications-dropdown" data-bs-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false"
                aria-label="Notificaciones: {{ $avisosSinLeer }} sin leer">
                <i class="fa fa-fw fa-bell"></i>
                <span id="notificaciones-contador" @if($avisosSinLeer === 0) hidden @endif class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        <span id="notificaciones-cifra">{{ $avisosSinLeer > 99 ? '99+' : $avisosSinLeer }}</span>
                        <span class="visually-hidden">notificaciones sin leer</span>
                    </span>
            </button>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                aria-labelledby="page-header-notifications-dropdown" style="max-width: min(92vw, 420px);">
                <div class="bg-primary-dark rounded-top fw-semibold text-white text-center p-3">
                    Notificaciones
                    <span id="notificaciones-sin-leer" @if($avisosSinLeer === 0) hidden @endif class="badge bg-light text-dark ms-1">{{ $avisosSinLeer }} sin leer</span>
                </div>
                <div id="notificaciones-lista" style="max-height: 360px; overflow-y: auto;">
                    @include('layouts.common.notifications_items')
                </div>
                <div class="p-2 border-top">
                    <a class="btn btn-alt-primary w-100 text-center" href="{{ route('funcionario.notificaciones') }}">
                        <i class="fa fa-fw fa-eye opacity-50 me-1"></i> Ver todas
                    </a>
                </div>
            </div>

        <script>
        (() => {
            const raiz = document.getElementById('notificaciones-campana');
            if (!raiz || raiz.dataset.pollingActivo === '1') return;
            raiz.dataset.pollingActivo = '1';
            const lista = document.getElementById('notificaciones-lista');
            const contador = document.getElementById('notificaciones-contador');
            const etiqueta = document.getElementById('notificaciones-sin-leer');
            const boton = document.getElementById('page-header-notifications-dropdown');
            let consultando = false;

            async function actualizar() {
                if (document.hidden || consultando) return;
                consultando = true;
                try {
                    const respuesta = await fetch(raiz.dataset.notificacionesUrl, {
                        credentials: 'same-origin', cache: 'no-store',
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (!respuesta.ok) return;
                    const datos = await respuesta.json();
                    const cantidad = Number(datos.sin_leer) || 0;
                    contador.hidden = cantidad === 0;
                    document.getElementById('notificaciones-cifra').textContent = cantidad > 99 ? '99+' : String(cantidad);
                    etiqueta.hidden = cantidad === 0;
                    etiqueta.textContent = `${cantidad} sin leer`;
                    boton.setAttribute('aria-label', `Notificaciones: ${cantidad} sin leer`);
                    // Se actualiza el contenido solo si el usuario no está interactuando con el menú.
                    if (!raiz.querySelector('.dropdown-menu.show')) {
                        lista.innerHTML = datos.html;
                    }
                } catch (_) {
                    // Ante una caída de red se mantiene la información visible.
                } finally {
                    consultando = false;
                }
            }

            raiz.addEventListener('submit', async (evento) => {
                const formulario = evento.target.closest('form');
                if (!formulario || !formulario.querySelector('input[name="_method"][value="PATCH"]')) return;
                evento.preventDefault();
                const botonEnviar = formulario.querySelector('button[type="submit"]');
                if (botonEnviar) botonEnviar.disabled = true;
                try {
                    const respuesta = await fetch(formulario.action, {
                        method: 'POST', body: new FormData(formulario), credentials: 'same-origin',
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (!respuesta.ok) throw new Error('No se pudo actualizar');
                    // Cierra el menú si está abierto para actualizarlo inmediatamente.
                    const menu = raiz.querySelector('.dropdown-menu');
                    if (window.bootstrap && window.bootstrap.Dropdown) {
                        window.bootstrap.Dropdown.getInstance(boton)?.hide();
                    } else {
                        menu.classList.remove('show');
                        boton.classList.remove('show');
                        boton.setAttribute('aria-expanded', 'false');
                    }
                    await actualizar();
                } catch (_) {
                    // Conserva la opción clásica de marcar como leído.
                    formulario.submit();
                } finally {
                    if (botonEnviar) botonEnviar.disabled = false;
                }
            });
            document.addEventListener('visibilitychange', () => { if (!document.hidden) actualizar(); });
            boton.addEventListener('click', () => { actualizar(); });
            raiz.addEventListener('hidden.bs.dropdown', actualizar);
            setInterval(actualizar, 15000);
        })();
        </script>
        </div>
    @endif
@endauth
