@extends('layouts')

@section('title', 'Quản lý Đơn hàng')

@section('content')
<div class="bg-white rounded-xl shadow p-6">
    <h1 class="text-2xl font-bold mb-6 text-gray-700">📦 Quản lý Đơn hàng</h1>

    {{-- Hiển thị thông báo --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto rounded-lg border border-gray-200">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gradient-to-r from-gray-50 to-gray-100 text-gray-700 uppercase text-xs tracking-wide">
                    <th class="p-3 text-left">Khách hàng</th>
                    <th class="p-3 text-left">SĐT</th>
                    <th class="p-3 text-left">Địa chỉ</th>
                    <th class="p-3 text-center">Tổng tiền</th>
                    <th class="p-3 text-center">Trạng thái</th>
                    <th class="p-3 text-center">Hành động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($orders as $order)
                @php
                    $statusColors = [
                        'pending' => 'bg-yellow-500',
                        'processing' => 'bg-blue-500',
                        'completed' => 'bg-green-500',
                        'cancelled' => 'bg-red-500',
                    ];
                @endphp
                <tr class="hover:bg-gray-50 transition">
                    <td class="p-3 font-medium text-gray-800">{{ $order->customer_name }}</td>
                    <td class="p-3 text-gray-600">{{ $order->customer_phone }}</td>
                    <td class="p-3 text-gray-500">{{ $order->customer_address }}</td>
                    <td class="p-3 text-center font-semibold text-green-600">
                        {{ number_format($order->total,0,',','.') }}₫
                    </td>
                    <td class="p-3 text-center">
                        <span class="px-3 py-1 rounded-full text-white text-xs font-semibold {{ $statusColors[$order->status] ?? 'bg-gray-500' }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="p-3 text-center flex justify-center gap-2">
                        {{-- Form cập nhật --}}
                        <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="inline-flex items-center gap-2">
                            @csrf
                            <select name="status" class="border rounded px-2 py-1 text-sm focus:ring-2 focus:ring-blue-400">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Đang xử lý</option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Hoàn tất</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                            </select>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm shadow">
                                💾 Lưu
                            </button>
                        </form>

                        {{-- Xem chi tiết --}}
                        <a href="{{ route('admin.orders.show', $order->id) }}" 
                           class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-1 rounded text-sm shadow">
                            👁 Xem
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
</div>
@endsection
