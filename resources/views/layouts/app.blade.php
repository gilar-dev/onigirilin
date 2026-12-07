<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#c93227" />
    <link rel="icon" type="image/x-icon" href="{{ asset('images/menu-onigiri.jpg') }}" />
    <title>
        @yield("title", "Onigirilin — Full Nori, Full Tasty")
    </title>
    @vite(["resources/css/app.css", "resources/js/app.js"])

    {{-- OpenGraph dasar --}}
    <meta property="og:site_name" content="Onigirilin" />
    <meta property="og:locale" content="id_ID" />
    <meta property="og:type" content="@yield('og_type', 'website')" />
    <meta property="og:title" content="@yield('og_type', 'Onigirilin — Full Nori, Full Tasty')" />
    <meta property="og:description"
        content="@yield('og_description', 'Dari Jogja, untuk Jogja. Makanan kecil untuk momen yang besar.')" />
    <meta property="og:url" content="@yield('og_url', 'https://onigirilin.store')" />

    {{-- OpenGraph image --}}
    <meta property="og:image" content="https://onigirilin.store/images/menu-onigiri.jpg">
    <meta property="og:image:secure_url" content="https://onigirilin.store/images/menu-onigiri.jpg">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="584">
    <meta property="og:image:height" content="826">
    <meta property="og:image:alt" content="Onigiri dengan rumput laut">

    {{-- OpenGraph tambahan (opsional) --}}
    @stack("og")
</head>

<body class="flex min-h-dvh flex-col font-sans text-nori antialiased @yield('body-class')">
    @yield("content")
    <x-home.footer />
</body>

</html>
