@extends('layouts.admin')
@section('content')
    <h1 class="text-3xl font-black">{{ $product->exists ? 'Ubah menu' : 'Tambah menu' }}</h1>
    <form method="POST"
        action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
        class="mt-6 max-w-2xl space-y-4 rounded-2xl border-2 border-nori bg-white p-6">
        @csrf
        @if($product->exists)
            @method('PUT')
        @endif
        @foreach(['name' => 'Nama', 'slug' => 'Slug', 'short_description' => 'Deskripsi singkat', 'price' => 'Harga (Rp)', 'image_path' => 'URL/path gambar', 'sort_order' => 'Urutan'] as $field => $label)
            <label class="block text-sm font-bold">{{ $label }}<input name="{{ $field }}"
                    value="{{ old($field, $product->$field) }}" class="mt-1 w-full rounded-lg border p-3" @if(in_array($field, ['name', 'slug', 'price'])) required @endif>
            </label>
            @error($field)
                <p class="text-sm text-red-700">{{ $message }}</p>
            @enderror
        @endforeach<label class="block text-sm font-bold">Deskripsi lengkap<textarea name="description"
                class="mt-1 w-full rounded-lg border p-3">{{ old('description', $product->description) }}</textarea></label><label
            class="flex gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))> Tampilkan di website</label><label class="flex gap-2"><input type="checkbox"
                name="is_available" value="1" @checked(old('is_available', $product->is_available))> Tersedia
            dipesan</label><button class="rounded-xl bg-vermillion px-5 py-3 font-bold text-washi">Simpan</button>
    </form>
@endsection