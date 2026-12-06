@extends('layouts.admin')
@section('title', 'Varian Produk · Onigirilin')
@section('body-class', 'dashboard-washi')
@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-black">Menu onigiri</h1>
        <a href="{{ route('admin.products.create') }}"
            class="rounded-xl bg-vermillion px-4 py-3 font-bold text-washi">Tambah menu</a>
    </div>
    <div class="mt-6 overflow-x-auto rounded-2xl border-2 border-nori bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-nori text-washi">
                <tr>
                    <th class="p-4">Nama</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr class="border-t">
                        <td class="p-4 font-bold">{{ $product->name }}</td>
                        <td>Rp{{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>{{ $product->is_active && $product->is_available ? 'Tampil' : 'Disembunyikan' }}</td>
                        <td class="p-4"><a class="underline" href="{{ route('admin.products.edit', $product) }}">Ubah</a></td>
                    </tr>
                @empty
                    <tr>
                        <td class="p-4" colspan="4">Belum ada menu.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $products->links() }}</div>
@endsection