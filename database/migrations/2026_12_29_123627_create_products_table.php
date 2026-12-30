<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // One to many: a user creates many products; a product has one creator.
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->string('sku', 30)->unique();
            $table->string('name', 150)->index();
            $table->text('description')->nullable();
            // Whole rupiah, so no rounding errors.
            $table->unsignedBigInteger('price');
            $table->unsignedInteger('stock')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
