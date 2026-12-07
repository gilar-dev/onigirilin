<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#c93227" />
    <link rel="icon" type="image/x-icon" href="{{ asset('images/menu-onigiri.jpg') }}" />
    <title>
        @yield('title', 'Onigirilin — Admin Dashboard')
    </title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-dvh flex-col bg-washi text-nori @yield('body-class')">
    <div class="mx-auto w-full max-w-6xl px-5 py-6">
        <header class="mb-8 flex flex-wrap items-center justify-between gap-4 border-b-2 border-nori pb-5">
            <a href="{{ route('home') }}" title="Beranda"
                class="dashboard-action admin-header-action font-brand text-3xl font-bold text-vermillion hover:bg-white/70 active:bg-white">onigirilin</a>

            <nav aria-label="Navigasi admin" class="flex flex-wrap gap-2 text-sm font-bold">
                <a href="{{ route('admin.dashboard') }}" title="Dashboard"
                    class="dashboard-action admin-header-action @if(Str::endsWith(url()->current(), '/admin')) rounded-none border-b-3 border-vermillion @else hover:bg-nori hover:text-washi active:bg-nori active:text-washi @endif">
                    <i class="fa-solid fa-home"></i>
                </a>
                @foreach ([
                        'admin.products.index' => ['Menu', 'products'],
                        'admin.bundles.index' => ['Bundle', 'bundles'],
                        'admin.promotions.index' => ['Promo', 'promotions'],
                        'admin.reviews.index' => ['Ulasan', 'reviews']
                    ] as $destination => [$label, $path])
                    <a href="{{ route($destination) }}"
                        class="dashboard-action admin-header-action @if (Str::endsWith(url()->current(), $path)) rounded-none border-b-3 border-vermillion @else hover:bg-nori hover:text-washi active:bg-nori active:text-washi @endif">{{ $label }}</a>
                @endforeach

                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                        class="dashboard-action admin-header-action cursor-pointer border border-vermillion text-vermillion hover:bg-vermillion hover:text-white active:bg-vermillion active:text-white">Logout</button>
                </form>
            </nav>
        </header>

        @if(session('status'))
            <p class="mb-5 rounded-xl bg-green-100 p-4 text-green-800">{{ session('status') }}</p>
        @endif

        @yield('content')
    </div>

    <x-home.footer />
</body>

</html>
