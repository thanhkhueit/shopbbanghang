{{-- resources/views/cart/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Giỏ hàng')

@section('content')
<div class="container mx-auto px-4 py-10">

    <h1 class="text-2xl md:text-3xl font-bold mb-6 flex items-center gap-2">
        🛒 Giỏ hàng của bạn
    </h1>

    {{-- Nếu giỏ hàng trống --}}
    @if(empty($totals['items']) || count($totals['items']) === 0)
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-8 text-center">
            <p class="text-lg mb-4">Giỏ hàng của bạn đang trống.</p>
            <a href="{{ route('products.index') }}"
               class="inline-block px-6 py-3 bg-primary text-white rounded-full hover:bg-secondary transition">
                Tiếp tục mua sắm
            </a>
        </div>
        @return
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Danh sách sản phẩm trong giỏ --}}
        <div class="lg:col-span-2 space-y-4" id="cart-list">

            @foreach($totals['items'] as $id => $item)
                @php
                    $qty = (int) ($item['qty'] ?? 1);
                    $price = (int) ($item['unit_price'] ?? 0);
                    $name = $item['name'] ?? 'Sản phẩm';
                    $image = $item['image'] ?? 'placeholder.png';
                    $subtotal = $item['total'] ?? ($qty * $price);
                @endphp

                <div class="cart-item flex items-center gap-3 bg-white dark:bg-gray-800 rounded-2xl shadow p-4 transition hover:shadow-lg"
                     data-id="{{ $id }}">

                    {{-- Checkbox --}}
                    <input type="checkbox"
                           class="item-checkbox w-5 h-5 text-pink-500 focus:ring-pink-400 rounded"
                           data-id="{{ $id }}">

                    {{-- Ảnh --}}
                    <img src="{{ $image }}"
                         class="w-20 h-20 rounded-lg object-cover shadow"
                         alt="{{ $name }}">

                    {{-- Thông tin --}}
                    <div class="flex-1 min-w-0">
                        <h2 class="font-semibold text-gray-800 dark:text-gray-100 truncate">
                            {{ $name }}
                        </h2>
                        <p class="text-pink-500 font-bold">
                            {{ number_format($price, 0, ',', '.') }}₫
                        </p>

                        {{-- Số lượng --}}
                        <div class="flex items-center gap-2 mt-2">
                            <button type="button"
                                    onclick="changeQuantity('{{ $id }}', -1)"
                                    class="w-8 h-8 border rounded flex items-center justify-center hover:bg-gray-200 dark:hover:bg-gray-700">−</button>

                            <input type="number"
                                   value="{{ $qty }}"
                                   min="1"
                                   class="quantity-input w-12 text-center border rounded dark:bg-gray-900 dark:text-gray-100"
                                   data-id="{{ $id }}">

                            <button type="button"
                                    onclick="changeQuantity('{{ $id }}', 1)"
                                    class="w-8 h-8 border rounded flex items-center justify-center hover:bg-gray-200 dark:hover:bg-gray-700">+</button>
                        </div>
                    </div>

                    {{-- Thành tiền + Xoá --}}
                    <div class="flex flex-col items-end gap-2">
                        <p class="font-bold subtotal text-pink-500" data-id="{{ $id }}">
                            {{ number_format($subtotal, 0, ',', '.') }}₫
                        </p>

                        <form action="{{ route('cart.remove', $id) }}"
                              method="POST"
                              class="inline"
                              onsubmit="return confirm('Xóa sản phẩm này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="text-sm text-red-500 hover:text-red-700">
                                Xóa
                            </button>
                        </form>
                    </div>

                </div>
            @endforeach

        </div>

        {{-- Tóm tắt đơn hàng --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-6 h-fit">
            <h2 class="text-xl font-semibold mb-4">Tóm tắt đơn hàng</h2>

            <div class="flex justify-between mb-2">
                <span class="text-gray-600 dark:text-gray-300">Tạm tính</span>
                <span class="font-semibold" id="subtotal-text">
                    {{ number_format($totals['subtotal'], 0, ',', '.') }}₫
                </span>
            </div>

            <hr class="my-3">

            <div class="flex justify-between items-center mb-4">
                <span class="text-lg font-semibold">Tổng cộng</span>
                <span class="text-2xl font-bold text-pink-500" id="total-text">
                    {{ number_format($totals['total'], 0, ',', '.') }}₫
                </span>
            </div>

            <a href="{{ route('checkout') }}"
               class="block w-full text-center bg-primary text-white py-3 rounded-xl font-semibold hover:bg-secondary transition mb-3">
                Tiến hành thanh toán
            </a>

            <a href="{{ route('products.index') }}"
               class="block w-full text-center border border-gray-300 dark:border-gray-600 py-3 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                ← Tiếp tục mua sắm
            </a>
        </div>
    </div>
</div>
@endsection
