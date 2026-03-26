@extends('layouts.app')

@section('title', 'Notifications - Ventura Finance')

@section('content')
    <!-- Page Header -->
    <div class="row mb-5">
        <div class="col-md-8">
            <h1 class="h3 fw-bold text-dark mb-1">
                <i class="fas fa-bell me-2 text-primary"></i>Notifications
            </h1>
            <p class="text-muted mb-0">Stay updated on group activity and balance changes</p>
        </div>
        @if($notifications && $notifications->count() > 0)
            <div class="col-md-4 text-end">
                <form method="POST" action="{{ route('notifications.readAll') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-check-double me-1"></i>Mark All as Read
                    </button>
                </form>
            </div>
        @endif
    </div>

    <!-- Notifications List -->
    <div class="row">
        <div class="col-md-8">
            @if($notifications && $notifications->count() > 0)
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light border-bottom">
                        <h5 class="fw-bold text-dark mb-0">
                            <i class="fas fa-list me-2"></i>Your Notifications
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <!-- Notifications List -->
                        <div class="list-group list-group-flush">
                            @foreach($notifications as $notification)
                                <div class="list-group-item p-4 @if(is_null($notification->read_at)) bg-light border-start border-primary border-5 @else border-start border-transparent @endif">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <!-- Notification Icon -->
                                            <div class="d-flex align-items-start">
                                                <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #0066ff 0%, #003d99 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; margin-right: 12px; flex-shrink: 0;">
                                                    @if(str_contains($notification->data['title'] ?? '', 'expense'))
                                                        <i class="fas fa-receipt"></i>
                                                    @elseif(str_contains($notification->data['title'] ?? '', 'settlement'))
                                                        <i class="fas fa-handshake"></i>
                                                    @elseif(str_contains($notification->data['title'] ?? '', 'balance'))
                                                        <i class="fas fa-chart-pie"></i>
                                                    @else
                                                        <i class="fas fa-info-circle"></i>
                                                    @endif
                                                </div>
                                                <div>
                                                    <h6 class="fw-bold text-dark mb-1">
                                                        {{ $notification->data['title'] ?? 'Notification' }}
                                                        @if(is_null($notification->read_at))
                                                            <span class="badge bg-primary ms-2">New</span>
                                                        @endif
                                                    </h6>
                                                    <p class="mb-2 text-muted small">
                                                        {{ $notification->data['message'] ?? 'No additional details' }}
                                                    </p>
                                                    <small class="text-muted">
                                                        <i class="fas fa-clock me-1"></i>{{ $notification->created_at->diffForHumans() }}
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                        @if(is_null($notification->read_at))
                                            <form method="POST" action="{{ route('notifications.read', $notification->id) }}" style="display:inline;" class="ms-3">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-primary" title="Mark as read">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        @else
                                            <span class="badge bg-light text-dark small ms-3">Read</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @else
                <!-- Empty State -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <div style="font-size: 3rem; margin-bottom: 1rem;">🔔</div>
                        <h5 class="fw-bold text-dark mb-2">No Notifications</h5>
                        <p class="text-muted mb-0">You're all caught up! Check back soon for updates on your groups.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
