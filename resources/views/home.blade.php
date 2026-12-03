@extends('layouts.app')

@section('content')
    <x-home.navigation :is-admin="$isAdmin" :has-reviews="$reviews->isNotEmpty()" />

    <main class="overflow-hidden">
        <x-home.hero />
        <x-home.highlights />

        <x-home.catalog>
            <x-products />
            <x-home.reviews :reviews="$reviews" :has-more="$hasMoreReviews" />
            <x-home.bundles />
        </x-home.catalog>

        <x-home.story />
        <x-home.order-cta />
        <x-home.footer />
    </main>
@endsection
