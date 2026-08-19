<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PPK Admin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-gray-100 relative overflow-x-hidden"
      x-data="{ sidebarOpen: false, profileOpen: false }">

    <div class="relative z-10">

        @include('admin.layouts.navbar')

        <div class="flex py-10">

            @include('admin.layouts.sidebar')

            <main class="flex-1 min-w-0 ml-0 lg:ml-64 min-h-screen p-4 md:p-6 lg:p-8">
                @yield('content')
            </main>

        </div>

        @include('admin.layouts.footer')

    </div>
    @stack('scripts')
</body>

</html>