@props(['bundles'])

<div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @foreach ($bundles as $bundle)
        <a href="https://wa.me/6282225139255?text={{ rawurlencode('Halo Onigirilin, saya ingin pesan paket '.$bundle->name.'.') }}"
            target="_blank" rel="noopener" class="dashboard-action flex flex-col rounded-2xl border-2 border-nori bg-washi p-5 text-nori shadow-[4px_4px_0_var(--color-nori)] hover:bg-white">
            <h4 class="text-xl font-black">{{ $bundle->name }}</h4>
            <p class="mt-2 mb-5">{{ $bundle->products->map(fn ($product) => ($product->pivot->quantity > 1 ? $product->pivot->quantity.' × ' : '').$product->name)->join(' + ') }}</p>
            <strong class="mt-auto text-xl text-vermillion">Rp{{ number_format($bundle->bundle_price, 0, ',', '.') }}</strong>
        </a>
    @endforeach
</div>
