<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Website ka asal naam "Faizan Diecasts" hai.
 * Agar database mein purana default naam save ho chuka ho to use badal do —
 * lekin admin ka khud set kiya hua custom naam kabhi na badlo.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('settings')
            ->where('key', 'store_name')
            ->where('value', 'Diecast Collectors By Faizan')
            ->update(['value' => 'Faizan Diecasts']);
    }

    public function down(): void
    {
        DB::table('settings')
            ->where('key', 'store_name')
            ->where('value', 'Faizan Diecasts')
            ->update(['value' => 'Diecast Collectors By Faizan']);
    }
};
