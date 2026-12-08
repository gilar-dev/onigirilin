@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('body-class', 'dashboard-washi')
@section('content')
    <main class="space-y-9 pb-8">
        <section
            class="grid overflow-hidden rounded-3xl border-2 border-nori bg-vermillion text-washi shadow-[5px_5px_0_var(--color-nori)] md:grid-cols-[3fr_2fr]">
            <div class="flex flex-col items-start justify-center gap-5 p-6 sm:p-10">
                <h1 class="text-4xl leading-none font-black tracking-tight sm:text-6xl">Dashboard</h1>
                <p class="max-w-md text-base leading-relaxed">Kelola katalog onigiri dan pantau ulasan pelanggan dari sini.
                </p>
                <a href="{{ route('admin.products.create') }}"
                    class="dashboard-action rounded-full bg-[#f6cf40] px-5 py-3 text-sm font-black text-nori shadow-[3px_3px_0_var(--color-nori)] hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-4">
                    <span aria-hidden="true"><i class="fa-solid fa-plus"></i></span> Tambah varian
                </a>
            </div>
            <div class="relative min-h-36 border-t-2 border-nori md:border-t-0 md:border-l-2">
                <img src="{{ asset('images/dashboard-wallpaper.jpg') }}" alt="Onigiri Onigirilin dalam kemasan"
                    class="absolute inset-0 size-full object-cover object-center">
            </div>
        </section>

        <section aria-labelledby="summary-title">
            <h2 id="summary-title" class="mb-5 font-brand text-3xl font-bold text-nori">Ringkasan toko</h2>
            <div class="grid grid-cols-2 items-start gap-3 sm:gap-4 lg:grid-cols-4">
                @foreach ([
                        ['Varian menu', $productCount, 'admin.products.index', null],
                        ['Paket bundle', $bundleCount, 'admin.bundles.index', null],
                        ['Promo aktif', $activePromotionCount, null, 'Menghitung promo yang ditandai aktif di katalog.'],
                        ['Ulasan menunggu', $pendingReviewCount, 'admin.reviews.index', null],
                    ] as [$label, $count, $destination, $detail])
                    @if ($destination)
                        <a href="{{ route($destination, str_contains($destination, 'reviews') ? ['status' => 'pending'] : []) }}"
                            class="dashboard-stat dashboard-action dashboard-stat-control">
                            <span>{{ $label }}</span>
                            <strong>{{ $count }}</strong>
                            <span class="text-xs">Lihat daftar <span aria-hidden="true">→</span></span>
                        </a>
                    @else
                        <details class="dashboard-stat dashboard-action group">
                            <summary class="dashboard-stat-control cursor-pointer list-none [&::-webkit-details-marker]:hidden">
                                <span>{{ $label }}</span>
                                <strong>{{ $count }}</strong>
                                <span class="text-xs">Detail <span aria-hidden="true"
                                        class="inline-block group-open:rotate-180">▾</span></span>
                            </summary>
                            <p class="px-4 pb-4 text-sm sm:px-6">{{ $detail }}</p>
                        </details>
                    @endif
                @endforeach
            </div>
        </section>

        <section
            class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-nori/25 border-l-4 border-l-vermillion bg-white px-5 py-5 sm:px-7">
            <div>
                <h2 class="text-xl font-black">Ulasan pelanggan</h2>
                <p class="mt-1 text-sm text-nori/75">
                    {{ $pendingReviewCount > 0 ? $pendingReviewCount . ' ulasan menunggu untuk ditinjau.' : 'Semua ulasan sudah ditinjau.' }}
                </p>
            </div>
            <a href="{{ route('admin.reviews.index') }}"
                class="dashboard-action inline-flex min-h-11 items-center gap-1 rounded-full border border-nori px-4 py-2 text-sm font-bold hover:bg-nori hover:text-washi focus-visible:outline-2 focus-visible:outline-offset-4">
                Lihat ulasan <span aria-hidden="true">→</span>
            </a>
        </section>
    </main>
@endsection