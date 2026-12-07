@props(['bundles'])
@if ($bundles->isNotEmpty())
    <section class="mt-10 rounded-4xl bg-vermillion p-7 text-washi md:p-10">
        <h3 class="font-brand text-4xl font-bold">Paket bundle favorit</h3>
        <x-catalog.bundle-list :bundles="$bundles" />
    </section>
@endif
