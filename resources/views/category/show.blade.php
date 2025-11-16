@extends('layouts.app')

@section('title', $category->name)

@section('content')
<section class="container mx-auto px-4 py-8">
    {{-- Title --}}
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold flex items-center gap-2">📂 {{ $category->name }}</h2>
        <span class="text-gray-500">{{ $products->total() ?? $products->count() }} sản phẩm</span>
    </div>

    @if($products->isEmpty())
        <p class="text-gray-500">Danh mục hiện chưa có sản phẩm nào.</p>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
            @foreach($products as $product)
                <div class="bg-white dark:bg-gray-700 p-4 rounded-lg shadow hover:shadow-xl transition transform hover:-translate-y-1">
                    <a href="{{ route('product.show', $product->id) }}" class="block">
                        <div class="overflow-hidden rounded-lg mb-2">
                            <img src="{{ asset('img/' . ($product->image ?? 'placeholder.png')) }}"
                                 alt="{{ $product->name }}"
                                 class="w-full h-40 object-cover hover:scale-105 transition duration-300">
                        </div>
                        <h3 class="text-sm font-medium mb-1 truncate" title="{{ $product->name }}">{{ $product->name }}</h3>
                        <p class="text-primary font-bold text-sm">{{ number_format($product->price, 0, ',', '.') }}₫</p>
                    </a>
                    {{-- Optional: Add "Add to Cart" button --}}
                    <div class="mt-2">
                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full px-3 py-1 bg-primary text-white rounded hover:bg-secondary transition">
                                Thêm vào giỏ
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $products->links('vendor.pagination.tailwind') }}
        </div>
    @endif
</section>
@endsection
