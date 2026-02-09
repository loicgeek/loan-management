<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Carbon\Carbon;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'department_id',
        'role',
        'hire_date',
        'monthly_salary',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'hire_date' => 'date',
        'monthly_salary' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Relations
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function overdrafts()
    {
        return $this->hasMany(Overdraft::class);
    }

    public function processedLoans()
    {
        return $this->hasMany(Loan::class, 'processed_by');
    }

    // Helper methods
    public function isHR(): bool
    {
        return $this->role === 'hr' || $this->role === 'admin';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCashier(): bool
    {
        return in_array($this->role, ['cashier', 'admin']);
    }

    public function getAnciennetyInMonths(): int
    {
        return $this->hire_date->diffInMonths(now());
    }

    public function getAnciennetyInYears(): int
    {
        return $this->hire_date->diffInYears(now());
    }

    public function hasActiveLoan(): bool
    {
        return $this->loans()
            ->whereIn('status', ['approved', 'disbursed'])
            ->exists();
    }

    public function getMaxLoanAmount(): float
    {
        $anciennetyYears = $this->getAnciennetyInYears();
        
        // Règles d'éligibilité basées sur l'ancienneté
        if ($anciennetyYears < 1) {
            return $this->monthly_salary * 2;
        } elseif ($anciennetyYears < 3) {
            return $this->monthly_salary * 4;
        } elseif ($anciennetyYears < 5) {
            return $this->monthly_salary * 6;
        }
        
        return $this->monthly_salary * 8;
    }

    public function isEligibleForLoan(): array
    {
        $errors = [];

        // Vérifier ancienneté minimale (6 mois)
        if ($this->getAnciennetyInMonths() < 6) {
            $errors[] = "Ancienneté minimale requise : 6 mois";
        }

        // Vérifier prêt en cours
        if ($this->hasActiveLoan()) {
            $errors[] = "Vous avez déjà un prêt en cours";
        }

        // Vérifier statut actif
        if (!$this->is_active) {
            $errors[] = "Compte employé inactif";
        }

        return [
            'eligible' => empty($errors),
            'errors' => $errors,
            'max_amount' => $this->getMaxLoanAmount()
        ];
    }
}
