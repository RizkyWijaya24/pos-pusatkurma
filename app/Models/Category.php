<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    private static ?bool $hasSlugColCache = null;

    protected $fillable = [
        'name',
        'slug',
    ];

    protected static function booted(): void
    {
        static::saving(static function (self $category): void {
            if (!self::hasSlugColumn()) {
                return;
            }
            if (blank($category->slug) && filled($category->name)) {
                $category->slug = self::generateUniqueSlug((string) $category->name, $category->exists ? (int) $category->id : null);
            }
        });

        $flush = static fn () => \App\Support\PosCache::flushProducts();
        static::saved($flush);
        static::deleted($flush);
    }

    public static function hasSlugColumn(): bool
    {
        if (self::$hasSlugColCache === null) {
            try {
                self::$hasSlugColCache = Schema::hasColumn('categories', 'slug');
            } catch (\Throwable) {
                self::$hasSlugColCache = false;
            }
        }
        return self::$hasSlugColCache;
    }

    public static function resetSlugColumnCache(): void
    {
        self::$hasSlugColCache = null;
    }

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::limit(Str::slug($name), 175, '');
        if ($base === '') {
            $base = 'kategori-' . ($ignoreId ?: Str::lower(Str::random(6)));
        }

        $slug = $base;
        $counter = 2;
        while (
            self::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
