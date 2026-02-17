<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use App\Models\Overdraft;
use Illuminate\Http\Request;
use App\Notifications\OverdraftStatusNotification;

class OverdraftController extends Controller
{
    // Employee creates overdraft request
    public function create()
    {
        // Check if user already has a pending or active overdraft
        $existingOverdraft = auth()->user()->overdrafts()
            ->whereIn('status', ['pending', 'approved', 'withdrawn'])
            ->first();

        if ($existingOverdraft) {
            return back()->with('error', 'Vous avez déjà une demande de découvert en cours.');
        }

        return view('loans.overdraft',["maxAmount"=>auth()->user()->monthly_salary * 0.5]);
    }

    public function store(Request $request)
    {
        // Check for existing overdraft
        $existingOverdraft = auth()->user()->overdrafts()
            ->whereIn('status', ['pending', 'approved', 'withdrawn'])
            ->first();

        if ($existingOverdraft) {
            return back()->with('error', 'Vous avez déjà une demande de découvert en cours.');
        }

        $maxOverdraft = auth()->user()->monthly_salary * 0.5; // Max 50% of salary

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1000', 'max:' . $maxOverdraft],
            'emergency_reason' => ['required', 'string', 'min:20', 'max:1000'],
        ], [
            'amount.max' => "Le montant maximum autorisé est de " . number_format($maxOverdraft, 0, ',', ' ') . " FCFA (50% de votre salaire).",
        ]);

        // Set automatic repayment date (next month, same day)
        $repaymentDate = now()->addMonth();

        $code = strtoupper(Str::random(6) . random_int(1000, 9999));
        $overdraft = Overdraft::create([
            'user_id' => auth()->id(),
            'amount' => $validated['amount'],
            'emergency_reason' => $validated['emergency_reason'],
            'repayment_date' => $repaymentDate,
            'status' =>  'approved',
            'withdrawal_code' => $code,
            'processed_by' => auth()->id(),
            'processed_at' => now(),
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Demande de découvert approuvée avec succès. Vous pouvez retirer votre argent.');
    }

    public function show(Overdraft $overdraft)
    {
        // Ensure user can only view their own overdraft or is HR/Admin
        if ($overdraft->user_id !== auth()->id() && !auth()->user()->isHR() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        return view('overdrafts.show', compact('overdraft'));
    }

    // HR/Admin approves overdraft
    public function approve(Overdraft $overdraft)
    {
        if (!$overdraft->isPending()) {
            return back()->with('error', 'Ce découvert a déjà été traité.');
        }

        $overdraft->update([
            'status' => 'approved',
            'processed_by' => auth()->id(),
            'processed_at' => now(),
        ]);

        // Generate withdrawal code
        $code = $overdraft->generateWithdrawalCode();

        // Notify user
        $overdraft->user->notify(new OverdraftStatusNotification($overdraft, $code));

        return back()->with('success', 'Découvert approuvé. Code de retrait: ' . $code);
    }

    public function reject(Request $request, Overdraft $overdraft)
    {
        if (!$overdraft->isPending()) {
            return back()->with('error', 'Ce découvert a déjà été traité.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:10', 'max:500'],
        ]);

        $overdraft->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
            'processed_by' => auth()->id(),
            'processed_at' => now(),
        ]);

        // Notify user
        $overdraft->user->notify(new OverdraftStatusNotification($overdraft));

        return back()->with('success', 'Découvert rejeté.');
    }
}
