<?php

namespace App\Observers;

use App\Models\Property;
use App\Services\PropertyImageOptimizer;

class PropertyObserver
{
    public function __construct(private PropertyImageOptimizer $optimizer) {}

    /**
     * Converts newly added photos to WebP before the property is stored,
     * whether it is saved from the admin panel or from code.
     */
    public function saving(Property $property): void
    {
        if (! $property->isDirty('images') || ! is_array($property->images)) {
            return;
        }

        $previous = collect($property->getOriginal('images') ?? []);

        $property->images = collect($property->images)
            ->map(fn (string $path): string => $previous->contains($path)
                ? $path
                : ($this->optimizer->optimize($path, deleteOriginal: true) ?? $path))
            ->values()
            ->all();
    }
}
