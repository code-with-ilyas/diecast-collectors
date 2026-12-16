@props(['user', 'size' => 'h-10 w-10 text-sm'])

@if ($user->avatar_url)
    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
         class="{{ $size }} shrink-0 rounded-full object-cover ring-2 ring-red-500/40">
@else
    <div class="{{ $size }} flex shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-red-600 to-red-400 font-bold text-white shadow-lg shadow-red-500/30">
        {{ $user->initials }}
    </div>
@endif
