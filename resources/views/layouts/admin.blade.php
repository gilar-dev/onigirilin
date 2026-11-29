<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @yield('title', 'Admin Onigirilin')
    </title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-washi text-nori">
    <div class="mx-auto max-w-6xl px-5 py-6">
        <header class="mb-8 flex flex-wrap items-center justify-between gap-4 border-b-2 border-nori pb-5">
            <a href="{{ route('admin.dashboard') }}"
                class="font-brand text-3xl font-bold text-vermillion">onigirilin</a>

            <nav class="flex flex-wrap gap-3 text-sm font-bold">
                <a href="{{ route('admin.products.index') }}">Menu</a>
                <a href="{{ route('admin.bundles.index') }}">Bundle</a>
                <a href="{{ route('admin.promotions.index') }}">Promo</a>
                <a href="{{ route('admin.reviews.index') }}">Ulasan</a>

                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf <button>Keluar</button>
                </form>
            </nav>
        </header>

        @if(session('status'))
            <p class="mb-5 rounded-xl bg-green-100 p-4 text-green-800">{{ session('status') }}</p>
        @endif

        @yield('content')

    </div>
</body>

</html>