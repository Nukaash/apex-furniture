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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->string('client_code', 30)->unique();
        $table->string('company_name');
        $table->enum('industry', ['Banking & Finance', 'Hospitality & Hotels', 'Corporate Office', 'Education & Healthcare', 'Retail & Commercial']);
        $table->string('contact_person');
        $table->string('phone', 30);
        $table->string('alt_phone', 30)->nullable();
        $table->string('billing_address');
        $table->string('delivery_address');
        $table->string('tax_tin', 50)->nullable();
        $table->decimal('credit_limit', 14, 2)->default(0);
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
