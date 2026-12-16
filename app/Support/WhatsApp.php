<?php

namespace App\Support;

use App\Models\Product;
use App\Models\Setting;

/**
 * WhatsApp order links/messages — ek hi jagah se bante hain.
 *
 * Note: wa.me link sirf text bhej sakta hai, image attach nahi kar sakta.
 * Is liye message mein product ki main photo ka direct link bhi jata hai —
 * customer link khol kar photo dekh sakta hai, aur WhatsApp aksar us
 * link ka preview bhi dikha deta hai. Mobile par asal photo file bhejne
 * wala Web Share option Phase 2 (frontend redesign) mein aayega.
 */
class WhatsApp
{
    public static function number(): string
    {
        return Setting::whatsapp();
    }

    /**
     * Product order ka tayyar message (prompt wala format + Condition/Scale + Photo line).
     */
    public static function productOrderMessage(Product $product): string
    {
        $lines = [
            'Assalamualaikum! I want to order this diecast car.',
            '',
            'Product: ' . $product->name,
            'Product ID: ' . $product->sku,
            'Condition: ' . $product->condition_label,
        ];

        if ($product->scale) {
            $lines[] = 'Scale: ' . $product->scale;
        }

        $lines[] = 'Price: Rs. ' . number_format($product->final_price);
        $lines[] = 'Link: ' . route('products.show', $product->slug);

        $image = $product->primaryImage ?? $product->images->first();
        if ($image) {
            $lines[] = 'Photo: ' . $image->url;
        }

        return implode("\n", $lines);
    }

    /**
     * Offer item order ka message — offer price ke sath, photo link bhi shamil.
     */
    public static function offerOrderMessage(\App\Models\Offer $offer, \App\Models\OfferItem $item): string
    {
        $product = $item->product;

        $lines = [
            'Assalamualaikum! I want to order this diecast car.',
            '',
            'Product: ' . ($product?->name ?? 'Diecast model'),
            'Product ID: ' . ($product?->sku ?? '-'),
            'Price: Rs. ' . number_format($item->offer_price) . ' (Offer: ' . $offer->title . ')',
        ];

        if ($product) {
            $lines[] = 'Link: ' . route('products.show', $product->slug);

            $image = $product->primaryImage ?? $product->images->first();
            if ($image) {
                $lines[] = 'Photo: ' . $image->url;
            }
        }

        return implode("\n", $lines);
    }

    public static function offerOrderUrl(\App\Models\Offer $offer, \App\Models\OfferItem $item): string
    {
        return 'https://wa.me/' . static::number() . '?text=' . urlencode(static::offerOrderMessage($offer, $item));
    }

    /**
     * Product order ka wa.me link.
     */
    public static function productOrderUrl(Product $product): string
    {
        return 'https://wa.me/' . static::number() . '?text=' . urlencode(static::productOrderMessage($product));
    }

    /**
     * Aam WhatsApp chat link (floating button waghera ke liye).
     */
    public static function chatUrl(?string $message = null): string
    {
        $url = 'https://wa.me/' . static::number();

        return $message ? $url . '?text=' . urlencode($message) : $url;
    }
}
