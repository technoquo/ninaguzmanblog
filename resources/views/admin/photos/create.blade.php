@extends('admin.layouts.app')

@section('title', 'Upload Photos: ' . $journal->title)

@section('content')
<form method="POST" action="{{ route('admin.journals.photos.store', $journal) }}" enctype="multipart/form-data" class="max-w-2xl space-y-4">
    @csrf

    <div>
        <label for="photos" class="block text-sm text-gray-600 mb-1">Select Photos</label>
        <input type="file" name="photos[]" id="photos" accept="image/*" multiple required
            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
        @error('photos') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        @error('photos.*') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="pt-2">
        <button type="submit" class="px-4 py-2 bg-gray-900 text-white text-sm rounded hover:bg-gray-800">Upload</button>
        <a href="{{ route('admin.journals.edit', $journal) }}" class="ml-2 text-sm text-gray-500 hover:text-gray-700">Cancel</a>
    </div>
</form>
@endsection
