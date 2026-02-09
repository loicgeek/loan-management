<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'amount',
        'reason',
        'duration_months',
        'status',
        'rejection_reason',
        'additional_info',
        'processed_by',
        'processed_at',
        'disbursement_date',
        'monthly_payment',
        'remaining_balance',
        'withdrawal_code',
        'withdrawn_at',
        'withdrawn_by',
        'is_express',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'monthly_payment' => 'decimal:2',
        'remaining_balance' => 'decimal:2',
        'processed_at' => 'datetime',
        'disbursement_date' => 'date',
        'withdrawn_at' => 'datetime',
        'is_express' => 'boolean',
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function withdrawnBy()
    {
        return $this->belongsTo(User::class, 'withdrawn_by');
    }

    public function repayments()
    {
        return $this->hasMany(LoanRepayment::class);
    }

    // Helper methods
    public function generateRepaymentSchedule(): void
    {
        if (!$this->disbursement_date || $this->repayments()->exists()) {
            return;
        }

        $monthlyPayment = $this->amount / $this->duration_months;
        $this->monthly_payment = round($monthlyPayment, 2);
        $this->remaining_balance = $this->amount;
        $this->save();

        for ($i = 1; $i <= $this->duration_months; $i++) {
            LoanRepayment::create([
                'loan_id' => $this->id,
                'due_date' => $this->disbursement_date->copy()->addMonths($i),
                'amount' => $this->monthly_payment,
            ]);
        }
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function getProgressPercentage(): float
    {
        if ($this->amount == 0) {
            return 0;
        }
        
        $paid = $this->amount - $this->remaining_balance;
        return ($paid / $this->amount) * 100;
    }

    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'approved' => 'bg-blue-100 text-blue-800',
            'rejected' => 'bg-red-100 text-red-800',
            'info_requested' => 'bg-orange-100 text-orange-800',
            'disbursed' => 'bg-green-100 text-green-800',
            'withdrawn' => 'bg-purple-100 text-purple-800',
            'completed' => 'bg-gray-100 text-gray-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getStatusLabel(): string
    {
        return match($this->status) {
            'pending' => 'En attente',
            'approved' => 'Approuvé',
            'rejected' => 'Rejeté',
            'info_requested' => 'Info demandée',
            'disbursed' => 'Décaissé',
            'withdrawn' => 'Retiré',
            'completed' => 'Terminé',
            default => $this->status,
        };
    }

    // Générer un code de retrait unique
    public function generateWithdrawalCode(): string
    {
        do {
            $code = strtoupper(substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 6));
        } while (Loan::where('withdrawal_code', $code)->exists());

        $this->withdrawal_code = $code;
        $this->save();

        return $code;
    }

    // Vérifier si le prêt a été retiré
    public function isWithdrawn(): bool
    {
        return $this->withdrawn_at !== null;
    }

    // Vérifier si c'est un découvert
    public function isOverdraft(): bool
    {
        return $this->is_overdraft === true;
    }
}
