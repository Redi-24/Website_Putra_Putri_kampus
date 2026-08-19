<aside
    class="fixed top-16 left-0 z-50 w-64 bg-purple-900 text-white
           transform -translate-x-full transition-transform duration-300
            lg:translate-x-0 lg:flex lg:flex-col h-[calc(100vh-4rem)]"
    :class="{ 'translate-x-0': sidebarOpen  }">

    <!-- Logo -->
    <div class="border-b border-purple-700 p-6">

        <div class="flex items-center gap-3">
            <img src="{{ asset('storage/layouts/logo.png') }}"
             class="w-16 bg-black rounded-full">

        <div>
            <h1 class="text-2xl font-bold">
                PPK
            </h1>

            <p class="text-sm text-purple-300">
                Putra Putri Kampus
            </p>
        </div>
    </div>

    </div>

    <!-- Menu -->
    <nav class="flex-1 space-y-2 p-4    ">

        <a href="{{ route('admin.dashboard') }}"
            class="block rounded-lg px-4 py-3 transition hover:bg-purple-700">
            <i class="bi bi-house-fill"></i> Dashboard
        </a>

        <a href="{{ route('admin.about.index') }}"
            class="block rounded-lg px-4 py-3 transition hover:bg-purple-700">
            <i class="bi bi-newspaper"></i> About
        </a>

        <a href="{{ route('admin.berita.index') }}"
            class="block rounded-lg px-4 py-3 transition hover:bg-purple-700">
            <i class="bi bi-newspaper"></i> Berita
        </a>

        <a href="{{ route('admin.proker.index') }}"
            class="block rounded-lg px-4 py-3 transition hover:bg-purple-700">
            📅 Program Kerja
        </a>

        <a href="{{ route('admin.galeri.index') }}"
            class="block rounded-lg px-4 py-3 transition hover:bg-purple-700">
            <i class="bi bi-images"></i> Galeri
        </a>

        <a href="#"
            class="block rounded-lg px-4 py-3 transition hover:bg-purple-700">
            🏛️ Struktur
        </a>

        <a href="#"
            class="block rounded-lg px-4 py-3 transition hover:bg-purple-700">
            📂 Arsip
        </a>

    </nav>

</aside>