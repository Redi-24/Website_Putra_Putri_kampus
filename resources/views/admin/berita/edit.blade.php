@extends('admin.layouts.app')
@section('content')
    
<div class="max-w-3xl mx-auto">

    <h1 class="text-3xl font-bold text-purple-900 mb-6">
        Edit Berita
    </h1>

    <form action="{{ route('admin.berita.update', $berita->id) }}" 
        method="POST"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="bg-white rounded-xl shadow-lg p-8 space-y-5">

            <div>
                <label class="block mb-2 font-medium text-gray-700">
                    Judul
                </label>

                <input
                    type="text"
                    name="title"
                    value="{{ $berita->title }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-600">
            </div>

            <div>
                <label class="block mb-2 font-medium text-gray-700">
                    Thumbnail
                </label>

                 @if($berita->thumbnail)
                    <img src="{{ asset('storage/' . $berita->thumbnail) }}"
                        class="w-48 rounded-lg mb-4">
                @endif

                <input
                    type="file"
                    name="thumbnail"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2">

                <p class="text-sm text-gray-500 mt-2">
                    Kosongkan jika tidak ingin mengganti thumbnail.
                </p>
            </div>

            <div>
                <label class="block mb-2 font-medium text-gray-700">
                    Isi Berita
                </label>

                <textarea
                    name="content"
                    rows="6"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-600">{{ $berita->content }}</textarea>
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