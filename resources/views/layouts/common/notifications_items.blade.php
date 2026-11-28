    @forelse($avisosRecientes as $aviso)
                        <div class="d-flex align-items-start border-bottom px-3 py-3 gap-2 {{ $aviso->read_at ? '' : 'bg-body-light' }}">
                            <div class="flex-shrink-0 pt-1">
                                <i class="fa fa-fw {{ str_contains(mb_strtolower($aviso->data['titulo'] ?? ''), 'rechaz') ? 'fa-times-circle text-danger' : (str_contains(mb_strtolower($aviso->data['titulo'] ?? ''), 'aprob') ? 'fa-check-circle text-success' : 'fa-info-circle text-primary') }}"></i>
                            </div>
                            <div class="flex-grow-1 fs-sm" style="min-width: 0; overflow-wrap: anywhere;">
                                <div class="fw-semibold">{{ $aviso->data['titulo'] ?? 'Aviso de capacitación' }}
                                    @unless($aviso->read_at)<span class="badge bg-primary ms-1">Nueva</span>@endunless
                                </div>
                                <div class="text-muted">{{ $aviso->data['mensaje'] ?? '' }}</div>
                                <small class="text-muted">{{ $aviso->created_at->format('d/m/Y H:i') }}</small>
                                @unless($aviso->read_at)
                                    <form method="POST" action="{{ route('funcionario.notificaciones.leer', $aviso->id) }}" class="mt-1">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-primary">Marcar como leída</button>
                                    </form>
                                @endunless
                            </div>
                        </div>
                    @empty
                        <div class="p-3 text-center text-muted fs-sm">No tienes notificaciones registradas.</div>
                    @endforelse
