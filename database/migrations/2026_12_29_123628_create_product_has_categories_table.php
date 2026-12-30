<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Many to many: a product has many categories; a category has many products. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_has_categories', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            // A category that still has products must not be deleted.
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            // The same pair cannot be stored twice.
            $table->primary(['product_id', 'category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_has_categories');
    }
};
