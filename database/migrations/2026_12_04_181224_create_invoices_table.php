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
        Schema::create('invoices', function (Blueprint $table) {
          $table->id();
        $table->string('invoice_number', 30)->unique();
        $table->foreignId('order_id')->constrained()->cascadeOnDelete();
        $table->foreignId('client_id')->constrained()->cascadeOnDelete();
        $table->decimal('subtotal', 14, 2);
        $table->decimal('tax_amount', 14, 2)->default(0);
        $table->decimal('total_amount', 14, 2);
        $table->decimal('amount_paid', 14, 2)->default(0);
        $table->decimal('balance_due', 14, 2);
        $table->date('issue_date');
        $table->date('due_date');
        $table->enum('status', ['Draft', 'Unpaid', 'Partially Paid', 'Paid', 'Overdue'])->default('Unpaid');
        $table->text('notes')->nullable();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
