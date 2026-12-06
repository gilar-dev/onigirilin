@extends('layouts.admin')
@section('title', $product->exists ? 'Ubah varian' : 'Tambah varian')
@section('body-class', 'dashboard-washi')
@section('content')
    @error('product')
        <p role="alert" class="mb-4 font-bold text-vermillion">{{ $message }}</p>
    @enderror
    <main class="mx-auto max-w-5xl pb-10">
        <a href="{{ route('admin.products.index') }}" class="dashboard-action inline-flex min-h-11 items-center gap-2 rounded-lg text-sm font-bold hover:text-vermillion">
            <span aria-hidden="true">←</span> Daftar varian
        </a>
        <header class="mt-2 mb-6 rounded-3xl border-2 border-nori bg-nori px-6 py-7 text-washi shadow-[5px_5px_0_var(--color-yogya)] sm:px-8">
            <h1 class="font-brand text-3xl font-bold sm:text-4xl">{{ $product->exists ? 'Ubah varian' : 'Tambah varian' }}</h1>
            @if ($product->exists)
                <p class="mt-2 text-sm text-washi/85">{{ $product->name }}</p>
            @endif
        </header>
        <form method="POST" enctype="multipart/form-data" data-auto-product-slug
            action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
            class="grid items-start gap-5 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
            @csrf
            @if ($product->exists)
                @method('PUT')
            @endif
            <section aria-labelledby="product-details" class="rounded-3xl border border-nori/25 bg-[#fffbf2] p-5 sm:p-7">
                <h2 id="product-details" class="mb-5 text-xl font-black">Detail varian</h2>
                <div class="grid gap-5 sm:grid-cols-2">
                    @foreach ([
                        'name' => 'Nama varian',
                        'slug' => 'Slug',
                        'price' => 'Harga (Rp)',
                        'sort_order' => 'Urutan tampil',
                        'short_description' => 'Deskripsi singkat',
                        'description' => 'Deskripsi lengkap',
                    ] as $field => $label)
                        <div @class(['min-w-0', 'sm:col-span-2' => in_array($field, ['short_description', 'description'])])>
                            <label for="product-{{ $field }}" class="text-sm font-bold">{{ $label }}</label>
                            @if ($field === 'description')
                                <textarea id="product-description" name="description" rows="4" class="product-form-input"
                                    @error($field) aria-invalid="true" aria-describedby="error-description" @enderror>{{ old($field, $product->$field) }}</textarea>
                            @else
                                <input id="product-{{ $field }}" name="{{ $field }}" class="product-form-input"
                                    value="{{ old($field, $product->$field) }}"
                                    @if (in_array($field, ['price', 'sort_order'])) type="number" min="0" step="1" inputmode="numeric" @endif
                                    @if (in_array($field, ['name', 'price'])) required @endif
                                    @if ($field === 'slug') readonly @endif
                                    @if ($errors->has($field)) aria-invalid="true" aria-describedby="error-{{ $field }}"
                                    @elseif (in_array($field, ['slug', 'sort_order'])) aria-describedby="hint-{{ $field }}" @endif>
                            @endif

                            @if ($field === 'slug' || $field === 'sort_order')
                                <p id="hint-{{ $field }}" class="mt-1 text-xs text-nori/75">{{ $field === 'slug' ? 'Terisi otomatis dari nama varian.' : 'Angka terkecil tampil lebih dulu.' }}</p>
                            @endif

                            @error($field)
                                <p id="error-{{ $field }}" class="mt-1 text-sm font-semibold text-vermillion">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach
                    <div class="min-w-0 sm:col-span-2">
                        <label for="product-photo" class="text-sm font-bold">Foto varian</label>
                        <input type="file" id="product-photo" name="photo" accept="image/jpeg,image/png,image/webp"
                            class="product-form-input" aria-describedby="photo-hint">
                        <p id="photo-hint" class="mt-1 text-xs">JPG, PNG, atau WebP, maksimal 2 MB. Kosongkan untuk mempertahankan foto saat ini.</p>
                        @error('photo')
                            <p role="alert" class="text-sm text-vermillion">{{ $message }}</p>
                        @enderror
                        <img id="photo-preview" data-original="{{ $product->photoUrl() }}"
                            @if ($product->photoUrl()) src="{{ $product->photoUrl() }}" @else hidden @endif
                            class="mt-3 max-h-48 rounded-xl object-contain" alt="Pratinjau foto varian">
                    </div>
                </div>
            </section>
            <section aria-labelledby="product-status" class="rounded-3xl border border-nori/25 bg-[#fffbf2] p-5 sm:p-6">
                <h2 id="product-status" class="mb-4 text-xl font-black">Status varian</h2>
                @foreach (['is_active' => 'Tampilkan di website', 'is_available' => 'Tersedia dipesan'] as $field => $label)
                    <input type="hidden" name="{{ $field }}" value="0">
                    <label class="mb-3 flex min-h-12 cursor-pointer items-center gap-3 rounded-xl border border-nori/20 bg-white px-3 py-2 text-sm font-semibold hover:border-nori/60 has-checked:border-nori has-checked:bg-washi motion-safe:transition-colors">
                        <input type="checkbox" name="{{ $field }}" value="1" class="size-5 accent-nori"
                            @checked(old($field, $product->$field))>
                        {{ $label }}
                    </label>
                    @error($field)
                        <p class="mb-2 text-sm text-vermillion">{{ $message }}</p>
                    @enderror
                @endforeach
                <div class="mt-6 border-t border-nori/15 pt-5">
                    <button type="submit" class="dashboard-action min-h-12 w-full cursor-pointer rounded-full bg-vermillion px-5 font-bold text-white shadow-[3px_3px_0_var(--color-nori)] hover:bg-nori focus-visible:outline-2 focus-visible:outline-offset-4">
                        {{ $product->exists ? 'Simpan perubahan' : 'Simpan varian' }}
                    </button>
                </div>
            </section>
        </form>
    </main>
@endsection
