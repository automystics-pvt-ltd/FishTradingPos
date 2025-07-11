<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fish Trading POS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex bg-gray-100 min-h-screen">

    {{-- Sidebar --}}
        <aside class="w-64 bg-white shadow-md p-6 hidden md:block">
        <h2 class="text-xl font-bold mb-6 text-blue-800">POS Menu</h2>
        <nav class="space-y-4">
        <a href="{{ route('places') }}" class="block px-2 py-1 hover:bg-green-700 rounded">🏠 Home</a>
        <a href="{{ route('reports.items') }}" class="block px-2 py-1 hover:bg-green-700 rounded">📦 Item Report</a>
        <a href="{{ route('reports.customers') }}" class="block px-2 py-1 hover:bg-green-700 rounded">👤 Customer Report</a>
        <a href="{{ route('reports.party-product-customer') }}" class="block px-2 py-1 hover:bg-green-700 rounded"><span>📊</span>Party Sale Report</a></li>
        <a href="{{ route('places.index') }}" class="block px-2 py-1 hover:bg-green-700 rounded">🏠 Places</a>
        <a href="{{ route('customers.index') }}" class="block px-2 py-1 hover:bg-green-700 rounded">👥 Customers</a>
        <a href="{{ route('products.index') }}" class="block px-2 py-1 hover:bg-green-700 rounded">🐟 Products</a>
    
        <a href="{{ route('logout') }}" class="block px-2 py-1 hover:bg-red-600 rounded">🚪 Logout</a>
        </nav>
        </aside>

    {{-- Main Content --}}
    <main class="flex-1 p-6">
        @yield('content')
    </main>

    @yield('scripts')

</body>
</html>
