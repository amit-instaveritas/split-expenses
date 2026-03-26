@extends('layouts.app')

@section('title', 'Create New Group - Ventura Finance')

@section('content')
    <!-- Page Header -->
    <div class="row mb-5">
        <div class="col-md-12">
            <div>
                <h1 class="h3 fw-bold text-dark mb-1">
                    <i class="fas fa-plus-circle me-2 text-primary"></i>Create New Group
                </h1>
                <p class="text-muted mb-0">Set up a new expense group to start managing shared costs with others</p>
            </div>
        </div>
    </div>

    <!-- Form Section -->
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('groups.store') }}" novalidate>
                        @csrf

                        <!-- Group Name -->
                        <div class="mb-4">
                            <label for="name" class="form-label fw-600">
                                <i class="fas fa-heading me-2 text-primary"></i>Group Name
                            </label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="e.g., Weekend Trip, Roommate Expenses" required>
                            @error('name')
                                <div class="invalid-feedback d-block mt-2">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                            <small class="text-muted d-block mt-2">Give your group a clear, memorable name</small>
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label fw-600">
                                <i class="fas fa-align-left me-2 text-primary"></i>Description <span class="text-muted">(Optional)</span>
                            </label>
                            <textarea class="form-control" id="description" name="description" rows="3" placeholder="e.g., Trip to Hawaii with college friends..."></textarea>
                            <small class="text-muted d-block mt-2">Add details about the group's purpose</small>
                        </div>

                        <!-- Currency -->
                        <div class="mb-4">
                            <label for="currency" class="form-label fw-600">
                                <i class="fas fa-dollar-sign me-2 text-primary"></i>Currency
                            </label>
                            <select class="form-select" id="currency" name="currency" required>
                                <option value="USD">USD - United States Dollar</option>
                                <option value="EUR">EUR - Euro</option>
                                <option value="GBP">GBP - British Pound</option>
                                <option value="INR">INR - Indian Rupee</option>
                                <option value="CAD">CAD - Canadian Dollar</option>
                                <option value="AUD">AUD - Australian Dollar</option>
                                <option value="JPY">JPY - Japanese Yen</option>
                                <option value="CNY">CNY - Chinese Yuan</option>
                            </select>
                            <small class="text-muted d-block mt-2">Select the currency for all transactions in this group</small>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 pt-3 border-top">
                            <button type="submit" class="btn btn-primary flex-grow-1">
                                <i class="fas fa-check me-2"></i>Create Group
                            </button>
                            <a href="{{ route('groups.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Info Card -->
            <div class="card border-0 shadow-sm mt-4 bg-light">
                <div class="card-body">
                    <p class="fw-600 text-dark mb-2">
                        <i class="fas fa-info-circle me-2 text-primary"></i>What's Next?
                    </p>
                    <ul class="list-unstyled text-muted small mb-0">
                        <li><i class="fas fa-check text-success me-2"></i>Add group members</li>
                        <li><i class="fas fa-check text-success me-2"></i>Start logging expenses</li>
                        <li><i class="fas fa-check text-success me-2"></i>View balance calculations</li>
                        <li><i class="fas fa-check text-success me-2"></i>Record settlements</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
