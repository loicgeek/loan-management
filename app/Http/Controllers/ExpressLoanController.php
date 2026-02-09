<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\LoanStatusNotification;

class ExpressLoanController extends Controller
{
    /**
     * Afficher le formulaire de demande de découvert rapide
     */
    public function create()
    {
        $user = Auth::user();
        
        // Vérifier l'éligibilité
        $eligibility = $user->isEligibleForLoan();
        
        if (!empty($eligibility['errors'])) {
            return redirect()->route('dashboard')
                ->with('error', 'Vous n\'êtes pas éligible pour un découvert rapide : ' . implode(', ', $eligibility['errors']));
        }

        // Limite pour découvert rapide: 50% du salaire
        $maxOverdraft = $user->monthly_salary * 0.5;

        return view('loans.express-create', compact('maxOverdraft'));
    }

    /**
     * Soumettre une demande de découvert rapide
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // Vérifier l'éligibilité
        $eligibility = $user->isEligibleForLoan();
        
        if (!empty($eligibility['errors'])) {
            return back()->with('error', 'Vous n\'êtes pas éligible : ' . implode(', ', $eligibility['errors']));
        }

        $maxOverdraft = $user->monthly_salary * 0.5;

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:10000', 'max:' . $maxOverdraft],
            'reason' => ['required', 'string', 'min:10', 'max:500'],
        ]);

        // Les découverts rapides sont toujours sur 1 mois
        $loan = Loan::create([
            'user_id' => $user->id,
            'amount' => $validated['amount'],
            'reason' => 'URGENCE: ' . $validated['reason'],
            'duration_months' => 1,
            'status' => 'pending',
            'is_express' => true,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Votre demande de découvert rapide a été soumise avec succès. Elle sera traitée en priorité.');
    }
}
