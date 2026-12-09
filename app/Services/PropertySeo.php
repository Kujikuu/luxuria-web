<?php

namespace App\Services;

use App\Models\Property;
use GdImage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Builds the server-rendered meta, Open Graph and JSON-LD data for pages,
 * so link previews and search engines see each property's own title, text and photo.
 */
class PropertySeo
{
    public const OG_WIDTH = 1200;

    public const OG_HEIGHT = 630;

    public const OG_DIRECTORY = 'og';

    public const DEFAULT_IMAGE = 'assets/images/og-default.jpg';

    public const DESCRIPTION_LENGTH = 160;

    /**
     * @return array{title: string, description: string, image: string, image_width: int, image_height: int, image_alt: string, url: string, type: string, locale: string, alternate_locale: string, alternates: array<string, string>, json_ld: array<string, mixed>|null}
     */
    public function defaults(): array
    {
        $isArabic = app()->getLocale() === 'ar';

        return [
            'title' => config('app.name'),
            'description' => $isArabic
                ? 'لكجريا للعقارات الفاخرة في المملكة العربية السعودية: فلل وشقق ومشاريع سكنية مختارة بعناية.'
                : 'Luxuria real estate in Saudi Arabia: carefully selected villas, apartments and residential projects.',
            'image' => asset(self::DEFAULT_IMAGE),
            'image_width' => self::OG_WIDTH,
            'image_height' => self::OG_HEIGHT,
            'image_alt' => config('app.name'),
            'url' => url()->current(),
            'type' => 'website',
            'locale' => $isArabic ? 'ar_SA' : 'en_US',
            'alternate_locale' => $isArabic ? 'en_US' : 'ar_SA',
            'alternates' => [],
            'json_ld' => null,
        ];
    }

    /**
     * @return array{title: string, description: string, image: string, image_width: int, image_height: int, image_alt: string, url: string, type: string, locale: string, alternate_locale: string, alternates: array<string, string>, json_ld: array<string, mixed>|null}
     */
    public function forProperty(Property $property): array
    {
        $isArabic = app()->getLocale() === 'ar';
        $title = $isArabic && $property->title_ar ? $property->title_ar : $property->title;
        $description = $this->plainText($isArabic && $property->description_ar ? $property->description_ar : ($property->description ?? ''));
        $image = $this->shareImageUrl($property);
        $englishUrl = route('properties.show', $property->slug);
        $arabicUrl = route('localized.properties.show', ['locale' => 'ar', 'slug' => $property->slug]);

        $meta = [
            ...$this->defaults(),
            'title' => $title.' - '.config('app.name'),
            'description' => $description !== '' ? $description : $this->defaults()['description'],
            'image_alt' => $title,
            'url' => $isArabic ? $arabicUrl : $englishUrl,
            'type' => 'article',
            'alternates' => ['en' => $englishUrl, 'ar' => $arabicUrl, 'x-default' => $englishUrl],
        ];

        if ($image !== null) {
            $meta['image'] = $image;
        }

        $meta['json_ld'] = $this->listingSchema($property, $title, $meta['description'], $meta['url'], $meta['image']);

        return $meta;
    }

    /**
     * Returns the absolute URL of a 1200x630 JPEG made from the property's cover photo,
     * creating it on first use. Null when the property has no usable local photo.
     */
    public function shareImageUrl(Property $property): ?string
    {
        $cover = collect($property->images ?? [])->first();

        if (! is_string($cover) || $cover === '') {
            return null;
        }

        if (Str::startsWith($cover, ['http://', 'https://'])) {
            return $cover;
        }

        $path = $this->shareImagePath($cover);
        $disk = Storage::disk('public');

        if (! $disk->exists($path) && ! $this->createShareImage($cover, $path)) {
            return null;
        }

        return asset('storage/'.$path);
    }

    public function shareImagePath(string $cover): string
    {
        return self::OG_DIRECTORY.'/'.pathinfo($cover, PATHINFO_FILENAME).'-'.substr(sha1($cover), 0, 8).'.jpg';
    }

    private function createShareImage(string $cover, string $target): bool
    {
        $disk = Storage::disk('public');

        if (! $disk->exists($cover)) {
            return false;
        }

        $source = @imagecreatefromstring($disk->get($cover));

        if (! $source instanceof GdImage) {
            Log::warning("Share image could not be made from {$cover}");

            return false;
        }

        $canvas = imagecreatetruecolor(self::OG_WIDTH, self::OG_HEIGHT);
        [$srcX, $srcY, $srcWidth, $srcHeight] = $this->coverCrop(imagesx($source), imagesy($source));
        imagecopyresampled($canvas, $source, 0, 0, $srcX, $srcY, self::OG_WIDTH, self::OG_HEIGHT, $srcWidth, $srcHeight);

        ob_start();
        imagejpeg($canvas, null, 82);
        $jpeg = ob_get_clean();

        if (! is_string($jpeg) || $jpeg === '') {
            return false;
        }

        $disk->put($target, $jpeg);

        return true;
    }

    /**
     * @return array{int, int, int, int}
     */
    private function coverCrop(int $width, int $height): array
    {
        $targetRatio = self::OG_WIDTH / self::OG_HEIGHT;

        if ($width / $height > $targetRatio) {
            $cropWidth = (int) round($height * $targetRatio);

            return [(int) round(($width - $cropWidth) / 2), 0, $cropWidth, $height];
        }

        $cropHeight = (int) round($width / $targetRatio);

        return [0, (int) round(($height - $cropHeight) / 2), $width, $cropHeight];
    }

    private function plainText(string $html): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace('<', ' <', $html)), ENT_QUOTES | ENT_HTML5)) ?? '');

        return Str::limit($text, self::DESCRIPTION_LENGTH, '…');
    }

    /**
     * @return array<string, mixed>
     */
    private function listingSchema(Property $property, string $title, string $description, string $url, string $image): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'RealEstateListing',
            'name' => $title,
            'description' => $description,
            'url' => $url,
            'image' => $image,
            'datePosted' => $property->created_at?->toDateString(),
            'offers' => [
                '@type' => 'Offer',
                'priceCurrency' => 'SAR',
                'price' => (float) $property->price,
                'availability' => 'https://schema.org/InStock',
            ],
            'about' => [
                '@type' => 'Accommodation',
                'floorSize' => [
                    '@type' => 'QuantitativeValue',
                    'value' => (float) $property->property_area,
                    'unitCode' => 'MTK',
                ],
            ],
        ];
    }
}
