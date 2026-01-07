<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'InventoriApp') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800 font-inter min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between h-16 items-center">

            <div class="flex items-center space-x-4">
                {{-- LOGO / HOME LINK --}}
                <a href="{{ auth()->user()->role === 'admin' 
                    ? route('admin.dashboard') 
                    : route('user.dashboard') }}"
                class="text-xl font-semibold text-gray-700">
                    📦 Inventori
                </a>

                {{-- MENU BARANG --}}
                <a href="{{ route('items.index') }}"
                class="text-gray-600 hover:text-blue-600">
                    Barang
                </a>

                {{-- ADMIN MENU --}}
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.users.index') }}"
                    class="text-gray-600 hover:text-blue-600">
                        Manajemen User
                    </a>

                    <a href="{{ route('activity.logs') }}"
                    class="text-gray-600 hover:text-blue-600">
                        Activity Logs
                    </a>
                @endif
            </div>

            <div class="flex items-center space-x-4">
                <span class="text-gray-600">
                    {{ auth()->user()->name }}
                    <span class="text-xs text-gray-400">
                        ({{ auth()->user()->role }})
                    </span>
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-sm text-red-500 hover:underline">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main class="flex-1 max-w-7xl mx-auto w-full px-6 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="text-center py-4 text-gray-500 text-sm border-t mt-4">
        © {{ date('Y') }} InventoriApp — dibuat dengan ❤️ oleh Pradnya
    </footer>

</body>
</html>
