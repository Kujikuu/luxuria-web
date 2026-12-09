<?php

use App\Models\TeamMember;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    TeamMember::query()->delete();
});

it('sends published team members to the about page in display order', function () {
    TeamMember::factory()->create(['name' => 'Second', 'sort_order' => 2]);
    TeamMember::factory()->create(['name' => 'First', 'sort_order' => 1]);
    TeamMember::factory()->inactive()->create(['name' => 'Hidden', 'sort_order' => 0]);

    $this->get(route('about'))
        ->assertSuccessful()
        ->assertInertia(fn (Assert $page) => $page
            ->component('About')
            ->has('teamMembers', 2)
            ->where('teamMembers.0.name', 'First')
            ->where('teamMembers.1.name', 'Second'));
});

it('uses the arabic name and role on the arabic about page', function () {
    TeamMember::factory()->create(['name' => 'Yousef', 'name_ar' => 'يوسف', 'role' => 'Founder', 'role_ar' => 'المؤسس']);

    $this->get(route('localized.about', ['locale' => 'ar']))
        ->assertInertia(fn (Assert $page) => $page
            ->where('teamMembers.0.name', 'يوسف')
            ->where('teamMembers.0.role', 'المؤسس'));
});

it('falls back to english when the arabic text is empty', function () {
    TeamMember::factory()->create(['name' => 'Yousef', 'name_ar' => null, 'role' => 'Founder', 'role_ar' => null]);

    $this->get(route('localized.about', ['locale' => 'ar']))
        ->assertInertia(fn (Assert $page) => $page->where('teamMembers.0.name', 'Yousef')->where('teamMembers.0.role', 'Founder'));
});

it('serves uploaded portraits from storage and external ones as they are', function () {
    $uploaded = TeamMember::factory()->make(['image' => 'team-members/a.webp']);
    $external = TeamMember::factory()->make(['image' => 'https://example.com/a.jpg']);

    expect($uploaded->imageUrl())->toBe('/storage/team-members/a.webp')
        ->and($external->imageUrl())->toBe('https://example.com/a.jpg');
});

it('converts an uploaded portrait to webp and deletes the old one when replaced', function () {
    Storage::fake('public');
    $jpeg = function (string $path): string {
        $image = imagecreatetruecolor(800, 1000);
        ob_start();
        imagejpeg($image);
        Storage::disk('public')->put($path, ob_get_clean());

        return $path;
    };

    $member = TeamMember::factory()->create(['image' => $jpeg('team-members/one.jpg')]);
    expect($member->image)->toBe('team-members/one.webp');

    $member->update(['image' => $jpeg('team-members/two.jpg')]);

    Storage::disk('public')->assertMissing('team-members/one.webp');
    Storage::disk('public')->assertExists('team-members/two.webp');
});

it('sends an empty list when nobody is published', function () {
    $this->get(route('about'))
        ->assertInertia(fn (Assert $page) => $page->has('teamMembers', 0));
});
