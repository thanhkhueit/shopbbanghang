@extends('layouts.app')

@section('title', 'Chi tiết đơn hàng')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">

    {{-- Breadcrumb --}}
    <nav class="text-sm mb-5 text-gray-500">
        <a href="{{ route('orders.index') }}" class="hover:underline">Đơn hàng</a>
        <span> / </span>
        <span class="text-gray-700 font-semibold">#{{ $order->id }}</span>
    </nav>

    {{-- ORDER HEADER --}}
    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <h1 class="text-2xl font-bold mb-2">Đơn hàng #{{ $order->id }}</h1>

        <div class="text-gray-600">
            <p><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
            <p><strong>Trạng thái:</strong>
                @php
                    $statusClasses = [
                        'processing' => 'bg-blue-500',
                        'completed' => 'bg-green-600',
                        'cancelled' => 'bg-red-600',
                    ];
                    $statusClass = $statusClasses[$order->status] ?? 'bg-gray-500';
                @endphp
                <span class="px-2 py-1 rounded text-white {{ $statusClass }}">
                    {{ ucfirst($order->status) }}
                </span>
            </p>
            <p><strong>Phương thức thanh toán:</strong> {{ strtoupper($order->payment_method) }}</p>
        </div>
    </div>


    {{-- SHIPPING INFORMATION --}}
    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4">Thông tin giao hàng</h2>

        <div class="text-gray-700 space-y-1">
            <p><strong>Họ tên:</strong> {{ $order->customer_name }}</p>
            <p><strong>Điện thoại:</strong> {{ $order->customer_phone }}</p>
            <p><strong>Email:</strong> {{ $order->customer_email }}</p>
            <p><strong>Địa chỉ:</strong> {{ $order->customer_address }}</p>

            @if($order->note)
                <p><strong>Ghi chú:</strong> {{ $order->note }}</p>
            @endif
        </div>
    </div>


    {{-- ORDER ITEMS --}}
    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4">Sản phẩm</h2>

        <div class="divide-y">
            @foreach($order->items as $item)
                <div class="py-4 flex items-start gap-4">

                    {{-- IMAGE --}}
                    <div class="w-20 h-20 rounded border overflow-hidden">
                        <img src="{{ $item->product->image ?? '' }}"
                             class="w-full h-full object-cover" alt="">
                    </div>

                    {{-- INFO --}}
                    <div class="flex-1">
                        <h3 class="font-medium text-gray-900">
                            {{ $item->product->name ?? 'Sản phẩm đã xoá' }}
                        </h3>
                        <p class="text-sm text-gray-600">Số lượng: {{ $item->quantity }}</p>
                        <p class="text-sm text-gray-600">Giá: {{ number_format($item->price,0,',','.') }} ₫</p>
                    </div>

                    {{-- TOTAL --}}
                    <div class="min-w-[120px] text-right font-semibold text-gray-900">
                        {{ number_format($item->total,0,',','.') }} ₫
                    </div>

                </div>
            @endforeach
        </div>
    </div>


    {{-- SUMMARY --}}
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-lg font-semibold mb-4">Tổng kết đơn hàng</h2>

        <div class="space-y-2 text-gray-700 text-sm">

            <div class="flex justify-between">
                <span>Tạm tính:</span>
                <span>{{ number_format($order->total - $order->shipping_fee + $order->discount, 0, ',', '.') }} ₫</span>
            </div>

            <div class="flex justify-between">
                <span>Phí vận chuyển:</span>
                <span>{{ number_format($order->shipping_fee ?? 0, 0, ',', '.') }} ₫</span>
            </div>

            <div class="flex justify-between">
                <span>Giảm giá:</span>
                <span>-{{ number_format($order->discount ?? 0, 0, ',', '.') }} ₫</span>
            </div>

            <div class="border-t pt-3 flex justify-between font-semibold text-lg text-gray-900">
                <span>Thành tiền:</span>
                <span>{{ number_format($order->total, 0, ',', '.') }} ₫</span>
            </div>

        </div>

        <a href="{{ route('orders.index') }}"
           class="inline-block mt-6 text-indigo-600 hover:underline text-sm">
            ← Quay lại danh sách đơn hàng
        </a>
    </div>

</div>
@endsection
