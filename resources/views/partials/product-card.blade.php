<article class="relative bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow hover:shadow-2xl transform hover:-translate-y-1 transition group">
  <a href="{{ route('products.show', $product->id) }}" class="block">
    <div class="relative h-56 overflow-hidden">
      @if(!empty($product->discount))
        <span class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full z-10">
          -{{ $product->discount }}%
        </span>
      @endif
      <img src="{{ asset('img/' . ($product->image ?? 'placeholder.png')) }}"
           alt="{{ $product->name }}"
           class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
           loading="lazy">
    </div>
    <div class="p-4 space-y-2">
      <h3 class="font-semibold text-sm md:text-base line-clamp-2 min-h-[40px]">{{ $product->name }}</h3>
      <div class="flex items-center gap-2">
        <span class="text-primary font-bold text-base md:text-lg">{{ number_format($product->price,0,',','.') }}₫</span>
        @if(!empty($product->old_price))
          <span class="text-gray-400 text-sm line-through">{{ number_format($product->old_price,0,',','.') }}₫</span>
        @endif
      </div>
    </div>
  </a>

  <!-- Overlay khi hover -->
  <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center gap-3 transition">
    <form x-data @submit.prevent="$dispatch('add-cart', {{ $product->id }})">
      <button type="submit" class="px-4 py-2 bg-primary text-white rounded-full font-semibold shadow hover:shadow-lg transition">🛒 Giỏ</button>
    </form>

    <a href="{{ route('products.show', $product->id) }}" class="px-4 py-2 bg-white text-primary rounded-full font-semibold shadow hover:shadow-lg transition">👁 Xem</a>

    <form action="{{ route('checkout.buyNow', $product->id) }}" method="POST">
      @csrf
      <input type="hidden" name="quantity" value="1">
      <button type="submit" class="btn-buy">⚡ Mua ngay</button>
    </form>
  </div>
</article>
