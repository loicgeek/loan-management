<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Overdraft;
use Illuminate\Http\Request;

class CashierController extends Controller
{

    public function search(Request $request){
      
        $loan = Loan::where('withdrawal_code', $request->withdrawal_code)
            ->where('status', 'approved')
            ->first();

        if ($loan) {

            
            return redirect()->route('cashier.withdrawal.form',['withdrawal_code'=>$loan->withdrawal_code])
                ->with('success', "Prêt de {$loan->amount} FCFA retiré avec succès pour {$loan->user->name}.");
        }

        // Chercher dans les découverts
        $overdraft = Overdraft::where('withdrawal_code', $request->withdrawal_code)
            ->where('status', 'approved')
            ->first();

        if ($overdraft) {
            $overdraft->markAsWithdrawn(auth()->user());

            return redirect()->route('cashier.withdrawal.form')
                ->with('success', "Découvert de {$overdraft->amount} FCFA retiré avec succès pour {$overdraft->user->name}.");
        }

        return back()
            ->withInput()
            ->with('error', 'Code de retrait invalide ou déjà utilisé.');
    }
    public function dashboard()
    {
        $stats = [
            'pending_withdrawals' => Loan::where('status', 'approved')->count() + 
                                    Overdraft::where('status', 'approved')->count(),
            'withdrawn_today' => Loan::whereDate('withdrawn_at', today())->count() +
                                Overdraft::whereDate('withdrawn_at', today())->count(),
            'total_withdrawn_today' => Loan::whereDate('withdrawn_at', today())->sum('amount') +
                                      Overdraft::whereDate('withdrawn_at', today())->sum('amount'),
        ];

        $pendingLoans = Loan::where('status', 'approved')
            ->with('user.department')
            ->orderBy('processed_at', 'desc')
            ->limit(10)
            ->get();

        $recentWithdrawals = Loan::whereNotNull('withdrawn_at')
            ->orderBy('withdrawn_at', 'desc')
            ->limit(0)
            ->get();



            

        $pendingOverdrafts = Overdraft::where('status', 'approved')
            ->with('user.department')
            ->orderBy('processed_at', 'desc')
            ->limit(10)
            ->get();

        return view('cashier.dashboard', compact('stats', 'pendingLoans', 'pendingOverdrafts','recentWithdrawals'));
    }

    public function withdrawalForm()
    {
        return view('cashier.withdrawal-form');
    }

    public function processWithdrawal(Request $request)
    {
        $validated = $request->validate([
            'withdrawal_code' => ['required', 'string', 'size:6'],
        ]);

        $code = strtoupper($validated['withdrawal_code']);

        // Chercher dans les prêts
        $loan = Loan::where('withdrawal_code', $code)
            ->where('status', 'approved')
            ->first();

        if ($loan) {
            $loan->update([
                'status' => 'withdrawn',
                'withdrawn_at' => now(),
                'withdrawn_by' => auth()->id(),
                'disbursement_date' => today(),
            ]);

            // Générer le calendrier de remboursement
            $loan->generateRepaymentSchedule();

            return redirect()->route('cashier.withdrawal.form')
                ->with('success', "Prêt de {$loan->amount} FCFA retiré avec succès pour {$loan->user->name}.");
        }

        // Chercher dans les découverts
        $overdraft = Overdraft::where('withdrawal_code', $code)
            ->where('status', 'approved')
            ->first();

        if ($overdraft) {
            $overdraft->markAsWithdrawn(auth()->user());

            return redirect()->route('cashier.withdrawal.form')
                ->with('success', "Découvert de {$overdraft->amount} FCFA retiré avec succès pour {$overdraft->user->name}.");
        }

        return back()
            ->withInput()
            ->with('error', 'Code de retrait invalide ou déjà utilisé.');
    }

    public function history()
    {
        $withdrawals = collect();

        // Prêts retirés
        $loans = Loan::where('status', 'withdrawn')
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
                    'code' => $loan->withdrawal_code,
                    'withdrawn_at' => $loan->withdrawn_at,
                    'withdrawn_by' => $loan->withdrawnBy->name ?? 'N/A',
                ];
            });

        // Découverts retirés
        $overdrafts = Overdraft::where('status', 'withdrawn')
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
                    'code' => $overdraft->withdrawal_code,
                    'withdrawn_at' => $overdraft->withdrawn_at,
                    'withdrawn_by' => $overdraft->withdrawnBy->name ?? 'N/A',
                ];
            });

        $withdrawals = $loans->concat($overdrafts)
            ->sortByDesc('withdrawn_at')
            ->values();

        return view('cashier.history', compact('withdrawals'));
    }
}
