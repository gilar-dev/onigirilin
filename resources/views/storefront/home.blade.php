@extends('layouts.app')

@section('body-class', 'dashboard-washi')
@section('content')
    <x-home.navigation :is-admin="$isAdmin" />

    <main class="overflow-hidden">
        <x-home.hero />
        <x-home.highlights />

        <x-home.catalog>
            <x-home.products :products="$products" />
            <x-home.reviews :reviews="$reviews" :has-more="$hasMoreReviews" />
            {{-- Once the admin manages bundles, an empty selection must also hide the original offers. --}}
            @if ($hasManagedBundles)
                <x-home.bundle-catalog :bundles="$bundles" />
            @else
                {{-- Use default bundle templates --}}
                <x-home.bundles />
            @endif
        </x-home.catalog>

        <x-home.story />
        <x-home.order-cta />
        <x-home.footer />
    </main>
@endsection