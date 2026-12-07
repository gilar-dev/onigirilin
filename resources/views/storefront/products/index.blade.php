@extends('layouts.app')
@props(['products' => collect()])

@section('title', 'Varian onigiri | Onigirilin')
@section('body-class', 'dashboard-washi')
@section('og_url', route('products.index'))
@section('content')
    <x-catalog.page title="Varian onigiri" :items="$products"
        description="Pilih isian favoritmu dan pesan langsung lewat WhatsApp."
        empty-message="Belum ada varian yang tersedia untuk dipesan.">
        <x-home.products :products="$products" />
    </x-catalog.page>
@endsection