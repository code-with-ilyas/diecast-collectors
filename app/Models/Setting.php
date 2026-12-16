<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'type',
    ];

    // Get value with type casting
    public function getCastedValueAttribute()
    {
        return match($this->type) {
            'number' => (float) $this->value,
            'boolean' => (bool) $this->value,
            'json' => json_decode($this->value, true),
            default => $this->value,
        };
    }

    // Static helper — get setting by key
    public static function get(string $key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        return $setting ? $setting->casted_value : $default;
    }

    // Static helper — set setting
    public static function set(string $key, $value, string $type = 'string'): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => is_array($value) ? json_encode($value) : (string) $value, 'type' => $type]
        );
    }

    /**
     * Shop ka WhatsApp number — ek hi source (settings table).
     * Settings mein na ho to ye default istemal hoga.
     * Number hamesha wa.me format mein milega (sirf digits, 92 se shuru).
     */
    public const DEFAULT_WHATSAPP = '923491583681';

    public static function whatsapp(): string
    {
        $number = (string) static::get('store_whatsapp', self::DEFAULT_WHATSAPP);

        return static::normalizeWhatsapp($number) ?: self::DEFAULT_WHATSAPP;
    }

    public static function normalizeWhatsapp(?string $number): ?string
    {
        if ($number === null) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $number);

        if ($digits === '') {
            return null;
        }

        // Local format 03xx... → 923xx...
        if (str_starts_with($digits, '0')) {
            $digits = '92' . substr($digits, 1);
        }

        return $digits;
    }

    /**
     * Website/brand ka naam — settings se aata hai (admin panel se badla ja sakta hai).
     */
    public const DEFAULT_STORE_NAME = 'Diecast Collectors By Faizan';

    public static function storeName(): string
    {
        $name = trim((string) static::get('store_name', self::DEFAULT_STORE_NAME));

        return $name !== '' ? $name : self::DEFAULT_STORE_NAME;
    }

    /**
     * Social links — sirf wohi milenge jo admin ne settings mein diye hon.
     * Khali link footer mein nazar nahi aayega (toota link nahi banta).
     */
    public static function socialLinks(): array
    {
        $links = [];

        $facebook = trim((string) static::get('facebook_url', ''));
        if ($facebook !== '') {
            $links['facebook'] = $facebook;
        }

        $instagram = trim((string) static::get('instagram_url', ''));
        if ($instagram !== '') {
            $links['instagram'] = $instagram;
        }

        return $links;
    }

    /**
     * Store info ek jagah se — controllers/views yahi istemal karen.
     */
    public static function storeInfo(): array
    {
        return [
            'name' => static::storeName(),
            'whatsapp' => static::whatsapp(),
            'email' => static::get('store_email', 'hello@diecastcollectors.pk'),
            'phone' => static::get('store_phone', '+92 349 1583681'),
            'social' => static::socialLinks(),
        ];
    }
}