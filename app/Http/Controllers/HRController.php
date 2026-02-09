<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\LoanStatusNotification;

class HRController extends Controller
{
    public function dashboard()
    {
        $pendingLoans = Loan::where('status', 'pending')
            ->with('user.department')
            ->latest()
            ->get();

        $stats = [
            'pending' => Loan::where('status', 'pending')->count(),
            'approved_today' => Loan::where('status', 'approved')
                ->whereDate('processed_at', today())
                ->count(),
            'total_disbursed' => Loan::where('status', 'disbursed')->sum('amount'),
            'active_loans' => Loan::whereIn('status', ['approved', 'disbursed'])->count(),
        ];

        return view('hr.dashboard', compact('pendingLoans', 'stats'));
    }

    public function allLoans(Request $request)
    {
        $query = Loan::with('user.department', 'processedBy');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $loans = $query->latest()->paginate(15);

        return view('hr.loans', compact('loans'));
    }

    public function show(Loan $loan)
    {
        $loan->load('user.department', 'repayments', 'processedBy');
        return view('hr.show', compact('loan'));
    }

    public function approve(Request $request, Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Ce prêt a déjà été traité.');
        }

        $loan->update([
            'status' => 'approved',
            'processed_by' => Auth::id(),
            'processed_at' => now(),
            'disbursement_date' => now(),
        ]);

        // Générer le code de retrait
        $withdrawalCode = $loan->generateWithdrawalCode();

        $loan->generateRepaymentSchedule();

        // Send notification avec le code
        $loan->user->notify(new LoanStatusNotification($loan));

        return redirect()->route('hr.dashboard')
            ->with('success', 'Prêt approuvé. Code de retrait: ' . $withdrawalCode);
    }

    public function reject(Request $request, Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Ce prêt a déjà été traité.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:10'],
        ]);

        $loan->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
            'processed_by' => Auth::id(),
            'processed_at' => now(),
        ]);

        // Send notification
        $loan->user->notify(new LoanStatusNotification($loan));

        return redirect()->route('hr.dashboard')
            ->with('success', 'Prêt rejeté.');
    }

    public function requestInfo(Request $request, Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Ce prêt a déjà été traité.');
        }

        $validated = $request->validate([
            'info_message' => ['required', 'string', 'min:10'],
        ]);

        $loan->update([
            'status' => 'info_requested',
            'additional_info' => $validated['info_message'],
            'processed_by' => Auth::id(),
            'processed_at' => now(),
        ]);

        // Send notification
        $loan->user->notify(new LoanStatusNotification($loan));

        return redirect()->route('hr.dashboard')
            ->with('success', 'Information complémentaire demandée.');
    }
}
