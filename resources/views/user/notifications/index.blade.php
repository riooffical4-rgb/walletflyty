<x-app-layout>
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Notifikasi</h4>
            @if($unreadCount > 0)
                <form action="{{ route('notifications.read-all') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary btn-sm rounded-pill">
                        <i class="bi bi-check-all me-1"></i> Tandai Semua Dibaca ({{ $unreadCount }})
                    </button>
                </form>
            @endif
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="list-group list-group-flush">
                @forelse($notifications as $notif)
                    <div class="list-group-item p-4 {{ is_null($notif->read_at) ? 'bg-primary bg-opacity-10' : '' }}">
                        <div class="d-flex w-100 justify-content-between align-items-start mb-2">
                            <h6 class="mb-1 fw-bold {{ is_null($notif->read_at) ? 'text-primary' : '' }}">
                                {{ $notif->data['title'] ?? 'Notifikasi' }}
                            </h6>
                            <small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
                        </div>
                        <p class="mb-2 text-muted small">{{ $notif->data['message'] ?? '' }}</p>
                        
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            @if(isset($notif->data['action_url']))
                                <a href="{{ $notif->data['action_url'] }}" class="btn btn-sm btn-primary rounded-pill">
                                    Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            @else
                                <span></span>
                            @endif

                            @if(is_null($notif->read_at))
                                <form action="{{ route('notifications.read', $notif->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-link text-decoration-none text-muted">
                                        <i class="bi bi-check-lg me-1"></i> Tandai Dibaca
                                    </button>
                                </form>
                            @else
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill">
                                    <i class="bi bi-check-circle-fill me-1"></i> Sudah Dibaca
                                </span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="bi bi-bell-slash fs-1 text-muted mb-3 d-block opacity-25"></i>
                        <p class="text-muted">Tidak ada notifikasi.</p>
                    </div>
                @endforelse
            </div>
            
            @if($notifications->hasPages())
                <div class="card-footer bg-white border-0 p-3">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>