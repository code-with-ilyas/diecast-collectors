<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();                 // Short summary
            $table->longText('content');                         // Full HTML content
            $table->string('cover_image')->nullable();           // posts/xxx.jpg
            $table->string('tags')->nullable();                  // comma-separated
            $table->string('author')->default('Faizan');
            $table->string('meta_title')->nullable();            // SEO
            $table->text('meta_description')->nullable();        // SEO
            $table->boolean('is_published')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->integer('views_count')->default(0);
            $table->integer('reading_time')->default(1);         // minutes
            $table->timestamps();

            $table->index(['is_published', 'published_at']);
            $table->index('is_featured');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};