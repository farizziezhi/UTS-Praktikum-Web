@props(['title' => 'Menu'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>{{ $title }}</title>
</head>
<body>
    <main>
        <header class="flex items-center bg-blue justify-between px-3 py-4">
            <nav>
                <ul class="hidden sm:flex">
                    <li><a href="{{ route('dashboard') }}" class="block px-2 py-1 rounded text-sm">Dashboard</a></li>
                    <li><a href="{{ route('products.index') }}" class="block px-2 py-1 rounded text-sm">Product</a></li>
                    <li><a href="{{ route('categories.index') }}" class="block px-2 py-1 rounded text-sm">Category</a></li>
                </ul>
            </nav>
        </header>

        <section class="px-3 sm:px-8 py-4">
            {{ $slot }}
        </section>
    </main>
</body>
</html>