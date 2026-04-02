@extends('layouts.app')

@section('title', 'Nina Guzman Blog — ' . ($siteSettings['site_name'] ?? 'Journal'))

@section('content')
<div class="max-w-6xl mx-auto px-6 py-12">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach ($journals as $journal)
            <x-photo-card :journal="$journal" />
        @endforeach
    </div>
</div>
@endsection
