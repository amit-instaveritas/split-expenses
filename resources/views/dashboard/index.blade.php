@extends('layouts.app')

@section('title', 'Dashboard - Ventura Finance')

@section('content')
    <!-- Dashboard Header -->
    <div class="row mb-5">
        <div class="col-md-8">
            <div>
                <h1 class="h3 fw-bold text-dark mb-1">Welcome back, {{ auth()->user()->name }}! 👋</h1>
                <p class="text-muted mb-0">Manage your shared expenses and group finances effortlessly</p>
            </div>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('groups.create') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-plus me-2"></i>Create New Group
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    @php
        $totalGroups = $groups ? $groups->count() : 0;
        $totalMembers = $groups && $groups->count() > 0 ? $groups->sum(fn($g) => $g->members()->count() ?? 0) : 0;
        $totalExpenses = $groups && $groups->count() > 0 ? \App\Models\Expense::whereHas('group', fn($q) => $q->whereIn('id', $groups->pluck('id')))->count() : 0;
    @endphp
    <div class="row mb-5">
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #0066ff 0%, #003d99 100%); color: white;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1" style="color: rgba(255, 255, 255, 0.9);">Active Groups</p>
                            <h3 class="mb-0 fw-bold">{{ $totalGroups }}</h3>
                        </div>
                        <div style="font-size: 2rem;">👥</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1" style="color: rgba(255, 255, 255, 0.9);">Total Members</p>
                            <h3 class="mb-0 fw-bold">{{ $totalMembers }}</h3>
                        </div>
                        <div style="font-size: 2rem;">👨‍👩‍👧</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1" style="color: rgba(255, 255, 255, 0.9);">Total Expenses</p>
                            <h3 class="mb-0 fw-bold">{{ $totalExpenses }}</h3>
                        </div>
                        <div style="font-size: 2rem;">💰</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Groups Section -->
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h4 fw-bold mb-0">Your Groups</h2>
                @if(!$groups->isEmpty())
                    <span class="badge bg-primary">{{ $totalGroups }} groups</span>
                @endif
            </div>

            @if($groups->isEmpty())
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <div style="font-size: 3rem; margin-bottom: 1rem;">📭</div>
                        <h5 class="fw-bold text-dark mb-2">No Groups Yet</h5>
                        <p class="text-muted mb-3">Create your first group to start tracking shared expenses</p>
                        <a href="{{ route('groups.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Create First Group
                        </a>
                    </div>
                </div>
            @else
                <div class="row">
                    @foreach($groups as $group)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100 border-0 shadow-sm overflow-hidden">
                                <!-- Card Header with Gradient -->
                                <div style="background: linear-gradient(135deg, #0066ff 0%, #003d99 100%); height: 4px;"></div>

                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h5 class="card-title fw-bold text-dark mb-1">{{ $group->name }}</h5>
                                            <p class="text-muted small mb-0" style="max-width: 200px;">
                                                {{ Str::limit($group->description ?? 'No description provided', 50) }}
                                            </p>
                                        </div>
                                        <span class="badge bg-light text-dark">{{ $group->currency }}</span>
                                    </div>

                                    <!-- Group Stats -->
                                    <div class="row text-center mt-3 pt-3 border-top">
                                        <div class="col-6">
                                            <p class="text-muted small mb-0">Members</p>
                                            <h6 class="fw-bold text-dark">{{ $group->members()->count() }}</h6>
                                        </div>
                                        <div class="col-6">
                                            <p class="text-muted small mb-0">Expenses</p>
                                            <h6 class="fw-bold text-dark">{{ $group->expenses()->count() }}</h6>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer bg-light border-top-0 p-0">
                                    <a href="{{ route('groups.show', $group) }}" class="btn btn-link btn-sm w-100 text-decoration-none text-primary fw-600 py-3">
                                        <i class="fas fa-arrow-right me-2"></i>View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
