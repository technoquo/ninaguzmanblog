@extends('admin.layouts.app')

@section('title', 'Site Settings')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" class="max-w-2xl space-y-4">
    @csrf
    @method('PUT')

    <div>
        <label for="site_name" class="block text-sm text-gray-600 mb-1">Site Name</label>
        <input type="text" name="site_name" id="site_name" value="{{ old('site_name', $settings['site_name'] ?? '') }}" required
            class="w-full px-3 py-2 border border-gray-300 rounded text-sm focus:outline-none focus:border-gray-500">
        @error('site_name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="email" class="block text-sm text-gray-600 mb-1">Contact Email</label>
        <input type="email" name="email" id="email" value="{{ old('email', $settings['email'] ?? '') }}" required
            class="w-full px-3 py-2 border border-gray-300 rounded text-sm focus:outline-none focus:border-gray-500">
        @error('email') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="instagram" class="block text-sm text-gray-600 mb-1">Instagram URL</label>
        <input type="text" name="instagram" id="instagram" value="{{ old('instagram', $settings['instagram'] ?? '') }}"
            class="w-full px-3 py-2 border border-gray-300 rounded text-sm focus:outline-none focus:border-gray-500">
        @error('instagram') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="copyright" class="block text-sm text-gray-600 mb-1">Copyright Text</label>
        <input type="text" name="copyright" id="copyright" value="{{ old('copyright', $settings['copyright'] ?? '') }}"
            class="w-full px-3 py-2 border border-gray-300 rounded text-sm focus:outline-none focus:border-gray-500">
        @error('copyright') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="pt-2">
        <button type="submit" class="px-4 py-2 bg-gray-900 text-white text-sm rounded hover:bg-gray-800">Save Settings</button>
    </div>
</form>
@endsection
