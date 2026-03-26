<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ProfileService
{
    public function __construct(
        protected UserRepositoryInterface $userRepository
    ) {}

    /**
     * Update name and email.
     */
    public function updateProfile(User $user, array $data): User
    {
        return $this->userRepository->update($user->id, [
            'name'  => $data['name'],
            'email' => $data['email'],
        ]);
    }

    /**
     * Change password after verifying the current one.
     * Throws ValidationException on wrong current password.
     */
    public function updatePassword(User $user, array $data): void
    {
        if (!Hash::check($data['current_password'], $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['The current password is incorrect.'],
            ]);
        }

        $this->userRepository->update($user->id, [
            'password' => Hash::make($data['password']),
        ]);
    }
}
