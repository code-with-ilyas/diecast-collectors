<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Condition enum update: new / used / loose / carded
     * Purani 'opened' value 'loose' mein map hogi.
     *
     * MySQL aur SQLite dono par chale is liye:
     * 1) enum ko pehle widen karo (purani + nayi values)
     * 2) 'opened' → 'loose' update karo
     * 3) enum ko final values par narrow karo
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->enum('condition', ['new', 'used', 'opened', 'loose', 'carded'])->default('new')->change();
        });

        DB::table('products')->where('condition', 'opened')->update(['condition' => 'loose']);

        Schema::table('products', function (Blueprint $table) {
            $table->enum('condition', ['new', 'used', 'loose', 'carded'])->default('new')->change();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->enum('condition', ['new', 'used', 'opened', 'loose', 'carded'])->default('new')->change();
        });

        DB::table('products')->whereIn('condition', ['loose', 'carded'])->update(['condition' => 'opened']);

        Schema::table('products', function (Blueprint $table) {
            $table->enum('condition', ['new', 'used', 'opened'])->default('new')->change();
        });
    }
};
