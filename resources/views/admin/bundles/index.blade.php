@extends('layouts.admin')
@section('body-class', 'dashboard-washi')
@section('content')
    <section
        class="flex flex-wrap items-center justify-between gap-6 rounded-3xl border-2 border-nori bg-nori p-6 text-washi shadow-[5px_5px_0_var(--color-vermillion)] sm:p-9">
        <div>
            <h1 class="font-brand text-5xl font-bold">Paket bundle</h1>
            <p class="mt-2">Padukan varian onigiri dan tentukan harga per paket.</p>
        </div>
        <a href="{{ route('admin.bundles.create') }}"
            class="dashboard-action rounded-full bg-[#f6cf40] px-5 py-3 font-black text-nori hover:bg-white">+ Buat
            paket</a>
    </section>
    <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($bundles as $bundle)
            <article class="flex flex-col rounded-2xl border-2 border-nori bg-white p-5 shadow-[3px_3px_0_var(--color-nori)]">
                <span
                    class="self-start rounded-full bg-washi px-3 py-1 text-xs font-bold">{{ $bundle->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                <h2 class="mt-4 text-2xl font-black">{{ $bundle->name }}</h2>
                <ul class="my-4 space-y-1 text-sm">
                    @foreach ($bundle->products as $product)
                        <li>{{ $product->pivot->quantity }} × {{ $product->name }}
                            @if (!$product->is_active || !$product->is_available) (tidak tersedia) @endif</li>
                    @endforeach
                </ul>
                <div class="mt-auto flex flex-wrap items-center justify-between gap-3 border-t border-nori/20 pt-3">
                    <strong class="text-xl text-vermillion">Rp{{ number_format($bundle->bundle_price, 0, ',', '.') }}</strong>
                    <a href="{{ route('admin.bundles.edit', $bundle) }}"
                        class="dashboard-action rounded-full border border-nori px-3 py-2 text-sm font-bold hover:bg-nori hover:text-white">Ubah
                        paket</a>
                </div>
            </article>
        @empty
            <p class="rounded-2xl border-2 border-dashed border-nori/40 bg-white p-6 sm:col-span-2 lg:col-span-3">Belum ada
                paket tersimpan. Pilih <strong>Buat paket</strong> untuk meracik kombinasi pertama.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $bundles->links() }}</div>
@endsection