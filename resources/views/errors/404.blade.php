@extends('layouts.public')

@section('title', 'Page Nahi Mila (404) — ' . $storeName)
@section('meta_description', 'Ye page nahi mila. Shop par tamam diecast models dekhen ya WhatsApp par pooch lein.')

@section('content')

    <section class="mx-auto max-w-3xl px-4 py-16 text-center sm:px-6 sm:py-24 lg:px-8">
        <div class="mx-auto flex h-24 w-24 items-center justify-center rounded-full bg-red-50">
            <svg class="h-12 w-12 text-red-600" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/></svg>
        </div>

        <div class="mt-6 text-7xl font-black tracking-tight text-neutral-900 sm:text-8xl">4<span class="text-red-600">0</span>4</div>

        <h1 class="mt-3 text-2xl font-black tracking-tight text-neutral-900 sm:text-3xl">Ye page nahi mila</h1>
        <p class="mx-auto mt-3 max-w-md text-neutral-500">
            Shayad ye model bik chuka hai ya link purana hai. Shop par tamam available models dekhen — ya jo chahiye, WhatsApp par pooch lein.
        </p>

        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 rounded-full bg-red-600 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-red-700">
                Shop Dekhen
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-full border-2 border-neutral-900 bg-white px-6 py-3 text-sm font-bold text-neutral-900 transition hover:bg-neutral-900 hover:text-white">
                Home Par Jayen
            </a>
            <a href="{{ $whatsappChatUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-green-500 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-green-600">
                <x-public.whatsapp-icon class="h-4 w-4" /> WhatsApp Par Poochhen
            </a>
        </div>
    </section>

@endsection
