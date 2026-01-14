<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\LoanStatusNotification;

class LoanController extends Controller
{
    public function create()
    {
        $user = Auth::user();
        $eligibility = $user->isEligibleForLoan();

        if (!$eligibility['eligible']) {
            return redirect()->route('dashboard')
                ->with('error', implode(', ', $eligibility['errors']));
        }

        return view('loans.create', compact('eligibility'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $eligibility = $user->isEligibleForLoan();

        if (!$eligibility['eligible']) {
            return back()->with('error', implode(', ', $eligibility['errors']));
        }

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:100', 'max:' . $eligibility['max_amount']],
            'reason' => ['required', 'string', 'min:10', 'max:500'],
            'duration_months' => ['required', 'integer', 'min:3', 'max:24'],
        ]);

        $loan = Loan::create([
            'user_id' => $user->id,
            'amount' => $validated['amount'],
            'reason' => $validated['reason'],
            'duration_months' => $validated['duration_months'],
            'status' => 'pending',
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Votre demande de prêt a été soumise avec succès.');
    }

    public function show(Loan $loan)
    {
        $this->authorize('view', $loan);

        $loan->load('repayments', 'user.department', 'processedBy');

        return view('loans.show', compact('loan'));
    }
}
