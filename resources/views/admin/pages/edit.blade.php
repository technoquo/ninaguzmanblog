@extends('admin.layouts.app')

@section('title', 'Edit Page: ' . $page->title)

@section('content')
    <div class="mb-4 flex gap-2 text-sm">
        <a href="{{ route('admin.pages.edit', 'contact-cv') }}"
           class="px-3 py-1.5 rounded {{ $page->slug === 'contact-cv' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            About
        </a>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jodit/4.0.0/jodit.min.css">

    <form method="POST" action="{{ route('admin.pages.update', $page->slug) }}" class="max-w-2xl space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="title" class="block text-sm text-gray-600 mb-1">Title</label>
            <input type="text" name="title" id="title" value="{{ old('title', $page->title) }}" required
                   class="w-full px-3 py-2 border border-gray-300 rounded text-sm focus:outline-none focus:border-gray-500">
            @error('title') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="body" class="block text-sm text-gray-600 mb-1">Content</label>
            <textarea name="body" id="body">{{ old('body', $page->body) }}</textarea>
            @error('body') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="pt-2">
            <button type="submit"
                    class="px-4 py-2 bg-gray-900 text-white text-sm rounded hover:bg-gray-800">
                Update Page
            </button>
        </div>
    </form>

    {{-- Reemplaza las dos líneas del CDN por estas --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jodit/3.24.6/jodit.min.css">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jodit/3.24.6/jodit.min.js"></script>
    <script>
        Jodit.make('#body', {
            height: 500,
            language: 'es',
            buttons: [
                'bold', 'italic', 'underline', 'strikethrough', '|',
                'ul', 'ol', '|',
                'font', 'fontsize', 'paragraph', '|',
                'image', 'link', 'table', '|',
                'align', '|',
                'undo', 'redo', '|',
                'source',   // ver HTML en crudo
                'fullsize',
            ],
        });
    </script>
@endsection