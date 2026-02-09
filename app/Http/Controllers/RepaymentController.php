<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\LoanRepayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\PaymentRecordedNotification;

class RepaymentController extends Controller
{
    /**
     * Afficher tous les remboursements
     */
    public function index(Request $request)
    {
        $query = LoanRepayment::with('loan.user.department');

        // Filtres
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('month')) {
            $query->whereMonth('due_date', $request->month);
        }

        // Échéances du mois en cours par défaut
        if (!$request->filled('status') && !$request->filled('month')) {
            $query->whereMonth('due_date', now()->month)
                  ->whereYear('due_date', now()->year);
        }

        $repayments = $query->orderBy('due_date', 'asc')->paginate(20);

        $stats = [
            'pending_this_month' => LoanRepayment::where('status', 'pending')
                ->whereMonth('due_date', now()->month)
                ->count(),
            'overdue' => LoanRepayment::overdue()->count(),
            'total_pending_amount' => LoanRepayment::where('status', 'pending')
                ->whereMonth('due_date', now()->month)
                ->sum('amount'),
            'paid_this_month' => LoanRepayment::where('status', 'paid')
                ->whereMonth('paid_date', now()->month)
                ->count(),
        ];

        return view('hr.repayments.index', compact('repayments', 'stats'));
    }

    /**
     * Marquer un paiement comme effectué
     */
    public function markAsPaid(Request $request, LoanRepayment $repayment)
    {
        if ($repayment->isPaid()) {
            return back()->with('error', 'Ce paiement a déjà été effectué.');
        }

        $validated = $request->validate([
            'paid_amount' => ['nullable', 'numeric', 'min:0', 'max:' . $repayment->amount],
            'payment_note' => ['nullable', 'string', 'max:500'],
        ]);

        $amount = $validated['paid_amount'] ?? $repayment->amount;

        // Marquer comme payé
        $repayment->markAsPaid($amount);

        // Si note fournie, on peut l'enregistrer (nécessite une colonne supplémentaire)
        if (isset($validated['payment_note'])) {
            // $repayment->update(['payment_note' => $validated['payment_note']]);
        }

        // Notification à l'employé
        $repayment->loan->user->notify(
            new PaymentRecordedNotification($repayment)
        );

        $message = $amount < $repayment->amount 
            ? "Paiement partiel de {$amount} FCFA enregistré."
            : "Paiement de {$amount} FCFA enregistré avec succès.";

        return back()->with('success', $message);
    }

    /**
     * Marquer plusieurs paiements en une fois (traitement par lot)
     */
    public function bulkMarkAsPaid(Request $request)
    {
        $validated = $request->validate([
            'repayment_ids' => ['required', 'array'],
            'repayment_ids.*' => ['exists:loan_repayments,id'],
        ]);

        $count = 0;
        $errors = [];

        foreach ($validated['repayment_ids'] as $id) {
            $repayment = LoanRepayment::find($id);
            
            if ($repayment && !$repayment->isPaid()) {
                try {
                    $repayment->markAsPaid();
                    
                    // Notification
                    $repayment->loan->user->notify(
                        new PaymentRecordedNotification($repayment)
                    );
                    
                    $count++;
                } catch (\Exception $e) {
                    $errors[] = "Erreur pour le paiement #{$id}";
                }
            }
        }

        if ($count > 0) {
            return back()->with('success', "{$count} paiement(s) enregistré(s) avec succès.");
        }

        return back()->with('error', 'Aucun paiement traité. ' . implode(', ', $errors));
    }

    /**
     * Afficher les échéances en retard
     */
    public function overdue()
    {
        $overdueRepayments = LoanRepayment::overdue()
            ->with('loan.user.department')
            ->orderBy('due_date', 'asc')
            ->paginate(20);

        $totalOverdueAmount = LoanRepayment::overdue()->sum('amount');

        return view('hr.repayments.overdue', compact('overdueRepayments', 'totalOverdueAmount'));
    }

    /**
     * Exporter les échéances du mois (CSV)
     */
    public function export(Request $request)
    {
        $month = $request->month ?? now()->month;
        $year = $request->year ?? now()->year;

        $repayments = LoanRepayment::with('loan.user.department')
            ->whereMonth('due_date', $month)
            ->whereYear('due_date', $year)
            ->orderBy('due_date', 'asc')
            ->get();

        $filename = "remboursements_{$year}_{$month}.csv";
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($repayments) {
            $file = fopen('php://output', 'w');
            
            // En-têtes CSV
            fputcsv($file, [
                'ID',
                'Employé',
                'Département',
                'Prêt ID',
                'Date échéance',
                'Montant',
                'Montant payé',
                'Statut',
                'Date paiement'
            ]);

            // Données
            foreach ($repayments as $repayment) {
                fputcsv($file, [
                    $repayment->id,
                    $repayment->loan->user->name,
                    $repayment->loan->user->department->name,
                    $repayment->loan_id,
                    $repayment->due_date->format('d/m/Y'),
                    $repayment->amount,
                    $repayment->paid_amount,
                    $repayment->getStatusLabel(),
                    $repayment->paid_date ? $repayment->paid_date->format('d/m/Y') : '',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Annuler un paiement (en cas d'erreur)
     */
    public function cancelPayment(LoanRepayment $repayment)
    {
        if (!$repayment->isPaid()) {
            return back()->with('error', 'Ce paiement n\'est pas marqué comme payé.');
        }

        // Restaurer le solde du prêt
        $repayment->loan->remaining_balance += $repayment->paid_amount;
        
        // Si le prêt était marqué comme complété, le remettre en disbursed
        if ($repayment->loan->status === 'completed') {
            $repayment->loan->status = 'disbursed';
        }
        
        $repayment->loan->save();

        // Réinitialiser le paiement
        $repayment->update([
            'status' => 'pending',
            'paid_amount' => 0,
            'paid_date' => null,
        ]);

        return back()->with('success', 'Paiement annulé avec succès.');
    }
}
