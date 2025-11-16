@extends('layouts.app')

@section('title', 'Lịch sử đơn hàng')

@section('content')
<div class="min-h-screen bg-gray-100 py-10">
    <div class="max-w-5xl mx-auto space-y-6">

<h1 class="text-3xl font-bold mb-6 text-gray-800 flex items-center gap-2">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
              d="M20 7l-8-4-8 4v10a2 2 0 002 2h12a2 2 0 002-2V7z"/>
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v18"/>
    </svg>
    Lịch sử đơn hàng
</h1>

        {{-- Thông báo --}}
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg shadow">
                {{ session('success') }}
            </div>
        @endif

        @if($orders->isEmpty())
            <p class="text-gray-600">Bạn chưa có đơn hàng nào.</p>
        @else
            <div class="space-y-4">
                @foreach($orders as $order)
                <div class="bg-white rounded-xl shadow p-4 md:p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    
                    {{-- Thông tin cơ bản --}}
                    <div class="flex-1">
                        <p class="text-sm text-gray-500">🆔 Mã đơn: <span class="font-semibold text-blue-600">#{{ $order->id }}</span></p>
                        <p class="text-sm text-gray-500">📅 Ngày đặt: {{ $order->created_at->format('d/m/Y H:i') }}</p>
                        <p class="text-sm text-gray-500">💳 Thanh toán: {{ strtoupper($order->payment_method) }}</p>
                        <p class="text-lg font-bold text-green-600 mt-1">Tổng: {{ number_format($order->total,0,',','.') }}₫</p>
                    </div>

                    {{-- Trạng thái --}}
                    <div>
                        @switch($order->status)
                            @case('pending')
                                <span class="px-3 py-1 rounded-full text-xs bg-yellow-100 text-yellow-700">Chờ xử lý</span>
                                @break
                            @case('processing')
                                <span class="px-3 py-1 rounded-full text-xs bg-blue-100 text-blue-700">Đang xử lý</span>
                                @break
                            @case('completed')
                                <span class="px-3 py-1 rounded-full text-xs bg-green-100 text-green-700">Hoàn thành</span>
                                @break
                            @case('cancelled')
                                <span class="px-3 py-1 rounded-full text-xs bg-red-100 text-red-700">Đã hủy</span>
                                @break
                        @endswitch
                    </div>

                    {{-- Hành động --}}
                    <div class="flex gap-2">
                            <a href="{{ route('orders.show', $order->id) }}"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded shadow transition-colors flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16l4-4-4-4m6 8l4-4-4-4" />
                                </svg>
                                Xem chi tiết
                            </a>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
