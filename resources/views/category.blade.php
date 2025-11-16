
@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container mx-auto px-4 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Ảnh sản phẩm -->
        <div class="bg-white dark:bg-gray-700 border rounded-lg shadow-sm p-6 flex justify-center items-center">
            <img src="{{ $product->image ? asset('img/' . $product->image) : asset('img/no-image.png') }}" 
                 alt="{{ $product->name }}" 
                 class="max-h-[400px] object-contain">
        </div>

        <!-- Thông tin sản phẩm -->
        <div class="bg-white dark:bg-gray-700 border rounded-lg shadow-sm p-6">
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-3">{{ $product->name }}</h1>

            <!-- Giá -->
            <div class="mb-4">
                @if(!empty($product->discount) && $product->discount > 0)
                    <p class="text-gray-400 line-through text-sm">
                        {{ number_format($product->price, 0, ',', '.') }}₫
                    </p>
                    <p class="text-red-600 font-bold text-2xl">
                        {{ number_format($product->price * (1 - $product->discount/100), 0, ',', '.') }}₫
                    </p>
                @else
                    <p class="text-red-600 font-bold text-2xl">
                        {{ number_format($product->price, 0, ',', '.') }}₫
                    </p>
                @endif
            </div>

            <!-- Mô tả -->
            <div class="mb-6 text-gray-700 dark:text-gray-300 leading-relaxed">
                {!! nl2br(e($product->description ?? 'Chưa có mô tả cho sản phẩm này.')) !!}
            </div>

            <!-- Nút -->
            <form action="{{ route('checkout.buyNow', $product->id) }}" method="POST" class="flex space-x-3">
                @csrf
                <input type="hidden" name="quantity" value="1">
                <button type="submit" 
                        class="flex-1 py-3 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-bold rounded-lg shadow">
                    🛒 Mua ngay
                </button>
                <a href="{{ route('home') }}" 
                   class="px-5 py-3 border rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600">
                    Quay lại
                </a>
            </form>
        </div>
    </div>

    <!-- Sản phẩm liên quan -->
    <div class="mt-12">
        <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4">Sản phẩm liên quan</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            @foreach($relatedProducts as $p)
            <div class="bg-white dark:bg-gray-700 border rounded-lg shadow-sm hover:shadow-lg transition p-3 text-center group">
                <a href="{{ route('products.show', $p->id) }}">
                    <div class="w-full h-36 flex items-center justify-center overflow-hidden mb-2">
                        <img src="{{ $p->image ? asset('img/' . $p->image) : asset('img/no-image.png') }}" 
                             alt="{{ $p->name }}" 
                             class="max-h-36 object-contain transition-transform duration-300 group-hover:scale-105">
                    </div>
                    <h3 class="text-sm font-semibold text-gray-800 dark:text-white line-clamp-2 h-10">
                        {{ $p->name }}
                    </h3>
                    <p class="text-red-600 font-bold text-sm mt-1">
                        {{ number_format($p->discount ? $p->price * (1 - $p->discount/100) : $p->price, 0, ',', '.') }}₫
                    </p>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</div>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection

