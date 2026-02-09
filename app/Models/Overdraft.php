<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Overdraft extends Model
{
    protected $fillable = [
        'user_id',
        'amount',
        'emergency_reason',
        'status',
        'withdrawal_code',
        'withdrawn_at',
        'withdrawn_by',
        'processed_by',
        'processed_at',
        'rejection_reason',
        'repayment_date',
        'repaid_amount',
        'repaid_at',
    ];

    protected $casts = [
        'withdrawn_at' => 'datetime',
        'processed_at' => 'datetime',
        'repayment_date' => 'date',
        'repaid_at' => 'datetime',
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

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeWithdrawn($query)
    {
        return $query->where('status', 'withdrawn');
    }

    // Helper methods
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isWithdrawn(): bool
    {
        return $this->status === 'withdrawn';
    }

    public function isRepaid(): bool
    {
        return $this->status === 'repaid';
    }

    public function generateWithdrawalCode(): string
    {
        $code = strtoupper(Str::random(6) . random_int(1000, 9999));
        $this->withdrawal_code = $code;
        $this->save();
        return $code;
    }

    public function markAsWithdrawn(User $cashier): void
    {
        $this->update([
            'status' => 'withdrawn',
            'withdrawn_at' => now(),
            'withdrawn_by' => $cashier->id,
        ]);
    }

    public function markAsRepaid(): void
    {
        $this->update([
            'status' => 'repaid',
            'repaid_amount' => $this->amount,
            'repaid_at' => now(),
        ]);
    }

    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'approved' => 'bg-blue-100 text-blue-800',
            'rejected' => 'bg-red-100 text-red-800',
            'withdrawn' => 'bg-purple-100 text-purple-800',
            'repaid' => 'bg-green-100 text-green-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getStatusLabel(): string
    {
        return match($this->status) {
            'pending' => 'En attente',
            'approved' => 'Approuvé',
            'rejected' => 'Rejeté',
            'withdrawn' => 'Retiré',
            'repaid' => 'Remboursé',
            default => 'Inconnu',
        };
    }
}
