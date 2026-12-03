<?php

namespace App\Services;

use App\Models\Property;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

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
    public function handle(bool $createMissing = true): array
    {
        return DB::transaction(function () use ($createMissing): array {
            $updated = 0;
            $created = 0;

            foreach ($this->plan() as ['property' => $property, 'entry' => $entry]) {
                if ($property !== null) {
                    $property->update($this->attributesFor($entry, $property));
                    $updated++;

                    continue;
                }

                if ($createMissing) {
                    Property::query()->create($this->attributesFor($entry, null));
                    $created++;
                }
            }

            return ['updated' => $updated, 'created' => $created, 'untouched' => $this->untouched()->count()];
        });
    }

    /**
     * Keeps photos an admin uploaded and any PDF that really exists on disk.
     *
     * @param  array<string, mixed>  $entry
     * @return array<string, mixed>
     */
    private function attributesFor(array $entry, ?Property $property): array
    {
        $existingImages = $property?->images ?? [];
        $hasUploadedImages = collect($existingImages)->contains(
            fn (string $image): bool => ! str_starts_with($image, 'http://') && ! str_starts_with($image, 'https://')
        );

        $pdf = $property?->pdf;
        $pdfExists = $pdf !== null && Storage::disk('public')->exists($pdf);

        return [
            ...$entry,
            'images' => $hasUploadedImages ? $existingImages : $entry['images'],
            'pdf' => $pdfExists ? $pdf : null,
        ];
    }
}
