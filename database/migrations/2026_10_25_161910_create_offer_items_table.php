<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offer_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->decimal('offer_price', 10, 2);
            $table->decimal('original_price', 10, 2);
            $table->boolean('is_sold')->default(false);
            $table->dateTime('sold_at')->nullable();
            $table->foreignId('sale_item_id')->nullable()->constrained('sale_items')->nullOnDelete();
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['offer_id', 'product_id']);
            $table->index(['offer_id', 'is_sold']);
            $table->index('is_sold');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offer_items');
    }
};