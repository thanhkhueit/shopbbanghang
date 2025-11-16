<header class="sticky top-0 bg-white dark:bg-darkbg shadow z-50 transition-colors">
  <div class="container mx-auto flex justify-between items-center py-4 px-6">
    <a href="{{ route('home') }}" class="text-2xl font-bold text-primary">🌿 MyShop</a>

    {{-- Desktop Navigation --}}
    <nav class="hidden md:flex space-x-6 items-center">
      <a href="{{ route('home') }}" class="hover:text-primary">Trang chủ</a>
      <a href="{{ route('products.index') }}" class="hover:text-primary">Sản phẩm</a>
      <a href="{{ route('about') }}" class="hover:text-primary">Giới thiệu</a>
      <a href="{{ route('contact') }}" class="hover:text-primary">Liên hệ</a>

      {{-- Wishlist --}}
      @auth
      <a href="{{ route('wishlist.index') }}" class="relative flex items-center gap-1 hover:text-pink-600 transition">
        ❤️ <span>Yêu thích</span>
        @if(auth()->user()->wishlist()->count() > 0)
          <span class="absolute -top-2 -right-3 bg-pink-600 text-white text-xs px-2 py-0.5 rounded-full">
            {{ auth()->user()->wishlist()->count() }}
          </span>
        @endif
      </a>
      @endauth
    </nav>

    {{-- Right Menu --}}
    <div class="flex items-center space-x-4">
      {{-- Cart --}}
      <a href="{{ route('cart.index') }}" 
         class="relative px-4 py-2 rounded-full bg-primary text-white hover:bg-secondary">
        🛒
        <span class="absolute -top-2 -right-2 bg-red-600 text-xs w-5 h-5 flex items-center justify-center rounded-full">
          {{ session('cart_count',0) }}
        </span>
      </a>

      @guest
        <button @click="loginModal=true" class="px-4 py-2 bg-secondary text-white rounded hover:bg-blue-700">Đăng nhập</button>
        <a href="{{ route('auth.register') }}" 
           class="px-4 py-2 border rounded hover:bg-primary hover:text-white transition">Đăng ký</a>
      @else
        <span>👋 {{ auth()->user()->name }}</span>
        <form action="{{ route('auth.logout') }}" method="POST" class="inline">
          @csrf
          <button type="submit" class="px-3 py-1 border rounded hover:bg-red-600 hover:text-white">Đăng xuất</button>
        </form>
      @endguest

      {{-- Dark Mode Toggle --}}
      <button @click="darkMode = !darkMode" class="ml-2 px-3 py-1 border rounded hover:bg-gray-300 dark:hover:bg-gray-700">
        <span x-text="darkMode ? '🌙' : '🌞'"></span>
      </button>

      {{-- Mobile Menu Button --}}
      <button class="md:hidden px-3 py-1 border rounded" @click="openMenu = !openMenu">☰</button>
    </div>
  </div>

  {{-- Mobile Menu --}}
  <div x-show="openMenu" x-transition class="md:hidden bg-white dark:bg-darkbg">
    <nav class="flex flex-col space-y-2 p-4">
      <a href="{{ route('home') }}" class="hover:text-primary">Trang chủ</a>
      <a href="{{ route('products.index') }}" class="hover:text-primary">Sản phẩm</a>
      <a href="{{ route('about') }}" class="hover:text-primary">Giới thiệu</a>
      <a href="{{ route('contact') }}" class="hover:text-primary">Liên hệ</a>
    </nav>
  </div>
</header>
