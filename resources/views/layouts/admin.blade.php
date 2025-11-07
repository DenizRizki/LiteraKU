<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-gray-100 flex">

    <!-- Sidebar -->
    <aside class="w-64 h-screen bg-blue-700 text-white flex flex-col fixed">
        <div class="p-6 text-2xl font-bold border-b border-blue-500">
            LiteraKU
        </div>

        <nav class="flex-1 p-4 space-y-2">
            <a href="{{ route('admin.home') }}" 
               class="block px-4 py-2 rounded hover:bg-blue-600 transition">
                📊 Dashboard
            </a>
            <a href="{{ route('admin.submissions') }}" 
               class="block px-4 py-2 rounded hover:bg-blue-600 transition">
                👨‍🎓 Data Murid
            </a>
        </nav>

        <div class="p-4 border-t border-blue-500">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" 
                        class="w-full text-left px-4 py-2 rounded hover:bg-blue-600 transition">
                    🚪 Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten utama -->
    <main class="ml-64 flex-1 p-8">
        <h1 class="text-3xl font-bold mb-6">@yield('page-title')</h1>
        @yield('content')
    </main>

</body>
</html>
