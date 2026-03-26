@extends('layouts.app')

@section('title', 'Record Settlement - ' . $group->name . ' - Ventura Finance')

@section('content')
    <!-- Page Header -->
    <div class="row mb-5">
        <div class="col-md-12">
            <h1 class="h3 fw-bold text-dark mb-1">
                <i class="fas fa-handshake me-2 text-primary"></i>Record Settlement
            </h1>
            <p class="text-muted mb-0">Group: <strong>{{ $group->name }}</strong></p>
        </div>
    </div>

    <!-- Form Section -->
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Info Card -->
            <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #f0f4ff 0%, #e6f0ff 100%); border-left: 4px solid #0066ff;">
                <div class="card-body">
                    <p class="mb-0 text-primary">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Settlement:</strong> Record a payment between group members to settle outstanding balances.
                    </p>
                </div>
            </div>

            <!-- Form Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('settlements.store') }}" method="POST" novalidate>
                        @csrf

                        <!-- Payment Flow Visualization -->
                        <div class="row mb-5">
                            <div class="col-md-5">
                                <label for="payer_id" class="form-label fw-600">
                                    <i class="fas fa-user me-2 text-danger"></i>From (Payer)
                                </label>
                                <select class="form-select @error('payer_id') is-invalid @enderror" id="payer_id" name="payer_id" required>
                                    <option value="">Select member who is paying...</option>
                                    @foreach($group->members as $member)
                                        <option value="{{ $member->id }}" @if(old('payer_id') == $member->id) selected @endif>
                                            {{ $member->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('payer_id')
                                    <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-2 d-flex align-items-end justify-content-center mb-3">
                                <div class="text-center">
                                    <i class="fas fa-arrow-right" style="font-size: 1.5rem; color: #0066ff;"></i>
                                    <p class="text-muted small mt-2">Pays</p>
                                </div>
                            </div>

                            <div class="col-md-5">
                                <label for="payee_id" class="form-label fw-600">
                                    <i class="fas fa-user me-2 text-success"></i>To (Payee)
                                </label>
                                <select class="form-select @error('payee_id') is-invalid @enderror" id="payee_id" name="payee_id" required>
                                    <option value="">Select member to receive...</option>
                                    @foreach($group->members as $member)
                                        <option value="{{ $member->id }}" @if(old('payee_id') == $member->id) selected @endif>
                                            {{ $member->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('payee_id')
                                    <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Amount -->
                        <div class="mb-4">
                            <label for="amount" class="form-label fw-600">
                                <i class="fas fa-dollar-sign me-2 text-primary"></i>Amount
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">{{ $group->currency }}</span>
                                <input type="number" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" step="0.01" placeholder="0.00" value="{{ old('amount') }}" required>
                            </div>
                            @error('amount')
                                <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Note -->
                        <div class="mb-4">
                            <label for="note" class="form-label fw-600">
                                <i class="fas fa-sticky-note me-2 text-primary"></i>Note <span class="text-muted">(Optional)</span>
                            </label>
                            <textarea class="form-control @error('note') is-invalid @enderror" id="note" name="note" rows="2" placeholder="e.g., Cash payment, Bank transfer...">{{ old('note') }}</textarea>
                            @error('note')
                                <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <input type="hidden" name="group_id" value="{{ $group->id }}">

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 pt-3 border-top">
                            <button type="submit" class="btn btn-primary flex-grow-1">
                                <i class="fas fa-check me-2"></i>Record Settlement
                            </button>
                            <a href="{{ route('settlements.index', $group->id) }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Help Card -->
            <div class="card border-0 shadow-sm mt-4 bg-light">
                <div class="card-body">
                    <p class="fw-600 text-dark mb-2">
                        <i class="fas fa-lightbulb me-2 text-primary"></i>How To Use
                    </p>
                    <ul class="list-unstyled text-muted small mb-0">
                        <li><i class="fas fa-check text-success me-2"></i>Select who is paying</li>
                        <li><i class="fas fa-check text-success me-2"></i>Select who is receiving</li>
                        <li><i class="fas fa-check text-success me-2"></i>Enter the amount paid</li>
                        <li><i class="fas fa-check text-success me-2"></i>Balances update instantly</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
