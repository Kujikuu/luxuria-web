<?php

use App\Mail\PropertyInquiryNotification;
use App\Models\Property;
use App\Models\PropertyInquiry;
use Illuminate\Support\Facades\Mail;

it('emails every property inquiry to the broker and the sniper inbox', function () {
    Mail::fake();
    $property = Property::factory()->create(['is_published' => true]);

    $this->post(route('property-inquiries.store'), [
        'property_id' => $property->id,
        'name' => 'Sara Ahmed',
        'phone' => '0551234567',
    ])->assertRedirect();

    Mail::assertQueued(PropertyInquiryNotification::class, function (PropertyInquiryNotification $mail) {
        return $mail->hasTo('broker@luxuria.com.sa')
            && $mail->hasTo('luxuria.sniper.sa@gmail.com');
    });
});

it('reads the inquiry recipients from config', function () {
    Mail::fake();
    config(['mail.property_inquiry_recipients' => ['one@example.com']]);
    $property = Property::factory()->create(['is_published' => true]);

    $this->post(route('property-inquiries.store'), [
        'property_id' => $property->id,
        'name' => 'Sara Ahmed',
        'phone' => '0551234567',
    ]);

    Mail::assertQueued(PropertyInquiryNotification::class, fn ($mail) => $mail->hasTo('one@example.com')
        && ! $mail->hasTo('broker@luxuria.com.sa'));
});

it('renders the inquiry email with the client and property details', function () {
    $property = Property::factory()->create(['is_published' => true, 'title' => 'Rafia Residence']);
    $inquiry = PropertyInquiry::query()->create([
        'property_id' => $property->id,
        'name' => 'Sara Ahmed',
        'phone' => '0551234567',
        'viewed_at' => now(),
    ]);

    (new PropertyInquiryNotification($inquiry->load('property')))
        ->assertSeeInHtml('Sara Ahmed')
        ->assertSeeInHtml('0551234567')
        ->assertSeeInHtml('Rafia Residence');
});
