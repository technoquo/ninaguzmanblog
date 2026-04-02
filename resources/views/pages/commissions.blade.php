@extends('layouts.app')

@section('title', 'Commissions — ' . ($siteSettings['site_name'] ?? 'Portfolio'))

@section('content')
<div class="max-w-3xl mx-auto px-6 py-12">
    <h1 class="text-2xl font-light tracking-wide mb-8">{{ $page->title }}</h1>
    <div class="prose prose-gray max-w-none">
        {!! $page->body !!}
    </div>
</div>
@endsection
