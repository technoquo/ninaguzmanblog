@extends('admin.layouts.app')

@section('title', 'Edit Photo')

@section('content')
<div class="max-w-2xl">
    <div class="mb-4">
        <img src="{{ $photo->imageUrl() }}" alt="" class="max-h-64 object-contain rounded">
    </div>

    <form method="POST" action="{{ route('admin.photos.update', $photo) }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="caption" class="block text-sm text-gray-600 mb-1">Caption</label>
            <input type="text" name="caption" id="caption" value="{{ old('caption', $photo->caption) }}"
                class="w-full px-3 py-2 border border-gray-300 rounded text-sm focus:outline-none focus:border-gray-500">
            @error('caption') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="sort_order" class="block text-sm text-gray-600 mb-1">Sort Order</label>
            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $photo->sort_order) }}" min="0"
                class="w-full px-3 py-2 border border-gray-300 rounded text-sm focus:outline-none focus:border-gray-500 max-w-32">
            @error('sort_order') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="image" class="block text-sm text-gray-600 mb-1">Replace Image</label>
            <input type="file" name="image" id="image" accept="image/*"
                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
            @error('image') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="pt-2">
            <button type="submit" class="px-4 py-2 bg-gray-900 text-white text-sm rounded hover:bg-gray-800">Update Photo</button>
            <a href="{{ route('admin.journals.edit', $photo->journal_id) }}" class="ml-2 text-sm text-gray-500 hover:text-gray-700">Cancel</a>
        </div>
    </form>
</div>
@endsection
