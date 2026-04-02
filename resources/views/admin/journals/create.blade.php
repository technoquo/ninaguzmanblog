@extends('admin.layouts.app')

@section('title', 'New Journal Entry')

@section('content')
<form method="POST" action="{{ route('admin.projects.store') }}" enctype="multipart/form-data" class="max-w-2xl space-y-4">
    @csrf

    <div>
        <label for="title" class="block text-sm text-gray-600 mb-1">Title</label>
        <input type="text" name="title" id="title" value="{{ old('title') }}" required
            class="w-full px-3 py-2 border border-gray-300 rounded text-sm focus:outline-none focus:border-gray-500">
        @error('title') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="block text-sm text-gray-600 mb-1">Description</label>
        <textarea name="description" id="description" rows="3"
            class="w-full px-3 py-2 border border-gray-300 rounded text-sm focus:outline-none focus:border-gray-500">{{ old('description') }}</textarea>
        @error('description') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="cover_image" class="block text-sm text-gray-600 mb-1">Cover Image</label>
        <input type="file" name="cover_image" id="cover_image" accept="image/*"
            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
        @error('cover_image') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-3 gap-4">
        <div>
            <label for="sort_order" class="block text-sm text-gray-600 mb-1">Sort Order</label>
            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                class="w-full px-3 py-2 border border-gray-300 rounded text-sm focus:outline-none focus:border-gray-500">
        </div>
        <div class="flex items-end pb-2">
            <label class="flex items-center gap-2 text-sm text-gray-600">
                <input type="hidden" name="is_featured" value="0">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}>
                Featured
            </label>
        </div>
        <div class="flex items-end pb-2">
            <label class="flex items-center gap-2 text-sm text-gray-600">
                <input type="hidden" name="is_published" value="0">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', true) ? 'checked' : '' }}>
                Published
            </label>
        </div>
    </div>

    <div class="pt-2">
        <button type="submit" class="px-4 py-2 bg-gray-900 text-white text-sm rounded hover:bg-gray-800">Create Project</button>
        <a href="{{ route('admin.projects.index') }}" class="ml-2 text-sm text-gray-500 hover:text-gray-700">Cancel</a>
    </div>
</form>
@endsection
