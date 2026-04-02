<header class="border-b border-gray-100">
    <nav class="max-w-6xl mx-auto px-6 py-5 flex items-center justify-between">
        <a href="{{ route('home') }}" class="text-lg font-medium tracking-wide">
            {{ $siteSettings['site_name'] ?? 'Portfolio' }}
        </a>

        {{-- Desktop nav --}}
        <ul class="hidden md:flex items-center gap-8 text-sm tracking-wide">
            <li><a href="{{ route('journal.index') }}" class="hover:text-gray-500 transition-colors {{ request()->routeIs('journal.*') ? 'text-gray-900' : 'text-gray-500' }}">Journal</a></li>
            <li><a href="{{ route('commission.index') }}" class="hover:text-gray-500 transition-colors {{ request()->routeIs('commission.*') ? 'text-gray-900' : 'text-gray-500' }}">Gallery</a></li>
            <li><a href="{{ route('contact') }}" class="hover:text-gray-500 transition-colors {{ request()->routeIs('contact') ? 'text-gray-900' : 'text-gray-500' }}">About</a></li>
        </ul>

        {{-- Mobile toggle --}}
        <button @click="mobileMenu = !mobileMenu" class="md:hidden text-gray-500">
            <svg x-show="!mobileMenu" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"/></svg>
            <svg x-show="mobileMenu" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </nav>

    {{-- Mobile menu --}}
    <div x-show="mobileMenu" x-transition class="md:hidden border-t border-gray-100 px-6 py-4 space-y-3 text-sm">
        <a href="{{ route('journal.index') }}" class="block text-gray-600 hover:text-gray-900">Journal</a>
        <a href="{{ route('commission.index') }}" class="block text-gray-600 hover:text-gray-900">Gallery</a>
        <a href="{{ route('contact') }}" class="block text-gray-600 hover:text-gray-900">About</a>
    </div>
</header>
