<?php

use App\Models\Property;
use App\Services\PropertySeo;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia;

beforeEach(function () {
    Storage::fake('public');
});

function storeCoverPhoto(string $path): string
{
    $image = imagecreatetruecolor(1600, 1000);
    imagefill($image, 0, 0, imagecolorallocate($image, 30, 90, 120));
    ob_start();
    imagewebp($image, null, 80);
    Storage::disk('public')->put($path, ob_get_clean());

    return $path;
}

it('renders the property title, text and share image in the page head', function () {
    $property = Property::factory()->create([
        'title' => 'Rafia Residence',
        'description' => '<p>A renewed concept of <strong>residential</strong> living in Hittin.</p>',
        'images' => [storeCoverPhoto('property-images/cover.webp')],
        'is_published' => true,
    ]);

    $shareImage = app(PropertySeo::class)->shareImagePath('property-images/cover.webp');

    $this->get(route('properties.show', $property->slug))
        ->assertSuccessful()
        ->assertSee('<title inertia>Rafia Residence - '.config('app.name').'</title>', false)
        ->assertSee('<meta property="og:title" content="Rafia Residence - '.config('app.name').'">', false)
        ->assertSee('<meta property="og:description" content="A renewed concept of residential living in Hittin.">', false)
        ->assertSee('<meta property="og:image" content="'.asset('storage/'.$shareImage).'">', false)
        ->assertSee('<meta name="twitter:card" content="summary_large_image">', false)
        ->assertSee('"@type":"RealEstateListing"', false);

    Storage::disk('public')->assertExists($shareImage);
    [$width, $height] = getimagesizefromstring(Storage::disk('public')->get($shareImage));
    expect([$width, $height])->toBe([PropertySeo::OG_WIDTH, PropertySeo::OG_HEIGHT]);
});

it('uses the arabic title and canonical url on the arabic page', function () {
    $property = Property::factory()->create([
        'title_ar' => 'رفيعة رزيدنس',
        'description_ar' => '<p>مشروع سكني في حطين</p>',
        'is_published' => true,
    ]);

    $arabicUrl = route('localized.properties.show', ['locale' => 'ar', 'slug' => $property->slug]);

    $this->get($arabicUrl)
        ->assertSuccessful()
        ->assertSee('<meta property="og:title" content="رفيعة رزيدنس - '.config('app.name').'">', false)
        ->assertSee('<link rel="canonical" href="'.$arabicUrl.'">', false)
        ->assertSee('<meta property="og:locale" content="ar_SA">', false);
});

it('falls back to the default share image when a property has no photo file', function () {
    $property = Property::factory()->create(['images' => ['property-images/missing.webp'], 'is_published' => true]);

    $this->get(route('properties.show', $property->slug))
        ->assertSee('<meta property="og:image" content="'.asset(PropertySeo::DEFAULT_IMAGE).'">', false);
});

it('gives other pages the site defaults', function () {
    $this->get(route('properties'))
        ->assertSuccessful()
        ->assertSee('<meta property="og:image" content="'.asset(PropertySeo::DEFAULT_IMAGE).'">', false)
        ->assertSee('<meta property="og:type" content="website">', false);
});

it('escapes a closing script tag inside the structured data', function () {
    $property = Property::factory()->create(['title' => 'Bad </script><script>alert(1)</script>', 'is_published' => true]);

    $this->get(route('properties.show', $property->slug))
        ->assertDontSee('</script><script>alert(1)', false);
});

it('gives the property page a clean share link in the page language', function () {
    $property = Property::factory()->create(['is_published' => true]);
    $englishUrl = route('properties.show', $property->slug);
    $arabicUrl = route('localized.properties.show', ['locale' => 'ar', 'slug' => $property->slug]);

    $this->get($englishUrl.'?utm_source=instagram')
        ->assertInertia(fn (AssertableInertia $page) => $page->where('shareUrl', $englishUrl));

    $this->get($arabicUrl.'?utm_source=instagram')
        ->assertInertia(fn (AssertableInertia $page) => $page->where('shareUrl', $arabicUrl));
});
