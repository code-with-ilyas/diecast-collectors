<?php

namespace App\View\Composers;

use App\Models\Setting;
use App\Support\WhatsApp;
use Illuminate\View\View;

/**
 * Shared public layout ka data — har public page par ek jaisa header/footer.
 * Brand naam, WhatsApp number aur social links sab settings se aate hain.
 */
class PublicLayoutComposer
{
    public function compose(View $view): void
    {
        $store = Setting::storeInfo();
        $storeName = $store['name'];

        $view->with([
            'store' => $store,
            'storeName' => $storeName,
            'brandParts' => static::brandParts($storeName),
            'whatsappChatUrl' => WhatsApp::chatUrl(),
            'footer' => [
                'description' => Setting::get('footer_description', "Pakistan's trusted destination for premium Hot Wheels and diecast collectibles."),
                'copyright' => Setting::get('footer_copyright', $storeName . '. All rights reserved.'),
                'shop_heading' => Setting::get('footer_shop_heading', 'Shop'),
                'contact_heading' => Setting::get('footer_contact_heading', 'Contact'),
            ],
        ]);
    }

    /**
     * Header ke two-tone naam ke hisse: laal hissa naam ke aakhir se.
     * "Diecast Collectors By Faizan" → ["DIECAST COLLECTORS", "BY FAIZAN"]
     * ("By" aaye to wahan se split; warna aakhri lafz laal)
     */
    public static function brandParts(string $name): array
    {
        $words = array_values(array_filter(explode(' ', trim($name))));

        if (count($words) <= 1) {
            return ['main' => strtoupper($name), 'accent' => ''];
        }

        foreach ($words as $i => $word) {
            if ($i > 0 && strcasecmp($word, 'by') === 0) {
                return [
                    'main' => strtoupper(implode(' ', array_slice($words, 0, $i))),
                    'accent' => strtoupper(implode(' ', array_slice($words, $i))),
                ];
            }
        }

        return [
            'main' => strtoupper(implode(' ', array_slice($words, 0, -1))),
            'accent' => strtoupper(end($words)),
        ];
    }
}
