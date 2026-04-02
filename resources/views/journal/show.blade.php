@extends('layouts.app')

@section('title', $journal->title . ' — ' . ($siteSettings['site_name'] ?? 'Portfolio'))

@section('content')
<div class="max-w-4xl mx-auto px-6 py-12">
    <h1 class="text-2xl font-light tracking-wide mb-2">{{ $journal->title }}</h1>
    @if ($journal->description)
        <p class="text-gray-500 text-sm mb-10 max-w-xl">{{ $journal->description }}</p>
    @endif

    <div class="space-y-6">
        @foreach ($journal->photos as $photo)
            <figure>
                <img src="{{ $photo->imageUrl() }}" alt="{{ $photo->caption }}"
                    class="w-full" loading="lazy">
                @if ($photo->caption)
                    <figcaption class="mt-2 text-xs text-gray-400">{{ $photo->caption }}</figcaption>
                @endif
            </figure>
        @endforeach
    </div>

    <div class="mt-12">
        <a href="{{ route('journal.index') }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; Back to journal</a>
    </div>
</div>
@endsection
