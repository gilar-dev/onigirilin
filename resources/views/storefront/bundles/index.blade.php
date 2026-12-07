@extends('layouts.app')
@props(['bundles' => collect()])

@section('title', 'Paket bundle | Onigirilin')
@section('body-class', 'dashboard-washi')
@section('og_url', route('bundles.index'))
@section('content')
    <x-catalog.page title="Paket bundle" :items="$bundles"
        description="Nikmati beberapa rasa dalam satu paket. Pilih paket untuk memesan lewat WhatsApp."
        empty-message="Belum ada paket bundle yang tersedia untuk dipesan.">
        <x-catalog.bundle-list :bundles="$bundles" />
    </x-catalog.page>
@endsection
