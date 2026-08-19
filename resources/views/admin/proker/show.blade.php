@extends('admin.layouts.app')
@section('content')
    <div>

        <div>
            <h1>{{ $proker->title }}</h1>
        </div>

        <div>
            <p>{{ $proker->description }}</p>
        </div>

        <div>
            
        </div>

    </div>

    <div>
        <div>
            <a href="{{ route('admin.proker.edit', $proker->id) }}">
                edit
            </a>
        </div>
        <div>
            <form action="{{ route('admin.proker.destroy', $proker->id) }}" method="POST">
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-md">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
        </div>
    </div>

@endsection