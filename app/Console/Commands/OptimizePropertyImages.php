<?php

namespace App\Console\Commands;

use App\Models\Property;
use App\Services\PropertyImageOptimizer;
use Illuminate\Console\Command;

class OptimizePropertyImages extends Command
{
    /**
     * @var string
     */
    protected $signature = 'properties:optimize-images
        {--delete-originals : Remove the original files after converting them}';

    /**
     * @var string
     */
    protected $description = 'Convert existing property photos to compressed WebP';

    public function handle(PropertyImageOptimizer $optimizer): int
    {
        $converted = 0;
        $skipped = 0;

        Property::query()->orderBy('id')->each(function (Property $property) use ($optimizer, &$converted, &$skipped): void {
            $images = $property->images ?? [];
            $optimized = $optimizer->optimizeAll($images, (bool) $this->option('delete-originals'));

            foreach ($images as $index => $path) {
                if ($optimized[$index] !== $path) {
                    $converted++;
                } elseif ($optimizer->needsOptimizing($path)) {
                    $skipped++;
                }
            }

            if ($optimized !== $images) {
                Property::withoutEvents(fn () => $property->forceFill(['images' => $optimized])->saveQuietly());
                $this->line("#{$property->id} {$property->title}: ".count(array_diff($optimized, $images)).' converted');
            }
        });

        $this->info("Converted {$converted} photos to WebP.".($skipped > 0 ? " {$skipped} could not be read and were left as they are." : ''));

        return self::SUCCESS;
    }
}
