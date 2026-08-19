@extends('admin.layouts.app')

@section('content')
    
    <div class="mb-6">
        <h1 class="text-2xl  font-semibold">
            👋 Selamat Datang, Admin {{ Auth::user()->name }}!!!
        </h1>
        <p class="text-gray-600">
            Kelola website Putra Putri Kampus melalui dashboard berikut.<br>
            terdapat {{ $jumlah_publish }} berita yang sudah dipublikasikan.
        </p>
    </div>

    <div class="grid gap-4 text-center grid-cols-2 lg:grid-cols-4">

    <x-stat-card
        title="Berita Publish"
        value="{{ $jumlah_publish }}"
    />

    <x-stat-card
        title="Berita Draft"
        value="{{ $berita_draft }}"
    />

    <x-stat-card
        title="Galeri"
        value="20"
    />


    <x-stat-card
        title="Arsip"
        value="40"
    />

    </div>

    <div class="max-w-5xl mx-auto bg-white rounded-xl shadow-lg p-8 space-y-5 overflow-x-auto m-10">

        <div>
    <h2 class="text-2xl font-semibold">
        Berita Terbaru
    </h2>

    @if($berita_baru)

        <div class="flex gap-4 border-b py-3">

            @if($berita_baru->thumbnail)
                <img
                    src="{{ asset('storage/' . $berita_baru->thumbnail) }}"
                    alt="{{ $berita_baru->title }}"
                    class="w-96 object-cover rounded-lg">
            @endif

            <div class="flex flex-col justify-between">
                <h3 class="font-semibold text-lg">
                    {{ $berita_baru->title }}
                </h3>

                {{ $berita_baru->content }}

                <p class="text-sm text-gray-500">
                    {{ $berita_baru->created_at->format('d M Y') }}
                </p>
            </div>

        </div>

    @else

        <p class="text-gray-500">
            Belum ada berita.

        </p>

    @endif
</div>

    </div>

    <div class="grid gap-4 grid-cols-2">
        <x-stat-card
        title="Grafik"
        value="///////////////////"
    />
        <x-stat-card
        title="Kalender"
        value="22-07-2026"
    />
    </div>
@endsection