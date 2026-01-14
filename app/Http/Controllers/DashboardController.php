<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $eligibility = $user->isEligibleForLoan();
        
        $currentLoan = $user->loans()
            ->whereIn('status', ['approved', 'disbursed'])
            ->with('repayments')
            ->first();

        $loanHistory = $user->loans()
            ->whereNotIn('status', ['approved', 'disbursed'])
            ->latest()
            ->get();

        return view('dashboard', compact('user', 'eligibility', 'currentLoan', 'loanHistory'));
    }
}
