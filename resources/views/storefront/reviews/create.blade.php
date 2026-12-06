@extends('layouts.app')

@section('title', 'Ulasan pelanggan | Onigirilin')
@section('content')
    <main class="dashboard-washi min-h-screen px-4 py-8 sm:py-14">
        <div class="mx-auto max-w-lg">
            <a href="{{ route('home') }}" class="font-brand text-3xl text-vermillion">onigirilin</a>
            @if ($state === 'form')
                <header class="mt-5 rounded-t-3xl bg-nori px-5 py-7 text-washi sm:px-8">
                    <h1 class="text-3xl font-black tracking-tight sm:text-4xl">Bagaimana onigirinya?</h1>
                    <p class="mt-3 text-sm leading-relaxed">Nama tampilan, bintang, dan ulasanmu dapat ditampilkan di beranda
                        setelah ditinjau.</p>
                </header>
                <form method="POST" action="{{ route('customer-reviews.store', $token) }}"
                    class="space-y-5 rounded-b-3xl border border-nori/30 bg-[#fffbf2] p-5 shadow-[4px_4px_0_var(--color-yogya)] sm:p-8">
                    @csrf
                    <label class="block">Nama tampilan atau alias
                        <input class="product-form-input" name="display_name" required maxlength="80"
                            value="{{ old('display_name') }}">
                    </label>
                    <fieldset>
                        <legend class="mb-2 font-bold">Penilaian</legend>
                        <div class="grid grid-cols-5 gap-1.5">
                            @foreach (range(1, 5) as $rating)
                                <label
                                    class="flex min-h-12 cursor-pointer items-center justify-center gap-1 rounded-xl border border-nori/30 bg-white font-bold has-checked:border-nori has-checked:bg-[#f6cf40] has-focus-visible:outline-2">
                                    <input class="sr-only" type="radio" name="rating" value="{{ $rating }}" required
                                        @checked(old('rating') == $rating)>
                                    {{ $rating }}<span aria-hidden="true">★</span><span class="sr-only"> bintang</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                    <label class="block">Ulasan
                        <textarea class="product-form-input" name="comment" required maxlength="2000"
                            rows="4">{{ old('comment') }}</textarea>
                    </label>
                    @foreach ($errors->all() as $message)
                    <p role="alert">{{ $message }}</p> @endforeach
                    <button
                        class="dashboard-action w-full cursor-pointer rounded-full bg-vermillion px-5 py-3 font-bold text-white shadow-[3px_3px_0_var(--color-nori)] hover:bg-nori">Kirim
                        ulasan</button>
                </form>
            @elseif ($state === 'received')
                <section
                    class="mt-5 rounded-3xl border border-nori bg-[#fffbf2] p-6 text-center shadow-[5px_5px_0_var(--color-yogya)] sm:p-9">
                    <img src="{{ asset('images/onigirilin-ojigi.gif') }}" width="448" height="448"
                        class="mx-auto mb-5 w-48 rounded-3xl motion-reduce:hidden sm:w-56"
                        alt="Kucing Onigirilin membungkuk memberi hormat">
                    <h1 class="font-brand text-4xl font-bold text-vermillion">Terima kasih!</h1>
                    <p class="mt-3">Ulasanmu sudah diterima dan akan ditinjau oleh tim Onigirilin.</p>
                    <a class="dashboard-action mt-6 inline-block rounded-full bg-nori px-6 py-3 font-bold text-washi"
                        href="{{ route('home') }}">Kembali ke beranda</a>
                </section>
            @else
                <h1 class="mt-6 text-2xl font-bold">Tautan ulasan tidak tersedia.</h1>
                <p>Tautan mungkin sudah digunakan, diganti, atau kedaluwarsa. Hubungi penjual jika perlu bantuan.</p>
            @endif
        </div>
    </main>
@endsection
