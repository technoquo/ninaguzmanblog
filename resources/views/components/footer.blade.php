<footer class="border-t border-gray-100 mt-auto">
    <div class="max-w-6xl mx-auto px-6 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-gray-400">
        <span>{{ $siteSettings['copyright'] ?? '' }}</span>
        <div class="flex items-center gap-4">
            @if (!empty($siteSettings['instagram']))
                <a href="{{ $siteSettings['instagram'] }}" target="_blank" rel="noopener" class="hover:text-gray-600 transition-colors">Instagram</a>
            @endif
            @if (!empty($siteSettings['email']))
                <a href="mailto:{{ $siteSettings['email'] }}" class="hover:text-gray-600 transition-colors">{{ $siteSettings['email'] }}</a>
            @endif
        </div>
    </div>
</footer>
