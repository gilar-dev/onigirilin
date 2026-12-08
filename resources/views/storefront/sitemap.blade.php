@extends('layouts.app')

@section('title', 'Peta situs | Onigirilin')
@section('body-class', 'dashboard-washi')
@section('og_url', route('sitemap.index'))
@section('og_description', 'Jelajahi menu onigiri, paket bundle, dan ulasan pelanggan Onigirilin.')
@section('content')
    <main class="mx-auto w-full max-w-4xl px-5 py-10 sm:py-16">
        <header class="home-intro relative overflow-hidden rounded-3xl border-2 border-nori bg-vermillion p-7 text-washi shadow-[4px_4px_0_var(--color-nori)] sm:p-10">
            <div class="diagonal-strips" aria-hidden="true"></div>
            <div class="relative flex items-center justify-between gap-3">
                <div>
                    <a href="{{ route('home') }}" class="font-brand text-2xl font-bold text-[#f6cf40] hover:underline">onigirilin</a>
                    <h1 class="mt-2 text-4xl font-black tracking-tight sm:text-6xl">Peta situs</h1>
                </div>
                <img src="/icons/onigirilin-192.png" alt="" width="112" height="112"
                    class="size-20 rotate-6 rounded-3xl border-2 border-nori sm:size-28">
            </div>
        </header>
        <nav aria-label="Halaman Onigirilin" class="mt-8 grid gap-4 sm:grid-cols-2">
            @foreach ($pages as $route => [$label, $description, $icon])
                <a href="{{ route($route) }}"
                    class="dashboard-stat dashboard-action group flex items-start gap-4 p-5 focus-visible:outline-2 focus-visible:outline-vermillion sm:p-6">
                    <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-nori text-washi transition-colors group-hover:bg-vermillion">
                        <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
                    </span>
                    <div class="grow">
                        <h2 class="text-lg font-black group-hover:text-vermillion">{{ $label }}</h2>
                        <p class="mt-1 text-sm leading-relaxed text-nori/80">{{ $description }}</p>
                    </div>
                    <span aria-hidden="true" class="text-xl text-vermillion motion-safe:transition-transform motion-safe:group-hover:translate-x-1">→</span>
                </a>
            @endforeach
        </nav>
    </main>
@endsection
