@extends('layouts.app')

@section('content')
<div class="relative w-full h-[calc(100vh-81px)]" x-data="carousel()" x-init="start()">
    {{-- Slides --}}
    @foreach ($journals as $index => $journal)
        <div class="absolute inset-0 transition-opacity duration-1000"
            :class="current === {{ $index }} ? 'opacity-100 z-10' : 'opacity-0 z-0'">
            @php
                $image = $journal->coverImageUrl()
                    ?? ($journal->photos->first()?->imageUrl());
            @endphp
            @if ($image)
                <img src="{{ $image }}" alt="{{ $journal->title }}"
                    class="w-full h-full object-cover">
            @else
                <div class="w-full h-full bg-gray-100"></div>
            @endif

            {{-- Caption --}}
            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/50 to-transparent p-8">
                <a href="{{ route('journal.show', $journal) }}" class="inline-block">
                    <h2 class="text-white text-2xl sm:text-3xl font-light tracking-wide">{{ $journal->title }}</h2>
                </a>
            </div>
        </div>
    @endforeach

    {{-- Navigation dots --}}
    @if ($journals->count() > 1)
        <div class="absolute bottom-6 right-8 z-20 flex gap-2">
            @foreach ($journals as $index => $journal)
                <button @click="goTo({{ $index }})"
                    class="w-2 h-2 rounded-full transition-colors"
                    :class="current === {{ $index }} ? 'bg-white' : 'bg-white/40'"></button>
            @endforeach
        </div>
    @endif
</div>

<script>
function carousel() {
    return {
        current: 0,
        total: {{ $journals->count() }},
        timer: null,
        start() {
            if (this.total <= 1) return;
            this.timer = setInterval(() => this.next(), 5000);
        },
        next() {
            this.current = (this.current + 1) % this.total;
        },
        goTo(index) {
            this.current = index;
            clearInterval(this.timer);
            this.start();
        }
    };
}
</script>
@endsection
