{{-- resources/views/home.blade.php --}}
@extends('layouts.app')

@section('title', 'Trang chủ - MyShop')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<style>
/* Toast */
#toast-container { @apply fixed top-5 right-5 z-50 flex flex-col gap-3; }
.toast { @apply flex items-center gap-2 px-4 py-2 rounded-lg text-white shadow-lg transform transition-all; opacity: 1; }
.toast.hide { opacity: 0; transform: translateY(-20px); }
.toast-success { @apply bg-green-600; }
.toast-error { @apply bg-red-500; }
.toast-info { @apply bg-blue-500; }

/* Spinner */
.loading-spinner { @apply border-2 border-white border-t-2 border-t-white rounded-full w-4 h-4 animate-spin hidden; }

/* Quick View Modal */
#quickViewModal { @apply fixed inset-0 bg-black/60 items-center justify-center z-50 hidden; }
#quickViewModal .modal-content { @apply bg-white rounded-xl shadow-lg max-w-xl w-full p-6 relative animate__animated animate__fadeInUp; }
#quickViewModal .close-btn { @apply absolute top-2 right-2 text-gray-600 hover:text-red-500 text-xl cursor-pointer; }

/* Tooltip */
.tooltip::after {
  content: attr(data-tooltip);
  @apply absolute left-1/2 bottom-[-35px] -translate-x-1/2 bg-black/75 text-white text-xs px-2 py-1 rounded opacity-0 transition-all pointer-events-none whitespace-nowrap;
}
.tooltip:hover::after { @apply opacity-100 translate-y-0; }
</style>
@endpush

@section('content')

      <!-- HERO -->
      <section class="relative bg-gradient-to-r from-green-400 to-blue-500 rounded-2xl overflow-hidden mb-12 shadow-lg">
        <div class="absolute inset-0 bg-[url('/img/pattern.svg')] opacity-10 animate-pulse"></div>
        <div class="container mx-auto flex flex-col md:flex-row items-center py-20 px-6 relative z-10">
          <div class="md:w-1/2 mb-10 md:mb-0 text-center md:text-left text-white space-y-6">
            <h1 class="text-4xl md:text-5xl font-extrabold leading-tight animate__animated animate__fadeInLeft">
              Sản phẩm chất lượng, dịch vụ tận tâm
            </h1>
            <p class="text-lg md:text-xl animate__animated animate__fadeInLeft animate__delay-1s">
              Trải nghiệm mua sắm trực tuyến tuyệt vời nhất.
            </p>
            <a href="{{ route('products.index') }}"
              class="inline-block px-8 py-3 bg-white text-green-600 font-bold rounded-full shadow-lg hover:shadow-2xl hover:bg-gray-100 transition transform hover:-translate-y-1 animate__animated animate__fadeInLeft animate__delay-2s">
              Khám phá ngay →
            </a>
          </div>
          <div class="md:w-1/2 animate__animated animate__fadeInRight animate__delay-2s">
            <img src="{{ asset('img/hero-logo.png') }}" alt="Ảnh sản phẩm nổi bật"
                class="rounded-2xl shadow-2xl transform hover:scale-105 transition duration-500"
                loading="lazy"
                onerror="this.src='{{ asset('img/placeholder.png') }}'">
          </div>
        </div>
      </section>

      <!-- SEARCH FORM -->
            {{-- SEARCH --}}
      <div class="container mx-auto px-4 mb-10">
        <form action="{{ route('search') }}" method="GET" class="flex flex-col md:flex-row items-center gap-3">
          <input type="text" name="q" placeholder="Tìm kiếm..." value="{{ request('q') }}"
            class="flex-1 px-4 py-2 rounded-l-full border focus:outline-none focus:ring focus:border-blue-300">
          <select name="brand" class="px-4 py-2 border-l border-r rounded-none focus:outline-none">
            <option value="">Tất cả hãng</option>
            @foreach(\App\Models\Brand::all() as $brand)
              <option value="{{ $brand->id }}" {{ request('brand')==$brand->id ? 'selected':'' }}>{{ $brand->name }}</option>
            @endforeach
          </select>
          <button type="submit"
              class="px-6 py-2 bg-primary text-white rounded-r-full hover:bg-secondary transition flex items-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
              Tìm kiếm
          </button>
        </form>
      </div>

      <!-- BRANDS -->
      <section class="container mx-auto px-4 py-8">
        <h2 class="text-2xl font-bold mb-6">🏷️ Hãng - Thương hiệu</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 xl:grid-cols-8 gap-6">
          @foreach($brands as $brand)
            <a href="{{ route('brand.show', $brand->id) }}"
              class="group flex flex-col items-center text-center p-3 bg-white dark:bg-gray-700 rounded-xl shadow hover:shadow-2xl transition-transform duration-300 transform hover:-translate-y-1 hover:scale-105">
              <div class="w-20 h-20 flex items-center justify-center mb-2">
                <img src="{{ asset('img/' . ($brand->image ?? 'placeholder.png')) }}"
                    alt="{{ $brand->name }}"
                    class="w-16 h-16 object-contain transition-transform duration-300 group-hover:scale-110"
                    loading="lazy"
                    onerror="this.src='{{ asset('img/placeholder.png') }}'">
              </div>
              <span class="text-sm font-medium truncate w-full group-hover:text-primary dark:text-gray-100">{{ $brand->name }}</span>
            </a>
          @endforeach
        </div>
      </section>

      <!-- PRODUCTS WITH LEFT SIDEBAR -->
      <section class="container mx-auto px-4 py-8">
        <div class="flex flex-col md:flex-row gap-6">

          <!-- Sidebar: Categories -->
         <aside
    class="w-full md:w-1/4 bg-white dark:bg-gray-700 rounded-xl shadow p-4"
    x-data="{ openId: null }"
