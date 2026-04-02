@extends('admin.layouts.app')

@section('title', 'Edit: ' . $commission->title)

@section('content')
<form method="POST" action="{{ route('admin.commissions.update', $commission) }}" enctype="multipart/form-data" class="max-w-2xl space-y-4">
    @csrf
    @method('PUT')

    <div>
        <label for="title" class="block text-sm text-gray-600 mb-1">Title</label>
        <input type="text" name="title" id="title" value="{{ old('title', $commission->title) }}" required
            class="w-full px-3 py-2 border border-gray-300 rounded text-sm focus:outline-none focus:border-gray-500">
        @error('title') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="slug" class="block text-sm text-gray-600 mb-1">Slug</label>
        <input type="text" name="slug" id="slug" value="{{ old('slug', $commission->slug) }}" required
            class="w-full px-3 py-2 border border-gray-300 rounded text-sm focus:outline-none focus:border-gray-500">
        @error('slug') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="block text-sm text-gray-600 mb-1">Description</label>
        <textarea name="description" id="description" rows="3"
            class="w-full px-3 py-2 border border-gray-300 rounded text-sm focus:outline-none focus:border-gray-500">{{ old('description', $commission->description) }}</textarea>
        @error('description') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>



    <div class="grid grid-cols-3 gap-4">
        <div>
            <label for="sort_order" class="block text-sm text-gray-600 mb-1">Sort Order</label>
            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $commission->sort_order) }}" min="0"
                class="w-full px-3 py-2 border border-gray-300 rounded text-sm focus:outline-none focus:border-gray-500">
        </div>

        <div class="flex items-end pb-2">
            <label class="flex items-center gap-2 text-sm text-gray-600">
                <input type="hidden" name="is_published" value="0">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', $commission->is_published) ? 'checked' : '' }}>
                Published
            </label>
        </div>
    </div>

    <div class="pt-2">
        <button type="submit" class="px-4 py-2 bg-gray-900 text-white text-sm rounded hover:bg-gray-800">Update Commission</button>
        <a href="{{ route('admin.commissions.index') }}" class="ml-2 text-sm text-gray-500 hover:text-gray-700">Cancel</a>
    </div>
</form>

{{-- Photos Section --}}
<div class="mt-10 max-w-4xl">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-medium">Photos</h3>
        <a href="{{ route('admin.commissions.create', $commission) }}" class="px-3 py-1.5 bg-gray-900 text-white text-sm rounded hover:Karlsplatz 13, 1040 Wien, Austriabg-gray-800">Upload Photos</a>
    </div>

    @if ($commission->photos->count())
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
            @foreach ($commission->photos as $commission)
                <div class="group relative bg-white border rounded overflow-hidden">
                    <img src="{{ $commission->imageUrl() }}" alt="{{ $commission->caption }}" class="w-full h-32 object-cover">
                    <div class="p-2 text-xs text-gray-500">
                        {{ $commission->caption ?: 'No caption' }} &middot; #{{ $commission->sort_order }}
                    </div>
                    <div class="absolute top-1 right-1 hidden group-hover:flex gap-1">

                        <a href="" class="px-2 py-1 bg-white/90 text-xs rounded shadow hover:bg-white">Edit</a>
                        <form method="POST" action="" onsubmit="return confirm('Delete?')">
                            @csrf
                            @method('DELETE')
                            <button class="px-2 py-1 bg-red-500/90 text-white text-xs rounded shadow hover:bg-red-600">Del</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-sm text-gray-400">No photos yet.</p>
    @endif
</div>
@endsection
