@props(['journal'])

<a href="{{ route('journal.show', $journal) }}" class="group block">
    <div class="overflow-hidden bg-gray-100 aspect-[4/5]">
        @if ($journal->cover_image)
            <img src="{{ $journal->coverImageUrl() }}" alt="{{ $journal->title }}"
                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
        @elseif ($journal->photos->first())
            <img src="{{ $journal->photos->first()->imageUrl() }}" alt="{{ $journal->title }}"
                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
        @else
            <div class="w-full h-full flex items-center justify-center text-gray-300">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
        @endif
    </div>
    <h3 class="mt-3 text-sm font-medium tracking-wide">{{ $journal->title }}</h3>
</a>
