{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="vi"
      x-data="{ darkMode: localStorage.getItem('darkMode')==='true', loginModal:false, openMenu:false }"
      x-bind:class="darkMode ? 'dark' : ''">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','MY-SHOP')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        darkMode: 'class',
        theme: {
          extend: {
            colors: {
              primary:'#ff4d4d',
              secondary:'#3498db',
              darkbg:'#1a1a1a'
            }
          }
        }
      }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
      body { font-family: 'Roboto', sans-serif; }
      .nav-item { position: relative; }
      .nav-item::after {
        content:''; position:absolute; bottom:-2px; left:0;
        width:0%; height:3px;
        background:linear-gradient(to right,#ff4d4d,#3498db);
        transition:width 0.3s;
        border-radius:2px;
      }
      .nav-item.active::after, .nav-item:hover::after { width:100%; }
      .animate-fade { animation: fadein 0.5s, fadeout 0.5s 2.5s; }
      @keyframes fadein { from {opacity:0} to {opacity:1} }
      @keyframes fadeout { from {opacity:1} to {opacity:0} }
    </style>

    @stack('styles')
</head>
<body class="flex flex-col min-h-screen bg-gray-50 dark:bg-darkbg text-gray-900 dark:text-white"
      x-init="$watch('darkMode', value=>localStorage.setItem('darkMode', value))">

{{-- Flash Messages --}}
@if(session('success'))
<div class="fixed top-5 right-5 bg-green-500 text-white px-4 py-2 rounded shadow z-50 animate-fade">
    ✅ {{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="fixed top-5 right-5 bg-red-500 text-white px-4 py-2 rounded shadow z-50 animate-fade">
    ❌ {{ session('error') }}
</div>
@endif

{{-- HEADER --}}
<header class="sticky top-0 bg-gradient-to-r from-primary to-secondary shadow z-50 transition-colors">
  <div class="container mx-auto flex justify-between items-center py-4 px-6">
    <a href="{{ route('home') }}" class="text-2xl font-bold text-white flex items-center gap-2">🌿 MyShop</a>

    {{-- Nav desktop --}}
    <nav class="hidden md:flex gap-6 items-center">
      @php
        $navItems=[
          ['route'=>'home','label'=>'Trang chủ'],
          ['route'=>'products.index','label'=>'Sản phẩm'],
          ['route'=>'about','label'=>'Giới thiệu'],
          ['route'=>'contact','label'=>'Liên hệ']
        ];
      @endphp
      @foreach($navItems as $item)
        @php
          $active = request()->routeIs($item['route'].'*')
              ? 'active font-semibold text-white'
              : 'text-white hover:text-gray-100';
        @endphp
        <a href="{{ route($item['route']) }}" class="nav-item px-3 py-2 rounded-lg transition {{ $active }}">
          {{ $item['label'] }}
        </a>
      @endforeach

      @auth
      <a href="{{ route('wishlist.index') }}" class="relative flex items-center gap-1 hover:text-pink-300 transition">
        ❤️ <span>Yêu thích</span>
        @if(auth()->user()->wishlist()->count()>0)
        <span class="absolute -top-2 -right-3 bg-pink-600 text-xs px-2 py-0.5 rounded-full">
          {{ auth()->user()->wishlist()->count() }}
        </span>
        @endif
      </a>
      @endauth
    </nav>

    {{-- Right menu --}}
    <div class="flex items-center gap-4">
      <a href="{{ route('cart.index') }}" class="relative px-4 py-2 rounded-full bg-white text-primary hover:bg-gray-200 transition">
        🛒
        <span class="absolute -top-2 -right-2 bg-red-600 text-xs w-5 h-5 flex items-center justify-center rounded-full">
          {{ session('cart_count',0) }}
        </span>
      </a>

      @guest
      <button @click="loginModal=true" class="px-4 py-2 bg-secondary text-white rounded hover:bg-blue-700">
        Đăng nhập
      </button>

      {{-- SỬA 1: auth.register ➜ register --}}
      <a href="{{ route('register') }}" class="px-4 py-2 border rounded hover:bg-white hover:text-primary transition">
        Đăng ký
      </a>
      @else
      <div x-data="{ openUserMenu:false }" class="relative">
        <button @click="openUserMenu=!openUserMenu" class="flex items-center gap-2 px-4 py-2 bg-white dark:bg-gray-700 rounded-full hover:bg-gray-200 dark:hover:bg-gray-600 transition">
          <img src="{{ asset('img/avatar.png') }}" class="w-10 h-10 rounded-full border-2 border-gray-300 dark:border-gray-600 object-cover" alt="Avatar">
          <span class="truncate max-w-[100px]">{{ auth()->user()->name }}</span>
        </button>
        <div x-show="openUserMenu" @click.away="openUserMenu=false" x-transition class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-700 rounded-lg shadow-lg divide-y divide-gray-200 dark:divide-gray-600 z-50">
          <div class="py-1">
            {{-- route profile/edit trong web.php là profile.edit, nên dùng cái đó --}}
            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600">
              Trang cá nhân
            </a>
            <a href="{{ route('orders.index') }}" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600">
              Đơn hàng
            </a>
            {{-- Nếu chưa có route settings thì tạm ẩn hoặc trỏ về profile --}}
            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600">
              Cài đặt
            </a>
          </div>
          <div class="py-1">
            {{-- SỬA 2: auth.logout ➜ logout --}}
            <form action="{{ route('logout') }}" method="POST">
              @csrf
              <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600">
                Đăng xuất
              </button>
            </form>
          </div>
        </div>
      </div>
      @endguest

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

      <button class="md:hidden px-3 py-1 border rounded" @click="openMenu=!openMenu">☰</button>
    </div>
  </div>

  {{-- Mobile menu --}}
  <div x-show="openMenu" @click.away="openMenu=false" x-transition class="md:hidden bg-white dark:bg-darkbg">
    <nav class="flex flex-col p-4 space-y-2">
      @foreach($navItems as $item)
        <a href="{{ route($item['route']) }}" class="hover:text-primary">{{ $item['label'] }}</a>
      @endforeach
    </nav>
  </div>
</header>

{{-- HERO --}}
<section class="relative bg-gradient-to-r from-primary to-secondary text-white py-20 text-center px-6">
  <h1 class="text-4xl md:text-5xl font-bold mb-4">Chào mừng đến với MyShop</h1>
  <p class="mb-6 text-lg md:text-xl">Giải pháp sản phẩm chất lượng cao và dịch vụ tận tâm</p>
  <a href="{{ route('products.index') }}" class="px-6 py-3 bg-white text-primary font-semibold rounded-full hover:bg-gray-200 transition">
    Xem sản phẩm
  </a>
</section>

{{-- FEATURES --}}
<section class="py-12">
  <div class="container mx-auto grid md:grid-cols-3 gap-6 text-center">
    <div class="p-6 bg-white dark:bg-gray-700 rounded-lg shadow hover:shadow-lg transition">
      <h3 class="font-bold mb-2">🚚 Miễn phí vận chuyển</h3>
      <p>Với đơn hàng trên 500k</p>
    </div>
    <div class="p-6 bg-white dark:bg-gray-700 rounded-lg shadow hover:shadow-lg transition">
      <h3 class="font-bold mb-2">🛡️ Bảo hành 12 tháng</h3>
      <p>An tâm với chính sách bảo hành</p>
    </div>
    <div class="p-6 bg-white dark:bg-gray-700 rounded-lg shadow hover:shadow-lg transition">
      <h3 class="font-bold mb-2">💳 Thanh toán nhanh</h3>
      <p>Nhiều phương thức tiện lợi</p>
    </div>
  </div>
</section>

{{-- MAIN --}}
<main class="flex-1 container mx-auto py-12 px-6">
  @yield('content')
</main>

{{-- TESTIMONIALS --}}
<section class="py-12 bg-gray-100 dark:bg-gray-900">
  <div class="container mx-auto text-center">
    <h2 class="text-3xl font-bold mb-8">Khách hàng nói về chúng tôi</h2>
    <div class="grid md:grid-cols-3 gap-6">
      @for($i=0;$i<3;$i++)
      <div class="p-6 bg-white dark:bg-gray-700 rounded shadow">
        ⭐⭐⭐⭐⭐
        <p class="mt-2">Sản phẩm chất lượng, dịch vụ tốt!</p>
        <span class="block mt-2 font-semibold">–lưu thanh khuê </span>
      </div>
      @endfor
    </div>
  </div>
</section>

{{-- CTA --}}
<section class="py-12 text-center">
  <h2 class="text-3xl font-bold mb-4">Liên hệ ngay hôm nay</h2>
  <p class="mb-6">Nhận tư vấn miễn phí từ chuyên gia</p>
  <a href="{{ route('contact') }}" class="px-6 py-3 bg-primary text-white rounded-full hover:bg-secondary transition">
    Liên hệ
  </a>
</section>

<footer class="bg-gray-900 dark:bg-darkbg text-gray-400">
  <div class="container mx-auto px-6 py-12 grid md:grid-cols-5 gap-8 text-center md:text-left">

    <!-- Logo & slogan -->
    <div>
      <h3 class="text-white font-bold text-2xl mb-3">🌿 MyShop</h3>
      <p class="text-gray-300">Sản phẩm chất lượng và dịch vụ tận tâm.</p>
      <p class="mt-2 text-gray-400 text-sm">MST: 0123456789</p>
    </div>

    <!-- Quick links -->
    <div>
      <h3 class="text-white font-semibold mb-3">Liên kết nhanh</h3>
      <ul class="space-y-2">
        <li><a href="{{ route('home') }}" class="hover:text-primary transition">Trang chủ</a></li>
        <li><a href="{{ route('products.index') }}" class="hover:text-primary transition">Sản phẩm</a></li>
        <li><a href="{{ route('about') }}" class="hover:text-primary transition">Giới thiệu</a></li>
        <li><a href="{{ route('contact') }}" class="hover:text-primary transition">Liên hệ</a></li>
        <li><a href="#" class="hover:text-primary transition">Hỗ trợ / FAQ</a></li>
      </ul>
    </div>

    <!-- Top categories -->
    <div>
      <h3 class="text-white font-semibold mb-3">Danh mục nổi bật</h3>

      @php
        $footerCategories = isset($categories)
            ? $categories->take(5)
            : \App\Models\Category::orderBy('name')->take(5)->get();
      @endphp

      <ul class="space-y-2">
        @foreach($footerCategories as $cat)
          <li>
            <a href="{{ route('category.show', $cat->id) }}" class="hover:text-primary transition">
              {{ $cat->name }}
            </a>
          </li>
        @endforeach
      </ul>
    </div>

    <!-- Newsletter -->
    <div>
      <h3 class="text-white font-semibold mb-3">Đăng ký nhận tin</h3>
      <form action="#" method="POST" class="flex flex-col gap-2">
        @csrf
        <input type="email" name="email" placeholder="Email của bạn"
               class="px-3 py-2 rounded bg-gray-800 text-white focus:outline-none focus:ring-2 focus:ring-primary">
        <button type="submit" class="bg-primary text-white px-4 py-2 rounded hover:bg-primary-dark transition">
          Đăng ký
        </button>
      </form>
    </div>

    <!-- Social & contact -->
    <div>
      <h3 class="text-white font-semibold mb-3">Theo dõi chúng tôi</h3>
      <div class="flex justify-center md:justify-start gap-4 mb-4">
        <a href="#" class="hover:text-primary transition"><i class="fab fa-facebook-f"></i></a>
        <a href="#" class="hover:text-primary transition"><i class="fab fa-instagram"></i></a>
        <a href="#" class="hover:text-primary transition"><i class="fab fa-twitter"></i></a>
        <a href="#" class="hover:text-primary transition"><i class="fab fa-youtube"></i></a>
      </div>
      <p>📍 05 Lạc Long Quân, Đà Nẵng</p>
      <p>📞 0366066525</p>
      <p>✉️ khue@myshop.com</p>
    </div>

  </div>

  <!-- Bottom bar -->
  <div class="border-t border-gray-800 mt-8 py-4 text-center text-sm text-gray-500">
    © 2025 MyShop. All rights reserved. |
    <a href="#" class="hover:text-primary">Điều khoản sử dụng</a>
  </div>
</footer>

{{-- MODAL LOGIN --}}
<div x-show="loginModal" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50">
  <div @click.away="loginModal=false" x-transition.scale class="bg-white dark:bg-gray-700 p-8 rounded-lg w-96 text-center relative">
    <h2 class="text-2xl font-bold mb-6">Chọn hình thức đăng nhập</h2>
    <div class="flex justify-around">
      {{-- SỬA 3: auth.login ➜ login --}}
      <a href="{{ route('login') }}" class="px-4 py-2 bg-secondary text-white rounded hover:bg-blue-700">
        Người dùng
      </a>
      <a href="{{ route('admin.login') }}" class="px-4 py-2 bg-primary text-white rounded hover:bg-red-600">
        Quản trị viên
      </a>
    </div>
    <button @click="loginModal=false" class="absolute top-3 right-3 text-xl">&times;</button>
  </div>
</div>

@stack('scripts')
</body>
</html>
