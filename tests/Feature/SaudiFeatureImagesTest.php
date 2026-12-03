<?php

use App\Models\Feature;
use Database\Seeders\FeatureSeeder;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->migration = require database_path('migrations/2026_12_03_094103_use_saudi_feature_images.php');
});

it('swaps stock feature photos for the Saudi ones', function () {
    $stock = Feature::factory()->create([
        'image' => 'https://framerusercontent.com/images/FnGLm2yRNviYdXrQyrqRuUBnz0.png?width=904&height=1200',
    ]);

    $this->migration->up();

    expect($stock->fresh()->image)->toBe('feature-images/expert-brokerage.webp');
    Storage::disk('public')->assertExists([
        'feature-images/expert-brokerage.webp',
        'feature-images/property-management.webp',
        'feature-images/investment-guidance.webp',
    ]);
});

it('leaves photos an admin uploaded alone', function () {
    $uploaded = Feature::factory()->create(['image' => 'feature-images/custom-upload.jpg']);

    $this->migration->up();

    expect($uploaded->fresh()->image)->toBe('feature-images/custom-upload.jpg');
});

it('restores the stock photos on rollback', function () {
    $feature = Feature::factory()->create(['image' => 'feature-images/investment-guidance.webp']);

    $this->migration->down();

    expect($feature->fresh()->image)->toStartWith('https://framerusercontent.com/images/OKoiSJ7boY71o8nLuIvbtaihs4');
});

it('seeds features with images that exist in the repo', function () {
    $this->seed(FeatureSeeder::class);

    Feature::all()->each(fn (Feature $feature) => expect(
        is_file(database_path('seeders/feature-images/'.basename($feature->image)))
    )->toBeTrue());
});
