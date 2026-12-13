<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');                              // JDM Legends
            $table->string('slug')->unique();                    // jdm-legends
            $table->text('description')->nullable();             // Short description
            $table->string('icon')->nullable();                  // SVG path for icon
            $table->string('image')->nullable();                 // Category image
            $table->integer('sort_order')->default(0);           // Display order
            $table->boolean('is_active')->default(true);         // Show/hide
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};