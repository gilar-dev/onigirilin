@props(['reviews'])
@extends('layouts.app')
@section('title', 'Ulasan pelanggan | Onigirilin')
@section('content')
    <main class="dashboard-washi grow px-5 py-8 text-nori sm:py-12">
        <div class="mx-auto max-w-6xl">
            <a class="review-link bg-washi text-nori" href="{{ route('home') }}">← Kembali ke beranda</a>
            <header class="mt-5 rounded-3xl border-b-4 border-yogya bg-nori p-7 text-washi sm:p-10">
                <p class="font-brand text-2xl text-[#f6cf40]">onigirilin</p>
                <h1 class="mt-2 text-4xl font-black tracking-tight sm:text-5xl">Ulasan pelanggan</h1>
                <p class="mt-3">{{ $reviews->total() }} ulasan</p>
            </header>
            <div class="my-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($reviews as $review)
                    <x-reviews.card :review="$review" />
                @empty
                    <p class="col-span-full rounded-2xl bg-washi p-6">Belum ada ulasan di halaman ini.</p>
                @endforelse
            </div>
            @if ($reviews->hasPages())
                <nav aria-label="Halaman ulasan"
                    class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-nori p-4 text-washi">
                    <span>Halaman {{ $reviews->currentPage() }} dari {{ $reviews->lastPage() }}</span>
                    <div class="flex flex-wrap gap-2">
                        @if ($reviews->previousPageUrl())
                            <a class="review-link" rel="prev" href="{{ $reviews->previousPageUrl() }}">← Sebelumnya</a>
                        @endif
                        @if ($reviews->nextPageUrl())
                            <a class="review-link" rel="next" href="{{ $reviews->nextPageUrl() }}">Berikutnya →</a>
                        @endif
                    </div>
                </nav>
            @endif
        </div>
    </main>
@endsection