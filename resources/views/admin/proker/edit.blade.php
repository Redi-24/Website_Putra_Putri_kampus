@extends('admin.layouts.app')
@section('content')
    
    <h1>Edit Program Kerja</h1>

    <form action="{{ route('admin.proker.update', $proker->id) }}" method="POST">
    @csrf
    @method('PUT')
        <input type="text" name="title" value="{{ $proker->title }}">

        <textarea name="description">{{ $proker->description }}</textarea>      

        <x-button>  
            Simpan
        </x-button>
    </form>

@endsection