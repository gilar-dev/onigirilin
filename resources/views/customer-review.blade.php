@extends('layouts.app')
@section('title', 'Ulasan pelanggan | Onigirilin')
@section('content')
    <main class="mx-auto max-w-lg px-5 py-12">
        <a href="{{ route('home') }}" class="font-brand text-3xl text-vermillion">onigirilin</a>
        @if ($state === 'form')
            <h1 class="mt-6 text-3xl font-black">Bagaimana onigirinya?</h1>
            <p class="mt-2">Nama tampilan, bintang, dan ulasanmu dapat ditampilkan di beranda setelah ditinjau.</p>
            <form method="POST" action="{{ route('customer-reviews.store', $token) }}" class="mt-6 space-y-4 rounded-2xl border border-nori bg-white p-5">
                @csrf
                <label class="block">Nama tampilan atau alias
                    <input class="product-form-input" name="display_name" required maxlength="80" value="{{ old('display_name') }}">
                </label>
                <label class="block">Penilaian
                    <select class="product-form-input" name="rating" required>
                        <option value="">Pilih bintang</option>
                        @foreach (range(5, 1) as $rating)
                            <option value="{{ $rating }}" @selected(old('rating') == $rating)>{{ $rating }} bintang</option>
                        @endforeach
                    </select>
                </label>
                <label class="block">Ulasan
                    <textarea class="product-form-input" name="comment" required maxlength="2000" rows="4">{{ old('comment') }}</textarea>
                </label>
                @foreach ($errors->all() as $message) <p role="alert">{{ $message }}</p> @endforeach
                <button class="rounded-full bg-vermillion px-5 py-3 font-bold text-white">Kirim ulasan</button>
            </form>
        @elseif ($state === 'received')
            <h1 class="mt-6 text-2xl font-bold">Terima kasih! Ulasanmu sudah diterima.</h1>
        @else
            <h1 class="mt-6 text-2xl font-bold">Tautan ulasan tidak tersedia.</h1>
            <p>Tautan mungkin sudah digunakan, diganti, atau kedaluwarsa. Hubungi penjual jika perlu bantuan.</p>
        @endif
    </main>
@endsection
