@extends('admin.layouts.app')

@section('content')

<h1 class="text-2xl font-semibold max-w-3xl mx-auto">
    Tambah Program Kerja
</h1>

<form action="{{ route('admin.proker.store') }}" method="POST">
    @csrf

    <div class="bg-white rounded-xl shadow-lg p-8 space-y-5 max-w-3xl mx-auto">

        <div>
            <label for="title">Judul</label>

            <input
                type="text"
                name="title"
                value="{{ old('title') }}"
                placeholder="Masukkan judul"
                class="w-full rounded-lg border border-gray-300 px-4 py-2
                focus:outline-none focus:ring-2 focus:ring-purple-600">
        </div>

        <div>
            <label for="description">Deskripsi</label>

            <textarea
                name="description"
                placeholder="Masukkan deskripsi"
                class="w-full rounded-lg border border-gray-300 px-4 py-2
                focus:outline-none focus:ring-2 focus:ring-purple-600">{{ old('description') }}</textarea>
        </div>

        <div>
            <label for="category_id">Kategori Galeri</label>

            <select name="category_id" id="category_id">
                <option value="">-- Pilih Kategori --</option>

                @foreach ($category as $item)
                    <option value="{{ $item->id }}">
                        {{ $item->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex justify-end gap-4">
            <x-button>
                Simpan
            </x-button>

            <a class=" 
            bg-purple-900 
            hover:bg-purple-700
            p-2
            rounded-md
            text-white
            my-4
            center" 
            href="{{ route('admin.proker.index') }}">
                Batal
            </a>
        </div>

    </div>
</form>

@endsection