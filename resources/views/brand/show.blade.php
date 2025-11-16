@extends('layouts.app')

@section('title', 'Thương hiệu - MyShop')

@section('content')

<section class="container mx-auto px-4 py-8" x-data="{ activeBrand: {{ $brands->first()->id ?? 'null' }} }">
    <h2 class="text-3xl font-bold mb-6">🏷️ Thương hiệu & Sản phẩm</h2>

    <!-- Thanh chọn Brand -->
    <div class="flex gap-3 mb-6 overflow-x-auto pb-2 scrollbar-hide" x-cloak>
        @foreach($brands as $b)
            <button
                @click="activeBrand = {{ $b->id }}"
                :class="activeBrand === {{ $b->id }}
                    ? 'bg-blue-500 text-white ring-2 ring-blue-300'
                    : 'bg-gray-200 dark:bg-gray-600 text-gray-800 dark:text-gray-200'"
                class="flex flex-col items-center gap-1 px-4 py-2 rounded-full whitespace-nowrap transition hover:scale-105">
                <div class="w-12 h-12 rounded-full overflow-hidden border-2 border-gray-300 dark:border-gray-500">
                    <img src="{{ asset('img/' . ($b->image ?? 'placeholder.png')) }}"
                         alt="{{ $b->name }}"
                         class="w-full h-full object-cover">
                </div>
                <span class="text-sm font-medium truncate max-w-[80px] text-center">{{ $b->name }}</span>
            </button>
        @endforeach
    </div>

    <!-- Sản phẩm của Brand -->
    <div class="space-y-6">
        @foreach($brands as $b)
            <div x-show="activeBrand === {{ $b->id }}" x-transition>
                @if($b->products->isEmpty())
                    <p class="text-gray-500 dark:text-gray-300">❌ Hiện chưa có sản phẩm nào.</p>
                @else
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                        @foreach($b->products as $p)
                            <!-- Card sản phẩm click được -->
                            <a href="{{ route('products.show', $p->id) }}"
                               class="bg-white dark:bg-gray-700 rounded-xl shadow hover:shadow-2xl transition-transform transform hover:-translate-y-1 relative flex flex-col group">
                                
                                <!-- Ảnh -->
                                <div class="relative overflow-hidden rounded-t-xl bg-gray-50">
                                    <img src="{{ asset('img/' . ($p->image ?? 'placeholder.png')) }}"
                                         alt="{{ $p->name }}"
                                         class="w-full h-40 object-contain transition-transform duration-300 group-hover:scale-105"
                                         loading="lazy">
                                    @if($p->discount > 0)
                                        <span class="absolute top-2 left-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-full shadow">
                                            -{{ $p->discount }}%
                                        </span>
                                    @endif
                                </div>

                                <!-- Nội dung -->
                                <div class="p-3 flex flex-col flex-grow text-center">
                                    <h4 class="font-semibold text-gray-800 dark:text-gray-100 line-clamp-2">{{ $p->name }}</h4>
                                    <div class="text-yellow-400 text-sm my-1">
                                        {{-- TODO: thay rating thật từ DB --}}
                                        ⭐⭐⭐⭐☆
                                    </div>
                                    <div>
                                        @if($p->discount > 0)
                                            <span class="line-through text-gray-400 text-sm mr-1">{{ number_format($p->price,0,',','.') }}₫</span>
                                            <span class="text-red-600 font-bold">{{ number_format($p->price * (1 - $p->discount/100),0,',','.') }}₫</span>
                                        @else
                                            <span class="text-red-600 font-bold">{{ number_format($p->price,0,',','.') }}₫</span>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</section>

@endsection
