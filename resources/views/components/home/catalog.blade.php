<section id="menu" class="relative dashboard-washi scroll-mt-18 px-6 py-22 sm:py-28 lg:px-10">
    <div
        class="absolute right-0 top-20 hidden h-72 w-28 bg-[linear-gradient(45deg,transparent_47%,#c93227_48%,#c93227_52%,transparent_53%)] opacity-15 lg:block">
    </div>
    <div class="mx-auto max-w-7xl">
        <div class="grid gap-8 md:grid-cols-[1fr_auto] md:items-end">
            <div>
                <p class="text-sm font-black uppercase tracking-[0.2em] text-vermillion">Pilih favoritmu</p>
                <h2 class="mt-3 max-w-xl text-4xl font-black tracking-[-0.045em] text-nori sm:text-5xl">Pilih rasa
                    onigiri favoritmu.</h2>
            </div>
            <p class="max-w-xs text-sm leading-6 text-nori/70 font-medium">Mulai dari rasa creamy sampai gurih asin yang
                pas. Mix rasa untuk pesananmu!</p>
        </div>

        {{ $slot }}
    </div>
</section>