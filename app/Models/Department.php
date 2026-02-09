<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    /**
     * Relations
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get active users in this department
     */
    public function activeUsers()
    {
        return $this->hasMany(User::class)->where('is_active', true);
    }

    /**
     * Get the number of users in this department
     */
    public function getUsersCount(): int
    {
        return $this->users()->count();
    }

    /**
     * Get active loans for users in this department
     */
    public function activeLoans()
    {
        return Loan::whereHas('user', function($query) {
            $query->where('department_id', $this->id);
        })->whereIn('status', ['approved', 'disbursed']);
    }

    /**
     * Get total disbursed amount for this department
     */
    public function getTotalDisbursedAmount(): float
    {
        return $this->activeLoans()->sum('amount');
    }
}
