@props(['review'])

<figure
    class="flex min-w-0 flex-col rounded-2xl border-t-4 border-yogya bg-[#fffbf2] p-5 text-nori shadow-sm wrap-anywhere sm:p-6">
    <p class="mb-3 text-vermillion">
        <span class="sr-only">Penilaian {{ $review->rating }} dari 5 bintang</span>
        <span aria-hidden="true"
            class="tracking-widest">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
    </p>
    <blockquote class="grow whitespace-pre-line leading-relaxed">{{ $review->comment }}</blockquote>
    <figcaption class="mt-5 text-sm font-bold">— {{ $review->display_name }}</figcaption>
    <span
        class="mt-1 text-sm font-medium"><i>{{ str_replace('-', '/', explode(' ', $review->created_at)[0]) }}</i></span>
</figure>
