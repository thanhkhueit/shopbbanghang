{{-- resources/views/cart/checkout.blade.php --}}
@extends('layouts.app')

@section('title', 'Thanh toán')

@section('content')
@php
    use App\Models\Product;

    // Lấy giỏ từ controller hoặc session
    $rawCart = $cart ?? session('cart', []);

    $cartItems = [];
    $subtotal  = 0;

    foreach ($rawCart as $key => $item) {
        // Số lượng
        $qty = (int)($item['qty'] ?? $item['quantity'] ?? 1);
        if ($qty < 1) $qty = 1;

        // Lấy product_id
        $pid = $item['product_id'] ?? $item['id'] ?? null;
        $product = $pid ? Product::find($pid) : null;

        // Lấy giá: ưu tiên giá trong cart, không có thì lấy giá sản phẩm
        if (is_numeric($item['price'] ?? null)) {
            $price = (float) $item['price'];
        } elseif ($product && is_numeric($product->price)) {
            $price = (float) $product->price;
        } else {
            $price = 0;
        }

        $lineTotal = $price * $qty;
        $subtotal += $lineTotal;

        $cartItems[$key] = array_merge($item, [
            'product_id'  => $pid,
            'qty'         => $qty,
            'price'       => $price,
            '_product'    => $product,
            '_line_total' => $lineTotal,
        ]);
    }

    // Các giá trị còn lại
    $shipping = $shipping ?? 0;
    $discount = $discount ?? 0;
    $total    = $total    ?? ($subtotal + $shipping - $discount);
@endphp

<div class="bg-gray-50 min-h-screen py-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 grid gap-8 lg:grid-cols-3">

        {{-- LEFT: Form thanh toán --}}
        <div class="lg:col-span-2 space-y-6">
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Thông tin thanh toán</h1>
            <p class="text-sm text-gray-500 mb-4">
                Vui lòng điền đầy đủ thông tin để hoàn tất đơn hàng.
            </p>

            <form action="{{ route('checkout.place') }}" method="POST" class="space-y-6">
                @csrf

                {{-- Thông tin khách hàng --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4">
                    <h2 class="text-lg font-semibold text-gray-900">Thông tin khách hàng</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Họ tên</label>
                            <input type="text" name="customer_name"
                                   value="{{ old('customer_name', auth()->user()->name ?? '') }}"
                                   class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                                   required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Số điện thoại</label>
                            <input type="text" name="customer_phone"
                                   value="{{ old('customer_phone') }}"
                                   class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                                   required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" name="customer_email"
                                   value="{{ old('customer_email', auth()->user()->email ?? '') }}"
                                   class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Địa chỉ</label>
                            <input type="text" name="customer_address"
                                   value="{{ old('customer_address') }}"
                                   class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                                   required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Ghi chú cho đơn hàng</label>
                        <textarea name="note" rows="3"
                                  class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                                  placeholder="Ví dụ: Giao giờ hành chính, gọi trước khi giao...">{{ old('note') }}</textarea>
                    </div>
                </div>

                {{-- Phương thức thanh toán --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4">
                    <h2 class="text-lg font-semibold text-gray-900">Phương thức thanh toán</h2>

                    <div class="space-y-3">
                        <label class="flex items-center gap-3 p-3 border rounded-lg cursor-pointer hover:border-indigo-500">
                            <input type="radio" name="payment_method" value="cod" class="text-indigo-600"
                                   {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }}>
                            <div>
                                <div class="text-sm font-medium text-gray-900">Thanh toán khi nhận hàng (COD)</div>
                                <div class="text-xs text-gray-500">Thanh toán tiền mặt khi nhận hàng.</div>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 p-3 border rounded-lg cursor-pointer hover:border-indigo-500">
                            <input type="radio" name="payment_method" value="momo" class="text-indigo-600"
                                   {{ old('payment_method') === 'momo' ? 'checked' : '' }}>
                            <div>
                                <div class="text-sm font-medium text-gray-900">Ví MoMo</div>
                                <div class="text-xs text-gray-500">Chuyển hướng sang cổng thanh toán MoMo.</div>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 p-3 border rounded-lg cursor-pointer hover:border-indigo-500">
                            <input type="radio" name="payment_method" value="paypal" class="text-indigo-600"
                                   {{ old('payment_method') === 'paypal' ? 'checked' : '' }}>
                            <div>
                                <div class="text-sm font-medium text-gray-900">PayPal</div>
                                <div class="text-xs text-gray-500">Thanh toán bằng tài khoản PayPal.</div>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                            class="inline-flex items-center justify-center px-8 py-3 rounded-xl bg-indigo-600 text-white text-sm font-semibold shadow hover:bg-indigo-700 transition">
                        Xác nhận đặt hàng
                    </button>
                </div>
            </form>
        </div>

        {{-- RIGHT: Tóm tắt đơn hàng --}}
        <div class="space-y-4">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Đơn hàng của bạn</h2>

                <div class="space-y-4 max-h-[360px] overflow-y-auto pr-1">
                    @forelse($cartItems as $item)
                        @php
                            $product = $item['_product'] ?? null;
                        @endphp
                        <div class="flex items-center gap-3">
                            <div class="w-16 h-16 rounded-lg bg-gray-50 overflow-hidden flex items-center justify-center border">
                                @if(!empty($item['image']))
                                    <img src="{{ asset('img/' . $item['image']) }}"
                                         alt="{{ $item['name'] ?? ($product->name ?? '') }}"
                                         class="w-full h-full object-contain">
                                @elseif($product && $product->image)
                                    <img src="{{ asset('img/' . $product->image) }}"
                                         alt="{{ $product->name }}"
                                         class="w-full h-full object-contain">
                                @else
                                    <span class="text-xs text-gray-400">No image</span>
                                @endif
                            </div>
                            <div class="flex-1">
                                <div class="text-sm font-medium text-gray-900 line-clamp-2">
                                    {{ $item['name'] ?? ($product->name ?? 'Sản phẩm') }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    SL: {{ $item['qty'] ?? 1 }}
                                </div>
                            </div>
                            <div class="text-sm font-semibold text-gray-900">
                                {{ number_format($item['_line_total'] ?? 0, 0, ',', '.') }}₫
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Giỏ hàng đang trống.</p>
                    @endforelse
                </div>

                <div class="border-t mt-4 pt-4 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tạm tính</span>
                        <span class="font-medium">{{ number_format($subtotal, 0, ',', '.') }}₫</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Phí vận chuyển</span>
                        <span class="font-medium">{{ number_format($shipping, 0, ',', '.') }}₫</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Giảm giá</span>
                        <span class="font-medium text-red-600">-{{ number_format($discount, 0, ',', '.') }}₫</span>
                    </div>
                    <div class="flex justify-between pt-2 border-t mt-2 text-base font-semibold">
                        <span class="text-gray-900">Tổng cộng</span>
                        <span class="text-indigo-600 text-lg">
                            {{ number_format($total, 0, ',', '.') }}₫
                        </span>
                    </div>
                </div>
            </div>

            <a href="{{ route('cart.index') }}"
               class="block text-center text-sm text-indigo-600 hover:text-indigo-700">
                ⬅ Quay lại giỏ hàng
            </a>
        </div>
    </div>
</div>
@endsection
