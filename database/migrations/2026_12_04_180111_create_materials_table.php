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
        Schema::create('materials', function (Blueprint $table) {
              $table->id();
        $table->string('sku', 40)->unique();
        $table->string('name');
        $table->enum('material_type', ['Timber & Boards', 'Hardware & Fittings', 'Fabric & Leather', 'Finishes & Adhesives']);
        $table->string('unit', 30);
        $table->decimal('quantity_in_stock', 10, 2)->default(0);
        $table->decimal('reserved_quantity', 10, 2)->default(0);
        $table->decimal('reorder_level', 10, 2)->default(10);
        $table->decimal('unit_cost', 12, 2)->default(0);
        $table->string('supplier_name')->nullable();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
