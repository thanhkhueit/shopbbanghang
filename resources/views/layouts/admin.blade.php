<!DOCTYPE html>
<html lang="vi"
      x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }"
      x-bind:class="darkMode ? 'dark' : ''">
<head>
    <meta charset="UTF-8">
    <title>@yield('title','Admin Dashboard')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#6366f1',
                        secondary: '#3b82f6',
                        darkbg: '#1e1e1e'
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        /* Gradient background animate */
        @keyframes gradient-x { 
          0%,100% { background-position: 0% 50%; } 
          50% { background-position: 100% 50%; } 
        }
        .animate-gradient-x { 
          background-size: 200% 200%; 
          animation: gradient-x 15s ease infinite; 
        }

        /* Glow effect for avatar and text */
        .glow-hover:hover { 
            filter: drop-shadow(0 0 10px #6366f1); 
            transition: filter 0.3s; 
        }

        /* Gradient underline for active nav item */
        .nav-item {
            position: relative;
        }
        .nav-item::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0%;
            height: 3px;
            background: linear-gradient(to right, #6366f1, #3b82f6);
            transition: width 0.3s ease;
            border-radius: 2px;
        }
        .nav-item.active::after {
            width: 100%;
        }
        .nav-item:hover::after {
            width: 100%;
        }
    </style>

    @stack('styles')
</head>
<body class="font-['Roboto'] min-h-screen flex flex-col
             bg-gradient-to-r from-purple-700 via-indigo-600 to-pink-700 animate-gradient-x
             text-gray-900 dark:text-gray-100">

<header class="bg-white/80 dark:bg-gray-900/60 backdrop-blur-md shadow flex flex-col md:flex-row justify-between items-center px-6 py-4 sticky top-0 z-30">
    <div class="flex items-center gap-3 mb-3 md:mb-0 glow-hover">
        <span class="text-3xl">🌿</span>
        <span class="text-xl font-bold">MyShop Admin</span>
    </div>

    {{-- Navigation Horizontal --}}
    <nav class="flex flex-wrap gap-2 md:gap-4">
        @php
            $nav = [
                ['route'=>'admin.dashboard','icon'=>'<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h6v6H3V3zM15 3h6v6h-6V3zM3 15h6v6H3v-6zM15 15h6v6h-6v-6z"/></svg>','label'=>'Dashboard'],
                ['route'=>'admin.products.index','icon'=>'<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0v6a2 2 0 01-2 2H6a2 2 0 01-2-2v-6m16 0H4"/></svg>','label'=>'Sản phẩm'],
                ['route'=>'admin.orders.index','icon'=>'<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18l-2 13H5L3 3z"/></svg>','label'=>'Đơn hàng'],
                ['route'=>'admin.users.index','icon'=>'<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A4 4 0 015 16v-1a4 4 0 014-4h6a4 4 0 014 4v1a4 4 0 01-.121 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>','label'=>'Người dùng'],
                ['route'=>'admin.comments.index','icon'=>'<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8s-9-3.582-9-8 4.03-8 9-8 9 3.582 9 8z"/></svg>','label'=>'Bình luận'],
            ];
        @endphp
        @foreach($nav as $item)
            @php
                $isActive = request()->routeIs($item['route'].'*') ? 'active font-semibold text-primary' : 'hover:text-primary';
            @endphp
            <a href="{{ route($item['route']) }}" 
               class="nav-item px-3 py-2 rounded-lg transition flex items-center {{ $isActive }}">
                {!! $item['icon'] !!} <span class="hidden md:inline">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="flex items-center gap-4 mt-3 md:mt-0">
        {{-- Notifications dropdown --}}
        <div x-data="{ open:false }" class="relative">
            <button @click="open=!open" class="relative p-2 rounded hover:bg-gray-200 dark:hover:bg-gray-700 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                @if(isset($latestOrders) && $latestOrders->count() > 0)
                    <span class="absolute -top-1 -right-1 bg-red-600 text-white text-xs px-1.5 rounded-full">
                        {{ $latestOrders->count() }}
                    </span>
                @endif
            </button>
            <div x-show="open" @click.away="open=false" x-transition
                 class="absolute right-0 mt-2 w-72 bg-white dark:bg-gray-700 rounded-lg shadow-lg z-50 divide-y divide-gray-200 dark:divide-gray-600">
                <div class="py-1 max-h-64 overflow-y-auto">
                    @forelse($latestOrders ?? [] as $order)
                        <a href="{{ route('orders.show',$order->id) }}"
                           class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600">
                            <div class="flex justify-between">
                                <span class="font-medium">Đơn #{{ $order->id }}</span>
                                <span class="text-xs text-gray-500 dark:text-gray-300">
                                    {{ $order->created_at->format('d/m H:i') }}
                                </span>
                            </div>
                            <div class="text-sm text-gray-700 dark:text-gray-200 truncate">
                                {{ $order->note ?? 'Không có ghi chú' }}
                            </div>
                        </a>
                    @empty
                        <div class="px-4 py-2 text-gray-500 dark:text-gray-300">Không có đơn hàng mới</div>
                    @endforelse
                </div>
                <div class="py-1 text-center">
                    <a href="{{ route('admin.orders.index') }}"
                       class="block px-4 py-2 text-sm font-medium text-blue-600 dark:text-blue-400 hover:bg-gray-100 dark:hover:bg-gray-600">
                        Xem tất cả đơn hàng
                    </a>
                </div>
            </div>
        </div>

        {{-- Admin info --}}
        <div class="flex items-center gap-2 glow-hover">
            <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name ?? 'Admin' }}&size=64&background=0D8ABC&color=fff"
                 class="w-8 h-8 rounded-full border-2 border-gray-300 dark:border-gray-600 object-cover" alt="Avatar">
            <span class="font-medium truncate max-w-[100px]">{{ auth()->user()->name ?? 'Admin' }}</span>
        </div>

        {{-- Dark mode toggle --}}
        <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)"
                class="px-3 py-1 border rounded hover:bg-gray-200 dark:hover:bg-gray-600 flex items-center justify-center">
            <span x-html="darkMode 
                ? `<svg xmlns='http://www.w3.org/2000/svg' class='h-5 w-5' fill='none' viewBox='0 0 24 24' stroke='currentColor'>
                        <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z' />
                  </svg>` 
                : `<svg xmlns='http://www.w3.org/2000/svg' class='h-5 w-5' fill='none' viewBox='0 0 24 24' stroke='currentColor'>
                        <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M12 3v1m0 16v1m8.66-8.66l-.7.7M4.34 12.34l-.7.7m15.36-6.36l-.7.7M6.34 17.66l-.7.7M21 12h-1M4 12H3m16.66 4.66l-.7.7M6.34 6.34l-.7.7' />
                  </svg>`">
            </span>
        </button>

        {{-- Logout --}}
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit"
                    class="flex items-center px-3 py-1 rounded hover:bg-red-600 hover:text-white transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1m0-9V7"/>
                </svg>
                Logout
            </button>
        </form>
    </div>
</header>

<main class="flex-1 p-6 bg-white/20 dark:bg-gray-900/30 backdrop-blur-md">
    @yield('content')
</main>

<footer class="bg-white/80 dark:bg-gray-900/60 text-gray-600 dark:text-gray-400 text-center py-4 border-t">
    © {{ date('Y') }} <span class="font-bold">MyShop Admin</span> – Developed with ❤️ by Thanh Phương
</footer>

@stack('scripts')
</body>
</html>
