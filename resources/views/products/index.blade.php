@extends('layouts.app')

@section('title', 'Sản phẩm')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
@endpush

@section('content')
<div class="container mx-auto px-4 py-10">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">🔥 Sản phẩm nổi bật</h2>

    <!-- Slider sản phẩm -->
    <div class="swiper mySwiper mb-10">
        <div class="swiper-wrapper">
            @foreach($products->take(10) as $p)
            <div class="swiper-slide">
                <a href="{{ route('products.show', $p->id) }}" 
                   class="block bg-white dark:bg-gray-700 border rounded-lg shadow-sm hover:shadow-lg transition-all p-3 text-center group">
                    <div class="w-full h-40 flex items-center justify-center overflow-hidden mb-2">
                        <img src="{{ $p->image ? asset('img/' . $p->image) : asset('img/no-image.png') }}" 
                             alt="{{ $p->name }}" 
                             class="max-h-40 object-contain transition-transform duration-300 group-hover:scale-105">
                    </div>
                    <h3 class="text-sm font-semibold text-gray-800 dark:text-white line-clamp-2 h-10">
                        {{ $p->name }}
                    </h3>
                    <p class="text-red-600 font-bold text-base mt-1">
                        {{ number_format($p->discount ? $p->price * (1 - $p->discount/100) : $p->price, 0, ',', '.') }}₫
                    </p>
                </a>
            </div>
            @endforeach
        </div>
        <!-- Nút điều khiển -->
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>

    <h2 class="text-2xl font-bold text-gray-800 mb-6">🛍️ Tất cả sản phẩm</h2>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
        @forelse($products as $p)
        <div class="bg-white dark:bg-gray-700 border rounded-lg shadow-sm hover:shadow-lg transition-all p-3 flex flex-col items-center text-center group">
            
            <!-- Click vào card → đi đến chi tiết -->
            <a href="{{ route('products.show', $p->id) }}" class="w-full">
                <div class="w-full h-44 flex items-center justify-center mb-2 overflow-hidden">
                    <img src="{{ $p->image ? asset('img/' . $p->image) : asset('img/no-image.png') }}" 
                         alt="{{ $p->name }}" 
                         class="max-h-44 object-contain transition-transform duration-300 group-hover:scale-105">
                </div>
                <h3 class="text-sm font-semibold text-gray-800 dark:text-white line-clamp-2 h-10 mb-1">
                    {{ $p->name }}
                </h3>
            </a>

            <!-- Giá -->
            <div class="mb-2">
                @if(!empty($p->discount) && $p->discount > 0)
                    <span class="text-gray-400 line-through text-xs mr-1">{{ number_format($p->price, 0, ',', '.') }}₫</span>
                    <span class="text-red-600 font-bold text-base">{{ number_format($p->price * (1 - $p->discount/100), 0, ',', '.') }}₫</span>
                @else
                    <span class="text-red-600 font-bold text-base">{{ number_format($p->price, 0, ',', '.') }}₫</span>
                @endif
            </div>

            <!-- Nút -->
            <form action="{{ route('checkout.buyNow', $p->id) }}" method="POST" class="w-full mt-auto">
                @csrf
                <input type="hidden" name="quantity" value="1">
                <button type="submit" 
                        class="w-full py-2 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-semibold text-sm rounded">
                    Mua ngay
                </button>
            </form>
        </div>
        @empty
        <p class="text-center text-gray-500 col-span-full">Hiện chưa có sản phẩm nào.</p>
        @endforelse
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script>
var swiper = new Swiper(".mySwiper", {
    slidesPerView: 2,
    spaceBetween: 15,
    breakpoints: {
        640: { slidesPerView: 3 },
        1024: { slidesPerView: 5 }
    },
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    }
});
</script>
@endpush

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection

