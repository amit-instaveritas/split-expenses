@extends('layouts.app')

@section('title', 'Groups - Ventura Finance')

@section('content')
    <!-- Page Header -->
    <div class="row mb-5">
        <div class="col-md-8">
            <h1 class="h3 fw-bold text-dark mb-1">Expense Groups</h1>
            <p class="text-muted mb-0">Manage shared expenses with your friends and colleagues</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('groups.create') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-plus me-2"></i>Create New Group
            </a>
        </div>
    </div>

    <!-- Groups Grid -->
    <div class="row">
        @forelse($groups as $group)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 border-0 shadow-sm overflow-hidden">
                    <!-- Card Header Accent -->
                    <div style="background: linear-gradient(135deg, #0066ff 0%, #003d99 100%); height: 4px;"></div>

                    <div class="card-body">
                        <!-- Group Name and Description -->
                        <div class="mb-3">
                            <div class="d-flex align-items-start justify-content-between mb-2">
                                <h5 class="card-title fw-bold text-dark mb-0">{{ $group->name }}</h5>
                                <span class="badge bg-light text-dark small">{{ $group->currency }}</span>
                            </div>
                            <p class="text-muted small mb-0" style="max-width: 200px;">
                                {{ Str::limit($group->description ?? 'No description provided', 60) }}
                            </p>
                        </div>

                        <!-- Group Meta Information -->
                        <div class="row text-center pt-3 border-top mt-3">
                            <div class="col-6">
                                <div class="mb-2">
                                    <i class="fas fa-users text-primary" style="font-size: 1.25rem;"></i>
                                </div>
                                <p class="text-muted small mb-0">Members</p>
                                <h6 class="fw-bold text-dark">{{ $group->members()->count() }}</h6>
                            </div>
                            <div class="col-6">
                                <div class="mb-2">
                                    <i class="fas fa-receipt text-warning" style="font-size: 1.25rem;"></i>
                                </div>
                                <p class="text-muted small mb-0">Expenses</p>
                                <h6 class="fw-bold text-dark">{{ $group->expenses()->count() }}</h6>
                            </div>
                        </div>

                        <!-- Group Type Badge -->
                        @if(auth()->user()->id === $group->created_by)
                            <div class="mt-3 pt-3 border-top">
                                <span class="badge bg-primary-light text-primary small">
                                    <i class="fas fa-crown me-1"></i>Owner
                                </span>
                            </div>
                        @endif
                    </div>

                    <!-- Card Footer -->
                    <div class="card-footer bg-light border-top-0 p-0">
                        <a href="{{ route('groups.show', $group) }}" class="btn btn-link btn-sm w-100 text-decoration-none text-primary fw-600 py-3">
                            <i class="fas fa-arrow-right me-2"></i>View Group Details
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-md-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <div style="font-size: 3rem; margin-bottom: 1rem;">🎭</div>
                        <h5 class="fw-bold text-dark mb-2">No Groups Yet</h5>
                        <p class="text-muted mb-3">You're not part of any groups. Create one or ask a friend to invite you!</p>
                        <a href="{{ route('groups.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Create Your First Group
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
@endsection

<style>
.badge.bg-primary-light {
    background-color: #f0f4ff !important;
}

.text-primary {
    color: #0066ff !important;
}

.text-warning {
    color: #f59e0b !important;
}
</style>
