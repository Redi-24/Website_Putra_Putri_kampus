@extends('admin.layouts.app')
@section('content')

    <div class="flex flex-wrap items-center mb-6 gap-2 md:justify-end">
        <form class="flex flex-col gap-2 md:flex-row md:items-center" action="{{ route('admin.berita.index') }}" method="get">
            <select class="rounded-md" name="status">
                <option value="semua" {{ request('status') == 'semua' ? 'selected' : '' }}>
                    Semua
                </option>

                <option value="publish" {{ request('status') == 'publish' ? 'selected' : '' }}>
                    Publish
                </option>

                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>
                    Draft
                </option>
            </select>

                <input  
                type="date" 
                name="tanggal"
                class="rounded-md"
                value="{{ request('tanggal') }}"> 

                <button class="bg-purple-900 hover:bg-purple-700 p-2 rounded-md text-white center"  type="submit">
                    Filter
                </button>

                <a class="bg-gray-500 text-white rounded-md p-2 " href="{{ route('admin.berita.index') }}">Reset</a>            
                <a class="bg-purple-900 hover:bg-purple-700 p-2 rounded-md text-white my-6 center" href={{ route('admin.berita.create') }}>Tambah</a>
            </form>
    </div>

    <div class="relative max-w-5xl mx-auto">

    <!-- Ornamen -->
    <img src="{{ asset('storage/berita/ornamen tengah.png') }}"
         class="absolute -top-20 left-1/2 -translate-x-1/2 w-[300px] h-[200px] opacity-70 pointer-events-none z-10">

    <!-- Card -->
    <div class="bg-white rounded-xl shadow-lg p-8 pt-16 space-y-5 overflow-x-auto">

        <div class="flex justify-end gap-4 ">
            <div class="bg-green-500 text-white px-2 py-1 rounded">
                Publish: {{ $berita_publish }}
            </div>
            <div class="bg-yellow-500 text-white px-2 py-1 rounded">
                Draft:{{ $berita_draft }}
            </div>

        </div>
        <div class="w-full overflow-x-auto">
            <table class=" w-full border border-gray-300">
                <thead>
                    <tr>
                        <th class="border px-4 py-2">JUDUL</th>
                        <th class="border px-4 py-2">THUBNAIL</th>
                        <th class="border px-4 py-2">ISI BERITA</th>
                        <th class="border px-4 py-2">STATUS</th>
                        <th class="border px-4 py-2">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($beritas as $berita)
                        <tr class="text-center">
                            <td class="border px-4 py-2">{{ $berita->title }}</td>
                            <td class="border px-4 py-2">
                                @if($berita->thumbnail)
                                    <img class="w-32" src="{{ asset('storage/' . $berita->thumbnail) }}" alt="{{ $berita->title }}">
                                @endif
                            </td>
                            <td class="border px-4 py-2">{{ $berita->content }}</td>
                            <td class="border px-4 py-2">
                                @if ($berita->status == 'publish')
                                    <span class="bg-green-500 text-white px-2 py-1 rounded">
                                        Publish
                                    </span>
                                @else
                                    <span class="bg-yellow-500 text-white px-2 py-1 rounded">
                                        Draft
                                    </span>
                                @endif
                            </td>

                            <td class="border px-4 py-2">
                                <div class="flex justify-center items-center gap-2">

                                    <a href="{{ route('admin.berita.edit', $berita->id) }}"
                                    class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-2 rounded-md">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form id="delete-form-{{ $berita->id }}"
                                        action="{{ route('admin.berita.destroy', $berita->id) }}"
                                        method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="button"
                                            onclick="confirmDelete({{ $berita->id }})"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-md">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="border px-4 py-8 text-center text-gray-500">
                                <i class="bi bi-inbox text-3xl block mb-2"></i>
                                Tidak ada data yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>  
    </div>
    @push('scripts')
<script>
function confirmDelete(id) {
    Swal.fire({
        title: 'Yakin?',
        text: 'Data yang dihapus tidak dapat dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + id).submit();
        }
    });
}
</script>
@endpush
@endsection