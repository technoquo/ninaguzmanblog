@extends('layouts.app')

@section('title', 'Commission — ' . ($siteSettings['site_name'] ?? 'Portfolio'))

@section('content')
<div class="max-w-6xl mx-auto px-6 py-12">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach ($commissions as $commission)
            <x-photocommision-card :commission="$commission" />
        @endforeach
    </div>
</div>
@endsection

