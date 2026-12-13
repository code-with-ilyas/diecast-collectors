<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->string('supplier_name')->nullable();
            $table->string('supplier_phone')->nullable();
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->integer('total_items')->default(0);
            $table->text('notes')->nullable();
            $table->date('purchase_date');
            $table->timestamps();

            $table->index('purchase_date');
            $table->index('supplier_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};