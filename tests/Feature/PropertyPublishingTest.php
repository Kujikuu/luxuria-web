<?php

use App\Models\Property;
use Inertia\Testing\AssertableInertia as Assert;

it('lists only published properties', function () {
    $published = Property::factory()->create(['is_published' => true]);
    Property::factory()->create(['is_published' => false]);

    $this->get(route('properties'))
        ->assertSuccessful()
        ->assertInertia(fn (Assert $page) => $page
            ->has('properties.data', 1)
            ->where('properties.data.0.id', $published->id));
});

it('returns 404 for an unpublished property page', function () {
    $property = Property::factory()->create(['is_published' => false]);

    $this->get(route('properties.show', $property->slug))->assertNotFound();
});

it('shows a published property page', function () {
    $property = Property::factory()->create(['is_published' => true]);

    $this->get(route('properties.show', $property->slug))->assertSuccessful();
});

it('keeps unpublished properties off the home page', function () {
    Property::factory()->count(2)->create(['is_published' => false, 'featured' => true]);
    Property::factory()->create(['is_published' => false, 'featured' => false]);

    expect(\App\Http\Controllers\PropertyController::getFeaturedProperties())->toBeEmpty();
});

it('rejects inquiries for unpublished properties', function () {
    $property = Property::factory()->create(['is_published' => false]);

    $this->post(route('property-inquiries.store'), [
        'property_id' => $property->id,
        'name' => 'Test Person',
        'email' => 'test@example.com',
        'phone' => '0500000000',
    ])->assertSessionHasErrors('property_id');
});

it('publishes new properties by default', function () {
    expect(Property::factory()->create()->fresh()->is_published)->toBeTrue();
});

it('sends the video url and starting price flag to the property page', function () {
    $property = Property::factory()->create([
        'is_published' => true,
        'video' => 'property-videos/tour.mp4',
        'price_is_starting' => true,
    ]);

    $this->get(route('properties.show', $property->slug))
        ->assertSuccessful()
        ->assertInertia(fn (Assert $page) => $page
            ->where('property.video', '/storage/property-videos/tour.mp4')
            ->where('property.price_is_starting', true));
});

it('leaves the video empty when a property has none', function () {
    $property = Property::factory()->create(['is_published' => true]);

    $this->get(route('properties.show', $property->slug))
        ->assertInertia(fn (Assert $page) => $page
            ->where('property.video', null)
            ->where('property.price_is_starting', false));
});

it('hides details behind the contact form by default', function () {
    expect(Property::factory()->create()->fresh()->requires_unlock)->toBeTrue();
});

it('tells the property page when details are open to everyone', function () {
    $property = Property::factory()->create(['is_published' => true, 'requires_unlock' => false]);

    $this->get(route('properties.show', $property->slug))
        ->assertSuccessful()
        ->assertInertia(fn (Assert $page) => $page->where('property.requires_unlock', false));
});
