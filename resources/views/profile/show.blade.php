@extends('layouts.app')

@section('title', 'Profile Settings - Ventura Finance')

@section('content')

{{-- Page Header --}}
<div class="row mb-4">
    <div class="col-md-8">
        <h1 class="h3 fw-bold text-dark mb-1">
            <i class="fas fa-user-circle me-2 text-primary"></i>Profile Settings
        </h1>
        <p class="text-muted mb-0">Manage your account information and preferences</p>
    </div>
</div>

{{-- Tab Navigation --}}
<ul class="nav nav-tabs mb-0" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active fw-600" id="profile-tab"
                data-bs-toggle="tab" data-bs-target="#profile-info"
                type="button" role="tab" style="color: #000;">
            <i class="fas fa-id-card me-2"></i>Profile Info
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-600" id="groups-tab"
                data-bs-toggle="tab" data-bs-target="#my-groups"
                type="button" role="tab" style="color: #000;">
            <i class="fas fa-users me-2"></i>My Groups
            <span class="badge bg-primary ms-1">{{ $groups->count() }}</span>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-600" id="expenses-tab"
                data-bs-toggle="tab" data-bs-target="#my-expenses"
                type="button" role="tab" style="color: #000;">
            <i class="fas fa-receipt me-2"></i>My Expenses
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-600" id="settings-tab"
                data-bs-toggle="tab" data-bs-target="#account-settings"
                type="button" role="tab" style="color: #000;">
            <i class="fas fa-cog me-2"></i>Account Settings
        </button>
    </li>
</ul>

