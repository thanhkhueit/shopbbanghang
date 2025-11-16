<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex bg-gray-100 min-h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-blue-900 text-white flex flex-col">
        <div class="p-6 text-center font-bold text-2xl border-b border-blue-700">
            🛒 Admin Panel
        </div>
        <nav class="flex-1 p-4">
            <ul>
                <li class="mb-3"><a href="{{ route('admin.dashboard') }}" class="hover:text-yellow-300">📊 Dashboard</a></li>
                <li class="mb-3"><a href="{{ route('admin.products.index') }}" class="hover:text-yellow-300">📦 Sản phẩm</a></li>
                <li class="mb-3"><a href="{{ route('admin.orders.index') }}" class="hover:text-yellow-300">🛍️ Đơn hàng</a></li>
                <li class="mb-3"><a href="{{ route('admin.users.index') }}" class="hover:text-yellow-300">👥 Người dùng</a></li>
            </ul>
        </nav>
        <form action="{{ route('admin.logout') }}" method="POST" class="p-4 border-t border-blue-700">
            @csrf
            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 px-4 py-2 rounded">🚪 Đăng xuất</button>
        </form>
    </aside>

    <!-- Main content -->
    <main class="flex-1 p-6">
        <h1 class="text-2xl font-bold mb-4">@yield('title')</h1>
        <div class="bg-white p-6 rounded shadow">
            @yield('content')
        </div>
    </main>
</body>
</html>
