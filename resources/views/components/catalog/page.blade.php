@props(['title', 'description', 'items', 'emptyMessage'])

<main class="mx-auto min-h-screen max-w-6xl px-5 py-8 sm:py-12">
    <a class="review-link bg-washi" href="{{ route('home') }}#menu">← Kembali ke beranda</a>

    <header class="home-intro relative mt-5 overflow-hidden rounded-3xl border-2 border-nori bg-vermillion text-washi shadow-[4px_4px_0_var(--color-nori)]">
        <div class="diagonal-strips" aria-hidden="true"></div>
        <div class="relative p-6 sm:p-10">
            <p class="font-brand text-2xl font-bold text-[#f6cf40]">onigirilin</p>
            <h1 class="mt-3 text-4xl font-black tracking-tight sm:text-6xl">{{ $title }}</h1>
            <p class="mt-3 max-w-lg leading-relaxed">{{ $description }}</p>
        </div>
    </header>

    <nav aria-label="Katalog" class="mt-8 flex flex-wrap gap-3">
        @foreach (['products.index' => 'Varian satuan', 'bundles.index' => 'Paket bundle'] as $route => $label)
            <a href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif
                class="review-link bg-washi aria-[current=page]:bg-nori aria-[current=page]:text-washi">
                {{ $label }}
            </a>
        @endforeach
    </nav>

    @if (count($items))
        {{ $slot }}
    @else
        <p class="mt-8 rounded-2xl border border-nori/25 bg-washi p-6 text-center font-bold">{{ $emptyMessage }}</p>
    @endif

    @if ($items instanceof \Illuminate\Contracts\Pagination\Paginator)
        <div class="mt-8">{{ $items->links() }}</div>
    @endif
</main>
