@extends('layouts.admin')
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
                        onclick="return copyToClipboard(this)">Salin</button>
                </div>
            </label>
        @endif
    </form>
    @php
        $statuses = [
            'all' => ['Semua', 'fa-layer-group', 'text-nori'],
            'pending' => ['Menunggu', 'fa-clock', 'text-amber-800 bg-amber-100'],
            'approved' => ['Disetujui', 'fa-circle-check', 'text-emerald-800 bg-emerald-100'],
            'rejected' => ['Ditolak', 'fa-circle-xmark', 'text-red-800 bg-red-100'],
        ];
    @endphp
    <nav aria-label="Filter status ulasan"
        class="grid grid-cols-2 gap-2 rounded-2xl border-2 border-nori bg-[#fffbf2] p-2 shadow-[3px_3px_0_var(--color-nori)] sm:grid-cols-4">
        @foreach ($statuses as $status => [$label, $icon])
            <a href="{{ route('admin.reviews.index', ['status' => $status]) }}"
                @if ($filter === $status) aria-current="page" @endif
                @class([
                    'dashboard-action flex min-h-12 items-center justify-center gap-2 rounded-xl px-2 text-sm font-bold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-vermillion sm:text-base',
                    'bg-nori text-washi shadow-sm' => $filter === $status,
                    'text-nori hover:bg-washi hover:text-vermillion active:bg-[#f6cf40]' => $filter !== $status,
                ])>
                <i aria-hidden="true" @class(['fa-solid', $icon, 'text-[#f6cf40]' => $filter === $status])></i>
                {{ $label }}
            </a>
        @endforeach
    </nav>
    <div class="mt-7 mb-4 flex items-center gap-3">
        <h2 class="text-xl font-black">{{ $filter === 'all' ? 'Semua ulasan' : $statuses[(string) $filter][0] }}</h2>
        <span class="rounded-full bg-[#f6cf40] px-3 py-1 text-sm font-bold tabular-nums">
            {{ number_format($reviews->total(), 0, ',', '.') }} ulasan
        </span>
    </div>
    <div class="space-y-4">
        @forelse($reviews as $review)
            <article class="rounded-2xl border-2 border-nori bg-white p-5 dashboard-stat">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="font-black wrap-anywhere">{{ $review->display_name }} · {{ $review->rating }}/5</p>
                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold {{ $statuses[$review->status][2] }}">
                        <i aria-hidden="true" class="fa-solid {{ $statuses[$review->status][1] }}"></i>
                        {{ $statuses[$review->status][0] }}
                    </span>
                </div>
                <i class="mt-1 text-sm font-medium">{{ str_replace('-', '/', explode(' ', $review->created_at)[0]) }}</i>
                <p class="mt-2 wrap-anywhere">{{ $review->comment }}</p>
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
            <div class="dashboard-stat p-8 text-center">
                @if ($filter === 'all')
                    <p class="font-bold">Belum ada ulasan.</p>
                @else
                    <p class="font-bold">Tidak ada ulasan dengan status “{{ $statuses[$filter][0] }}”.</p>
                    <a class="review-link mt-4 text-vermillion" href="{{ route('admin.reviews.index') }}">Lihat semua ulasan</a>
                @endif
            </div>
        @endforelse
    </div>
    <div class="mt-5">{{ $reviews->appends(['status' => $filter])->links() }}</div>
@endsection
