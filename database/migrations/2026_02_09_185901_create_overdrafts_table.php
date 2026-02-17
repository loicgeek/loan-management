<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('overdrafts', function (Blueprint $table) {
            $table->id();

            $table->bigInteger("user_id");
            $table->float("amount");
            $table->string("emergency_reason");
            $table->string("status");
            $table->string("withdrawal_code")->nullable();
            $table->timestamp("withdrawn_at")->nullable();
            $table->bigInteger("withdrawn_by")->nullable();
            $table->bigInteger("processed_by")->nullable();
            $table->timestamp("processed_at")->nullable();
            $table->string("rejection_reason")->nullable();
            $table->timestamp("repayment_date")->nullable();
            $table->timestamp("repaid_at")->nullable();
            $table->float("repaid_amount")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('overdrafts');
    }
};
