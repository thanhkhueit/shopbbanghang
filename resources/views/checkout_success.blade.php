@extends('layouts.app')

@section('title', 'Đặt hàng thành công')

@section('content')
<div class="min-h-screen bg-gray-100 flex items-center justify-center py-10">
    <div class="bg-white rounded-2xl shadow-lg p-8 text-center max-w-lg w-full">
        <div class="flex justify-center mb-4">
            <svg class="w-16 h-16 text-green-500" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9 12l2 2l4-4m6 2a9 9 0 11-18 0a9 9 0 0118 0z" />
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-gray-800 mb-2">🎉 Đặt hàng thành công!</h1>
        <p class="text-gray-600 mb-6">
            Cảm ơn bạn đã mua sắm tại <span class="font-semibold text-primary">MyShop</span>.  
            Chúng tôi sẽ liên hệ và giao hàng sớm nhất có thể 🚚.
        </p>
        <div class="flex justify-center gap-4">
            <a href="{{ route('home') }}"
               class="px-5 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg shadow">
                🏠 Về trang chủ
            </a>
            <a href="{{ route('orders.index') }}"
               class="px-5 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg shadow">
                📦 Xem đơn hàng
            </a>
        </div>
    </div>
</div>
@endsection
