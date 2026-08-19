@extends('admin.layouts.app')
@section('content')

<div>

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold">
            Galeri Putra Putri Kampus
        </h1>
    </div>


    {{-- Tombol --}}
    <div class="flex flex-wrap items-center gap-2 mb-6 md:justify-end">

        <a 
            class="bg-purple-900 hover:bg-purple-700 p-2 rounded-md text-white"
            href="{{ route('admin.galeri.album') }}">
            Tambah Album
        </a>

        <a 
            class="bg-purple-900 hover:bg-purple-700 p-2 rounded-md text-white"
            href="{{ route('admin.galeri.category.create') }}">
            Kelola Kategori
        </a>

    </div>


    {{-- Filter Kategori --}}
    <div class="mb-6">

        <form method="GET" action="{{ route('admin.galeri.index') }}">

            <select 
                name="category_id"
                onchange="this.form.submit()"
                class="border rounded-md">

                <option value="">
                    Semua Kategori
                </option>

                @foreach($categories as $category)

                    <option 
                        value="{{ $category->id }}"
                        {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        
                        {{ $category->name }}

                    </option>

                @endforeach

            </select>

        </form>

    </div>


    {{-- Album --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">


        @forelse($galeris as $galeri)

        <div class="bg-white rounded-xl shadow overflow-hidden">

            {{-- Cover --}}
            <img 
                src="{{ asset('storage/'.$galeri->cover_image) }}"
                class="w-full h-40 object-cover">


            {{-- Content --}}
            <div class="p-4">

                <h3 class="text-lg font-semibold">
                    {{ $galeri->title }}
                </h3>


                <p class="text-sm mt-2">
                    Kategori:
                    {{ $galeri->category->name }}
                </p>


                <div class="mt-4">

                    <a 
                        href="{{ route('admin.galeri.show', $galeri->id) }}"
                        class=" bg-purple-900 hover:bg-purple-700 p-2 rounded-md text-white my-4 center">
                        Lihat Album
                    </a>

                </div>

            </div>

        </div>


        @empty

        <div class="text-gray-500">
            Belum ada album.
        </div>

        @endforelse


    </div>


</div>

@endsection