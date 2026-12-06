@props(['products'])

<div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($products as $product)
        <article
            class="home-menu-card flex min-w-0 flex-col overflow-hidden rounded-3xl border border-nori/30 bg-[#fffbf2] shadow-[0_4px_0_#dfd2b9] wrap-anywhere">
            @if ($url = $product->photoUrl())
                <img src="{{ $url }}" alt="{{ $product->name }}" loading="lazy" class="aspect-3/2 w-full object-cover">
            @endif
            <div class="flex grow flex-col border-t-4 border-yogya p-5 sm:p-6">
                <h3 class="text-2xl font-black">{{ $product->name }}</h3>
                <p class="mt-2 text-sm leading-6 text-nori/70">{{ $product->short_description }}</p>
                <div class="mt-auto flex flex-wrap items-center justify-between gap-3 pt-6">
                    <p class="text-2xl font-black text-vermillion">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                    <a href="https://wa.me/6282225139255?text={{ rawurlencode('Halo Onigirilin, saya ingin pesan ' . $product->name . '.') }}"
                        target="_blank" rel="noopener" aria-label="Pesan {{ $product->name }} lewat WhatsApp"
                        class="dashboard-action inline-flex min-h-11 items-center gap-2 rounded-full bg-nori px-4 text-sm font-bold text-washi hover:bg-vermillion focus-visible:outline-2 focus-visible:outline-offset-2">
                        Pesan <span aria-hidden="true">↗</span>
                    </a>
                </div>
            </div>
        </article>
    @empty
        <p class="col-span-full rounded-2xl border border-nori/20 bg-washi p-5">Belum ada varian yang tersedia untuk
            dipesan.</p>
    @endforelse
</div>
