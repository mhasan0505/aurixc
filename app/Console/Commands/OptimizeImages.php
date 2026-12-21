<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class OptimizeImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'images:optimize
                            {--dir=product/womens_clothings : Relative directory in public_path}
                            {--max-width=1200 : Maximum pixel width for resized images}
                            {--quality=82 : WebP compression quality from 1 to 100}
                            {--delete-source : Delete original PNG/JPEG files after conversion}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Compress, resize, and convert raw catalog images to high-performance WebP';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        ini_set('memory_limit', '512M');
        set_time_limit(600);

        if (! extension_loaded('gd') || ! function_exists('imagewebp')) {
            $this->error('PHP GD extension with WebP support is required.');

            return self::FAILURE;
        }

        $dirParam = $this->option('dir');
        $fullPath = public_path($dirParam);

        if (! File::isDirectory($fullPath)) {
            $this->error("Directory does not exist: {$fullPath}");

            return self::FAILURE;
        }

        $maxWidth = (int) $this->option('max-width');
        $quality = (int) $this->option('quality');
        $deleteSource = (bool) $this->option('delete-source');

        $allFiles = File::files($fullPath);
        $convertible = [];

        foreach ($allFiles as $file) {
            $ext = strtolower($file->getExtension());
            if (in_array($ext, ['png', 'jpg', 'jpeg'])) {
                $convertible[] = $file;
            }
        }

        if (empty($convertible)) {
            $this->info("No convertible PNG or JPEG images found in {$dirParam}.");

            return self::SUCCESS;
        }

        $this->info(sprintf('Found %d raw images to optimize into WebP (max-width: %dpx, quality: %d%%)...', count($convertible), $maxWidth, $quality));

        $totalOriginalBytes = 0;
        $totalOptimizedBytes = 0;
        $convertedCount = 0;

        $bar = $this->output->createProgressBar(count($convertible));
        $bar->start();

        foreach ($convertible as $file) {
            $sourcePath = $file->getRealPath();
            $originalSize = filesize($sourcePath) ?: 0;
            $totalOriginalBytes += $originalSize;

            $directory = $file->getPath();
            $filenameWithoutExt = pathinfo($file->getFilename(), PATHINFO_FILENAME);
            $targetWebpPath = $directory.DIRECTORY_SEPARATOR.$filenameWithoutExt.'.webp';

            // Load source image
            $ext = strtolower($file->getExtension());
            $srcImg = null;

            if ($ext === 'png') {
                $srcImg = @imagecreatefrompng($sourcePath);
            } elseif ($ext === 'jpg' || $ext === 'jpeg') {
                $srcImg = @imagecreatefromjpeg($sourcePath);
            }

            if (! $srcImg) {
                $bar->advance();

                continue;
            }

            $origWidth = imagesx($srcImg);
            $origHeight = imagesy($srcImg);

            if ($origWidth > $maxWidth && $maxWidth > 0) {
                $newWidth = $maxWidth;
                $newHeight = (int) round($origHeight * ($maxWidth / $origWidth));
            } else {
                $newWidth = $origWidth;
                $newHeight = $origHeight;
            }

            $dstImg = imagecreatetruecolor($newWidth, $newHeight);

            // Preserve transparency for PNGs
            imagealphablending($dstImg, false);
            imagesavealpha($dstImg, true);
            $transparent = imagecolorallocatealpha($dstImg, 255, 255, 255, 127);
            imagefilledrectangle($dstImg, 0, 0, $newWidth, $newHeight, $transparent);

            imagecopyresampled($dstImg, $srcImg, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);

            // Save as WebP
            $saved = imagewebp($dstImg, $targetWebpPath, $quality);

            imagedestroy($srcImg);
            imagedestroy($dstImg);

            if ($saved && file_exists($targetWebpPath)) {
                $newSize = filesize($targetWebpPath) ?: 0;
                $totalOptimizedBytes += $newSize;
                $convertedCount++;

                // If deleting source, unlink original
                if ($deleteSource && $sourcePath !== $targetWebpPath) {
                    @unlink($sourcePath);
                }

                // Update database records
                $relativeOld = ltrim(str_replace(public_path(), '', $sourcePath), '/\\');
                $relativeNew = ltrim(str_replace(public_path(), '', $targetWebpPath), '/\\');

                // Standardize forward slashes
                $relativeOld = str_replace('\\', '/', $relativeOld);
                $relativeNew = str_replace('\\', '/', $relativeNew);

                Product::where('featured_image', $relativeOld)->update(['featured_image' => $relativeNew]);
                ProductImage::where('image_path', $relativeOld)->update(['image_path' => $relativeNew]);
                Category::where('image', $relativeOld)->update(['image' => $relativeNew]);
            } else {
                $totalOptimizedBytes += $originalSize;
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $savedBytes = max(0, $totalOriginalBytes - $totalOptimizedBytes);
        $percentSaved = $totalOriginalBytes > 0 ? ($savedBytes / $totalOriginalBytes) * 100 : 0;

        $this->table(
            ['Metric', 'Value'],
            [
                ['Images Processed', (string) $convertedCount],
                ['Original Total Size', sprintf('%.2f MB', $totalOriginalBytes / 1024 / 1024)],
                ['Optimized WebP Size', sprintf('%.2f MB', $totalOptimizedBytes / 1024 / 1024)],
                ['Storage & Bandwidth Saved', sprintf('%.2f MB (%.1f%%)', $savedBytes / 1024 / 1024, $percentSaved)],
            ]
        );

        return self::SUCCESS;
    }
}
