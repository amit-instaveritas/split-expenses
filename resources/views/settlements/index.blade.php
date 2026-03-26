@extends('layouts.app')

@section('title', 'Settlements - ' . $group->name . ' - Ventura Finance')

@section('content')
    <!-- Page Header -->
    <div class="row mb-5">
        <div class="col-md-8">
            <h1 class="h3 fw-bold text-dark mb-1">
                <i class="fas fa-handshake me-2 text-primary"></i>Settlements
            </h1>
            <p class="text-muted mb-0">Group: <strong>{{ $group->name }}</strong></p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('settlements.create', $group->id) }}" class="btn btn-primary btn-lg">
                <i class="fas fa-plus me-2"></i>Record Settlement
            </a>
        </div>
    </div>

    <!-- Settlements List -->
    <div class="row">
        <div class="col-md-12">
            @if($settlements && $settlements->count() > 0)
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light border-bottom">
                        <h5 class="fw-bold text-dark mb-0">
                            <i class="fas fa-list me-2"></i>Settlement History
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="fw-600">From</th>
                                        <th class="fw-600">To</th>
                                        <th class="fw-600">Amount</th>
                                        <th class="fw-600">Date</th>
                                        <th class="fw-600">Note</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($settlements as $settlement)
                                        @if($settlement->payer && $settlement->payee)
                                        <tr class="border-bottom">
                                            <td class="py-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar me-2" style="width: 32px; height: 32px; background: #ffcccb; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #c00; font-weight: bold; font-size: 0.75rem;">
                                                        {{ substr($settlement->payer->name ?? 'U', 0, 1) }}
                                                    </div>
                                                    <span class="fw-600">{{ $settlement->payer->name ?? 'Unknown' }}</span>
                                                </div>
                                            </td>
                                            <td class="py-3">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-arrow-right text-primary mx-2"></i>
                                                    <div class="avatar me-2" style="width: 32px; height: 32px; background: #ccffcc; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #0a0; font-weight: bold; font-size: 0.75rem;">
                                                        {{ substr($settlement->payee->name ?? 'U', 0, 1) }}
                                                    </div>
                                                    <span class="fw-600">{{ $settlement->payee->name ?? 'Unknown' }}</span>
                                                </div>
                                            </td>
                                            <td class="py-3">
                                                <span class="fw-600 text-success">{{ $group->currency }} {{ number_format($settlement->amount, 2) }}</span>
                                            </td>
                                            <td class="py-3">
                                                <small class="text-muted">{{ $settlement->settled_at?->format('M d, Y') ?? 'No date' }}</small>
                                            </td>
                                            <td class="py-3">
                                                <small class="text-muted">{{ $settlement->note ?? '-' }}</small>
                                            </td>
                                        </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @else
                <!-- Empty State -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <div style="font-size: 3rem; margin-bottom: 1rem;">🎉</div>
                        <h5 class="fw-bold text-dark mb-2">No Settlements Yet</h5>
                        <p class="text-muted mb-3">Record a settlement when someone pays back their share</p>
                        <a href="{{ route('settlements.create', $group->id) }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Record Settlement
                        </a>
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
@endsection
