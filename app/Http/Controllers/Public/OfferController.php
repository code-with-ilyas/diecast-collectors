<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\Setting;

class OfferController extends Controller
{
    public function index()
    {
        $offers = Offer::active()
            ->with(['items' => fn($q) => $q->where('is_sold', false)
                ->with(['product.primaryImage', 'product.category'])
                ->orderBy('sort_order')])
            ->ordered()
            ->get()
            ->filter(fn($o) => $o->items->count() > 0);

        $store = $this->storeInfo();

        return view('public.offers', compact('offers', 'store'));
    }

    public function show(Offer $offer)
    {
        if (!$offer->is_live) abort(404);

        $offer->load(['items' => fn($q) => $q->where('is_sold', false)
            ->with(['product.primaryImage', 'product.category'])
            ->orderBy('sort_order')]);

        $store = $this->storeInfo();

        return view('public.offer-detail', compact('offer', 'store'));
    }

    private function storeInfo(): array
    {
        return [
            'whatsapp' => Setting::get('store_whatsapp', '923491583681'),
            'email' => Setting::get('store_email', 'hello@diecastcollectors.pk'),
            'phone' => Setting::get('store_phone', '+92 349 1583681'),
        ];
    }
}