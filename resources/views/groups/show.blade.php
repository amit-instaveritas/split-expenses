@extends('layouts.app')

@section('title', $group->name . ' - Ventura Finance')

@section('content')
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div>
                <h1 class="h3 fw-bold text-dark mb-1">
                    <i class="fas fa-users me-2 text-primary"></i>{{ $group->name }}
                </h1>
                <p class="text-muted mb-0">
                    {{ $group->description ?? 'No description provided' }}
                </p>
                <small class="text-muted d-block mt-2">
                    <i class="fas fa-calendar me-1"></i>
                    Currency: <strong>{{ $group->currency }}</strong>
                </small>
            </div>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('expenses.create', $group->id) }}" class="btn btn-primary btn-lg">
                <i class="fas fa-plus me-2"></i>Add Expense
            </a>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <ul class="nav nav-tabs mb-0" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-600" id="expenses-tab" data-bs-toggle="tab" data-bs-target="#expenses" type="button" role="tab">
                <i class="fas fa-receipt me-2"></i>Expenses
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-600" id="members-tab" data-bs-toggle="tab" data-bs-target="#members" type="button" role="tab">
                <i class="fas fa-users me-2"></i>Members
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-600" id="balances-tab" data-bs-toggle="tab" data-bs-target="#balances" type="button" role="tab">
                <i class="fas fa-chart-pie me-2"></i>Balances
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-600" id="settlements-tab" data-bs-toggle="tab" data-bs-target="#settlements" type="button" role="tab">
                <i class="fas fa-handshake me-2"></i>Settlements
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-600" id="activity-tab" data-bs-toggle="tab" data-bs-target="#activity" type="button" role="tab">
                <i class="fas fa-history me-2"></i>Activity
            </button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content border-0">
        <!-- Expenses Tab -->
        <div class="tab-pane fade show active" id="expenses" role="tabpanel">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold text-dark mb-0">Expense History</h5>
            </div>

            @if($group->expenses->isEmpty())
                <div class="text-center py-5">
                    <div style="font-size:3rem;">💰</div>
                    <p class="text-muted mt-2">No expenses recorded yet.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Title</th>
                                <th>Paid By</th>
                                <th>Category</th>
                                <th class="text-end">Amount</th>
                                <th>Split Among</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($group->expenses->sortByDesc('date') as $expense)
                            <tr>
                                <td>
                                    <div>
                                        <p class="mb-0 fw-600">{{ $expense->title }}</p>
                                        <small class="text-muted">{{ Str::limit($expense->description ?? '', 40) }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div style="width:28px;height:28px;background:linear-gradient(135deg,#0066ff 0%,#003d99 100%);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-size:.75rem;font-weight:bold;flex-shrink:0;">
                                            {{ strtoupper(substr($expense->paidByUser->name ?? 'N/A', 0, 1)) }}
                                        </div>
                                        <span class="ms-2">{{ $expense->paidByUser->name ?? 'Unknown' }}</span>
                                    </div>
                                </td>
                                <td>
                                    @if($expense->category)
                                        <span class="badge bg-light text-dark border">{{ ucfirst($expense->category) }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-end fw-bold text-success">${{ number_format($expense->amount, 2) }}</td>
                                <td>
                                    @php
                                        $splitCount = $expense->splits->count();
                                    @endphp
                                    <small class="badge bg-info">{{ $splitCount }} {{ $splitCount == 1 ? 'person' : 'people' }}</small>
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

        <!-- Members Tab -->
        <div class="tab-pane fade" id="members" role="tabpanel">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold text-dark mb-0">Group Members</h5>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addMemberModal">
                    <i class="fas fa-user-plus me-1"></i>Add Member
                </button>
            </div>

            @if($group->members->isEmpty())
                <p class="text-muted text-center py-4">No members added yet</p>
            @else
                <div class="list-group">
                    @foreach($group->members as $member)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3" style="width: 40px; height: 40px; background: linear-gradient(135deg, #0066ff 0%, #003d99 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                                    {{ substr($member->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="mb-0 fw-600">{{ $member->name }}</p>
                                    <small class="text-muted">{{ $member->email }}</small>
                                </div>
                            </div>
                            <span class="badge bg-primary">{{ $group->groupMembers->where('user_id', $member->id)->first()->role ?? 'member' }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Balances Tab - WhatsApp Style Dashboard -->
        <div class="tab-pane fade" id="balances" role="tabpanel">
            @if($group->members->isEmpty() || $group->expenses->isEmpty())
                <div class="text-center py-5">
                    <div style="font-size:3rem;">⚖️</div>
                    <p class="text-muted mt-2">No balance data yet. Add members and expenses to see balances.</p>
                </div>
            @else
                {{-- Section 1: Group Summary --}}
                <h5 class="fw-bold text-dark mb-3">Group Summary</h5>
                <div class="row mb-4">
                    @php
                        $totalExpense = $group->expenses->sum('amount');
                        $fairShare = $group->members->count() > 0 ? $totalExpense / $group->members->count() : 0;
                    @endphp
                    <div class="col-md-4 mb-3">
                        <div class="card border-0 shadow-sm" style="background:linear-gradient(135deg,#0066ff 0%,#003d99 100%);color:white;">
                            <div class="card-body">
                                <p class="mb-1" style="color:rgba(255,255,255,.85);">Total Expense</p>
                                <h3 class="fw-bold mb-0">{{ $group->currency }}{{ number_format($totalExpense, 2) }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card border-0 shadow-sm" style="background:linear-gradient(135deg,#10b981 0%,#059669 100%);color:white;">
                            <div class="card-body">
                                <p class="mb-1" style="color:rgba(255,255,255,.85);">Members</p>
                                <h3 class="fw-bold mb-0">{{ $group->members->count() }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card border-0 shadow-sm" style="background:linear-gradient(135deg,#f59e0b 0%,#d97706 100%);color:white;">
                            <div class="card-body">
                                <p class="mb-1" style="color:rgba(255,255,255,.85);">Fair Share</p>
                                <h3 class="fw-bold mb-0">{{ $group->currency }}{{ number_format($fairShare, 2) }}</h3>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Section 2: Per-Member Breakdown --}}
                <h5 class="fw-bold text-dark mb-3 mt-4">Member Breakdown</h5>
                <div class="row">
                    @foreach($group->members as $member)
                    @php
                        $balance = $memberBalances[$member->id] ?? 0;
                        $isPositive = $balance > 0.01;
                        $isNegative = $balance < -0.01;
                    @endphp
                    <div class="col-md-6 mb-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="d-flex align-items-center mb-2">
                                            <div style="width:32px;height:32px;background:linear-gradient(135deg,#0066ff 0%,#003d99 100%);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:bold;font-size:.9rem;flex-shrink:0;">
                                                {{ strtoupper(substr($member->name, 0, 1)) }}
                                            </div>
                                            <h6 class="fw-bold mb-0 ms-2">{{ $member->name }}</h6>
                                        </div>
                                        <small class="text-muted d-block mb-2">{{ $member->email }}</small>
                                        <p class="mb-1 small">
                                            <i class="fas fa-money-bill text-success me-1"></i><strong>Paid:</strong> {{ $group->currency }}{{ number_format($group->expenses->where('paid_by', $member->id)->sum('amount'), 2) }}
                                        </p>
                                        <p class="mb-0 small">
                                            <i class="fas fa-percentage text-info me-1"></i><strong>Fair Share:</strong> {{ $group->currency }}{{ number_format($fairShare, 2) }}
                                        </p>
                                    </div>
                                    <div class="text-end">
                                        @if($isPositive)
                                            <span class="badge bg-success p-2" style="font-size:.85rem;">
                                                <i class="fas fa-arrow-down me-1"></i>Gets Back<br>{{ $group->currency }}{{ number_format($balance, 2) }}
                                            </span>
                                        @elseif($isNegative)
                                            <span class="badge bg-danger p-2" style="font-size:.85rem;">
                                                <i class="fas fa-arrow-up me-1"></i>Owes<br>{{ $group->currency }}{{ number_format(abs($balance), 2) }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary p-2" style="font-size:.85rem;">
                                                <i class="fas fa-check-circle me-1"></i>Even
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Section 3: Who Owes Whom (WhatsApp Style) --}}
                @if(!empty($debtTransactions))
                    <h5 class="fw-bold text-dark mb-3 mt-4">Who Owes Whom</h5>
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            @foreach($debtTransactions as $transaction)
                            @php
                                $fromMember = $group->members->find($transaction['from']);
                                $toMember = $group->members->find($transaction['to']);
                            @endphp
                            <div class="d-flex align-items-center justify-content-between p-3 border-bottom" style="background:linear-gradient(135deg,rgba(0,102,255,.05) 0%,rgba(0,102,255,.02) 100%);">
                                <div class="d-flex align-items-center flex-grow-1">
                                    {{-- From Person --}}
                                    <div style="width:36px;height:36px;background:linear-gradient(135deg,#ef4444 0%,#b91c1c 100%);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:bold;flex-shrink:0;">
                                        {{ strtoupper(substr($fromMember->name ?? 'Unknown', 0, 1)) }}
                                    </div>
                                    <div class="ms-2 me-2">
                                        <p class="mb-0 fw-600 small">{{ $fromMember->name ?? 'Unknown' }}</p>
                                    </div>

                                    {{-- Arrow and Amount --}}
                                    <div class="text-center mx-2" style="flex:0 0 auto;">
                                        <i class="fas fa-arrow-right text-muted" style="font-size:1.2rem;"></i>
                                    </div>
                                    <div class="text-center" style="flex:0 0 auto;">
                                        <p class="mb-0 fw-bold text-danger" style="font-size:1.1rem;">{{ $group->currency }}{{ number_format($transaction['amount'], 2) }}</p>
                                    </div>
                                    <div class="text-center mx-2" style="flex:0 0 auto;">
                                        <i class="fas fa-arrow-right text-muted" style="font-size:1.2rem;"></i>
                                    </div>

                                    {{-- To Person --}}
                                    <div style="width:36px;height:36px;background:linear-gradient(135deg,#10b981 0%,#059669 100%);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:bold;flex-shrink:0;">
                                        {{ strtoupper(substr($toMember->name ?? 'Unknown', 0, 1)) }}
                                    </div>
                                    <div class="ms-2">
                                        <p class="mb-0 fw-600 small">{{ $toMember->name ?? 'Unknown' }}</p>
                                    </div>
                                </div>

                                {{-- Settle Button --}}
                                <div class="ms-3" style="flex-shrink:0;">
                                    <a href="{{ route('settlements.create', ['groupId' => $group->id, 'payer' => $transaction['from'], 'payee' => $transaction['to'], 'amount' => $transaction['amount']]) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-check me-1"></i>Settle
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="alert alert-success alert-dismissible fade show mt-4" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <strong>All Settled!</strong> Everyone has paid their fair share. No outstanding balances.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
            @endif
        </div>

        <!-- Settlements Tab -->
        <div class="tab-pane fade" id="settlements" role="tabpanel">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold text-dark mb-0">Settlements</h5>
                <a href="{{ route('settlements.create', $group->id) }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i>Record Settlement
                </a>
            </div>

            @if($group->settlements->isEmpty())
                <div class="text-center py-5">
                    <div style="font-size:3rem;">🤝</div>
                    <p class="text-muted mt-2">No settlements recorded yet.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Payer</th>
                                <th>Payee</th>
                                <th class="text-end">Amount</th>
                                <th>Note</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($group->settlements->sortByDesc('settled_at') as $settlement)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div style="width:28px;height:28px;background:linear-gradient(135deg,#ef4444 0%,#b91c1c 100%);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-size:.75rem;font-weight:bold;flex-shrink:0;">
                                            {{ strtoupper(substr($settlement->payer->name ?? 'N/A', 0, 1)) }}
                                        </div>
                                        <span class="ms-2 fw-600">{{ $settlement->payer->name ?? 'Unknown' }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div style="width:28px;height:28px;background:linear-gradient(135deg,#10b981 0%,#059669 100%);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-size:.75rem;font-weight:bold;flex-shrink:0;">
                                            {{ strtoupper(substr($settlement->payee->name ?? 'N/A', 0, 1)) }}
                                        </div>
                                        <span class="ms-2 fw-600">{{ $settlement->payee->name ?? 'Unknown' }}</span>
                                    </div>
                                </td>
                                <td class="text-end fw-bold text-success">${{ number_format($settlement->amount, 2) }}</td>
                                <td>
                                    @if($settlement->note)
                                        <small>{{ Str::limit($settlement->note, 30) }}</small>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted">
                                        {{ $settlement->settled_at ? $settlement->settled_at->format('d M Y') : '—' }}
                                    </small>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- Activity Tab -->
        <div class="tab-pane fade" id="activity" role="tabpanel">
            <h5 class="fw-bold text-dark mb-4">Activity Log</h5>

            @if($group->activityLogs->isEmpty())
                <div class="text-center py-5">
                    <div style="font-size:3rem;">📝</div>
                    <p class="text-muted mt-2">No activity recorded yet.</p>
                </div>
            @else
                <div class="timeline">
                    @foreach($group->activityLogs->sortByDesc('created_at') as $activity)
                    <div class="d-flex mb-4">
                        <div class="flex-shrink-0">
                            <div style="width:36px;height:36px;background:linear-gradient(135deg,#0066ff 0%,#003d99 100%);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-size:.85rem;">
                                @if(strpos($activity->action, 'create') !== false)
                                    <i class="fas fa-plus"></i>
                                @elseif(strpos($activity->action, 'update') !== false)
                                    <i class="fas fa-edit"></i>
                                @elseif(strpos($activity->action, 'delete') !== false)
                                    <i class="fas fa-trash"></i>
                                @else
                                    <i class="fas fa-info-circle"></i>
                                @endif
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">
                                <strong>{{ $activity->user->name ?? 'Unknown' }}</strong>
                                <span class="text-muted">{{ ucfirst(str_replace('_', ' ', $activity->action)) }}</span>
                            </p>
                            <small class="text-muted d-block">
                                {{ $activity->description }}
                            </small>
                            <small class="text-muted d-block mt-1">
                                <i class="fas fa-clock me-1"></i>{{ $activity->created_at->diffForHumans() }}
                            </small>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Add Member Modal -->
    <div class="modal fade" id="addMemberModal" tabindex="-1" aria-labelledby="addMemberLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content border-0">
                <div class="modal-header border-0 bg-light">
                    <div>
                        <h5 class="modal-title fw-bold text-dark" id="addMemberLabel">
                            <i class="fas fa-user-plus me-2 text-primary"></i>Add Member
                        </h5>
                        <small class="text-muted">Add a new member to {{ $group->name }}</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('groups.addMember', $group->id) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <!-- User Selection -->
                        <div class="mb-4">
                            <label for="user_id" class="form-label fw-600">
                                <i class="fas fa-user me-1 text-primary"></i>Select User
                            </label>
                            <select class="form-select @error('user_id') is-invalid @enderror" id="user_id" name="user_id" required>
                                <option value="">Choose a user to add...</option>
                                @php
                                    $currentMemberIds = $group->members->pluck('id')->toArray();
                                @endphp
                                @foreach(\App\Models\User::all() as $user)
                                    @if(!in_array($user->id, $currentMemberIds))
                                        <option value="{{ $user->id }}" @if(old('user_id') == $user->id) selected @endif>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="invalid-feedback d-block mt-2">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Role Selection -->
                        <div class="mb-4">
                            <label for="role" class="form-label fw-600">
                                <i class="fas fa-shield-alt me-1 text-primary"></i>Role
                            </label>
                            <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                                <option value="member" @if(old('role') == 'member') selected @endif>Member</option>
                                <option value="admin" @if(old('role') == 'admin') selected @endif>Admin</option>
                            </select>
                            <small class="text-muted d-block mt-2">
                                <strong>Admin:</strong> Can manage members and expenses | <strong>Member:</strong> Can view and participate
                            </small>
                            @error('role')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Permissions Section -->
                        <div class="card bg-light border-0 mb-4">
                            <div class="card-body">
                                <p class="fw-600 text-dark mb-3">
                                    <i class="fas fa-lock me-1 text-primary"></i>Permissions
                                </p>

                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="can_add_expense" name="can_add_expense" value="1" @if(old('can_add_expense')) checked @endif>
                                    <label class="form-check-label" for="can_add_expense">
                                        <span class="fw-600">Can Add Expenses</span>
                                        <br>
                                        <small class="text-muted">Allow member to create new expenses</small>
                                    </label>
                                </div>

                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="can_edit_expense" name="can_edit_expense" value="1" @if(old('can_edit_expense')) checked @endif>
                                    <label class="form-check-label" for="can_edit_expense">
                                        <span class="fw-600">Can Edit Expenses</span>
                                        <br>
                                        <small class="text-muted">Allow member to modify expenses</small>
                                    </label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="can_delete_expense" name="can_delete_expense" value="1" @if(old('can_delete_expense')) checked @endif>
                                    <label class="form-check-label" for="can_delete_expense">
                                        <span class="fw-600">Can Delete Expenses</span>
                                        <br>
                                        <small class="text-muted">Allow member to remove expenses</small>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-check me-1"></i>Add Member
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
