<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Brands ko proper table mein le jana:
     * - brands table banao
     * - products.brand_id FK add karo
     * - maujooda brand text data brands rows mein migrate karo
     * - purana products.brand text column hata do
     */
    public function up(): void
    {
        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
        });

        // Maujooda brand text → brands rows
        $brandTexts = DB::table('products')
            ->whereNotNull('brand')
            ->where('brand', '!=', '')
            ->distinct()
            ->pluck('brand');

        foreach ($brandTexts as $brandText) {
            $name = trim($brandText);
            if ($name === '') {
                continue;
            }

            $slug = Str::slug($name);
            $baseSlug = $slug;
            $counter = 1;
            while (DB::table('brands')->where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }

            $brandId = DB::table('brands')->insertGetId([
                'name' => $name,
                'slug' => $slug,
                'is_active' => true,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('products')->where('brand', $brandText)->update(['brand_id' => $brandId]);
        }

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('brand');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('brand')->nullable();
        });

        // Brand names wapas text column mein
        $products = DB::table('products')->whereNotNull('brand_id')->get(['id', 'brand_id']);
        foreach ($products as $product) {
            $brandName = DB::table('brands')->where('id', $product->brand_id)->value('name');
            if ($brandName !== null) {
                DB::table('products')->where('id', $product->id)->update(['brand' => $brandName]);
            }
        }

        Schema::table('products', function (Blueprint $table) {
            $table->dropConstrainedForeignId('brand_id');
        });

        Schema::dropIfExists('brands');
    }
};
