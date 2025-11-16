@props(['product'])

<div class="bg-white dark:bg-gray-700 border rounded-xl shadow hover:shadow-2xl transition transform hover:-translate-y-1 overflow-hidden relative group">
    
    {{-- Badge Yêu thích --}}
    @if($product->is_featured)
      <span class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full animate-pulse">Yêu thích</span>
    @endif

    {{-- Badge giảm giá --}}
    @if($product->old_price)
      <span class="absolute top-3 right-3 bg-yellow-300 text-xs font-bold px-2 py-1 rounded">
        -{{ round(100-($product->price/$product->old_price*100)) }}%
      </span>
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
