<?php

namespace App\Services;

use App\Models\Property;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Writes the catalog into the properties table without deleting rows,
 * so ids stay stable and property inquiries keep their links.
 * Running it twice gives the same result.
 */
class SyncPropertyCatalog
{
    /**
     * @return list<array{property: ?Property, entry: array<string, mixed>}>
     */
    public function plan(): array
    {
        $entries = collect(SaudiPropertyCatalog::entries());
        $rows = Property::query()->orderBy('id')->get();
        $catalogSlugs = $entries->pluck('slug');

        $matchedBySlug = $rows->filter(fn (Property $row): bool => $catalogSlugs->contains($row->slug))->keyBy('slug');
        $freeRows = $rows->reject(fn (Property $row): bool => $catalogSlugs->contains($row->slug))->values();

        $plan = [];
        $freeIndex = 0;

        foreach ($entries as $entry) {
            $property = $matchedBySlug->get($entry['slug']) ?? $freeRows->get($freeIndex++);
            $plan[] = ['property' => $property, 'entry' => $entry];
        }

        return $plan;
    }

    /**
     * Rows that the catalog does not cover and that stay as they are.
     *
     * @return Collection<int, Property>
     */
    public function untouched(): Collection
    {
        $planned = collect($this->plan())->pluck('property')->filter()->pluck('id');

        return Property::query()->whereNotIn('id', $planned)->orderBy('id')->get();
    }

    /**
     * @return array{updated: int, created: int, untouched: int}
     */
    public function handle(bool $createMissing = true, bool $replaceImages = false): array
    {
        $this->publishImages();

        return DB::transaction(function () use ($createMissing, $replaceImages): array {
            $updated = 0;
            $created = 0;

            foreach ($this->plan() as ['property' => $property, 'entry' => $entry]) {
                if ($property !== null) {
                    $property->update($this->attributesFor($entry, $property, $replaceImages));
                    $updated++;

                    continue;
                }

                if ($createMissing) {
                    Property::query()->create($this->attributesFor($entry, null, $replaceImages));
                    $created++;
                }
            }

            return ['updated' => $updated, 'created' => $created, 'untouched' => $this->untouched()->count()];
        });
    }

    /**
     * Copies the committed catalog photos onto the public disk when they are not there yet.
     */
    private function publishImages(): void
    {
        $disk = Storage::disk('public');

        collect(SaudiPropertyCatalog::entries())
            ->pluck('images')
            ->flatten()
            ->reject(fn (string $image): bool => $disk->exists($image))
            ->each(function (string $image) use ($disk): void {
                $source = SaudiPropertyCatalog::sourceImagePath(basename($image));

                if (! is_file($source)) {
                    throw new RuntimeException("Catalog image is missing: {$source}");
                }

                $disk->put($image, file_get_contents($source));
            });
    }

    /**
     * Keeps photos an admin uploaded, unless told to replace them,
     * and any PDF that really exists on disk.
     *
     * @param  array<string, mixed>  $entry
     * @return array<string, mixed>
     */
    private function attributesFor(array $entry, ?Property $property, bool $replaceImages): array
    {
        $existingImages = $property?->images ?? [];
        $hasUploadedImages = collect($existingImages)->contains(fn (string $image): bool => $this->isAdminUpload($image));

        $pdf = $property?->pdf;
        $pdfExists = $pdf !== null && Storage::disk('public')->exists($pdf);

        return [
            ...$entry,
            'images' => $hasUploadedImages && ! $replaceImages ? $existingImages : $entry['images'],
            'pdf' => $pdfExists ? $pdf : null,
        ];
    }

    private function isAdminUpload(string $image): bool
    {
        return ! str_starts_with($image, 'http://')
            && ! str_starts_with($image, 'https://')
            && ! str_starts_with($image, SaudiPropertyCatalog::IMAGE_DIRECTORY.'/');
    }
}
