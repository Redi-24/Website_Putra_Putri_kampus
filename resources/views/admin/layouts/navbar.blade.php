<header 
    class="fixed top-0 left-0 right-0 z-50 h-16 bg-white shadow">
    
    <div class="flex justify-between items-center px-6 py-4">

        <button 
            @click="sidebarOpen = !sidebarOpen"
            class="lg:hidden text-2xl"
        >
            <i class="bi bi-list"></i>
        </button>

        @php
            $title = [
                'admin.dashboard' => 'Dashboard',
                'admin.about.index' => 'About',
                'admin.berita.index' => 'Berita',
                'admin.proker.index' => 'Program Kerja',
                'admin.galeri.index' => 'Galeri',
                'admin.struktur.index' => 'Struktur',
                'admin.arsip.index' => 'Arsip',
            ];
        @endphp


<h1 class="text-xl font-semibold">
    {{ $title[Route::currentRouteName()] ?? 'Admin' }}
</h1>


        <div class="relative">

            <!-- Nama admin tetap muncul -->
            <button 
                @click="profileOpen = !profileOpen"
                class="flex items-center gap-2"
            >
                <i class="bi bi-person-fill"></i>
                {{ Auth::user()->name }}
            </button>


            <!-- Dropdown logout -->
            <div
                x-show="profileOpen"
                @click.outside="profileOpen = false"
                x-transition
                class="absolute right-0 mt-2 bg-white shadow-lg rounded-md p-3"
            >

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button 
                        type="submit"
                        class="text-red-600"
                    >
                        Logout
                    </button>

                </form>

            </div>

        </div>

    </div>

</header>