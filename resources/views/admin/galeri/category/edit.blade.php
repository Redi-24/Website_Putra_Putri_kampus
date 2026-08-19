@extends('admin.layouts.app')

@section('content')

<div class="max-w-2xl mx-auto">

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-purple-900">
            Edit Kategori Galeri
        </h1>
        <p class="text-gray-500 text-sm mt-1">
            Ubah nama kategori galeri yang sudah ada.
        </p>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

        <form action="{{ route('admin.galeri.categori.update', $category->id) }}"
              method="post">

            @csrf
            @method('PUT')

            {{-- Kategori --}}
            <div class="mb-6">
                <label for="name"
                       class="block text-sm font-semibold text-gray-700 mb-2">
                    Kategori
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ $category->name }}"
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-300
                           focus:outline-none focus:ring-2 focus:ring-purple-500
                           focus:border-purple-500 transition"
                    placeholder="Masukkan nama kategori"
                >

                @error('name')
                    <p class="text-red-500 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Button --}}
            <div class="flex items-center justify-end gap-3">

                <a href="{{ route('admin.galeri.category.create') }}"
                   class="px-5 py-2.5 rounded-lg border border-gray-300
                          text-gray-700 font-medium
                          hover:bg-gray-100 transition">
                    Batal
                </a>

                <x-button>
                    Simpan
                </x-button>

            </div>

        </form>

    </div>

</div>

@endsection