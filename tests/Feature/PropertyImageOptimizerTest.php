<?php

use App\Models\Property;
use App\Services\PropertyImageOptimizer;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
});

function fakeJpeg(string $path, int $width = 2400, int $height = 1200): string
{
    $image = imagecreatetruecolor($width, $height);
    imagefill($image, 0, 0, imagecolorallocate($image, 180, 120, 60));
    ob_start();
    imagejpeg($image, null, 95);
    Storage::disk('public')->put($path, ob_get_clean());

    return $path;
}

it('converts a new property photo to a resized webp and removes the original', function () {
    $path = fakeJpeg('property-images/front.jpg');

    $property = Property::factory()->create(['images' => [$path]]);

    expect($property->images)->toBe(['property-images/front.webp']);
    Storage::disk('public')->assertExists('property-images/front.webp');
    Storage::disk('public')->assertMissing('property-images/front.jpg');

    [$width] = getimagesizefromstring(Storage::disk('public')->get('property-images/front.webp'));
    expect($width)->toBe(PropertyImageOptimizer::MAX_WIDTH);
});

it('only converts photos added in an update', function () {
    $property = Property::factory()->create(['images' => [fakeJpeg('property-images/a.jpg')]]);

    $property->update(['images' => [...$property->images, fakeJpeg('property-images/b.png')]]);

    expect($property->fresh()->images)->toBe(['property-images/a.webp', 'property-images/b.webp']);
});

it('leaves external, webp and missing photos alone', function () {
    Storage::disk('public')->put('property-images/done.webp', 'webp-bytes');

    $property = Property::factory()->create(['images' => [
        'https://example.com/photo.jpg',
        'property-images/done.webp',
        'property-images/missing.jpg',
    ]]);

    expect($property->images)->toBe([
        'https://example.com/photo.jpg',
        'property-images/done.webp',
        'property-images/missing.jpg',
    ]);
});

it('keeps a file it cannot read', function () {
    Storage::disk('public')->put('property-images/broken.jpg', 'not an image');

    $property = Property::factory()->create(['images' => ['property-images/broken.jpg']]);

    expect($property->images)->toBe(['property-images/broken.jpg']);
});

it('converts existing photos with the command and keeps originals by default', function () {
    $property = Property::withoutEvents(fn () => Property::factory()->create([
        'images' => [fakeJpeg('property-images/old.jpg', 800, 600)],
    ]));

    $this->artisan('properties:optimize-images')
        ->expectsOutputToContain('Converted 1 photos to WebP.')
        ->assertSuccessful();

    expect($property->fresh()->images)->toBe(['property-images/old.webp']);
    Storage::disk('public')->assertExists('property-images/old.jpg');
});

it('removes originals with the command when asked', function () {
    Property::withoutEvents(fn () => Property::factory()->create([
        'images' => [fakeJpeg('property-images/old.jpg', 800, 600)],
    ]));

    $this->artisan('properties:optimize-images --delete-originals')->assertSuccessful();

    Storage::disk('public')->assertMissing('property-images/old.jpg');
});
