<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Onigiri rumahan, fresh dibuat untuk area Yogyakarta. Pilih rasa favoritmu dan pesan segera.">
    <title>OnigiriLin — Full Nori, Full Tasty</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-nori antialiased">
    <main class="overflow-hidden">
        <section class="relative isolate min-h-190 overflow-hidden bg-vermillion text-washi sm:min-h-200">
            <div class="absolute -left-32 top-20 h-80 w-80 rounded-full border-34 border-washi/10"></div>
            <div class="absolute -right-40 -top-28 h-96 w-96 rounded-full border-42 border-[#f6cf40]/35">
            </div>
            <div
                class="absolute bottom-0 left-0 h-28 w-full bg-[repeating-linear-gradient(135deg,rgba(248,240,223,.12)_0,rgba(248,240,223,.12)_2px,transparent_2px,transparent_14px)]">
            </div>

            <nav class="relative mx-auto flex max-w-7xl items-center justify-between px-6 py-6 lg:px-10">
                <a href="#beranda" class="flex items-center gap-3" aria-label="Onigiri Lin beranda">
                    <span
                        class="grid h-11 w-11 place-items-center rounded-[1.1rem] bg-washi text-xl font-black text-vermillion shadow-[4px_4px_0_#17251e]">お</span>
                    <span class="leading-none">
                        <span
                            class="block font-brand text-2xl font-bold leading-none tracking-[-0.06em]">onigirilin</span>
                        <span
                            class="mt-1 block text-[10px] font-bold uppercase tracking-[0.2em] text-washi/75">Yogyakarta</span>
                    </span>
                </a>
                <div class="hidden items-center gap-8 text-sm font-bold md:flex">
                    <a class="transition hover:text-[#f6cf40] active:text-[#f6cf40]" href="#menu">Menu</a>
                    <a class="transition hover:text-[#f6cf40] active:text-[#f6cf40]" href="#cerita">Cerita kami</a>
                    <a class="rounded-full border border-washi/60 px-5 py-2.5 transition hover:bg-washi hover:text-vermillion"
                        href="https://wa.me/6282225139255?text=Halo%20Onigiri%20Lin%2C%20saya%20ingin%20pesan."
                        target="_blank" rel="noopener">Pesan sekarang</a>
                </div>
            </nav>

            <div id="beranda"
                class="relative mx-auto grid max-w-7xl items-center gap-10 px-6 pb-28 pt-12 lg:grid-cols-[1.05fr_.95fr] lg:px-10 lg:pb-32 lg:pt-20">
                <div class="relative z-10 max-w-xl">
                    <p
                        class="mb-5 inline-flex items-center gap-2 rounded-full bg-washi/15 px-4 py-2 text-xs font-bold tracking-wide">
                        <span class="h-2 w-2 rounded-full bg-[#f6cf40]"></span>
                        Dibuat fresh di Yogyakarta
                    </p>
                    <p class="font-serif text-xl font-bold tracking-[0.25em] text-[#f6cf40]">おにぎり</p>
                    <h1 class="mt-2 text-5xl font-black leading-[.93] tracking-[-0.055em] sm:text-7xl lg:text-8xl">Nori
                        penuh.<br>Taste penuh.</h1>
                    <p class="mt-7 max-w-md text-base leading-7 text-washi/85 sm:text-lg">Onigiri rumahan dengan isian
                        gurih, dibungkus rapi, dan dibuat untuk menemani hari-harimu di Jogja.</p>
                    <div class="mt-9 flex flex-wrap gap-4">
                        <a href="#menu"
                            class="rounded-full bg-[#f6cf40] px-6 py-3.5 text-sm font-black text-nori shadow-[4px_4px_0_#17251e] transition hover:-translate-y-0.5 hover:shadow-[6px_6px_0_#17251e] active:-translate-y-0.5 active:shadow-[6px_6px_0_#17251e]">Lihat
                            pilihan rasa</a>
                        <a href="#cerita"
                            class="rounded-full border border-washi/60 px-6 py-3.5 text-sm font-bold transition hover:bg-washi/10 active:bg-washi/10">Kenalan
                            dulu</a>
                    </div>
                    <div class="mt-12 flex items-center gap-4 text-sm font-medium text-washi/75">
                        <span class="h-px w-12 bg-washi/60"></span>
                        Lokal Jogja, rasa Jepang
                    </div>
                </div>

                <div class="relative mx-auto w-full max-w-lg lg:max-w-none">
                    <div
                        class="relative overflow-hidden rounded-[2.8rem] border-[9px] border-washi bg-nori p-2 shadow-[14px_14px_0_rgba(23,37,30,.65)]">
                        <img src="{{ asset('images/onigiri-packaging.jpg') }}" alt="Onigiri Lin yang dibungkus rapi"
                            class="aspect-4/3 w-full rounded-[2.2rem] object-cover object-center">
                        <div class="absolute bottom-6 left-6 rounded-2xl bg-washi px-4 py-3 text-nori shadow-lg">
                            <p class="text-[10px] font-black uppercase tracking-[0.16em] text-vermillion">Khusus area
                            </p>
                            <p class="mt-0.5 text-lg font-black">Yogyakarta</p>
                        </div>
                    </div>
                    <div
                        class="absolute -left-5 top-8 rotate-[-8deg] rounded-lg bg-[#f6cf40] px-4 py-2 text-sm font-black text-nori shadow-[3px_3px_0_#17251e]">
                        Fresh setiap pesanan!</div>
                    <div
                        class="absolute -bottom-7 -right-3 grid h-24 w-24 rotate-12 place-items-center rounded-full border-4 border-nori bg-washi text-center text-xs font-black leading-tight text-vermillion shadow-[4px_4px_0_#17251e] sm:h-28 sm:w-28">
                        Dari dapur<br>kecil kami<br>untukmu</div>
                </div>
            </div>
        </section>

        <section class="border-y-4 border-nori bg-[#f6cf40] py-4">
            <div
                class="mx-auto flex max-w-7xl items-center justify-around gap-4 overflow-hidden px-6 text-center text-xs font-black uppercase tracking-[0.16em] text-nori sm:text-sm">
                <span>Fresh dibuat</span><span aria-hidden="true">✦</span><span>Full nori</span><span
                    aria-hidden="true">✦</span><span>Jogja only</span><span aria-hidden="true">✦</span><span>Full
                    tasty</span>
            </div>
        </section>

        <section id="menu" class="relative bg-washi px-6 py-22 sm:py-28 lg:px-10">
            <div
                class="absolute right-0 top-20 hidden h-72 w-28 bg-[linear-gradient(45deg,transparent_47%,#c93227_48%,#c93227_52%,transparent_53%)] opacity-15 lg:block">
            </div>
            <div class="mx-auto max-w-7xl">
                <div class="grid gap-8 md:grid-cols-[1fr_auto] md:items-end">
                    <div>
                        <p class="text-sm font-black uppercase tracking-[0.2em] text-vermillion">Pilih favoritmu</p>
                        <h2 class="mt-3 max-w-xl text-4xl font-black tracking-[-0.045em] text-nori sm:text-5xl">Tiga
                            rasa, satu gigitan bahagia.</h2>
                    </div>
                    <p class="max-w-xs text-sm leading-6 text-nori/70">Mulai dari rasa creamy sampai gurih asin yang
                        pas. Mix rasa untuk pesananmu!</p>
                </div>

                <div class="mt-12 grid gap-5 md:grid-cols-3">
                    <article
                        class="group rounded-4xl border-2 border-nori bg-[#fbf5e9] p-6 shadow-[6px_6px_0_#17251e] transition hover:-translate-y-1">
                        <span
                            class="inline-block -rotate-3 rounded-md bg-[#50a9d8] px-3 py-1 text-sm font-black text-white">Paling
                            creamy</span>
                        <h3 class="mt-8 text-2xl font-black">Creamy Egg</h3>
                        <p class="mt-2 text-sm leading-6 text-nori/70">Telur creamy dengan sedikit seasoning yang lembut
                            dan comforting.</p>
                        <div class="mt-7 flex items-end justify-between"><span
                                class="text-2xl font-black text-vermillion">Rp6.000</span><span
                                class="text-sm font-bold">01 / 03</span></div>
                    </article>
                    <article
                        class="group rounded-4xl border-2 border-nori bg-nori p-6 text-washi shadow-[6px_6px_0_#c93227] transition hover:-translate-y-1">
                        <span
                            class="inline-block -rotate-3 rounded-md bg-[#f6cf40] px-3 py-1 text-sm font-black text-nori">Best
                            seller</span>
                        <h3 class="mt-8 text-2xl font-black">Chicken Mayo</h3>
                        <p class="mt-2 text-sm leading-6 text-washi/70">Ayam dengan mayonnaise creamy yang membuat tiap
                            gigitan makin nikmat.</p>
                        <div class="mt-7 flex items-end justify-between"><span
                                class="text-2xl font-black text-[#f6cf40]">Rp8.000</span><span
                                class="text-sm font-bold">02 / 03</span></div>
                    </article>
                    <article
                        class="group rounded-4xl border-2 border-nori bg-[#d88946] p-6 shadow-[6px_6px_0_#17251e] transition hover:-translate-y-1">
                        <span
                            class="inline-block -rotate-3 rounded-md bg-washi px-3 py-1 text-sm font-black text-vermillion">Gurih
                            klasik</span>
                        <h3 class="mt-8 text-2xl font-black">Salted Chicken</h3>
                        <p class="mt-2 text-sm leading-6 text-nori/80">Ayam gurih dengan rasa asin pas, sederhana tapi
                            selalu bikin kangen.</p>
                        <div class="mt-7 flex items-end justify-between"><span
                                class="text-2xl font-black text-washi">Rp7.000</span><span class="text-sm font-bold">03
                                / 03</span></div>
                    </article>
                </div>

                <div class="mt-10 rounded-4xl bg-vermillion p-7 text-washi md:p-10">
                    <div class="max-w-2xl">
                        <p class="text-sm font-black uppercase tracking-[0.16em] text-[#f6cf40]">Lebih hemat, lebih
                            ramai</p>
                        <h3 class="mt-2 text-3xl font-black tracking-[-0.04em]">Paket bundle favorit.</h3>
                        <p class="mt-3 leading-7 text-washi/80">Dua atau tiga rasa sekaligus untuk menemani kelas,
                            kantor, atau kumpul santai.</p>
                    </div>
                    <div class="mt-7 grid gap-4 md:grid-cols-3">
                        <a href="https://wa.me/6282225139255?text=Halo%20Onigiri%20Lin%2C%20saya%20ingin%20pesan%20bundle%20Chicken%20Mayo%20%2B%20Salted%20Chicken."
                            target="_blank" rel="noopener"
                            class="group rounded-2xl border border-washi/30 bg-washi/10 p-5 transition hover:-translate-y-1 hover:bg-washi hover:text-nori">
                            <p
                                class="text-xs font-black uppercase tracking-[0.14em] text-[#f6cf40] group-hover:text-vermillion">
                                Paket duo</p>
                            <p class="mt-3 text-lg font-black leading-tight">Chicken Mayo<br>+ Salted Chicken</p>
                            <p class="mt-5 text-2xl font-black text-[#f6cf40] group-hover:text-vermillion">Rp14.000</p>
                        </a>
                        <a href="https://wa.me/6282225139255?text=Halo%20Onigiri%20Lin%2C%20saya%20ingin%20pesan%20bundle%20Chicken%20Mayo%20%2B%20Creamy%20Egg."
                            target="_blank" rel="noopener"
                            class="group rounded-2xl border border-washi/30 bg-washi/10 p-5 transition hover:-translate-y-1 hover:bg-washi hover:text-nori">
                            <p
                                class="text-xs font-black uppercase tracking-[0.14em] text-[#f6cf40] group-hover:text-vermillion">
                                Paket creamy</p>
                            <p class="mt-3 text-lg font-black leading-tight">Chicken Mayo<br>+ Creamy Egg</p>
                            <p class="mt-5 text-2xl font-black text-[#f6cf40] group-hover:text-vermillion">Rp13.000</p>
                        </a>
                        <a href="https://wa.me/6282225139255?text=Halo%20Onigiri%20Lin%2C%20saya%20ingin%20pesan%20bundle%20All%20Variant%20%283%20rasa%29."
                            target="_blank" rel="noopener"
                            class="group rounded-2xl border-2 border-[#f6cf40] bg-[#f6cf40] p-5 text-nori shadow-[4px_4px_0_#17251e] transition hover:-translate-y-1 hover:bg-washi">
                            <p class="text-xs font-black uppercase tracking-[0.14em] text-vermillion">Paket lengkap</p>
                            <p class="mt-3 text-lg font-black leading-tight">All Variant<br><span
                                    class="text-sm font-bold">include 3 rasa</span></p>
                            <p class="mt-5 text-2xl font-black text-vermillion">Rp20.000</p>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section id="cerita" class="relative bg-nori px-6 py-22 text-washi sm:py-28 lg:px-10">
            <div class="mx-auto grid max-w-7xl gap-12 lg:grid-cols-2 lg:items-center">
                <div class="relative order-2 lg:order-1">
                    <div class="absolute -left-4 -top-4 h-full w-full rounded-[2.5rem] border-2 border-[#f6cf40]"></div>
                    <img src="{{ asset('images/menu-onigiri.jpg') }}" alt="Pilihan rasa Onigiri Lin"
                        class="relative aspect-4/5 w-full rounded-[2.5rem] object-cover object-top shadow-[10px_10px_0_#c93227]">
                </div>
                <div class="order-1 lg:order-2">
                    <p class="text-sm font-black uppercase tracking-[0.2em] text-[#f6cf40]">Dari Jogja, untuk Jogja</p>
                    <h2 class="mt-4 text-4xl font-black leading-tight tracking-[-0.045em] sm:text-5xl">Makanan kecil
                        untuk momen yang besar.</h2>
                    <p class="mt-6 max-w-lg leading-8 text-washi/75">Kami percaya makanan yang dibuat dengan perhatian
                        terasa berbeda. Karena itu, setiap onigiri disiapkan dalam jumlah terbatas agar tetap fresh
                        ketika sampai ke tanganmu.</p>
                    <dl class="mt-9 grid grid-cols-2 gap-4">
                        <div class="rounded-2xl border border-washi/20 p-4">
                            <dt class="text-xs font-bold uppercase tracking-wider text-washi/55">Lokasi</dt>
                            <dd class="mt-1 text-lg font-black">Yogyakarta</dd>
                        </div>
                        <div class="rounded-2xl border border-washi/20 p-4">
                            <dt class="text-xs font-bold uppercase tracking-wider text-washi/55">Pemesanan</dt>
                            <dd class="mt-1 text-lg font-black">via WhatsApp</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </section>

        <section class="bg-washi px-6 py-20 text-center lg:px-10">
            <p class="font-serif text-xl font-bold tracking-[0.25em] text-vermillion">いただきます</p>
            <h2 class="mx-auto mt-3 max-w-2xl text-4xl font-black tracking-tighter sm:text-6xl">Sudah tahu mau rasa
                yang mana?</h2>
            <p class="mx-auto mt-5 max-w-lg leading-7 text-nori/70">Pesan sekarang, beri tahu pilihan rasa dan jumlah
                onigiri yang kamu inginkan.</p>
            <a href="https://wa.me/6282225139255?text=Halo%20Onigiri%20Lin%2C%20saya%20ingin%20pesan%20onigiri."
                target="_blank" rel="noopener"
                class="mt-9 inline-flex items-center gap-3 rounded-full bg-vermillion px-7 py-4 font-black text-washi shadow-[5px_5px_0_#17251e] transition hover:-translate-y-1">Pesan
                via WhatsApp <span aria-hidden="true">↗</span></a>
        </section>

        <footer class="border-t border-nori/15 bg-washi px-6 py-8 lg:px-10">
            <div
                class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 text-center text-sm text-nori/65 sm:flex-row sm:text-left">
                <p><span class="font-brand text-xl font-bold text-nori">onigirilin</span> · Full nori, full tasty.</p><a
                    href="tel:+6282225139255" class="font-bold text-vermillion hover:underline">0822-2513-9255</a>
            </div>
        </footer>
    </main>
</body>

</html>