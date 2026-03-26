<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\UpdatePasswordRequest;
use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Services\ProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(protected ProfileService $profileService) {}

    /**
     * Show the profile page with all tab data pre-loaded.
     */
    public function show(): View
    {
        $user = auth()->user()->load([
            'groups.members',       // for member count + pivot role
            'groups.expenses',      // for expense count per group
            'expenses.group',       // for "My Expenses" tab with group name
            'createdGroups',        // for "admin" badge logic
        ]);

        // Tab 2: groups with pivot data (role, joined_at) + counts
        $groups = $user->groups;

        // Tab 3: 20 most recent expenses paid by the user
        $expenses = $user->expenses()
            ->with('group')
            ->latest('date')
            ->limit(20)
            ->get();

        $totalSpent = $user->expenses()->sum('amount');

        return view('profile.show', compact('user', 'groups', 'expenses', 'totalSpent'));
    }

    /**
     * Update name and email.
     */
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $this->profileService->updateProfile(auth()->user(), $request->validated());

        return redirect()->route('profile.show')
            ->with('success', 'Profile updated successfully.');
    }

    /**
     * Change password.
     */
    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $this->profileService->updatePassword(auth()->user(), $request->validated());

        return redirect()->route('profile.show')
            ->with('success', 'Password changed successfully.');
    }
}