{{-- Tab Content --}}
<div class="tab-content border-0">

    {{-- ==================== TAB 1: PROFILE INFO ==================== --}}
    <div class="tab-pane fade show active" id="profile-info" role="tabpanel">

        {{-- Avatar + identity --}}
        <div class="d-flex align-items-center mb-4">
            <div style="width:72px;height:72px;background:linear-gradient(135deg,#0066ff 0%,#003d99 100%);
                        border-radius:50%;display:flex;align-items:center;justify-content:center;
                        color:white;font-size:2rem;font-weight:bold;flex-shrink:0;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="ms-3">
                <h5 class="fw-bold mb-0">{{ $user->name }}</h5>
                <small class="text-muted">{{ $user->email }}</small>
                <div class="mt-1">
                    <span class="badge bg-light text-dark border">
                        Member since {{ $user->created_at->format('M Y') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="row">

            {{-- Edit Profile Form --}}
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm">
                    <div style="background:linear-gradient(135deg,#0066ff 0%,#003d99 100%);height:4px;"></div>
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">
                            <i class="fas fa-edit me-2 text-primary"></i>Edit Profile
                        </h6>
                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label fw-600">Full Name</label>
                                <input type="text" name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-600">Email Address</label>
                                <input type="email" name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-save me-2"></i>Save Changes
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Change Password Form --}}
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm">
                    <div style="background:linear-gradient(135deg,#10b981 0%,#059669 100%);height:4px;"></div>
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">
                            <i class="fas fa-lock me-2 text-success"></i>Change Password
                        </h6>
                        <form action="{{ route('profile.updatePassword') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label fw-600">Current Password</label>
                                <input type="password" name="current_password"
                                       class="form-control @error('current_password') is-invalid @enderror"
                                       required>
                                @error('current_password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-600">New Password</label>
                                <input type="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       required>
                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-600">Confirm New Password</label>
                                <input type="password" name="password_confirmation"
                                       class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fas fa-key me-2"></i>Update Password
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ==================== TAB 2: MY GROUPS ==================== --}}
    <div class="tab-pane fade" id="my-groups" role="tabpanel">
        <h5 class="fw-bold text-dark mb-4">Groups You Belong To</h5>

        @if($groups->isEmpty())
            <div class="text-center py-5">
                <div style="font-size:3rem;">📭</div>
                <p class="text-muted mt-2">You are not a member of any groups yet.</p>
                <a href="{{ route('groups.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Create a Group
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Group</th>
                            <th>Role</th>
                            <th class="text-center">Members</th>
                            <th class="text-center">Expenses</th>
                            <th>Joined</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($groups as $group)
                        @php
                            $pivot = $group->pivot;
                            $role  = $pivot->role ?? 'member';
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div style="width:36px;height:36px;background:linear-gradient(135deg,#0066ff 0%,#003d99 100%);
                                                border-radius:8px;display:flex;align-items:center;justify-content:center;
                                                color:white;font-weight:bold;font-size:.85rem;flex-shrink:0;">
                                        {{ strtoupper(substr($group->name, 0, 1)) }}
                                    </div>
                                    <div class="ms-2">
                                        <p class="mb-0 fw-600">{{ $group->name }}</p>
                                        <small class="text-muted">{{ Str::limit($group->description ?? '', 40) }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($role === 'admin')
                                    <span class="badge bg-primary">Admin</span>
                                @else
                                    <span class="badge bg-secondary">Member</span>
                                @endif
                            </td>
                            <td class="text-center fw-bold">{{ $group->members->count() }}</td>
                            <td class="text-center fw-bold">{{ $group->expenses->count() }}</td>
                            <td>
                                <small class="text-muted">
                                    {{ $pivot->joined_at ? \Carbon\Carbon::parse($pivot->joined_at)->format('d M Y') : 'N/A' }}
                                </small>
                            </td>
                            <td>
                                <a href="{{ route('groups.show', $group->id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- ==================== TAB 3: MY EXPENSES ==================== --}}
    <div class="tab-pane fade" id="my-expenses" role="tabpanel">

        {{-- Summary bar --}}
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm"
                     style="background:linear-gradient(135deg,#0066ff 0%,#003d99 100%);color:white;">
                    <div class="card-body">
                        <p class="mb-1" style="color:rgba(255,255,255,.85);">Total Paid Out</p>
                        <h4 class="fw-bold mb-0">${{ number_format($totalSpent, 2) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm"
                     style="background:linear-gradient(135deg,#10b981 0%,#059669 100%);color:white;">
                    <div class="card-body">
                        <p class="mb-1" style="color:rgba(255,255,255,.85);">Expenses Recorded</p>
                        <h4 class="fw-bold mb-0">{{ $expenses->count() }}</h4>
                    </div>
                </div>
            </div>
        </div>

        @if($expenses->isEmpty())
            <div class="text-center py-5">
                <div style="font-size:3rem;">💸</div>
                <p class="text-muted mt-2">You haven't recorded any expenses yet.</p>
            </div>
        @else
            <h6 class="fw-bold text-muted mb-3">Recent 20 Expenses</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Title</th>
                            <th>Group</th>
                            <th>Category</th>
                            <th class="text-end">Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($expenses as $expense)
                        <tr>
                            <td class="fw-600">{{ $expense->title }}</td>
                            <td>
                                <a href="{{ route('groups.show', $expense->group_id) }}"
                                   class="text-primary text-decoration-none">
                                    {{ $expense->group->name ?? '—' }}
                                </a>
                            </td>
                            <td>
                                @if($expense->category)
                                    <span class="badge bg-light text-dark border">
                                        {{ ucfirst($expense->category) }}
                                    </span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-end fw-bold text-success">
                                ${{ number_format($expense->amount, 2) }}
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ $expense->date ? $expense->date->format('d M Y') : '—' }}
                                </small>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- ==================== TAB 4: ACCOUNT SETTINGS ==================== --}}
    <div class="tab-pane fade" id="account-settings" role="tabpanel">
        <h5 class="fw-bold text-dark mb-4">Account Settings</h5>

        {{-- Account Info summary --}}
        <div class="card border-0 shadow-sm mb-4">
            <div style="background:linear-gradient(135deg,#0066ff 0%,#003d99 100%);height:4px;"></div>
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="fas fa-info-circle me-2 text-primary"></i>Account Information</h6>
                <dl class="row mb-0">
                    <dt class="col-sm-3 text-muted">Account ID</dt>
                    <dd class="col-sm-9">#{{ $user->id }}</dd>
                    <dt class="col-sm-3 text-muted">Registered</dt>
                    <dd class="col-sm-9">{{ $user->created_at->format('d M Y, H:i') }}</dd>
                    <dt class="col-sm-3 text-muted">Last Updated</dt>
                    <dd class="col-sm-9">{{ $user->updated_at->format('d M Y, H:i') }}</dd>
                    <dt class="col-sm-3 text-muted">Groups</dt>
                    <dd class="col-sm-9">{{ $groups->count() }} groups</dd>
                </dl>
            </div>
        </div>

        {{-- Notification Preferences placeholder --}}
        <div class="card border-0 shadow-sm mb-4">
            <div style="background:linear-gradient(135deg,#f59e0b 0%,#d97706 100%);height:4px;"></div>
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    <i class="fas fa-bell me-2 text-warning"></i>Notification Preferences
                </h6>
                <p class="text-muted small mb-0">Notification settings coming soon.</p>
            </div>
        </div>

        {{-- Danger Zone --}}
        <div class="card border-0 shadow-sm border-danger">
            <div style="background:linear-gradient(135deg,#ef4444 0%,#b91c1c 100%);height:4px;"></div>
            <div class="card-body">
                <h6 class="fw-bold mb-1 text-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>Danger Zone
                </h6>
                <p class="text-muted small mb-3">
                    These actions are permanent and cannot be undone.
                </p>
                <button class="btn btn-outline-danger btn-sm" disabled>
                    <i class="fas fa-trash me-2"></i>Delete Account
                </button>
                <small class="text-muted ms-2">Contact support to delete your account.</small>
            </div>
        </div>
    </div>

</div> {{-- end tab-content --}}

@endsection
