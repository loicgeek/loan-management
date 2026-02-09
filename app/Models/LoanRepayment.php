<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanRepayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'due_date',
        'amount',
        'paid_amount',
        'status',
        'paid_date',
    ];

    protected $casts = [
        'due_date' => 'date',
        'paid_date' => 'date',
        'amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
    ];

    /**
     * Relations
     */
    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    /**
     * Check if the repayment is paid
     */
    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    /**
     * Check if the repayment is overdue
     */
    public function isOverdue(): bool
    {
        return $this->status === 'overdue' || 
               (!$this->isPaid() && $this->due_date < now());
    }

    /**
     * Check if the repayment is pending
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Mark the repayment as paid
     */
    public function markAsPaid(float $amount = null): void
    {
        $this->paid_amount = $amount ?? $this->amount;
        $this->status = 'paid';
        $this->paid_date = now();
        $this->save();

        // Update loan remaining balance
        $this->loan->remaining_balance -= $this->paid_amount;
        
        // Check if loan is completed
        if ($this->loan->remaining_balance <= 0) {
            $this->loan->status = 'completed';
            $this->loan->remaining_balance = 0;
        }
        
        $this->loan->save();
    }

    /**
     * Get the status badge class for UI
     */
    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'paid' => 'bg-green-100 text-green-800',
            'overdue' => 'bg-red-100 text-red-800',
            'pending' => 'bg-yellow-100 text-yellow-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Get the status label
     */
    public function getStatusLabel(): string
    {
        return match($this->status) {
            'paid' => 'Payé',
            'overdue' => 'En retard',
            'pending' => 'En attente',
            default => $this->status,
        };
    }

    /**
     * Get the remaining amount to pay
     */
    public function getRemainingAmount(): float
    {
        return $this->amount - $this->paid_amount;
    }

    /**
     * Check if partial payment is allowed
     */
    public function allowsPartialPayment(): bool
    {
        return $this->paid_amount < $this->amount && !$this->isPaid();
    }

    /**
     * Update status based on due date
     */
    public function updateStatus(): void
    {
        if (!$this->isPaid() && $this->due_date < now()) {
            $this->status = 'overdue';
            $this->save();
        }
    }

    /**
     * Scope for overdue repayments
     */
    public function scopeOverdue($query)
    {
        return $query->where('status', '!=', 'paid')
                    ->where('due_date', '<', now());
    }

    /**
     * Scope for upcoming repayments
     */
    public function scopeUpcoming($query, $days = 7)
    {
        return $query->where('status', 'pending')
                    ->whereBetween('due_date', [now(), now()->addDays($days)]);
    }

    /**
     * Scope for paid repayments
     */
    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }
}
