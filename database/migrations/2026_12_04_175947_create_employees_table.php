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
        Schema::create('employees', function (Blueprint $table) {
$table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->string('employee_code', 30)->unique();
        $table->enum('department', ['Sales & Accounts', 'Design Studio', 'Joinery & Woodwork', 'Upholstery & Finishing', 'Finance & Billing']);
        $table->string('specialty');
        $table->string('phone', 30);
        $table->decimal('daily_capacity_hours', 4, 1)->default(8.0);
        $table->decimal('hourly_rate', 10, 2)->default(0);
        $table->enum('status', ['Active', 'On Leave'])->default('Active');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
