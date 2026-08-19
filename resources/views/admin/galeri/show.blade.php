@extends('admin.layouts.app')

@section('content')

<div class="max-w-7xl mx-auto">

    {{-- Header --}}
    <div class="flex justify-between items-center mb-6">

        <div>
            <h1 class="text-2xl font-bold">
                {{ $galeri->title }}
            </h1>

            <p class="text-gray-500">
                {{ $galeri->description }}
            </p>
        </div>

        <div class="flex justify-end items-center gap-3">
            <div>
                <a 
                    class=" bg-purple-900 hover:bg-purple-700 p-2 rounded-md text-white my-4 center" 
                    href="http://">
                    Tambah
                </a>
            </div>

            <div>
                <a
                    href="{{ route('admin.galeri.index') }}"
                    class=" bg-purple-900 hover:bg-purple-700 p-2 rounded-md text-white my-4 center">
                    Kembali
                </a>
            </div>
        </div>

    </div>

    {{-- Cover Album --}}
    <div class="bg-white rounded-xl shadow-lg p-6">

        @if($galeri->cover_image)

            <img
                src="{{ asset('storage/' . $galeri->cover_image) }}"
                class="w-full max-h-96 object-cover rounded-lg"
                alt="{{ $galeri->title }}"
            >

        @endif

        {{-- Foto-foto album nanti di sini --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mt-6">

            {{-- Nanti foto album kita tampilkan di sini --}}

        </div>

    </div>

</div>

@endsection