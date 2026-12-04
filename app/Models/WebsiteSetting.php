<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable([
    'store_name',
    'tagline',
    'logo_path',
    'description',
    'hero_headline',
    'hero_description',
    'hero_banner_path',
    'whatsapp_number',
    'contact_email',
    'contact_address',
    'instagram_url',
    'tiktok_url',
    'footer_text',
])]
class WebsiteSetting extends Model
{
    private const CACHE_KEY = 'tokogenz_website_settings';

    protected static function booted(): void
    {
        static::saved(function (): void {
            Cache::forget(self::CACHE_KEY);
        });

        static::deleted(function (): void {
            Cache::forget(self::CACHE_KEY);
        });
    }

    public static function current(): self
    {
        $cached = Cache::get(self::CACHE_KEY);

        if (! is_array($cached) || empty($cached)) {
            if ($cached !== null) {
                Cache::forget(self::CACHE_KEY);
            }

            $record = static::query()->first();

            if ($record !== null) {
                $attributes = $record->getAttributes();
                Cache::put(self::CACHE_KEY, $attributes, 3600);

                return $record;
            }

            return new static(static::defaultAttributes());
        }

        $instance = new static;
        $instance->setRawAttributes($cached, true);
        $instance->exists = ! empty($cached['id']);

        return $instance;
    }

    /**
     * @return array<string, string>
     */
    public static function defaultAttributes(): array
    {
        return [
            'store_name' => 'TOKOGENZ',
            'tagline' => 'Digital Services & Modern Curated Products',
            'description' => 'TokoGenZ adalah platform katalog jasa digital dan produk pilihan yang dirancang untuk generasi digital — cepat, estetis, dan terpercaya.',
            'hero_headline' => 'Your Digital Needs, One Place.',
            'hero_description' => 'Temukan jasa SEB, desain kreatif, penyusunan laporan profesional, layanan custom, hingga produk pilihan bergaya Gen Z dalam satu platform modern.',
            'whatsapp_number' => '6281234567890',
            'contact_email' => 'hello@tokogenz.id',
            'contact_address' => 'Jakarta & Bandung, Indonesia (Layanan Online Seluruh Indonesia)',
            'instagram_url' => 'https://instagram.com/tokogenz.id',
            'tiktok_url' => 'https://tiktok.com/@tokogenz.id',
            'footer_text' => 'Platform katalog jasa digital & barang pilihan untuk generasi modern. Cepat, rapi, dan terpercaya.',
        ];
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->resolveAssetUrl($this->logo_path);
    }

    public function getHeroBannerUrlAttribute(): ?string
    {
        return $this->resolveAssetUrl($this->hero_banner_path);
    }

    public function getNormalizedWhatsappAttribute(): string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->whatsapp_number) ?? '';

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        return $digits;
    }

    public function whatsappUrl(?string $message = null): ?string
    {
        $number = $this->normalized_whatsapp;
        if ($number === '') {
            return null;
        }

        $url = 'https://wa.me/'.$number;
        if (! empty($message)) {
            $url .= '?text='.rawurlencode($message);
        }

        return $url;
    }

    private function resolveAssetUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }
}
