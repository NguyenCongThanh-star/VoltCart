<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The specification table of a product page, one row per line,
 * for example ("Chip", "Apple A16 Bionic") or ("Battery", "3,349 mAh").
 *
 * One value per cell (first normal form) instead of a text column with many "Label: value" lines.
 * The specifications used by the filters (RAM, storage, screen size) stay as columns of products.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_specifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('label', 60);
            $table->string('value');
            $table->unsignedSmallInteger('sort_order')->default(0);

            // The same label appears once per product.
            $table->unique(['product_id', 'label']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_specifications');
    }
};
