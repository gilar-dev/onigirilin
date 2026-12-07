@props(['isAdmin', 'hasReviews'])

<header class="sticky top-0 z-50 bg-vermillion text-washi shadow-sm">
    <nav class="relative mx-auto flex h-18 max-w-7xl items-center justify-between px-6 lg:px-10">
        <a href="#beranda" class="flex items-center gap-3" aria-label="Onigiri Lin beranda">
            <span
                class="grid h-11 w-11 place-items-center rounded-[1.1rem] bg-washi text-xl font-black text-vermillion shadow-[4px_4px_0_#17251e]">お</span>
            <span class="leading-none">
                <span class="block font-brand text-2xl font-bold leading-none tracking-[-0.06em]">onigirilin</span>
                <span
                    class="mt-1 block text-[10px] font-bold uppercase tracking-[0.2em] text-washi/75">Yogyakarta</span>
            </span>
        </a>
        <button id="mobile-nav-open" type="button" aria-label="Buka navigasi" aria-haspopup="dialog"
            aria-controls="mobile-nav"
            class="dashboard-action grid size-12 cursor-pointer place-items-center rounded-2xl border border-washi/60 text-2xl hover:bg-washi hover:text-nori active:bg-[#f6cf40] md:hidden">
            <span aria-hidden="true">☰</span>
        </button>
        <dialog id="mobile-nav" aria-labelledby="mobile-nav-title" class="mobile-nav dashboard-washi text-nori">
            <div class="flex min-h-full flex-col p-5">
                <header class="mb-6 flex items-center justify-between gap-4 border-b border-nori/25 pb-4">
                    <h2 id="mobile-nav-title" class="font-brand text-3xl font-bold text-vermillion">onigirilin</h2>
                    <form method="dialog">
                        <button autofocus aria-label="Tutup navigasi"
                            class="dashboard-action size-11 cursor-pointer rounded-full border border-nori/30 bg-white text-2xl hover:bg-nori hover:text-washi">×</button>
                    </form>
                </header>
                <div class="grid gap-2">
                    @if ($isAdmin)
                        <a class="mobile-nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    @endif
                    <a class="mobile-nav-link" href="{{ route('products.index') }}">Menu</a>
                    <a class="mobile-nav-link" href="{{ route('bundles.index') }}">Bundle</a>
                    <a class="mobile-nav-link" href="{{ route('reviews.index') }}">Ulasan</a>
                </div>
                <div class="mt-auto pt-8">
                    <a class="mobile-nav-link justify-between bg-vermillion text-white" target="_blank" rel="noopener"
                        href="https://wa.me/6282225139255?text=Halo%20Onigiri%20Lin%2C%20saya%20ingin%20pesan.">Pesan
                        sekarang <span aria-hidden="true">↗</span></a>
                </div>
            </div>
        </dialog>
        <div class="hidden items-center gap-8 text-sm font-bold md:flex">
            @if ($isAdmin)
                <a class="transition hover:text-[#f6cf40] active:text-[#f6cf40]"
                    href="{{ route('admin.dashboard') }}">Dashboard</a>
            @endif
            <a class="transition hover:text-[#f6cf40] active:text-[#f6cf40]"
                href="{{ route('products.index') }}">Menu</a>
            <a class="transition hover:text-[#f6cf40]" href="{{ route('bundles.index') }}">Bundle</a>
            <a class="transition hover:text-[#f6cf40] active:text-[#f6cf40]"
                href="{{ route('reviews.index') }}">Ulasan</a>
            <a class="rounded-full border border-washi/60 px-5 py-2.5 transition hover:bg-washi hover:text-vermillion"
                href="https://wa.me/6282225139255?text=Halo%20Onigiri%20Lin%2C%20saya%20ingin%20pesan." target="_blank"
                rel="noopener">Pesan sekarang</a>
        </div>
    </nav>
</header>