<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#c93227" />
    <title>
        @yield("title", "Onigirilin — Full Nori, Full Tasty")
    </title>
    @vite(["resources/css/app.css", "resources/js/app.js"])

    {{-- OpenGraph dasar --}}
    <meta property="og:site_name" content="Onigirilin" />
    <meta property="og:locale" content="id_ID" />
    <meta property="og:type" content="@yield('og_type', 'website')" />
    <meta property="og:title" content="@yield('og_type', 'Onigrilin')" />
    <meta property="og:description"
        content="@yield('og_description', 'Dari Jogja, untuk Jogja. Makanan kecil untuk momen yang besar.')" />
    <meta property="og:url" content="@yield('og_url', url()->current())" />

    {{-- OpenGraph tambahan (opsional) --}}
    @stack("og")
</head>

<body class="font-sans text-nori antialiased">
    @yield("content")
</body>

</html>