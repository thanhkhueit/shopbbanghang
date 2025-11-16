@extends('layouts.app')

@section('title', 'Lịch sử đơn hàng')

@section('content')
<div class="container mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">📜 Lịch sử đơn hàng</h1>

    @if($orders->isEmpty())
        <div class="bg-white shadow rounded-xl p-6 text-center">
            <p class="text-gray-600">Bạn chưa có đơn hàng nào.</p>
            <a href="{{ route('products.index') }}" 
               class="mt-4 inline-block bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-lg font-semibold shadow transition">
                🛒 Tiếp tục mua sắm
            </a>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white shadow rounded-xl overflow-hidden">
                <thead>
                    <tr class="bg-gray-100 text-gray-700 text-left">
                        <th class="py-3 px-4">#</th>
                        <th class="py-3 px-4">Ngày đặt</th>
                        <th class="py-3 px-4">Tổng tiền</th>
                        <th class="py-3 px-4">Trạng thái</th>
                        <th class="py-3 px-4 text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="py-3 px-4 font-semibold">#{{ $order->id }}</td>
                            <td class="py-3 px-4">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-3 px-4 text-red-500 font-bold">
                                {{ number_format($order->total_price, 0, ',', '.') }}₫
                            </td>
                            <td class="py-3 px-4">
                                @switch($order->status)
                                    @case('pending')
                                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-medium">⏳ Chờ xử lý</span>
                                        @break
                                    @case('processing')
                                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-medium">🔄 Đang xử lý</span>
                                        @break
                                    @case('completed')
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium">✅ Hoàn thành</span>
                                        @break
                                    @case('cancelled')
                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-medium">❌ Đã hủy</span>
                                        @break
                                @endswitch
                            </td>
                            <td class="py-3 px-4 text-center">
                                <a href="{{ route('auth.orders.show', $order->id) }}" 
                                   class="text-blue-500 hover:text-blue-700 font-semibold transition">
                                    🔍 Xem chi tiết
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Phân trang --}}
        <div class="mt-6">
            {{ $orders->links('pagination::tailwind') }}
        </div>
    @endif
</div>
@endsection
