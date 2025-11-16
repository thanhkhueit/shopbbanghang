@props(['products'])

@if($products->isNotEmpty())
<section>
  <div class="bg-red-50 rounded-xl p-4 mb-6 flex flex-col md:flex-row items-center justify-between gap-4">
    <h2 class="text-2xl font-bold text-red-600 flex items-center gap-2">⏱ Flash Sale</h2>
    <p class="font-semibold text-red-600">Kết thúc trong: <span id="flashCountdown">00:00:00</span></p>
  </div>
  <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @foreach($products as $product)
      <div class="bg-white dark:bg-gray-700 border rounded-xl shadow hover:shadow-2xl transition transform hover:-translate-y-1 overflow-hidden relative group p-3">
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
