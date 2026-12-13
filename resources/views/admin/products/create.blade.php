<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-lg font-bold text-white">Add New Product</h2>
            <p class="text-xs text-slate-500">Naya diecast model add karein</p>
        </div>
    </x-slot>

    @if($errors->any())
    <div class="mb-4 rounded-xl border border-red-500/30 bg-red-500/10 p-4">
        <div class="text-sm font-bold text-red-400 mb-2">Please fix these errors:</div>
        <ul class="text-xs text-red-300 list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.products._form', ['product' => null])
    </form>
</x-app-layout>