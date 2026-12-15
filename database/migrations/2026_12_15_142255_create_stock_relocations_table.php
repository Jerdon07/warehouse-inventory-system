<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_relocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->foreignId('from_location_id')->constrained('warehouse_locations')->restrictOnDelete();
            $table->foreignId('to_location_id')->constrained('warehouse_locations')->restrictOnDelete();
            $table->decimal('quantity', 12, 3);
            $table->foreignId('moved_by')->constrained('users')->restrictOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_relocations');
    }
};
