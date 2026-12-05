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
        Schema::create('payments', function (Blueprint $table) {
 $table->id();
        $table->string('receipt_number', 30)->unique();
        $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
        $table->foreignId('client_id')->constrained()->cascadeOnDelete();
        $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
        $table->decimal('amount', 14, 2);
        $table->enum('payment_stage', ['Initial Deposit', 'Milestone Payment', 'Final Balance', 'Full Payment'])->default('Initial Deposit');
        $table->enum('payment_method', ['Bank Transfer', 'Cheque', 'Mobile Money', 'Cash'])->default('Bank Transfer');
        $table->string('reference_no', 80)->nullable();
        $table->date('payment_date');
        $table->text('notes')->nullable();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
