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
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');                              // Nissan Skyline GT-R R34
            $table->string('slug')->unique();                    // nissan-skyline-gtr-r34
            $table->string('sku')->unique();                     // HW-R34-001
            $table->text('description')->nullable();
            $table->string('brand')->nullable();                 // Hot Wheels
            $table->string('series')->nullable();                // Fast & Furious
            $table->string('scale')->nullable();                 // 1:64
            $table->enum('condition', ['new', 'used', 'opened'])->default('new');

            // Prices (PKR)
            $table->decimal('cost_price', 10, 2)->default(0);    // Aap ne kitne mein khareeda
            $table->decimal('selling_price', 10, 2);             // Customer ko kitne mein bechna
            $table->decimal('discount_price', 10, 2)->nullable(); // Sale price (optional)

            // Stock
            $table->integer('stock_quantity')->default(0);
            $table->enum('status', ['available', 'reserved', 'sold'])->default('available');

            // Visibility
            $table->boolean('is_featured')->default(false);      // Hero section mein dikhe?
            $table->integer('view_count')->default(0);

            $table->timestamps();

            // Indexes for fast queries
            $table->index(['is_featured', 'status']);
            $table->index('status');
            $table->index('condition');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};