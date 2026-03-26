<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\Group;
use App\Models\Expense;
use App\Policies\GroupPolicy;
use App\Policies\ExpensePolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Group::class => GroupPolicy::class,
        Expense::class => ExpensePolicy::class,
    ];

    public function boot(): void
    {
        //
    }
}