>
    <h2 class="text-xl font-bold mb-4 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7a2 2 0 012-2h3l2 2h9a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V7z" />
        </svg>
        Danh mục
    </h2>

    <div class="divide-y divide-gray-200 dark:divide-gray-600 overflow-y-auto max-h-[500px]">
        @foreach($categories as $category)
            <div>
                {{-- Header category: bấm để mở/đóng --}}
                <button
                    type="button"
                    @click="openId === {{ $category->id }} ? openId = null : openId = {{ $category->id }}"
                    class="w-full flex justify-between items-center p-3 font-medium hover:bg-gray-100 dark:hover:bg-gray-600 transition text-left"
                >
                    <span>📂 {{ $category->name }}</span>
                    <span x-text="openId === {{ $category->id }} ? '▲' : '▼'"></span>
                </button>

                {{-- List sản phẩm trong category --}}
                <div
                    x-show="openId === {{ $category->id }}"
                    x-transition
                    x-cloak
                    class="p-3 bg-gray-50 dark:bg-gray-600"
                >
                    <p class="font-semibold">
                        {{ $category->products->count() }} sản phẩm
                    </p>

                    <ul class="mt-2 list-disc list-inside space-y-1 max-h-64 overflow-y-auto">
                        @foreach($category->products as $product)
                            <li>
                                <a
                                    href="{{ route('products.show', $product->id) }}"
                                    class="hover:text-primary"
                                >
                                    {{ $product->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endforeach
    </div>
</aside>


          <!-- Main content: Latest products -->
          <div class="w-full md:w-3/4">
            <h2 class="text-2xl font-bold mb-6">🔥 Sản phẩm mới nhất</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
              @foreach($latestProducts as $product)
                <div class="bg-white border rounded-xl shadow hover:shadow-2xl transition transform hover:-translate-y-1 overflow-hidden relative group">

                  {{-- Badge Yêu thích --}}
                  @if($product->is_featured)
                    <span class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full animate-pulse">Yêu thích</span>
                  @endif

                  {{-- Badge giảm giá --}}
                  @if($product->old_price)
                    <span class="absolute top-3 right-3 bg-yellow-300 text-xs font-bold px-2 py-1 rounded">-{{ round(100-($product->price/$product->old_price*100)) }}%</span>
                  @endif

                  {{-- Ảnh sản phẩm --}}
                  <a href="{{ route('products.show', $product->id) }}">
                    <img src="{{ asset('img/' . ($product->image ?? 'placeholder.png')) }}"
                        class="w-full h-48 object-cover group-hover:scale-105 transition duration-500"
                        loading="lazy" alt="{{ $product->name }}">
                  </a>

                  {{-- Nội dung --}}
                  <div class="p-4 flex flex-col gap-2">
                    <h3 class="text-sm font-semibold line-clamp-2">{{ $product->name }}</h3>
                    <div class="flex items-center gap-2">
                      <span class="text-red-600 font-bold">{{ number_format($product->price,0,',','.') }}₫</span>
                      @if($product->old_price)
                        <span class="text-gray-400 text-sm line-through">{{ number_format($product->old_price,0,',','.') }}₫</span>
                      @endif
                    </div>

                    {{-- Thêm vào giỏ --}}
                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="ajax-add-cart mt-2">
                      @csrf
                      <button type="submit" class="w-full bg-gradient-to-r from-primary to-secondary text-white font-semibold py-2 rounded-lg hover:scale-105 transition transform flex items-center justify-center gap-2">
                        <span class="btn-text">🛒 Thêm vào giỏ</span>
                        <span class="loading-spinner"></span>
                      </button>
                    </form>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </section>

    <!-- FLASH SALE PRODUCTS -->
    {{-- FLASH SALE --}}
    @if($flashSaleProducts->isNotEmpty())
    <section class="container mx-auto px-4 py-8">
      <div class="bg-red-50 rounded-xl p-4 mb-6 flex flex-col md:flex-row items-center justify-between gap-4">
        <h2 class="text-2xl font-bold text-red-600 flex items-center gap-2">⏱ Flash Sale</h2>
        <p class="font-semibold text-red-600">Kết thúc trong: <span id="flashCountdown">00:00:00</span></p>
      </div>
      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($flashSaleProducts as $product)
          <div class="bg-white border rounded-xl shadow hover:shadow-2xl transition transform hover:-translate-y-1 overflow-hidden relative group p-3">
            {{-- Badge giảm giá --}}
            @if($product->old_price)
              <span class="absolute top-2 right-2 bg-yellow-300 text-xs font-bold px-2 py-1 rounded">
                -{{ round(100-($product->price/$product->old_price*100)) }}%
              </span>
            @endif

            <a href="{{ route('products.show', $product->id) }}">
              <img src="{{ asset('img/' . ($product->image ?? 'placeholder.png')) }}"
                  class="w-full h-48 object-cover group-hover:scale-105 transition duration-500"
                  loading="lazy" alt="{{ $product->name }}">
            </a>
            <h3 class="mt-2 text-sm font-medium line-clamp-2">{{ $product->name }}</h3>
            <div class="flex items-center gap-2 mt-1">
              <span class="text-red-600 font-bold">{{ number_format($product->price,0,',','.') }}₫</span>
              @if($product->old_price)
                <span class="text-gray-400 text-sm line-through">{{ number_format($product->old_price,0,',','.') }}₫</span>
              @endif
            </div>
          </div>
        @endforeach
      </div>
    </section>
    @endif

  <section class="container mx-auto px-4 py-8">
    <h2 class="text-2xl font-bold mb-6">⭐ Sản phẩm nổi bật</h2>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
      @foreach($featuredProducts as $product)
        <div class="bg-white border rounded-xl shadow hover:shadow-2xl transition transform hover:-translate-y-1 overflow-hidden relative group">

          {{-- Badge Yêu thích --}}
          @if($product->is_featured)
            <span class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full animate-pulse">Yêu thích</span>
          @endif

          {{-- Badge giảm giá --}}
          @if($product->old_price)
            <span class="absolute top-3 right-3 bg-yellow-300 text-xs font-bold px-2 py-1 rounded">-{{ round(100-($product->price/$product->old_price*100)) }}%</span>
          @endif

          {{-- Ảnh sản phẩm --}}
          <a href="{{ route('products.show', $product->id) }}">
            <img src="{{ asset('img/' . ($product->image ?? 'placeholder.png')) }}"
                class="w-full h-48 object-cover group-hover:scale-105 transition duration-500"
                loading="lazy" alt="{{ $product->name }}">
          </a>

          {{-- Nội dung --}}
          <div class="p-4 flex flex-col gap-2">
            <h3 class="text-sm font-semibold line-clamp-2">{{ $product->name }}</h3>
            <div class="flex items-center gap-2">
              <span class="text-red-600 font-bold">{{ number_format($product->price,0,',','.') }}₫</span>
              @if($product->old_price)
                <span class="text-gray-400 text-sm line-through">{{ number_format($product->old_price,0,',','.') }}₫</span>
              @endif
            </div>

            {{-- Thêm vào giỏ --}}
            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="ajax-add-cart mt-2">
              @csrf
              <button type="submit" class="w-full bg-gradient-to-r from-primary to-secondary text-white font-semibold py-2 rounded-lg hover:scale-105 transition transform flex items-center justify-center gap-2">
                <span class="btn-text">🛒 Thêm vào giỏ</span>
                <span class="loading-spinner"></span>
              </button>
            </form>
          </div>
        </div>
      @endforeach
    </div>
  </section>

<!-- CTA -->
<section class="py-16 text-center bg-gradient-to-r from-primary to-secondary text-white rounded-2xl container mx-auto px-6 relative overflow-hidden">
  <div class="absolute inset-0 bg-[url('/img/pattern.svg')] opacity-10"></div>
  <div class="absolute inset-0 backdrop-blur-sm bg-white/5"></div>
  <div class="relative z-10">
    <h2 class="text-3xl md:text-4xl font-extrabold mb-4 animate__animated animate__fadeIn">Sẵn sàng trải nghiệm mua sắm tuyệt vời?</h2>
    <p class="mb-6 text-lg animate__animated animate__fadeIn animate__delay-1s">Đăng ký ngay để nhận ưu đãi và thông tin sản phẩm mới nhất.</p>
    {{-- ĐỔI auth.register → register --}}
    <a href="{{ route('register') }}" class="inline-block px-8 py-3 bg-white text-primary font-semibold rounded-full shadow hover:bg-gray-200 transition transform hover:-translate-y-1 animate__animated animate__fadeIn animate__delay-2s">
        Đăng ký
    </a>
  </div>
</section>

<!-- QUICK VIEW MODAL -->
<div id="quickViewModal">
  <div class="modal-content">
    <button class="close-btn">&times;</button>
    <div id="quickViewContent" class="space-y-4 text-center"></div>
  </div>
</div>

<!-- TOAST -->
<div id="toast-container"></div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {

  // ==== Swiper Featured ====
  new Swiper('.featuredSwiper', {
    slidesPerView: 1,
    spaceBetween: 20,
    loop: true,
    navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
    breakpoints: { 640: { slidesPerView: 2 }, 1024: { slidesPerView: 4 } },
  });

  // ==== Toast ====
  window.showToast = function(msg, type="info") {
    const icons = { success: "✅", error: "❌", info: "ℹ️" };
    const container = document.getElementById('toast-container');
    if(!container) return;
    const toast = document.createElement('div');
    toast.className = `toast toast-${type} animate__animated animate__fadeInRight`;
    toast.innerHTML = `${icons[type] || "ℹ️"} ${msg}`;
    container.appendChild(toast);
    setTimeout(() => toast.classList.add('hide'), 2500);
    setTimeout(() => toast.remove(), 3000);
  };

  // ==== Lazy Load ====
  const lazyImages = document.querySelectorAll('img.lazy');
  if('IntersectionObserver' in window){
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if(entry.isIntersecting){
          const img = entry.target;
          img.src = img.dataset.src;
          img.classList.remove('lazy');
          observer.unobserve(img);
        }
      });
    });
    lazyImages.forEach(img => observer.observe(img));
  }

  // ==== Add to Cart ====
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
  document.querySelectorAll('.ajax-add-cart').forEach(form => {
    form.addEventListener('submit', e => {
      e.preventDefault();
      const btn = form.querySelector('button');
      btn.disabled = true;
      const origText = btn.innerHTML;
      btn.innerHTML = '⏳...';
      fetch(form.action, { method: form.method, headers: { 'X-CSRF-TOKEN': csrfToken }, body: new FormData(form) })
        .then(res => {
          if(res.redirected) return window.location.href = res.url;
          showToast('Đã thêm vào giỏ', 'success');
          const cartCountEl = document.getElementById('cartCount');
          if(cartCountEl) cartCountEl.innerText = parseInt(cartCountEl.innerText || 0) + 1;
        })
        .catch(()=> showToast('⚠️ Lỗi server!', 'error'))
        .finally(()=> { btn.disabled=false; btn.innerHTML = origText; });
    });
  });

  // ==== Quick View Modal ====
  const quickViewModal = document.getElementById('quickViewModal');
  const quickViewContent = document.getElementById('quickViewContent');
  document.querySelectorAll('.quick-view-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const productId = btn.dataset.id;
      quickViewModal.classList.remove('hidden');
      quickViewContent.innerHTML = '<p>Đang tải...</p>';
      fetch(`/products/${productId}/quick-view`)
        .then(res => res.text())
        .then(html => quickViewContent.innerHTML = html)
        .catch(()=> quickViewContent.innerHTML = '<p class="text-red-500">⚠️ Lỗi khi tải dữ liệu.</p>');
    });
  });
  if(quickViewModal){
    quickViewModal.addEventListener('click', e => { if(e.target === quickViewModal) quickViewModal.classList.add('hidden'); });
    quickViewModal.querySelector('.close-btn')?.addEventListener('click', ()=> quickViewModal.classList.add('hidden'));
  }

// ==== Countdown Flash Sale ====
  const flashCountdownEl = document.getElementById('flashCountdown');
  const flashEndTime = new Date("{{ $flashSaleProducts->first()->flashsale_ends_at ?? now() }}").getTime();
  if(flashCountdownEl){
    const flashInterval = setInterval(() => {
      const now = new Date().getTime();
      const distance = flashEndTime - now;

      if(distance <= 0){
        flashCountdownEl.innerText = "Đã kết thúc";
        clearInterval(flashInterval);
        return;
      }

      const hours = Math.floor((distance % (1000*60*60*24))/(1000*60*60));
      const minutes = Math.floor((distance % (1000*60*60))/(1000*60));
      const seconds = Math.floor((distance % (1000*60))/1000);

      flashCountdownEl.innerText = `${hours.toString().padStart(2,'0')}:${minutes.toString().padStart(2,'0')}:${seconds.toString().padStart(2,'0')}`;
    }, 1000);
  }
});
</script>
@endpush
