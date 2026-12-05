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
        Schema::create('production_schedules', function (Blueprint $table) {
 $table->id();
        $table->string('schedule_code', 30)->unique();
        $table->foreignId('order_id')->constrained()->cascadeOnDelete();
        $table->foreignId('craftsman_id')->constrained('employees')->cascadeOnDelete();
        $table->enum('workstation', [
            'Bay A - CNC & Cutting',
            'Bay B - Joinery & Assembly',
            'Bay C - Upholstery & Foam',
            'Bay D - Spray & Finishing',
        ]);
        $table->date('scheduled_date');
        $table->time('start_time');
        $table->time('end_time');
        $table->decimal('allocated_hours', 4, 1);
        $table->string('stage_task');
        $table->enum('status', ['Scheduled', 'In Progress', 'Completed', 'Delayed'])->default('Scheduled');
        $table->text('notes')->nullable();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('production_schedules');
    }
};
