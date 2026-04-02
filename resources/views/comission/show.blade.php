@extends('layouts.app')

@section('title', $commission->title . ' — ' . ($siteSettings['site_name'] ?? 'Portfolio'))

@section('content')
    <div class="max-w-4xl mx-auto px-6 py-12">
        <h1 class="text-2xl font-light tracking-wide mb-2">{{ $commission->title }}</h1>
        @if ($commission->description)
            <p class="text-gray-500 text-sm mb-10 max-w-xl">{{ $commission->description }}</p>
        @endif

        <div class="space-y-6">
            @foreach ($commission->photos as $index => $photo)
                <figure>
                    <img
                            src="{{ $photo->imageUrl() }}"
                            alt="{{ $photo->caption }}"
                            class="w-full cursor-zoom-in"
                            loading="lazy"
                            data-index="{{ $index }}"
                            onclick="openLightbox({{ $index }})"
                    >
                    @if ($photo->caption)
                        <figcaption class="mt-2 text-xs text-gray-400">{{ $photo->caption }}</figcaption>
                    @endif
                </figure>
            @endforeach
        </div>

        <div class="mt-12">
            <a href="{{ route('commission.index') }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; Back to Commissions</a>
        </div>
    </div>

    {{-- Lightbox --}}
    <div id="lightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/90" onclick="closeLightbox(event)">

        {{-- Close --}}
        <button onclick="closeLightbox()" class="absolute top-4 right-5 text-white/60 hover:text-white text-3xl leading-none">&times;</button>

        {{-- Prev --}}
        <button onclick.stop onclick="navigate(-1)" class="absolute left-4 text-white/60 hover:text-white text-4xl px-2 select-none" id="lb-prev">&#8592;</button>

        {{-- Image --}}
        <div class="max-w-5xl max-h-screen w-full px-16 flex flex-col items-center" onclick="event.stopPropagation()">
            <img id="lb-img" src="" alt="" class="max-h-[85vh] max-w-full object-contain">
            <p id="lb-caption" class="mt-3 text-xs text-white/50 text-center"></p>
        </div>

        {{-- Next --}}
        <button onclick="navigate(1)" class="absolute right-4 text-white/60 hover:text-white text-4xl px-2 select-none" id="lb-next">&#8594;</button>
    </div>

    <script>
        const photos = @json($commission->photos->map(fn($p) => [
            'src'     => $p->imageUrl(),
            'caption' => $p->caption,
        ]));

        let current = 0;

        function openLightbox(index) {
            current = index;
            render();
            const lb = document.getElementById('lightbox');
            lb.classList.remove('hidden');
            lb.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox(e) {
            if (e && e.target !== document.getElementById('lightbox')) return;
            document.getElementById('lightbox').classList.add('hidden');
            document.getElementById('lightbox').classList.remove('flex');
            document.body.style.overflow = '';
        }

        function navigate(dir) {
            event.stopPropagation();
            current = (current + dir + photos.length) % photos.length;
            render();
        }

        function render() {
            const p = photos[current];
            document.getElementById('lb-img').src        = p.src;
            document.getElementById('lb-img').alt        = p.caption ?? '';
            document.getElementById('lb-caption').textContent = p.caption ?? '';
        }

        document.addEventListener('keydown', e => {
            const lb = document.getElementById('lightbox');
            if (lb.classList.contains('hidden')) return;
            if (e.key === 'Escape')      closeLightbox();
            if (e.key === 'ArrowRight') navigate(1);
            if (e.key === 'ArrowLeft')  navigate(-1);
        });
    </script>
@endsection