<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Loan;
use App\Models\Department;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'total_departments' => Department::count(),
            'total_loans' => Loan::count(),
            'pending_loans' => Loan::where('status', 'pending')->count(),
            'active_loans' => Loan::where('status', 'disbursed')->count(),
            'total_disbursed' => Loan::whereIn('status', ['disbursed', 'completed'])->sum('amount'),
            'pending_withdrawals' => Loan::where('status', 'approved')
                ->whereNotNull('withdrawal_code')
                ->whereNull('withdrawn_at')
                ->count(),
        ];

        $recentLoans = Loan::with('user.department')
            ->latest()
            ->take(10)
            ->get();

        $usersByRole = User::selectRaw('role, COUNT(*) as count')
            ->groupBy('role')
            ->get();

        return view('admin.dashboard', compact('stats', 'recentLoans', 'usersByRole'));
    }
}
