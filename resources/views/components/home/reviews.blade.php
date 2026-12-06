@props(['reviews', 'hasMore'])

@if ($reviews->isNotEmpty())
    <section id="ulasan" aria-labelledby="judul-ulasan"
        class="mt-12 scroll-mt-22 rounded-4xl border-2 border-nori bg-nori p-5 text-washi shadow-[5px_5px_0_var(--color-yogya)] sm:p-8">
        <h2 id="judul-ulasan" class="mb-6 border-b border-washi/25 pb-4 font-brand text-3xl font-bold sm:text-4xl">Ulasan
            pelanggan</h2>
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($reviews as $review)
                <x-reviews.card :review="$review" />
            @endforeach
        </div>
        @if ($hasMore)
            <a href="{{ route('reviews.index') }}" class="review-link mt-6 bg-[#f6cf40] text-nori">Lihat semua ulasan <span
                    aria-hidden="true">→</span></a>
        @endif
    </section>
@endif
