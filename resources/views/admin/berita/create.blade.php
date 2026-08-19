@extends('admin.layouts.app')

@section('content')

<div class="max-w-3xl mx-auto">

    <h1 class="text-3xl font-bold text-purple-900 mb-6">
        Tambah Berita
    </h1>

    <form action="{{ route('admin.berita.store') }}" 
        method="POST"
        enctype="multipart/form-data">
        @csrf  
        

        <div class="bg-white rounded-xl shadow-lg p-8 space-y-5">

            <div>
                <label class="block mb-2 font-medium text-gray-700">
                    Judul
                </label>

                <input
                    type="text"
                    name="title"
                    placeholder="Masukkan judul berita"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-600">
            </div>

            <div>
                <label class="block mb-2 font-medium text-gray-700">
                    Thumbnail
                </label>

                <input
                    type="file"
                    name="thumbnail"
                    placeholder="Masukkan URL thumbnail"
                    accept="berita/*"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-600">
            </div>

            <div>
                <label class="block mb-2 font-medium text-gray-700">
                    Isi Berita
                </label>

                <textarea
                    name="content"
                    rows="6"
                    placeholder="Tulis isi berita..."
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-600"></textarea>
            </div>

            <div>
                <label class="block mb-2 font-medium text-gray-700">
                    Status
                </label>

                <select
                    name="status"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-600">

                    <option value="publish">Publish</option>
                    <option value="draft">Draft</option>

                </select>
            </div>

            <div class="flex justify-end gap-4">

                <x-button type="submit">
                    Simpan  
                </x-button>

                
                <x-button type="submit">
                    <a href="{{ route('admin.berita.index') }}">Batal</a>
                </x-button>

            </div>

        </div>

    </form>

</div>

@endsection