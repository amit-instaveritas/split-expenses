@extends('layouts.app')

@section('title', 'Balances - ' . $group->name . ' - Ventura Finance')

@section('content')
    <!-- Page Header -->
    <div class="row mb-5">
        <div class="col-md-8">
            <h1 class="h3 fw-bold text-dark mb-1">
                <i class="fas fa-chart-pie me-2 text-primary"></i>Balance Summary
            </h1>
            <p class="text-muted mb-0">Group: <strong>{{ $group->name }}</strong></p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('settlements.create', $group->id) }}" class="btn btn-primary btn-lg">
                <i class="fas fa-handshake me-2"></i>Settle Up
            </a>
        </div>
    </div>

    {{-- Section 1: Group Summary --}}
    <h5 class="fw-bold text-dark mb-3">Group Summary</h5>
    <div class="row mb-5">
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
    <h5 class="fw-bold text-dark mb-3">Member Breakdown</h5>
    <div class="row mb-5">
        @foreach($group->members as $member)
        @php
            $balance = $balances[$member->id] ?? 0;
            $isPositive = $balance > 0.01;
            $isNegative = $balance < -0.01;
        @endphp
        <div class="col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="d-flex align-items-center mb-2">
                                <div style="width:36px;height:36px;background:linear-gradient(135deg,#0066ff 0%,#003d99 100%);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:bold;flex-shrink:0;">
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
        <h5 class="fw-bold text-dark mb-3">Who Owes Whom</h5>
        <div class="card border-0 shadow-sm mb-5">
            <div class="card-body">
                @foreach($debtTransactions as $transaction)
                @php
                    $fromMember = $group->members->find($transaction['from']);
                    $toMember = $group->members->find($transaction['to']);
                @endphp
                <div class="d-flex align-items-center justify-content-between p-3 border-bottom" style="background:linear-gradient(135deg,rgba(0,102,255,.05) 0%,rgba(0,102,255,.02) 100%);">
                    <div class="d-flex align-items-center flex-grow-1">
                        {{-- From Person --}}
                        <div style="width:40px;height:40px;background:linear-gradient(135deg,#ef4444 0%,#b91c1c 100%);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:bold;flex-shrink:0;">
                            {{ strtoupper(substr($fromMember->name ?? 'Unknown', 0, 1)) }}
                        </div>
                        <div class="ms-3 me-2">
                            <p class="mb-0 fw-600">{{ $fromMember->name ?? 'Unknown' }}</p>
                        </div>

                        {{-- Arrow and Amount --}}
                        <div class="text-center mx-3" style="flex:0 0 auto;">
                            <i class="fas fa-arrow-right text-muted" style="font-size:1.5rem;"></i>
                        </div>
                        <div class="text-center" style="flex:0 0 auto;">
                            <p class="mb-0 fw-bold text-danger" style="font-size:1.3rem;">{{ $group->currency }}{{ number_format($transaction['amount'], 2) }}</p>
                        </div>
                        <div class="text-center mx-3" style="flex:0 0 auto;">
                            <i class="fas fa-arrow-right text-muted" style="font-size:1.5rem;"></i>
                        </div>

                        {{-- To Person --}}
                        <div style="width:40px;height:40px;background:linear-gradient(135deg,#10b981 0%,#059669 100%);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:bold;flex-shrink:0;">
                            {{ strtoupper(substr($toMember->name ?? 'Unknown', 0, 1)) }}
                        </div>
                        <div class="ms-3">
                            <p class="mb-0 fw-600">{{ $toMember->name ?? 'Unknown' }}</p>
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
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <strong>All Settled!</strong> Everyone has paid their fair share. No outstanding balances.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Back Link -->
    <div class="mt-4">
        <a href="{{ route('groups.show', $group->id) }}" class="btn btn-link text-muted">
            <i class="fas fa-arrow-left me-2"></i>Back to Group
        </a>
    </div>
@endsection
