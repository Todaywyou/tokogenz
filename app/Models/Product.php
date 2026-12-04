<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable([
    'category_id',
    'name',
    'slug',
    'price',
    'short_description',
    'description',
    'specifications',
    'additional_info',
    'shopee_url',
    'is_featured',
    'is_available',
])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'is_featured' => 'boolean',
            'is_available' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Product $product): void {
            if (empty($product->slug)) {
                $product->slug = static::generateUniqueSlug($product->name);
            }
        });
    }

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'produk';
        $slug = $base;
        $counter = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn (Builder $q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)
            ->orderByDesc('is_primary')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('is_available', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp '.number_format((int) $this->price, 0, ',', '.');
    }

    public function getPrimaryImageUrlAttribute(): ?string
    {
        $images = $this->relationLoaded('images') ? $this->images : $this->images()->get();
        $primary = $images->firstWhere('is_primary', true) ?? $images->first();

        return $primary?->url;
    }

    public function canBePurchased(): bool
    {
        return $this->is_available && ! empty(trim((string) $this->shopee_url));
    }

    /**
     * Parse newline-separated specifications into label/value rows.
     *
     * @return array<int, array{label: ?string, value: string}>
     */
    public function getParsedSpecificationsAttribute(): array
    {
        if (empty($this->specifications)) {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', trim($this->specifications)) ?: [];
        $rows = [];

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '') {
                continue;
            }

            if (str_contains($trimmed, ':')) {
                [$label, $value] = explode(':', $trimmed, 2);
                $rows[] = [
                    'label' => trim($label),
                    'value' => trim($value),
                ];
            } else {
                $rows[] = [
                    'label' => null,
                    'value' => $trimmed,
                ];
            }
        }

        return $rows;
    }
}
