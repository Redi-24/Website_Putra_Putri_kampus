@extends('admin.layouts.app')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="mb-6">
        <h1 class="text-2xl font-semibold">
            Buat Album Baru Putra Putri Kampus
        </h1>
    </div>

    <form
        action="{{ route('admin.album.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="bg-white rounded-xl shadow-lg p-8 space-y-6"
    >
        @csrf

        {{-- Judul Album --}}
        <div>
            <label
                for="title"
                class="block text-sm font-medium text-gray-700 mb-2"
            >
                Judul Album
            </label>

            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title') }}"
                placeholder="Masukkan Judul Album"
                class="w-full rounded-lg border border-gray-300
                       px-4 py-2.5
                       focus:outline-none focus:ring-2
                       focus:ring-purple-600"
            >
        </div>


        {{-- Kategori --}}
        <div>
            <label
                for="category_id"
                class="block text-sm font-medium text-gray-700 mb-2"
            >
                Kategori
            </label>

            <select
                id="category_id"
                name="category_id"
                class="w-full rounded-lg border border-gray-300
                       px-4 py-2.5 bg-white
                       focus:outline-none focus:ring-2
                       focus:ring-purple-600"
            >
                <option value="">
                    Pilih Kategori
                </option>

                @foreach($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        {{ old('category_id') == $category->id ? 'selected' : '' }}
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>


        {{-- Cover Album --}}
        <div>
            <label
                for="cover_image"
                class="block text-sm font-medium text-gray-700 mb-2"
            >
                Cover Album
            </label>

            <input
                type="file"
                id="cover_image"
                name="cover_image"
                accept="image/*"
                class="w-full rounded-lg border border-gray-300
                       px-4 py-2.5 bg-white
                       file:mr-4 file:rounded-md file:border-0
                       file:bg-purple-900 file:px-4 file:py-2
                       file:text-white
                       hover:file:bg-purple-700"
            >
        </div>


        {{-- Deskripsi --}}
        <div>
            <label
                for="description"
                class="block text-sm font-medium text-gray-700 mb-2"
            >
                Deskripsi
            </label>

            <textarea
                id="description"
                name="description"
                rows="4"
                placeholder="Buat Deskripsi Album"
                class="w-full rounded-lg border border-gray-300
                       px-4 py-2.5 resize-none
                       focus:outline-none focus:ring-2
                       focus:ring-purple-600"
            >{{ old('description') }}</textarea>
        </div>


        {{-- Tombol --}}
        <div class="flex justify-end items-center gap-4">

            <div>
                <x-button>
                    Simpan
                </x-button>
            </div>

            <div>
                <a
                    class="bg-purple-900 hover:bg-purple-700 p-2
                           rounded-md text-white my-4"
                    href="{{ route('admin.galeri.index') }}"
                >
                    Kembali
                </a>
            </div>

        </div>

    </form>

</div>

@endsection