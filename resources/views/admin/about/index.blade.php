@extends('admin.layouts.app')
@section('content')
    
    @if(!$about) 

        <a href={{ route('admin.about.edit') }}>Tambah About</a>
    @else
        <div class="max-w-5xl mx-auto bg-white rounded-xl shadow-lg p-8 space-y-5 overflow-x-auto">

            <div class="flex justify-center">
                <video
                    controls
                    autoplay
                    loop
                    playsinline
                    class="w-full max-w-3xl rounded-lg mb-10">
                    <source src="{{ asset('storage/' . $about->video) }}" type="video/mp4">
                </video>
            </div>

            <a class="bg-purple-900 hover:bg-purple-700 p-2 rounded-md text-white my-4 center" href="{{ route('admin.about.edit') }}">Edit</a>

            
            <h1 class="text-2xl font-bold">{{ $about->title }}</h1>
            <h2  class="font-semibold mt-4">BANNER</h2>
                <p>{{ $about->banner }}</p>

                <p>{{ $about->description }}</p>

            <h2 class="font-semibold mt-4">VISI</h2>
                <p>{{ $about->vision }}</p>

            <h2 class="font-semibold mt-4">MISI</h2>
                <p>{{ $about->mission }}</p>
           
        </div>
    @endif
@endsection