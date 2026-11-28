@extends('layouts.backendFuncionario')
@section('content')
<div class="content">
    <h1 class="fs-3">Mis notificaciones</h1>
    <div class="block block-rounded"><div class="block-content">
        @forelse($notificaciones as $notificacion)
            <div class="border-bottom py-3 {{ $notificacion->read_at ? '' : 'bg-body-light' }}">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <strong>{{ $notificacion->data['titulo'] ?? 'Aviso' }}</strong>
                        @if(!$notificacion->read_at)<span class="badge bg-primary ms-2">Nueva</span>@endif
                        <p class="mb-1">{{ $notificacion->data['mensaje'] ?? '' }}</p>
                        <small class="text-muted">{{ $notificacion->created_at->format('d/m/Y H:i') }}</small>
                    </div>
                    @if(!$notificacion->read_at)
                        <form method="POST" action="{{ route('funcionario.notificaciones.leer', $notificacion->id) }}">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-outline-primary" type="submit">Marcar leída</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <p>No tienes notificaciones registradas.</p>
        @endforelse
        <div class="mt-3">{{ $notificaciones->links() }}</div>
    </div></div>
</div>
@endsection
