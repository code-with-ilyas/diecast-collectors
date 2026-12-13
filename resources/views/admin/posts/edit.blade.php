<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-white">Edit Post</h2>
                <p class="text-xs text-slate-500">{{ $post->title }}</p>
            </div>
            <a href="{{ route('admin.posts.index') }}" class="text-sm text-slate-400 hover:text-white transition">← Back</a>
        </div>
    </x-slot>

    @if($errors->any())
    <div class="mb-4 rounded-xl border border-red-500/30 bg-red-500/10 p-4">
        <ul class="text-xs text-red-300 list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('admin.posts.update', $post) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('admin.posts._form', ['post' => $post])
    </form>
</x-app-layout>