@extends('admin.layouts.app')
@section('content')
    
    <div>
        <h1 class="text-2xl font-semibold">
            Buat Album Baru Putra Putri Kampus
        </h1>

        <form 
        action="{{ route('admin.galeri.category.store') }}" 
        method="post"
        enctype="multipart/form-data">
        @csrf 
        
        
            <div class="w-96 mx-auto bg-white rounded-xl shadow-lg p-8 space-y-5 overflow-x-auto m-10">

                <div>
                    <label>
                        Tambah Kategori
                    </label>

                    <input 
                    type="text"
                    name="name"
                    placeholder="Masukan Kategori">
                </div>

                <div class="flex justify-end items-center gap-3">
                    <div>
                        <x-button>
                            Simpan
                        </x-button>
                    </div>
                    <div >
                        <a class=" bg-purple-900 hover:bg-purple-700 p-2 rounded-md text-white my-4 center" 
                        href="{{ route('admin.galeri.index') }}">Kembali</a>
                    </div>
                </div>
            </div>
        </form>

<div class="max-w-5xl mx-auto">

    <div class="bg-white rounded-xl shadow-lg p-6 overflow-x-auto">

        <table class="w-full border border-gray-300">

            <thead>
                <tr>
                    <th class="border px-4 py-3">
                        No
                    </th>

                    <th class="border px-4 py-3">
                        Kategori
                    </th>

                    <th class="border px-4 py-3">
                        Aksi
                    </th>
                </tr>
            </thead>

            <tbody>

                @forelse($categories as $category)

                    <tr>

                        <td class="border px-4 py-3 text-center">
                            {{ $loop->iteration }}
                        </td>

                        <td class="border px-4 py-3">
                            {{ $category->name }}
                        </td>

                        <td class="border px-4 py-3">

                            <div class="flex justify-center gap-3">

                               
                                <a href="{{ route('admin.galeri.category.edit', $category->id) }}"
                                   class="bg-yellow-400 hover:bg-yellow-500 px-3 py-2 rounded-md">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                
                                <form id="delete-form-{{ $category->id }}"
                                      action="{{ route('admin.galeri.category.destroy', $category->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="button"
                                        onclick="confirmDelete({{ $category->id }})"
                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-md">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="3"
                            class="border px-4 py-8 text-center text-gray-500">

                            Belum ada kategori.

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>


@push('scripts')

<script>
function confirmDelete(id) {

    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: 'Kategori yang dihapus tidak dapat dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {

        if (result.isConfirmed) {

            document
                .getElementById('delete-form-' + id)
                .submit();

        }

    });

}
</script>

@endpush


@endsection