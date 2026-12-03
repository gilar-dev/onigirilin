@extends('layouts.admin')
@section('content')
    <h1 class="text-3xl font-black">Moderasi ulasan</h1>
    <form method="POST" action="{{ route('admin.review-invitations.store') }}"
        class="my-6 space-y-3 rounded-2xl border border-nori bg-white p-5">
        @csrf
        <p class="text-sm">Buat satu tautan untuk setiap pelanggan. Tautan tetap aktif sampai satu ulasan berhasil dikirim.
        </p>
        <button class="rounded-xl bg-nori px-4 py-2 text-washi">Buat tautan ulasan</button>
        @if (session('invitation_url'))
            <label class="block">Salin tautan ini untuk pelanggan
                <input readonly class="product-form-input select-all" value="{{ session('invitation_url') }}">
            </label>
        @endif
    </form>
    <div class="mt-6 space-y-4">@forelse($reviews as $review)
        <form method="POST" action="{{ route('admin.reviews.update', $review) }}"
            class="rounded-2xl border-2 border-nori bg-white p-5">@csrf @method('PATCH')
            <p class="font-black">{{ $review->display_name }} · {{ $review->rating }}/5</p>
            <p class="mt-2">{{ $review->comment }}</p>
            <div class="mt-4 flex gap-3"><select name="status"
                    class="rounded border p-2">@foreach(['pending' => 'Menunggu', 'approved' => 'Setujui', 'rejected' => 'Tolak'] as $value => $label)
                    <option value="{{ $value }}" @selected($review->status === $value)>{{ $label }}</option>@endforeach
                </select><label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1"
                        @checked($review->is_featured)> Unggulan</label><button
                    class="rounded bg-nori px-3 py-2 text-washi">Simpan</button></div>
    </form>@empty<p>Belum ada ulasan.</p>@endforelse
</div>@endsection