<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Repair: jin products ki images hain lekin koi primary image set nahi
     * (masalan primary photo delete ho gayi thi), un ki pehli image ko
     * primary bana do — warna website par photo ki jagah khaali icon dikhta hai.
     */
    public function up(): void
    {
        $productIds = DB::table('product_images')
            ->select('product_id')
            ->groupBy('product_id')
            ->havingRaw('SUM(CASE WHEN is_primary THEN 1 ELSE 0 END) = 0')
            ->pluck('product_id');

        foreach ($productIds as $productId) {
            $firstImageId = DB::table('product_images')
                ->where('product_id', $productId)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->value('id');

            if ($firstImageId) {
                DB::table('product_images')->where('id', $firstImageId)->update(['is_primary' => true]);
            }
        }
    }

    public function down(): void
    {
        // Data repair hai — wapas karne ki zaroorat nahi
    }
};
