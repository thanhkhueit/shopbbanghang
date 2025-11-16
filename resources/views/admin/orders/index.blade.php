@extends('layouts.admin')

@section('title', 'Danh sách đơn hàng')

@section('content')
<div class="min-h-screen p-6 bg-gray-100 dark:bg-gray-900 transition-colors duration-300">

    <h1 class="text-3xl font-bold mb-6 text-gray-800 dark:text-gray-100 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9h14l-2-9M7 13h10" />
        </svg>
        Danh sách đơn hàng
    </h1>

    {{-- Form tìm kiếm & lọc --}}
    <div class="mb-4 bg-white dark:bg-gray-800 p-4 rounded-2xl shadow-lg flex flex-col md:flex-row gap-4 items-center">
        <form method="GET" class="flex flex-1 gap-2 flex-wrap">
            <input type="text" name="customer_name" value="{{ request('customer_name') }}" placeholder="Tên khách hàng"
                   class="px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100 w-full md:w-auto flex-1">

            <select name="status" class="px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100">
                <option value="">Tất cả trạng thái</option>
                <option value="pending" {{ request('status')=='pending' ? 'selected' : '' }}>Chờ xử lý</option>
                <option value="processing" {{ request('status')=='processing' ? 'selected' : '' }}>Đang xử lý</option>                
                <option value="completed" {{ request('status')=='completed' ? 'selected' : '' }}>Hoàn thành</option>
                <option value="cancelled" {{ request('status')=='cancelled' ? 'selected' : '' }}>Đã hủy</option>
            </select>

            <input type="date" name="from_date" value="{{ request('from_date') }}"
                   class="px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100">
            <input type="date" name="to_date" value="{{ request('to_date') }}"
                   class="px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100">

            <button type="submit" class="flex items-center bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded-lg shadow transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                Tìm kiếm
            </button>
        </form>
    </div>

    <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded-2xl shadow-2xl p-4 transition-colors duration-300">
        <table class="min-w-full divide-y divide-gray-300 dark:divide-gray-700 text-sm text-gray-800 dark:text-gray-200">
            <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase text-xs tracking-wide">
                <tr>
                    <th class="px-4 py-2 text-center">ID</th>
                    <th class="px-4 py-2 text-left">Người đặt</th>
                    <th class="px-4 py-2 text-right">Tổng tiền</th>
                    <th class="px-4 py-2 text-left">Sản phẩm</th>
                    <th class="px-4 py-2 text-center">Trạng thái</th>
                    <th class="px-4 py-2 text-center">Thanh toán</th>
                    <th class="px-4 py-2 text-center">Ngày tạo</th>
                    <th class="px-4 py-2 text-center">Hành động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($orders as $order)
                <tr class="hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-200 rounded-lg">
                    <td class="px-4 py-2 text-center font-medium">{{ $order->id }}</td>
                    <td class="px-4 py-2">{{ $order->customer_name ?? $order->user->name ?? 'Khách' }}</td>
                    <td class="px-4 py-2 text-right font-semibold text-green-600 dark:text-green-400">
                        {{ number_format($order->total) }}₫
                    </td>
                    <td class="px-4 py-2">
                        @foreach($order->items as $item)
                        <div class="flex items-center gap-2 mb-1">
                            <img src="{{ $item->product->image ? asset('img/' . $item->product->image) : 'https://via.placeholder.com/30' }}" 
                                 class="w-8 h-8 object-cover rounded-lg border border-gray-300 dark:border-gray-600">
                            <span>{{ $item->product->name ?? 'Sản phẩm đã xóa' }} (x{{ $item->quantity }})</span>
                        </div>
                        @endforeach
                    </td>
                    {{-- Trạng thái --}}
                    <td class="px-4 py-2 text-center">
                        @php
                            $statusMap = [
                                'pending' => ['label'=>'Chờ xử lý','color'=>'yellow','icon'=>'⏳'],
                                'processing' => ['label'=>'Đang xử lý','color'=>'yellow','icon'=>'⏳'],
                                'completed' => ['label'=>'Hoàn thành','color'=>'green','icon'=>'✅'],
                                'cancelled' => ['label'=>'Đã hủy','color'=>'red','icon'=>'❌'],
                            ];
                            $status = $statusMap[$order->status] ?? ['label'=>ucfirst($order->status),'color'=>'gray','icon'=>'ℹ️'];
                        @endphp
                        <span class="inline-flex items-center gap-1 px-2 py-1 text-xs rounded-full
                            bg-{{ $status['color'] }}-100 text-{{ $status['color'] }}-800
                            dark:bg-{{ $status['color'] }}-600 dark:text-{{ $status['color'] }}-100">
                            {{ $status['icon'] }} {{ $status['label'] }}
                        </span>
                    </td>
                    {{-- Thanh toán --}}
                    <td class="px-4 py-2 text-center">
                        @php
                            $paymentMap = [
                                'cash' => 'Tiền mặt',
                                'bank_transfer' => 'Chuyển khoản',
                                'credit_card' => 'Thẻ tín dụng',
                                'paypal' => 'Paypal',
                            ];
                        @endphp
                        {{ $paymentMap[$order->payment_method] ?? $order->payment_method }}
                    </td>
                    <td class="px-4 py-2 text-center">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-2 text-center">
                    <div class="flex flex-col md:flex-row items-center justify-center gap-2">
                        {{-- Xem chi tiết --}}
                        <a href="{{ route('admin.orders.show', $order->id) }}" 
                        class="inline-flex items-center gap-1 bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-2xl shadow transition transform hover:scale-105 text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z" />
                            </svg>
                            Xem
                        </a>

                        {{-- Cập nhật trạng thái --}}
                        <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <select name="status" onchange="this.form.submit()" 
                                    class="border border-gray-300 dark:border-gray-600 rounded-lg px-2 py-1 text-sm bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100">
                                <option value="pending" {{ $order->status==='pending' ? 'selected' : '' }}>Chờ xử lý</option>
                                <option value="processing" {{ $order->status==='processing' ? 'selected' : '' }}>Đang xử lý</option>
                                <option value="completed" {{ $order->status==='completed' ? 'selected' : '' }}>Hoàn thành</option>
                                <option value="cancelled" {{ $order->status==='cancelled' ? 'selected' : '' }}>Đã hủy</option>
                            </select>
                        </form>

                        {{-- Xóa đơn hàng --}}
                        <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" class="inline"
                            onsubmit="return confirm('Bạn có chắc muốn xóa đơn hàng này?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-1 bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-2xl shadow transition transform hover:scale-105 text-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a2 2 0 00-2 2v0a2 2 0 002 2h4a2 2 0 002-2v0a2 2 0 00-2-2m-4 0v0" />
                                </svg>
                                Xóa
                            </button>
                        </form>
                    </div>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-6 text-gray-400 dark:text-gray-300">Không có đơn hàng nào</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $orders->withQueryString()->links('pagination::tailwind') }}
    </div>
</div>
@endsection
