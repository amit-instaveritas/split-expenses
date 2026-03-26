@extends('layouts.app')

@section('title', 'Expenses - ' . $group->name . ' - Ventura Finance')

@section('content')
    <!-- Page Header -->
    <div class="row mb-5">
        <div class="col-md-8">
            <h1 class="h3 fw-bold text-dark mb-1">
                <i class="fas fa-receipt me-2 text-primary"></i>Expenses
            </h1>
            <p class="text-muted mb-0">Group: <strong>{{ $group->name }}</strong></p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('expenses.create', $group->id) }}" class="btn btn-primary btn-lg">
                <i class="fas fa-plus me-2"></i>Add Expense
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    @php
        $totalExpenses = $expenses && $expenses->count() > 0 ? $expenses->sum('amount') : 0;
        $expenseCount = $expenses ? $expenses->count() : 0;
    @endphp
    <div class="row mb-5">
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <p class="text-muted small mb-1">Total Expenses</p>
                    <h4 class="fw-bold text-primary mb-0">{{ $group->currency }} {{ number_format($totalExpenses, 2) }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <p class="text-muted small mb-1">Total Count</p>
                    <h4 class="fw-bold text-primary mb-0">{{ $expenseCount }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <p class="text-muted small mb-1">Average</p>
                    <h4 class="fw-bold text-primary mb-0">{{ $group->currency }} {{ $expenseCount > 0 ? number_format($totalExpenses / $expenseCount, 2) : '0.00' }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <p class="text-muted small mb-1">Members</p>
                    <h4 class="fw-bold text-primary mb-0">{{ $group->members()->count() }}</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Expenses List -->
    <div class="row">
        <div class="col-md-12">
            @if($expenses->isEmpty())
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <div style="font-size: 3rem; margin-bottom: 1rem;">📭</div>
                        <h5 class="fw-bold text-dark mb-2">No Expenses Yet</h5>
                        <p class="text-muted mb-3">Start tracking shared expenses in this group</p>
                        <a href="{{ route('expenses.create', $group->id) }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add First Expense
                        </a>
                    </div>
                </div>
            @else
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light border-bottom">
                        <h5 class="fw-bold text-dark mb-0">
                            <i class="fas fa-list me-2"></i>All Expenses
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="fw-600">Title</th>
                                        <th class="fw-600">Category</th>
                                        <th class="fw-600">Amount</th>
                                        <th class="fw-600">Paid By</th>
                                        <th class="fw-600">Date</th>
                                        <th class="fw-600 text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($expenses as $expense)
                                        <tr class="border-bottom">
                                            <td class="py-3">
                                                <div class="fw-600 text-dark">{{ $expense->title }}</div>
                                                <small class="text-muted">{{ Str::limit($expense->description ?? 'No description', 40) }}</small>
                                            </td>
                                            <td class="py-3">
                                                <span class="badge bg-light text-dark small">{{ $expense->category ?? 'General' }}</span>
                                            </td>
                                            <td class="py-3">
                                                <span class="fw-600 text-primary">{{ $group->currency }} {{ number_format($expense->amount, 2) }}</span>
                                            </td>
                                            <td class="py-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar me-2" style="width: 32px; height: 32px; background: linear-gradient(135deg, #0066ff 0%, #003d99 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 0.75rem;">
                                                        {{ substr($expense->paidByUser->name, 0, 1) }}
                                                    </div>
                                                    <span class="small">{{ $expense->paidByUser->name }}</span>
                                                </div>
                                            </td>
                                            <td class="py-3">
                                                <small class="text-muted">{{ $expense->date?->format('M d, Y') ?? 'No date' }}</small>
                                            </td>
                                            <td class="py-3 text-end">
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-outline-primary" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form method="POST" action="{{ route('expenses.destroy', $expense) }}" style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger" title="Delete" onclick="return confirm('Are you sure?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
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
