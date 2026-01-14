<?php

namespace App\Policies;

use App\Models\Loan;
use App\Models\User;

class LoanPolicy
{
    public function view(User $user, Loan $loan): bool
    {
        return $user->id === $loan->user_id || $user->isHR();
    }

    public function create(User $user): bool
    {
        return $user->role === 'employee' || $user->role === 'admin';
    }

    public function process(User $user): bool
    {
        return $user->isHR();
    }
}
