@extends('layouts.app')

@section('title', 'Nina Guzman Blog — ' . ($siteSettings['site_name'] ?? 'About'))

@section('content')
<div class="max-w-3xl mx-auto px-6 py-12">
    <h1 class="text-2xl font-light tracking-wide mb-8">{{ $page->title }}</h1>
    <div class="prose prose-gray max-w-none">
        {!! $page->body !!}
    </div>

    <div class="mt-10 pt-8 border-t border-gray-100 space-y-2 text-sm text-gray-500">
        @if (!empty($siteSettings['email']))
            <p><a href="mailto:{{ $siteSettings['email'] }}" class="hover:text-gray-900">{{ $siteSettings['email'] }}</a></p>
        @endif
        @if (!empty($siteSettings['instagram']))
            <p><a href="{{ $siteSettings['instagram'] }}" target="_blank" rel="noopener" class="hover:text-gray-900">Instagram</a></p>
        @endif
    </div>
</div>
@endsection
