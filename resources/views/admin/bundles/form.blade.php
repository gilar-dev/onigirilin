@extends('layouts.admin')
@section('title', 'Racik Paket · Onigirilin')
@section('body-class', 'dashboard-washi')
@section('content')
    <a href="{{ route('admin.bundles.index') }}" class="font-bold underline">← Daftar paket</a>
    <h1 class="my-5 font-brand text-5xl font-bold text-vermillion">{{ $bundle->exists ? 'Ubah paket' : 'Racik paket baru' }}</h1>
    @if ($errors->any())
        <ul role="alert" class="mb-5 rounded-xl border border-vermillion bg-white p-4 text-vermillion">
            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    @endif
    <form method="POST" action="{{ $bundle->exists ? route('admin.bundles.update', $bundle) : route('admin.bundles.store') }}"
        class="grid items-start gap-5 md:grid-cols-[3fr_2fr]">
        @csrf
        @if ($bundle->exists) @method('PUT') @endif
        <fieldset class="min-w-0 rounded-3xl border-2 border-nori bg-white p-5 shadow-[4px_4px_0_var(--color-nori)]">
            <legend class="rounded-full bg-nori px-4 py-2 font-bold text-washi">Isi paket</legend>
            <p class="mb-4 text-sm">Pilih minimal dua varian berbeda.</p>
            {{-- Browsers omit unchecked boxes. Preserve an empty selection after validation fails. --}}
            @php
                $selected = session()->hasOldInput() ? (array) old('products', []) : ($bundle->exists ? $bundle->products->modelKeys() : []);
            @endphp
            <div class="grid gap-3 sm:grid-cols-2">
                @foreach ($products as $product)
                    <label class="dashboard-action flex cursor-pointer items-center gap-3 rounded-xl border-2 border-nori/25 p-3 has-checked:border-vermillion has-checked:bg-washi hover:border-nori">
                        <input type="checkbox" name="products[]" value="{{ $product->id }}" @checked(in_array($product->id, $selected)) class="size-5 shrink-0 accent-vermillion">
                        <span><strong class="block">{{ $product->name }}</strong><small>Rp{{ number_format($product->price, 0, ',', '.') }} / buah</small></span>
                    </label>
                @endforeach
            </div>
            @if ($products->count() < 2)
                <p class="mt-4">Perlu dua varian aktif dan tersedia. <a class="font-bold underline" href="{{ route('admin.products.index') }}">Kelola menu</a></p>
            @endif
        </fieldset>
        <div class="space-y-5 rounded-3xl border-2 border-nori bg-washi p-5 shadow-[4px_4px_0_var(--color-nori)]">
            <label class="block font-bold">Nama paket
                <input class="product-form-input" name="name" required maxlength="120" value="{{ old('name', $bundle->name) }}" placeholder="Misalnya, Duo Favorit">
            </label>
            <label class="block font-bold">Harga paket (Rp)
                <input class="product-form-input" type="number" name="bundle_price" required min="1" max="4294967295" step="1" value="{{ old('bundle_price', $bundle->bundle_price) }}" placeholder="14000">
            </label>
            <input type="hidden" name="is_active" value="0">
            <label class="flex items-center gap-2 font-bold"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $bundle->is_active))> Aktifkan paket di beranda</label>
            <button @disabled($products->count() < 2) class="dashboard-action w-full rounded-full bg-vermillion px-5 py-3 font-bold text-white hover:bg-nori disabled:opacity-50">Simpan paket</button>
        </div>
    </form>
@endsection
