<?php

namespace App\Models;

use App\Services\PropertyImageOptimizer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TeamMember extends Model
{
    /** @use HasFactory<\Database\Factories\TeamMemberFactory> */
    use HasFactory;

    public const IMAGE_DIRECTORY = 'team-members';

    protected $fillable = [
        'name',
        'name_ar',
        'role',
        'role_ar',
        'image',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (TeamMember $member): void {
            if ($member->isDirty('image') && is_string($member->image)) {
                $member->image = app(PropertyImageOptimizer::class)->optimize($member->image, deleteOriginal: true) ?? $member->image;
            }
        });

        static::updated(function (TeamMember $member): void {
            if ($member->wasChanged('image')) {
                self::deleteUploadedImage((string) $member->getOriginal('image'));
            }
        });

        static::deleted(function (TeamMember $member): void {
            self::deleteUploadedImage($member->image);
        });
    }

    /**
     * @param  Builder<TeamMember>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * @param  Builder<TeamMember>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('id');
    }

    public function imageUrl(): string
    {
        if (Str::startsWith($this->image, ['http://', 'https://', '/'])) {
            return $this->image;
        }

        return '/storage/'.$this->image;
    }

    /**
     * @return array{id: int, name: string, role: string, image: string}
     */
    public function toLocalizedCard(?string $locale = null): array
    {
        $isArabic = ($locale ?: app()->getLocale()) === 'ar';

        return [
            'id' => $this->id,
            'name' => $isArabic && $this->name_ar ? $this->name_ar : $this->name,
            'role' => $isArabic && $this->role_ar ? $this->role_ar : $this->role,
            'image' => $this->imageUrl(),
        ];
    }

    private static function deleteUploadedImage(string $path): void
    {
        if (Str::startsWith($path, self::IMAGE_DIRECTORY.'/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
