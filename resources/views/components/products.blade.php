<div class="mt-12 grid gap-5 md:grid-cols-3">
    @forelse ($products as $product)
        <article class="group overflow-hidden rounded-4xl border-2 border-nori bg-[#fbf5e9] shadow-[6px_6px_0_#17251e] motion-safe:transition motion-safe:hover:-translate-y-1">
            @if ($url = $product->photoUrl())
                <img src="{{ $url }}" alt="{{ $product->name }}" loading="lazy" class="aspect-[4/3] w-full object-cover">
            @endif
            <div class="p-6">
                <h3 class="text-2xl font-black">{{ $product->name }}</h3>
                <p class="mt-2 text-sm leading-6 text-nori/70">{{ $product->short_description }}</p>
                <p class="mt-5 text-2xl font-black text-vermillion">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
            </div>
        </article>
    @empty
        <p class="md:col-span-3">Belum ada varian yang tersedia untuk dipesan.</p>
    @endforelse
</div>
