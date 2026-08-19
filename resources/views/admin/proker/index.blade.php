@extends('admin.layouts.app')

@section('content')

    <div class="mb-8">
        <div class="flex items-center justify-between mb-2">
            <h1 class="text-2xl font-semibold text-gray-800">
                Proker Putra Putri Kampus
            </h1>

            <a href="{{ route('admin.proker.create') }}"
                class="bg-purple-900 hover:bg-purple-700 text-white px-4 py-2 rounded-md transition">
                + Tambah Proker
            </a>
        </div>

        <p class="text-gray-500">
            Daftar program kerja Putra Putri Kampus.
        </p>
    </div>


    {{-- GRID PROKER --}}
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

        @foreach ($programkerja as $proker)

            <div class="bg-white border border-gray-200 rounded-xl shadow-md
                        overflow-hidden hover:shadow-lg transition flex flex-col">

                {{-- COVER --}}
                <div class="w-full aspect-[16/9] bg-gray-100 overflow-hidden">

                    @if ($proker->category && $proker->category->galeris->isNotEmpty())

                        @php
                            $galeri = $proker->category->galeris->first();
                        @endphp

                        <img
                            src="{{ asset('storage/' . $galeri->cover_image) }}"
                            alt="{{ $galeri->title }}"
                            class="w-full h-full object-cover"
                        >

                    @else

                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                            Belum ada cover image
                        </div>

                    @endif

                </div>


                {{-- CONTENT --}}
                <div class="p-4 flex flex-col flex-1">

                    {{-- JUDUL --}}
                    <h2 class="text-lg font-semibold text-gray-800 mb-2">
                        {{ $proker->title }}
                    </h2>


                    {{-- KATEGORI --}}
                    <div class="mb-3">
                        <span class="inline-block bg-purple-100 text-purple-800
                                     text-xs px-3 py-1 rounded-full">
                            {{ $proker->category?->name ?? 'Belum ada kategori' }}
                        </span>
                    </div>


                    {{-- DESKRIPSI --}}
                    <p class="text-gray-600 text-sm leading-relaxed line-clamp-3 mb-4">
                        {{ $proker->description }}
                    </p>


                    {{-- BUTTON --}}
                    <div class="mt-auto pt-3 border-t border-gray-100">

                        <a href="{{ route('admin.proker.show', $proker->id) }}"
                            class="inline-block bg-purple-900 hover:bg-purple-700
                                   text-white text-sm px-4 py-2 rounded-md transition">
                            Lihat Detail
                        </a>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

@endsection