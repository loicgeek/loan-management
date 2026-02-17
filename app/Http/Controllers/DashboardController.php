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

        $overdraftHistory = $user->overdrafts()
            ->latest()
            ->get();


        
        
       $totalLoans = collect();

        // Prêts retirés
        $loans =  $user->loans()
            ->whereNotIn('status', ['approved', 'disbursed'])
            ->with('user.department', 'withdrawnBy')
            ->when(request('search'), function($query) {
                $query->whereHas('user', function($q) {
                    $q->where('name', 'like', '%'.request('search').'%');
                });
            })
            ->get()
            ->map(function($loan) {
                return [
                    'type' => 'loan',
                    'id' => $loan->id,
                    'user_name' => $loan->user->name,
                    'amount' => $loan->amount,
                    'department' => $loan->user->department->name,
                    'withdrawal_code' => $loan->withdrawal_code,
                    'withdrawn_at' => $loan->withdrawn_at,
                    'duration_months' => $loan->duration_months,
                    'created_at' => $loan->created_at, 
                    'status_label' => $loan->getStatusLabel(),
                     "status_badge_class" => $loan->getStatusBadgeClass()
                ];
            });

        // Découverts retirés
        $overdrafts = $user->overdrafts()
            ->whereNotIn('status', ['approved', 'disbursed'])
            ->with('user.department', 'withdrawnBy')
            ->when(request('search'), function($query) {
                $query->whereHas('user', function($q) {
                    $q->where('name', 'like', '%'.request('search').'%');
                });
            })
            ->get()
            ->map(function($overdraft) {
                return [
                    'type' => 'overdraft',
                    'id' => $overdraft->id,
                    'user_name' => $overdraft->user->name,
                    'amount' => $overdraft->amount,
                    "department" => $overdraft->user->department->name,
                    'withdrawal_code' => $overdraft->withdrawal_code,
                    "created_at" => $overdraft->created_at,
                    'withdrawn_at' => $overdraft->withdrawn_at,
                    'duration_months' => $overdraft->duration_months,
                    'withdrawn_by' => $overdraft->withdrawnBy->name ?? 'N/A',
                    'status_label' => $overdraft->getStatusLabel(),
                    "status_badge_class" => $overdraft->getStatusBadgeClass()
                ];
            });

     $totalLoans = $loans->concat($overdrafts)
            ->sortByDesc('created_at')
            ->values();



        return view('dashboard', compact('user', 'eligibility', 'currentLoan', 'totalLoans'));
    }
}
