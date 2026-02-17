<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Department;
use App\Models\Loan;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Departments
        $departments = [
            'Ressources Humaines',
            'Informatique',
            'Finance',
            'Marketing',
            'Production',
        ];

        $departmentModels = [];
        foreach ($departments as $dept) {
            $departmentModels[] = Department::create(['name' => $dept]);
        }

        // Create HR User
        $hr = User::create([
            'name' => 'Martial HR',
            'email' => 'hr.martial@ntechservices.com',
            'password' => Hash::make('password'),
            'department_id' => $departmentModels[0]->id,
            'role' => 'hr',
            'hire_date' => now()->subYears(5),
            'monthly_salary' => 500000,
            'is_active' => true,
        ]);

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@ntechservices.com',
            'password' => Hash::make('password'),
            'department_id' => $departmentModels[0]->id,
            'role' => 'admin',
            'hire_date' => now()->subYears(5),
            'monthly_salary' => 500000,
            'is_active' => true,
        ]);
        $cashier = User::create([
            'name' => 'Cashier',
            'email' => 'cashier@ntechservices.com',
            'password' => Hash::make('password'),
            'department_id' => $departmentModels[0]->id,
            'role' => 'cashier',
            'hire_date' => now()->subYears(5),
            'monthly_salary' => 500000,
            'is_active' => true,
        ]);

        // Create Employee Users
        $employees = [
            [
                'name' => 'Loic NGOU',
                'email' => 'loic@ntechservices.com',
                'department_id' => $departmentModels[1]->id,
                'hire_date' => now()->subYears(3),
                'monthly_salary' => 350000,
            ],
            [
                'name' => 'Cabrole Informatique',
                'email' => 'cabrole@ntechservices.com',
                'department_id' => $departmentModels[2]->id,
                'hire_date' => now()->subYears(2),
                'monthly_salary' => 400000,
            ],
            [
                'name' => 'Michelle Marketing',
                'email' => 'michelle@ntechservices.com',
                'department_id' => $departmentModels[3]->id,
                'hire_date' => now()->subMonths(8),
                'monthly_salary' => 300000,
            ],
            [
                'name' => 'Lucie Production',
                'email' => 'lucie@ntechservices.com',
                'department_id' => $departmentModels[4]->id,
                'hire_date' => now()->subYears(6),
                'monthly_salary' => 450000,
            ]
          
           
        ];

        $employeeModels = [];
        foreach ($employees as $emp) {
            $employeeModels[] = User::create([
                'name' => $emp['name'],
                'email' => $emp['email'],
                'password' => Hash::make('password'),
                'department_id' => $emp['department_id'],
                'role' => 'employee',
                'hire_date' => $emp['hire_date'],
                'monthly_salary' => $emp['monthly_salary'],
                'is_active' => true,
            ]);
        }

        // Create Sample Loans
        
        // Pending loan
        Loan::create([
            'user_id' => $employeeModels[0]->id,
            'amount' => 800000,
            'reason' => 'Achat de matériel informatique pour mon travail à domicile',
            'duration_months' => 12,
            'status' => 'pending',
        ]);

        // Approved and disbursed loan
        $loan = Loan::create([
            'user_id' => $employeeModels[1]->id,
            'amount' => 1000000,
            'reason' => 'Frais de scolarité pour mes enfants',
            'duration_months' => 18,
            'status' => 'disbursed',
            'processed_by' => $hr->id,
            'processed_at' => now()->subDays(10),
            'disbursement_date' => now()->subDays(10),
        ]);
        $loan->generateRepaymentSchedule();

        // Mark first payment as paid
        $firstPayment = $loan->repayments()->first();
        if ($firstPayment) {
            $firstPayment->markAsPaid();
        }

        // Rejected loan
        Loan::create([
            'user_id' => $employeeModels[2]->id,
            'amount' => 2000000,
            'reason' => 'Voyage touristique',
            'duration_months' => 24,
            'status' => 'rejected',
            'rejection_reason' => 'Le montant demandé dépasse le plafond autorisé pour votre ancienneté.',
            'processed_by' => $hr->id,
            'processed_at' => now()->subDays(5),
        ]);

        // Completed loan
        $completedLoan = Loan::create([
            'user_id' => $employeeModels[3]->id,
            'amount' => 600000,
            'reason' => 'Rénovation de ma maison',
            'duration_months' => 6,
            'status' => 'completed',
            'processed_by' => $hr->id,
            'processed_at' => now()->subMonths(7),
            'disbursement_date' => now()->subMonths(7),
            'remaining_balance' => 0,
        ]);
        $completedLoan->generateRepaymentSchedule();
        
        // Mark all payments as paid
        foreach ($completedLoan->repayments as $repayment) {
            $repayment->markAsPaid();
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('HR Login: hr.martial@ntechservices.com / password');
        $this->command->info('Employee Login: loic@ntechservices.com / password');
        $this->command->info('Cashier Login: cashier@ntechservices.com / password');
        $this->command->info('Admin Login: admin@ntechservices.com / password');

        
    }
}
