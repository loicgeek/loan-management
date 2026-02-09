<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->text('reason');
            $table->integer('duration_months');
            $table->enum('status', [
                'pending',
                'approved', 
                'rejected',
                'info_requested',
                'disbursed',
                'completed',
                'withdrawn',
            ])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->text('additional_info')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users');
            $table->timestamp('processed_at')->nullable();
            $table->date('disbursement_date')->nullable();
            $table->decimal('monthly_payment', 10, 2)->nullable();
            $table->decimal('remaining_balance', 10, 2)->nullable();

              $table->string("withdrawal_code")->nullable();
            $table->timestamp("withdrawn_at")->nullable();
            $table->foreignId("withdrawn_by")->nullable()->constrained('users');


            $table->timestamp("repayment_date")->nullable();
            $table->timestamp("repaid_at")->nullable();
            $table->decimal("repaid_amount",10,2)->nullable();
            $table->timestamps();
        });

        Schema::create('loan_repayments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id')->constrained()->onDelete('cascade');
            $table->date('due_date');
            $table->decimal('amount', 10, 2);
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->enum('status', ['pending', 'paid', 'overdue'])->default('pending');
            $table->date('paid_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_repayments');
        Schema::dropIfExists('loans');
    }
};
