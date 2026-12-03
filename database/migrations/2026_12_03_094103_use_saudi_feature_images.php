<?php

use App\Models\Feature;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * Puts the Saudi feature photos on the public disk and swaps out the
 * original stock photos. Only rows still using a stock photo change,
 * so anything an admin uploaded stays.
 */
return new class extends Migration
{
    /**
     * @var array<string, string>
     */
    private const REPLACEMENTS = [
        'https://framerusercontent.com/images/FnGLm2yRNviYdXrQyrqRuUBnz0.png?width=904&height=1200' => 'feature-images/expert-brokerage.webp',
        'https://framerusercontent.com/images/PjHJMX19p4rUgEbsFA6rEDDges.png?width=1200&height=800' => 'feature-images/property-management.webp',
        'https://framerusercontent.com/images/OKoiSJ7boY71o8nLuIvbtaihs4.png?width=1200&height=923' => 'feature-images/investment-guidance.webp',
    ];

    public function up(): void
    {
        foreach (self::REPLACEMENTS as $old => $new) {
            $this->publish($new);
            Feature::query()->where('image', $old)->update(['image' => $new]);
        }

        $this->forgetFeatureCache();
    }

    public function down(): void
    {
        foreach (self::REPLACEMENTS as $old => $new) {
            Feature::query()->where('image', $new)->update(['image' => $old]);
        }

        $this->forgetFeatureCache();
    }

    private function publish(string $path): void
    {
        $disk = Storage::disk('public');

        if ($disk->exists($path)) {
            return;
        }

        $source = database_path('seeders/feature-images/'.basename($path));

        if (! is_file($source)) {
            throw new RuntimeException("Feature image is missing: {$source}");
        }

        $disk->put($path, file_get_contents($source));
    }

    private function forgetFeatureCache(): void
    {
        Cache::forget('active_features');
        Cache::forget('all_features');
    }
};
