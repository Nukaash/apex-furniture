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
        Schema::create('orders', function (Blueprint $table) {
$table->id();
        $table->string('order_number', 30)->unique();
        $table->foreignId('client_id')->constrained()->cascadeOnDelete();
        $table->foreignId('category_id')->constrained()->cascadeOnDelete();
        $table->foreignId('sales_manager_id')->nullable()->constrained('employees')->nullOnDelete();
        $table->foreignId('designer_id')->nullable()->constrained('employees')->nullOnDelete();
        $table->foreignId('craftsman_id')->nullable()->constrained('employees')->nullOnDelete();
        $table->string('project_title');
        $table->string('dimensions', 120)->nullable();
        $table->string('finish_type', 120)->nullable();
        $table->text('specifications');
        $table->string('blueprint_path')->nullable();
        $table->unsignedInteger('revision_number')->default(1);
        $table->text('revision_notes')->nullable();
        $table->unsignedInteger('quantity')->default(1);
        $table->decimal('estimated_hours', 6, 1)->default(8.0);
        $table->decimal('unit_price', 12, 2);
        $table->decimal('total_amount', 14, 2);
        $table->date('order_date');
        $table->date('delivery_deadline');
        $table->enum('priority', ['Normal', 'Urgent', 'Corporate SLA'])->default('Normal');
        $table->enum('status', [
            'Pending Design',
            'Revision Requested',
            'Design Approved',
            'In Production',
            'Quality Check',
            'Ready for Delivery',
            'Delivered',
            'Cancelled',
        ])->default('Pending Design');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
