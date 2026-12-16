<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/**
 * Purane upload tareeqay (seedha public/storage mein move) ki files ko
 * Storage 'public' disk (storage/app/public) mein le jata hai.
 *
 * storage:link ke baad public/storage ek symlink hota hai — agar purani
 * real files wahan pari hain to symlink banane se pehle ye command chalayen,
 * warna wo files nazar nahi aayengi.
 */
class MigrateLegacyImages extends Command
{
    protected $signature = 'images:migrate-legacy';

    protected $description = 'Purani public/storage wali images ko storage/app/public mein move karen';

    public function handle(): int
    {
        $legacyRoot = public_path('storage');

        if (is_link($legacyRoot)) {
            $this->info('public/storage pehle se symlink hai — legacy files move karne ki zaroorat nahi.');

            return self::SUCCESS;
        }

        if (! is_dir($legacyRoot)) {
            $this->info('public/storage maujood nahi — kuch move nahi karna.');

            return self::SUCCESS;
        }

        $disk = Storage::disk('public');
        $moved = 0;
        $skipped = 0;

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($legacyRoot, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if (! $file->isFile()) {
                continue;
            }

            $relativePath = str_replace('\\', '/', substr($file->getPathname(), strlen($legacyRoot) + 1));

            if ($disk->exists($relativePath)) {
                $skipped++;
                continue;
            }

            $disk->put($relativePath, file_get_contents($file->getPathname()));
            $moved++;
        }

        $this->info("Legacy images move ho gayin: {$moved} moved, {$skipped} pehle se maujood theen (skip).");
        $this->line('Ab purani public/storage directory hata kar `php artisan storage:link` chalayen.');

        return self::SUCCESS;
    }
}
