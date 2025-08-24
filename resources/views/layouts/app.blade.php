<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Management</title>
    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

    {{-- Navbar --}}
    <header class="bg-white shadow">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-blue-600">
                <a href="{{ route('cars.index') }}">Car Management</a>
            </h1>
            <nav>
                <a href="{{ route('cars.index') }}" class="text-gray-700 hover:text-blue-500 mx-2">Cars</a>
                <a href="{{ route('cars.create') }}" class="text-gray-700 hover:text-blue-500 mx-2">Add Car</a>
            </nav>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="container mx-auto px-6 py-8">
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-white shadow mt-10">
        <div class="container mx-auto px-6 py-4 text-center text-gray-600">
            &copy; {{ date('Y') }} Car Management Demo. All rights reserved.
        </div>
    </footer>

</body>
</html>
