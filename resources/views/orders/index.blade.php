@extends('layouts.app')

@section('title', 'Đơn hàng của tôi')

@section('content')
<div class="container mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold mb-6">Đơn hàng của tôi</h1>

    @if($orders->isEmpty())
        <p>Bạn chưa có đơn hàng nào.</p>
    @else
        <div class="bg-white rounded-2xl shadow p-4">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b">
                        <th class="py-2 text-left">Mã đơn</th>
                        <th class="py-2 text-left">Ngày đặt</th>
                        <th class="py-2 text-left">Tổng tiền</th>
                        <th class="py-2 text-left">Thanh toán</th>
                        <th class="py-2 text-left">Trạng thái</th>
                        <th class="py-2"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr class="border-b">
                            <td class="py-2">#{{ $order->id }}</td>
                            <td class="py-2">{{ $order->created_at }}</td>
                            <td class="py-2">{{ number_format($order->total ?? 0, 0, ',', '.') }} ₫</td>
                            <td class="py-2">{{ $order->payment_method ?? 'N/A' }}</td>
                            <td class="py-2">{{ $order->status ?? 'pending' }}</td>
                            <td class="py-2">
                                <a href="{{ route('orders.show', $order->id) }}"
                                   class="text-indigo-600 hover:underline text-sm">
                                    Xem chi tiết
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-4">
                {{ $orders->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
