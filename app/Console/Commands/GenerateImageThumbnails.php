<?php

namespace App\Console\Commands;

use App\Models\ProductImage;
use App\Services\ImageOptimizer;
use Illuminate\Console\Command;

/**
 * Purani product images (jin ka thumbnail nahi bana) ke liye
 * thumbnails banata hai taake cards/lists tez load hon.
 */
class GenerateImageThumbnails extends Command
{
    protected $signature = 'images:generate-thumbnails';

    protected $description = 'Product images ke missing thumbnails banayen';

    public function handle(ImageOptimizer $optimizer): int
    {
        $images = ProductImage::whereNull('thumbnail_path')->get();

        if ($images->isEmpty()) {
            $this->info('Tamam product images ke thumbnails pehle se maujood hain.');

            return self::SUCCESS;
        }

        $created = 0;
        $failed = 0;

        foreach ($images as $image) {
            $thumbnailPath = $optimizer->makeThumbnail($image->image_path);

            if ($thumbnailPath) {
                $image->update(['thumbnail_path' => $thumbnailPath]);
                $created++;
            } else {
                $failed++;
                $this->warn("Thumbnail nahi bana: {$image->image_path} (file maujood nahi ya parhi nahi ja saki)");
            }
        }

        $this->info("Thumbnails tayyar: {$created} banay, {$failed} fail.");

        return self::SUCCESS;
    }
}
