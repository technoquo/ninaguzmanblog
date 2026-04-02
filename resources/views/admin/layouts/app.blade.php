<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — {{ App\Models\SiteSetting::get('site_name', 'Portfolio') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-gray-50">
    <div class="flex">
        {{-- Sidebar --}}
        <aside class="w-56 min-h-screen bg-gray-900 text-gray-300 fixed">
            <div class="p-5 border-b border-gray-800">
                <a href="{{ route('admin.dashboard') }}" class="text-white font-medium tracking-wide">Admin Panel</a>
            </div>
            <nav class="p-4 space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded hover:bg-gray-800 hover:text-white {{ request()->routeIs('admin.dashboard') ? 'bg-gray-800 text-white' : '' }}">Dashboard</a>
                <a href="{{ route('admin.journals.index') }}" class="block px-3 py-2 rounded hover:bg-gray-800 hover:text-white {{ request()->routeIs('admin.projects.*') ? 'bg-gray-800 text-white' : '' }}">Journal</a>
{{--                <a href="{{ route('admin.commissions.index') }}" class="block px-3 py-2 rounded hover:bg-gray-800 hover:text-white  {{ request()->routeIs('admin.commissions.*') ? 'bg-gray-800 text-white' : '' }} ">Gallery</a>--}}
                <a href="{{ route('admin.pages.edit', 'contact-cv') }}" class="block px-3 py-2 rounded hover:bg-gray-800 hover:text-white {{ request()->routeIs('admin.pages.*') ? 'bg-gray-800 text-white' : '' }}">About</a>
                <a href="{{ route('admin.settings.edit') }}" class="block px-3 py-2 rounded hover:bg-gray-800 hover:text-white {{ request()->routeIs('admin.settings.*') ? 'bg-gray-800 text-white' : '' }}">Settings</a>
            </nav>
        </aside>

        {{-- Main --}}
        <main class="ml-56 flex-1 min-h-screen">
            <header class="bg-white border-b px-6 py-4 flex items-center justify-between">
                <h2 class="text-lg font-medium">@yield('title', 'Dashboard')</h2>
                <div class="flex items-center gap-4 text-sm">
                    <a href="{{ route('home') }}" target="_blank" class="text-gray-500 hover:text-gray-700">View Site</a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-500 hover:text-gray-700">Logout</button>
                    </form>
                </div>
            </header>

            <div class="p-6">
                @if (session('success'))
                    <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-700 text-sm rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
