@extends('layouts.app')

@section('title', 'Activity Log - ' . $group->name . ' - Ventura Finance')

@section('content')
    <!-- Page Header -->
    <div class="row mb-5">
        <div class="col-md-8">
            <h1 class="h3 fw-bold text-dark mb-1">
                <i class="fas fa-history me-2 text-primary"></i>Activity Log
            </h1>
            <p class="text-muted mb-0">Group: <strong>{{ $group->name }}</strong></p>
        </div>
    </div>

    <!-- Activity Timeline -->
    <div class="row">
        <div class="col-md-12">
            @if($activities && $activities->count() > 0)
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light border-bottom">
                        <h5 class="fw-bold text-dark mb-0">
                            <i class="fas fa-list me-2"></i>Recent Activity
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <!-- Timeline -->
                        <div class="timeline">
                            @foreach($activities as $index => $activity)
                                <div class="timeline-item @if(!$loop->last) border-bottom @endif p-4">
                                    <div class="d-flex">
                                        <!-- Timeline Icon -->
                                        <div class="me-3">
                                            <div class="timeline-icon" style="width: 48px; height: 48px; border-radius: 50%; background: linear-gradient(135deg, #0066ff 0%, #003d99 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                                                @if(str_contains($activity->action, 'expense'))
                                                    <i class="fas fa-receipt"></i>
                                                @elseif(str_contains($activity->action, 'settlement'))
                                                    <i class="fas fa-handshake"></i>
                                                @elseif(str_contains($activity->action, 'member'))
                                                    <i class="fas fa-user-plus"></i>
                                                @else
                                                    <i class="fas fa-circle-notch"></i>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Timeline Content -->
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <div>
                                                    <h6 class="fw-bold text-dark mb-0">
                                                        <i class="fas fa-user-circle me-1 text-primary"></i>{{ $activity->user->name }}
                                                    </h6>
                                                    <p class="text-muted small mb-0">
                                                        {{ $activity->description }}
                                                    </p>
                                                </div>
                                                <small class="text-muted text-nowrap ms-3">
                                                    {{ $activity->created_at->diffForHumans() }}
                                                </small>
                                            </div>

                                            <!-- Action Badge -->
                                            <div class="mb-2">
                                                @php
                                                    $actionBadgeClass = match($activity->action) {
                                                        'expense_created', 'expense_updated' => 'bg-info',
                                                        'expense_deleted' => 'bg-danger',
                                                        'settlement_created' => 'bg-success',
                                                        'member_added' => 'bg-primary',
                                                        default => 'bg-secondary'
                                                    };
                                                @endphp
                                                <span class="badge {{ $actionBadgeClass }} small">
                                                    {{ ucwords(str_replace('_', ' ', $activity->action)) }}
                                                </span>
                                            </div>

                                            <!-- Metadata Details -->
                                            @if($activity->metadata)
                                                <div class="card bg-light border-0 small mt-2">
                                                    <div class="card-body p-2">
                                                        <details>
                                                            <summary style="cursor: pointer; color: #0066ff; font-weight: 600;">
                                                                <i class="fas fa-info-circle me-1"></i>View Details
                                                            </summary>
                                                            <div class="mt-2 pt-2 border-top">
                                                                @php
                                                                    $metadata = $activity->metadata;
                                                                @endphp
                                                                @if(isset($metadata['title']))
                                                                    <p class="mb-1"><strong>Title:</strong> {{ $metadata['title'] ?? '-' }}</p>
                                                                @endif
                                                                @if(isset($metadata['amount']))
                                                                    <p class="mb-1"><strong>Amount:</strong> {{ $metadata['amount'] ?? '-' }}</p>
                                                                @endif
                                                                @if(isset($metadata['note']))
                                                                    <p class="mb-0"><strong>Note:</strong> {{ $metadata['note'] ?? '-' }}</p>
                                                                @endif
                                                            </div>
                                                        </details>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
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
                        <div style="font-size: 3rem; margin-bottom: 1rem;">📝</div>
                        <h5 class="fw-bold text-dark mb-2">No Activity Yet</h5>
                        <p class="text-muted mb-0">Activity will be recorded as you add expenses and settle payments</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Back Link -->
    <div class="mt-4">
        <a href="{{ route('groups.show', $group->id) }}" class="btn btn-link text-muted">
            <i class="fas fa-arrow-left me-2"></i>Back to Group
        </a>
    </div>

    <style>
        .timeline {
            position: relative;
        }

        .timeline-item {
            position: relative;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: 23px;
            top: 60px;
            width: 2px;
            height: calc(100% + 16px);
            background: linear-gradient(180deg, #0066ff 0%, transparent 100%);
        }

        .timeline-item:last-child::before {
            display: none;
        }
    </style>
@endsection
