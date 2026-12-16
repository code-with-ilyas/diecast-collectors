<?php

namespace App\Providers;

use App\View\Composers\PublicLayoutComposer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Shared public layout ka data (brand naam, WhatsApp, social links, footer)
        // Child views bhi title/SEO sections mein ye data istemal karte hain,
        // is liye composer tamam public views par lagta hai.
        View::composer(
            ['layouts.public', 'home', 'public.*', 'errors::*'],
            PublicLayoutComposer::class
        );
    }
}
