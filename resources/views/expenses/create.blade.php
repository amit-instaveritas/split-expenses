@extends('layouts.app')

@section('title', 'Add Expense - ' . $group->name . ' - Ventura Finance')

@section('content')
    <!-- Page Header -->
    <div class="row mb-5">
        <div class="col-md-12">
            <h1 class="h3 fw-bold text-dark mb-1">
                <i class="fas fa-plus-circle me-2 text-primary"></i>Add Expense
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
                        <strong>Auto-Split:</strong> This expense will be split equally among all <strong>{{ $group->members->count() }}</strong> group members.
                    </p>
                </div>
            </div>

            <!-- Form Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('expenses.store') }}" method="POST" novalidate>
                        @csrf

                        <!-- Title -->
                        <div class="mb-4">
                            <label for="title" class="form-label fw-600">
                                <i class="fas fa-heading me-2 text-primary"></i>Expense Title
                            </label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" placeholder="e.g., Dinner at Restaurant, Gas" value="{{ old('title') }}" required>
                            @error('title')
                                <div class="invalid-feedback d-block mt-2">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label fw-600">
                                <i class="fas fa-align-left me-2 text-primary"></i>Description <span class="text-muted">(Optional)</span>
                            </label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="2" placeholder="Add any additional details...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Amount and Paid By -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="amount" class="form-label fw-600">
                                    <i class="fas fa-dollar-sign me-2 text-primary"></i>Total Amount
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">{{ $group->currency }}</span>
                                    <input type="number" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" step="0.01" placeholder="0.00" value="{{ old('amount') }}" required>
                                </div>
                                <small class="text-muted d-block mt-2">Will be equally divided among members</small>
                                @error('amount')
                                    <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="paid_by" class="form-label fw-600">
                                    <i class="fas fa-user me-2 text-primary"></i>Who Paid?
                                </label>
                                <select class="form-select @error('paid_by') is-invalid @enderror" id="paid_by" name="paid_by" required>
                                    <option value="">Select the person who paid...</option>
                                    @foreach($group->members as $member)
                                        <option value="{{ $member->id }}" @if(old('paid_by') == $member->id) selected @endif>
                                            {{ $member->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('paid_by')
                                    <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Category and Date -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="category" class="form-label fw-600">
                                    <i class="fas fa-tag me-2 text-primary"></i>Category <span class="text-muted">(Optional)</span>
                                </label>
                                <select class="form-select" id="category" name="category">
                                    <option value="">Select or enter a category...</option>
                                    <option value="Food & Drinks" @if(old('category') == 'Food & Drinks') selected @endif>🍽️ Food & Drinks</option>
                                    <option value="Transportation" @if(old('category') == 'Transportation') selected @endif>🚗 Transportation</option>
                                    <option value="Entertainment" @if(old('category') == 'Entertainment') selected @endif>🎬 Entertainment</option>
                                    <option value="Accommodation" @if(old('category') == 'Accommodation') selected @endif>🏨 Accommodation</option>
                                    <option value="Activities" @if(old('category') == 'Activities') selected @endif>🎯 Activities</option>
                                    <option value="Shopping" @if(old('category') == 'Shopping') selected @endif>🛍️ Shopping</option>
                                    <option value="Utilities" @if(old('category') == 'Utilities') selected @endif>💡 Utilities</option>
                                    <option value="Other" @if(old('category') == 'Other') selected @endif>📌 Other</option>
                                </select>
                                @error('category')
                                    <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="date" class="form-label fw-600">
                                    <i class="fas fa-calendar me-2 text-primary"></i>Date
                                </label>
                                <input type="date" class="form-control @error('date') is-invalid @enderror" id="date" name="date" value="{{ old('date', now()->format('Y-m-d')) }}" required>
                                @error('date')
                                    <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <input type="hidden" name="group_id" value="{{ $group->id }}">

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 pt-3 border-top">
                            <button type="submit" class="btn btn-primary flex-grow-1">
                                <i class="fas fa-check me-2"></i>Create Expense
                            </button>
                            <a href="{{ route('expenses.index', $group->id) }}" class="btn btn-secondary">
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
                        <i class="fas fa-lightbulb me-2 text-primary"></i>How It Works
                    </p>
                    <ul class="list-unstyled text-muted small mb-0">
                        <li><i class="fas fa-check text-success me-2"></i>Enter the total amount paid</li>
                        <li><i class="fas fa-check text-success me-2"></i>Select who paid for it</li>
                        <li><i class="fas fa-check text-success me-2"></i>It's automatically split equally</li>
                        <li><i class="fas fa-check text-success me-2"></i>Balances update instantly</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
