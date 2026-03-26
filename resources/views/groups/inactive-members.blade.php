@extends('layouts.app')

@section('title', 'Inactive Members - ' . $group->name . ' - Ventura Finance')

@section('content')
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 fw-bold text-dark mb-1">
                <i class="fas fa-users-slash me-2 text-warning"></i>Inactive Members
            </h1>
            <p class="text-muted mb-0">Group: <strong>{{ $group->name }}</strong></p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('groups.show', $group->id) }}" class="btn btn-link text-muted">
                <i class="fas fa-arrow-left me-2"></i>Back to Group
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm" style="background:linear-gradient(135deg,#0066ff 0%,#003d99 100%);color:white;">
                <div class="card-body">
                    <p class="mb-1" style="color:rgba(255,255,255,.85);">Total Members</p>
                    <h3 class="fw-bold mb-0">{{ $activeMembers->count() + $inactiveMembers->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm" style="background:linear-gradient(135deg,#10b981 0%,#059669 100%);color:white;">
                <div class="card-body">
                    <p class="mb-1" style="color:rgba(255,255,255,.85);">Active Members</p>
                    <h3 class="fw-bold mb-0">{{ $activeMembers->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm" style="background:linear-gradient(135deg,#f59e0b 0%,#d97706 100%);color:white;">
                <div class="card-body">
                    <p class="mb-1" style="color:rgba(255,255,255,.85);">Inactive Members</p>
                    <h3 class="fw-bold mb-0">{{ $inactiveMembers->count() }}</h3>
                </div>
            </div>
        </div>
    </div>

    @if($inactiveMembers->isEmpty())
        <!-- All Members Active -->
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <strong>Great!</strong> All group members have contributed. No inactive members.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @else
        <!-- Inactive Members List -->
        <div class="card border-0 shadow-sm">
            <div style="background:linear-gradient(135deg,#f59e0b 0%,#d97706 100%);height:4px;"></div>
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    <i class="fas fa-list me-2 text-warning"></i>Members Without Expenses
                </h6>

                @if($inactiveMembers->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Member</th>
                                    <th>Email</th>
                                    <th>Joined</th>
                                    <th>Role</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($inactiveMembers as $member)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div style="width:36px;height:36px;background:linear-gradient(135deg,#f59e0b 0%,#d97706 100%);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:bold;flex-shrink:0;">
                                                {{ strtoupper(substr($member->name, 0, 1)) }}
                                            </div>
                                            <div class="ms-2">
                                                <p class="mb-0 fw-600">{{ $member->name }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-muted small">{{ $member->email }}</td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $member->pivot->joined_at ? $member->pivot->joined_at->format('d M Y') : '—' }}
                                        </small>
                                    </td>
                                    <td>
                                        @if($member->pivot->role === 'admin')
                                            <span class="badge bg-primary">Admin</span>
                                        @else
                                            <span class="badge bg-secondary">Member</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('groups.show', $group->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="alert alert-info mt-3" role="alert">
                        <i class="fas fa-lightbulb me-2"></i>
                        <strong>Tip:</strong> These members haven't added any expenses yet. Consider encouraging them to contribute or add expenses on their behalf.
                    </div>
                @endif
            </div>
        </div>
    @endif

@endsection
