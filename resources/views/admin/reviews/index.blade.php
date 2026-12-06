@extends('layouts.admin')
@section('title', 'Ulasan · Onigirilin')
@section('body-class', 'dashboard-washi')
@section('content')
    <h1 class="text-3xl font-black">Moderasi ulasan</h1>
    <form method="POST" action="{{ route('admin.review-invitations.store') }}"
        class="my-6 space-y-3 rounded-2xl border border-nori bg-white p-5">
        @csrf
        <p class="text-sm">Buat satu tautan untuk setiap pelanggan. Tautan tetap aktif sampai satu ulasan berhasil dikirim.
        </p>
        <button type="submit" class="rounded-xl bg-nori px-4 py-2 text-washi">Buat tautan ulasan</button>
        @if (session('invitation_url'))
            <label class="w-full block">
                Salin tautan ini untuk pelanggan
                <div class="mt-1.5 flex items-center gap-2">
                    <input readonly id="invitation-url-input" class="product-form-input select-all max-w-[80%]"
                        value="{{ session('invitation_url') }}">
                    <button type="button"
                        class="w-full px-5 py-1 border rounded-sm hover:text-washi hover:bg-nori active:text-washi active:bg-nori"
                        onclick="copyToClipboard(this)">Salin</button>
                </div>
            </label>
        @endif
    </form>
    <div class="mt-6 space-y-4">
        @forelse($reviews as $review)
            <article class="rounded-2xl border-2 border-nori bg-white p-5 dashboard-stat">
                <p class="font-black">{{ $review->display_name }} · {{ $review->rating }}/5</p>
                <p class="mt-2">{{ $review->comment }}</p>
                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <form method="POST" action="{{ route('admin.reviews.update', $review) }}"
                        class="flex flex-wrap items-center gap-3">
                        @csrf
                        @method('PATCH')
                        <select name="status" aria-label="Status ulasan" class="rounded border p-2">
                            @foreach (['pending' => 'Menunggu', 'approved' => 'Setujui', 'rejected' => 'Tolak'] as $value => $label)
                                <option value="{{ $value }}" @selected($review->status === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="is_featured" value="1" @checked($review->is_featured)>
                            Unggulan
                        </label>
                        <button class="rounded bg-nori px-3 py-2 text-washi">Simpan</button>
                    </form>
                    <form method="POST" action="{{ route('admin.reviews.delete', $review) }}"
                        onsubmit="return confirm('Hapus ulasan ini secara permanen?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" aria-label="Hapus ulasan dari {{ $review->display_name }}"
                            class="rounded border border-red-700 px-3 py-2 text-red-700 transition-colors hover:bg-red-700 hover:text-white active:bg-red-900">
                            Hapus ulasan
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <p>Belum ada ulasan.</p>
        @endforelse
    </div>
    <div class="mt-5">{{ $reviews->links() }}</div>
@endsection