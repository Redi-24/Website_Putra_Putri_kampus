@extends('admin.layouts.app')
@section('content')
<div class="max-w-3xl mx-auto">

    <form action="{{ route('admin.about.update') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')


        <div class="bg-white rounded-xl shadow-lg p-8 space-y-5">

            <div>
                <label>Video Profil</label>

                <input
                    type="file"
                    name="video"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-600"
                    accept="video/mp4,video/webm">
            </div>

            <div>
                <label for="title">Judul</label>

                <input 
                type="text"
                name="title"
                placeholder="Masukan Judul"
                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-600">
            </div>

            <div>
                <label for="Banner">Banner</label>

                <input 
                type="text"
                name="banner"
                placeholder="Banner"
                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-600">
            </div>

            <div>
                <label for="description">Deskripsi</label>

                <input 
                type="text"
                name="description"
                placeholder="Masukan Deskripsi"
                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-600">
            </div>

            <div>
                <label for="vision">Visi</label>

                <input 
                type="text"
                name="vision"
                placeholder="Masukan Visi"
                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-600">
            </div>

            <div>
                <label for="mission"
                >Misi</label>

                <input 
                type="text"
                name="mission"
                placeholder="Masukan Misi"
                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-600">
            </div>

            <div class="flex justify-end gap-4">

                <x-button type="submit">
                    Simpan  
                </x-button>

                    <a href="{{ route('admin.about.index') }}"class="bg-purple-900 hover:bg-purple-700 p-2 rounded-md text-white my-4 center">Batal</a>

            </div>

        </div>
    
    </form>

</div>    
@endsection