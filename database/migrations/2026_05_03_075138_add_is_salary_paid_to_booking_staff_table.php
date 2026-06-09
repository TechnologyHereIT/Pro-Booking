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
        Schema::table('booking_staff', function (Blueprint $table) {
            $table->boolean('is_salary_paid')->default(false)->after('reviewed_at');
            $table->foreignId('salary_payment_id')->nullable()->constrained('salary_payments')->nullOnDelete()->after('is_salary_paid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('booking_staff', function (Blueprint $table) {
            //
        });
    }
};
