<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InventoriApp - Sistem Manajemen Barang</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-white text-gray-800 font-inter">

    <!-- Header -->
    <nav class="flex justify-between items-center px-10 py-5 border-b border-gray-200">
        <h1 class="text-2xl font-semibold text-blue-600">📦 InventoriApp</h1>
        <div>
            <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 font-medium">Login</a>
            <a href="{{ route('register') }}" class="ml-4 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">Daftar</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="flex flex-col md:flex-row items-center justify-between max-w-6xl mx-auto px-8 py-20">
        <div class="max-w-lg">
            <h2 class="text-4xl font-bold text-gray-900 mb-4 leading-snug">Kelola Barang, Supplier, dan Stok dengan Mudah</h2>
            <p class="text-gray-600 mb-6">
                InventoriApp membantu bisnis Anda mengelola stok barang, supplier, dan pengguna dengan cepat dan efisien.
            </p>
            <a href="{{ route('register') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">Mulai Sekarang</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center text-gray-500 text-sm py-6 border-t">
        © {{ date('Y') }} InventoriApp. Semua hak dilindungi.
    </footer>

</body>
</html>
