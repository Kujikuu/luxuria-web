<?php

use App\Helpers\LocaleHelper;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactInquiryController;
use App\Http\Controllers\DealioProxyController;
use App\Http\Controllers\NewsletterSubscriptionController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\PropertyInquiryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Inertia\Inertia;

// Language switching route
Route::get('/language/{locale}', function (Request $request, string $locale) {
    Log::info('Language switch requested', ['locale' => $locale, 'valid' => LocaleHelper::isValidLocale($locale)]);

    if (LocaleHelper::isValidLocale($locale)) {
        Session::put('locale', $locale);
        app()->setLocale($locale);

        Log::info('Locale set in session', ['locale' => $locale, 'app_locale' => app()->getLocale()]);

        // Get the current route and redirect to the localized version
        $currentRoute = $request->headers->get('referer');
        if ($currentRoute) {
            // Parse the current URL
            $parsedUrl = parse_url($currentRoute);
            $path = $parsedUrl['path'] ?? '/';

            // Remove any existing locale prefix
            $availableLocales = config('app.available_locales');
            foreach ($availableLocales as $availableLocale) {
                if (str_starts_with($path, '/'.$availableLocale.'/') || $path === '/'.$availableLocale) {
                    $path = substr($path, strlen('/'.$availableLocale));
                    break;
                }
            }

            // Add new locale prefix if not default locale
            if ($locale !== config('app.locale') && $locale !== 'en') {
                $path = '/'.$locale.$path;
            }

            Log::info('Redirecting to', ['path' => $path ?: '/']);

            return redirect($path ?: '/');
        }
    }

    return redirect('/');
})->name('language.switch');

// Define routes without locale prefix (default English)
Route::get('/', function () {
    return Inertia::render('Home', [
        'featuredProperties' => PropertyController::getFeaturedProperties(),
        'faqs' => \App\Helpers\SystemSettingsHelper::getLocalizedFaqs(),
        'features' => \App\Helpers\SystemSettingsHelper::getLocalizedFeatures(),
    ]);
})->name('home');

Route::get('/properties', [PropertyController::class, 'index'])->name('properties');
Route::get('/properties/{slug}', [PropertyController::class, 'show'])->name('properties.show');

Route::get('/ventra', function () {
    return Inertia::render('Ventra/Index');
})->name('ventra');

Route::get('/ventra/{slug}', function (string $slug) {
    return Inertia::render('Ventra/Show', [
        'slug' => $slug,
    ]);
})->name('ventra.show');

Route::get('/about', function () {
    return Inertia::render('About', [
        'faqs' => \App\Helpers\SystemSettingsHelper::getLocalizedFaqs(),
        'teamMembers' => \App\Helpers\SystemSettingsHelper::getLocalizedTeamMembers(),
    ]);
})->name('about');

Route::get('/contact', function () {
    return Inertia::render('Contact', [
        'success' => session('success'),
        'faqs' => \App\Helpers\SystemSettingsHelper::getLocalizedFaqs(),
    ]);
})->name('contact');

Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::post('/blog/{slug}/check-access', [BlogController::class, 'checkAccess'])->name('blog.check-access');
Route::post('/blog/{slug}/subscribe', [NewsletterSubscriptionController::class, 'store'])->name('blog.subscribe');

Route::get('/privacy-policy', function () {
    $page = \App\Models\CustomPage::findBySlug('privacy-policy');

    if (! $page) {
        abort(404);
    }

    return Inertia::render('CustomPage', [
        'page' => [
            'slug' => $page->slug,
            'title' => $page->getLocalizedTitle(),
            'subtitle' => $page->getLocalizedSubtitle(),
            'content' => $page->getLocalizedContent(),
        ],
    ]);
})->name('privacy-policy');

Route::get('/terms-of-service', function () {
    $page = \App\Models\CustomPage::findBySlug('terms-of-service');

    if (! $page) {
        abort(404);
    }

    return Inertia::render('CustomPage', [
        'page' => [
            'slug' => $page->slug,
            'title' => $page->getLocalizedTitle(),
            'subtitle' => $page->getLocalizedSubtitle(),
            'content' => $page->getLocalizedContent(),
        ],
    ]);
})->name('terms-of-service');

Route::post('/property-inquiries', [PropertyInquiryController::class, 'store'])->name('property-inquiries.store');
Route::post('/contact-inquiries', [ContactInquiryController::class, 'store'])->name('contact-inquiries.store');

