@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-lg border p-5">
        <div class="text-2xl font-light">{{ $projectCount }}</div>
        <div class="text-sm text-gray-500 mt-1">Projects</div>
    </div>
    <div class="bg-white rounded-lg border p-5">
        <div class="text-2xl font-light">{{ $publishedCount }}</div>
        <div class="text-sm text-gray-500 mt-1">Published</div>
    </div>
    <div class="bg-white rounded-lg border p-5">
        <div class="text-2xl font-light">{{ $photoCount }}</div>
        <div class="text-sm text-gray-500 mt-1">Photos</div>
    </div>
    <div class="bg-white rounded-lg border p-5">
        <div class="text-2xl font-light">0</div>
        <div class="text-sm text-gray-500 mt-1">Galleries</div>
    </div>
</div>
@endsection
