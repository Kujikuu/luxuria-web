<?php

use App\Models\Property;
use App\Models\PropertyInquiry;
use App\Services\SaudiPropertyCatalog;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

beforeEach(function () {
    Storage::fake('public');
});

it('has complete, bilingual and valid catalog entries', function () {
    $entries = collect(SaudiPropertyCatalog::entries());

    expect($entries)->not->toBeEmpty()
        ->and($entries->pluck('slug')->duplicates())->toBeEmpty()
        ->and($entries->pluck('advertising_license_number')->duplicates())->toBeEmpty();

    $entries->each(function (array $entry): void {
        expect($entry['slug'])->toBe(Str::slug($entry['slug']))
            ->and($entry['title_ar'])->toMatch('/\p{Arabic}/u')
            ->and($entry['description_ar'])->toMatch('/\p{Arabic}/u')
            ->and($entry['property_location_ar'])->toMatch('/\p{Arabic}/u')
            ->and($entry['description'])->not->toMatch('/\p{Arabic}/u')
            ->and(Property::PROPERTY_TYPES)->toContain($entry['property_type'])
            ->and(Property::PROPERTY_CATEGORIES)->toContain($entry['property_category'])
            ->and(Property::PROPERTY_DESCRIPTIONS)->toContain($entry['property_description'])
            ->and($entry['property_location'])->toMatch('#^https://maps\.google\.com/\?q=\d+\.\d+,\d+\.\d+$#')
            ->and($entry['price'])->toBeGreaterThan(0)
            ->and($entry['property_area'])->toBeGreaterThan(0)
            ->and($entry['images'])->not->toBeEmpty();

        collect($entry['images'])->each(fn (string $image) => expect($image)
            ->toStartWith(SaudiPropertyCatalog::IMAGE_DIRECTORY.'/')
            ->and(is_file(SaudiPropertyCatalog::sourceImagePath(basename($image))))->toBeTrue());
    });
});

it('fills an empty database with the catalog', function () {
    $this->artisan('properties:sync-catalog')->assertSuccessful();

    expect(Property::count())->toBe(count(SaudiPropertyCatalog::entries()))
        ->and(Property::where('slug', 'najdi-courtyard-villa-hittin')->first()->title_ar)
        ->toBe('فيلا نجدية بفناء داخلي في حطين');
});

it('updates existing rows in place and keeps their inquiries', function () {
    $properties = Property::factory(3)->create(['images' => ['https://example.com/a.png'], 'pdf' => 'property-documents/missing.pdf']);
    $inquiry = PropertyInquiry::create(['property_id' => $properties[0]->id, 'name' => 'Test', 'phone' => '0500000000']);

    $this->artisan('properties:sync-catalog')->assertSuccessful();

    $first = $properties[0]->fresh();
    $catalogFirst = SaudiPropertyCatalog::entries()[0];

    expect($first->slug)->toBe($catalogFirst['slug'])
        ->and($first->images)->toBe($catalogFirst['images'])
        ->and($first->pdf)->toBeNull()
        ->and($inquiry->fresh()->property_id)->toBe($first->id)
        ->and(Property::count())->toBe(count(SaudiPropertyCatalog::entries()));
});

it('keeps uploaded images and existing pdf files', function () {
    Storage::disk('public')->put('property-documents/brochure.pdf', 'pdf');

    $property = Property::factory()->create([
        'images' => ['property-images/real-photo.jpg'],
        'pdf' => 'property-documents/brochure.pdf',
    ]);

    $this->artisan('properties:sync-catalog')->assertSuccessful();

    expect($property->fresh()->images)->toBe(['property-images/real-photo.jpg'])
        ->and($property->fresh()->pdf)->toBe('property-documents/brochure.pdf');
});

it('gives the same result when run twice', function () {
    Property::factory(2)->create();

    $this->artisan('properties:sync-catalog')->assertSuccessful();
    $firstRun = Property::orderBy('id')->get(['id', 'slug', 'title', 'price'])->toArray();

    $this->artisan('properties:sync-catalog')->assertSuccessful();

    expect(Property::orderBy('id')->get(['id', 'slug', 'title', 'price'])->toArray())->toBe($firstRun);
});

it('only updates existing rows when asked', function () {
    Property::factory(2)->create();

    $this->artisan('properties:sync-catalog', ['--only-existing' => true])->assertSuccessful();

    expect(Property::count())->toBe(2);
});

it('writes nothing on a dry run', function () {
    $property = Property::factory()->create(['title' => 'Old title']);

    $this->artisan('properties:sync-catalog', ['--dry-run' => true])->assertSuccessful();

    expect($property->fresh()->title)->toBe('Old title');
});

it('leaves rows beyond the catalog untouched', function () {
    $count = count(SaudiPropertyCatalog::entries());
    $extra = Property::factory($count + 1)->create()->last();
    $originalTitle = $extra->title;

    $this->artisan('properties:sync-catalog')->assertSuccessful();

    expect($extra->fresh()->title)->toBe($originalTitle);
});

it('shows the new content on the properties pages in both languages', function () {
    $this->artisan('properties:sync-catalog')->assertSuccessful();

    $this->get('/properties/najdi-courtyard-villa-hittin')
        ->assertSuccessful()
        ->assertInertia(fn ($page) => $page
            ->component('Properties/Show')
            ->where('property.title', 'Najdi Courtyard Villa in Hittin')
            ->where('property.title_ar', 'فيلا نجدية بفناء داخلي في حطين'));
});

it('copies catalog photos onto the public disk', function () {
    $this->artisan('properties:sync-catalog')->assertSuccessful();

    collect(SaudiPropertyCatalog::entries())->pluck('images')->flatten()
        ->each(fn (string $image) => Storage::disk('public')->assertExists($image));
});

it('replaces uploaded images when asked', function () {
    $property = Property::factory()->create(['images' => ['property-images/real-photo.jpg']]);

    $this->artisan('properties:sync-catalog', ['--replace-images' => true])->assertSuccessful();

    expect($property->fresh()->images)->toBe(SaudiPropertyCatalog::entries()[0]['images']);
});

it('gives every listing its own photo', function () {
    $images = collect(SaudiPropertyCatalog::entries())->pluck('images')->flatten();

    expect($images->duplicates())->toBeEmpty();
});