// Define routes with locale prefix for non-default locales
Route::group(['prefix' => '{locale}', 'where' => ['locale' => 'ar|he|fa|ur']], function () {

    Route::get('/', function () {
        return Inertia::render('Home', [
            'featuredProperties' => PropertyController::getFeaturedProperties(),
            'faqs' => \App\Helpers\SystemSettingsHelper::getLocalizedFaqs(),
            'features' => \App\Helpers\SystemSettingsHelper::getLocalizedFeatures(),
        ]);
    })->name('localized.home');

    Route::get('/properties', [PropertyController::class, 'index'])->name('localized.properties');
    Route::get('/properties/{slug}', [PropertyController::class, 'show'])->name('localized.properties.show');

    Route::get('/ventra', function () {
        return Inertia::render('Ventra/Index');
    })->name('localized.ventra');

    Route::get('/ventra/{slug}', function (string $locale, string $slug) {
        return Inertia::render('Ventra/Show', [
            'slug' => $slug,
        ]);
    })->name('localized.ventra.show');

    Route::get('/about', function () {
        return Inertia::render('About', [
            'faqs' => \App\Helpers\SystemSettingsHelper::getLocalizedFaqs(),
            'teamMembers' => \App\Helpers\SystemSettingsHelper::getLocalizedTeamMembers(),
        ]);
    })->name('localized.about');

    Route::get('/contact', function () {
        return Inertia::render('Contact', [
            'success' => session('success'),
            'faqs' => \App\Helpers\SystemSettingsHelper::getLocalizedFaqs(),
        ]);
    })->name('localized.contact');

    Route::get('/blog', [BlogController::class, 'index'])->name('localized.blog');
    Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('localized.blog.show');
    Route::post('/blog/{slug}/check-access', [BlogController::class, 'checkAccess'])->name('localized.blog.check-access');
    Route::post('/blog/{slug}/subscribe', [NewsletterSubscriptionController::class, 'store'])->name('localized.blog.subscribe');

    Route::get('/privacy-policy', function () {
        $page = \App\Models\CustomPage::findBySlug('privacy-policy');

        if (! $page) {
            abort(404);
        }

        return Inertia::render('CustomPage', [
            'page' => [
                'slug' => $page->slug,
                'title' => $page->getLocalizedTitle(),
                'subtitle' => $page->getLocalizedSubtitle(),
                'content' => $page->getLocalizedContent(),
            ],
        ]);
    })->name('localized.privacy-policy');

    Route::get('/terms-of-service', function () {
        $page = \App\Models\CustomPage::findBySlug('terms-of-service');

        if (! $page) {
            abort(404);
        }

        return Inertia::render('CustomPage', [
            'page' => [
                'slug' => $page->slug,
                'title' => $page->getLocalizedTitle(),
                'subtitle' => $page->getLocalizedSubtitle(),
                'content' => $page->getLocalizedContent(),
            ],
        ]);
    })->name('localized.terms-of-service');

    Route::post('/property-inquiries', [PropertyInquiryController::class, 'store'])->name('localized.property-inquiries.store');
    Route::post('/contact-inquiries', [ContactInquiryController::class, 'store'])->name('localized.contact-inquiries.store');

});

// API routes for translations
Route::prefix('api')->group(function () {
    Route::get('/translations/{locale}', [App\Http\Controllers\LocaleController::class, 'getAllTranslations']);
    Route::get('/translations/{locale}/{namespace}', [App\Http\Controllers\LocaleController::class, 'getTranslations']);

    Route::prefix('ventra')->group(function () {
        Route::get('/opportunities', [DealioProxyController::class, 'opportunities'])->name('api.dealio.opportunities');
        Route::get('/opportunities/{slug}', [DealioProxyController::class, 'show'])->name('api.dealio.opportunities.show');
        Route::get('/opportunities/{slug}/similar', [DealioProxyController::class, 'similar'])->name('api.dealio.opportunities.similar');
        Route::post('/opportunities/{slug}/view', [DealioProxyController::class, 'trackView'])->name('api.dealio.opportunities.view');
        Route::get('/regions', [DealioProxyController::class, 'regions'])->name('api.dealio.regions');
        Route::get('/types', [DealioProxyController::class, 'types'])->name('api.dealio.types');
        Route::post('/leads', [DealioProxyController::class, 'leads'])->name('api.dealio.leads');
    });
});
