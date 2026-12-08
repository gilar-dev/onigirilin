<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <x-pwa.head />
    <title>Masuk Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="grid min-h-screen place-items-center bg-vermillion p-6">
    <form method="POST" action="{{ route('login.store') }}"
        class="w-full max-w-md rounded-3xl bg-washi p-8 shadow-[8px_8px_0_#17251e]">@csrf<h1
            class="font-brand text-4xl text-vermillion">onigirilin</h1>
        <p class="mt-2 mb-7 text-sm">Masuk ke panel admin.</p><label class="block text-sm font-bold">Email<input
                name="email" value="{{ old('email') }}" type="email" class="mt-1 w-full rounded-lg border p-3" required
                autofocus></label><label class="mt-4 block text-sm font-bold">Password<input name="password"
                type="password" class="mt-1 w-full rounded-lg border p-3" required></label>@error('email')
                <p class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror<label class="mt-4 flex gap-2 text-sm"><input
                name="remember" type="checkbox" value="1"> Ingat saya</label><button
            class="mt-6 w-full rounded-xl bg-vermillion p-3 font-bold text-washi">Masuk</button>
    </form>
</body>

</html>
