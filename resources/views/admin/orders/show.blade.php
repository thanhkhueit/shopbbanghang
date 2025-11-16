@extends('layouts.admin')

@section('title', 'Chi tiết đơn hàng #' . $order->id)

@section('content')
<div class="min-h-screen p-6 bg-gray-100 dark:bg-gray-900 transition-colors duration-300">

    <!-- Header -->
    <div class="mb-6 flex items-center justify-between">
    <h1 class="flex items-center text-3xl font-bold text-gray-800 dark:text-gray-100 gap-2">
        <!-- Heroicons Cube Icon -->
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4v10l8 4 8-4V7z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v18" />
        </svg>
        Chi tiết đơn hàng {{ $order->id }}
    </h1>
        <a href="{{ route('admin.orders.index') }}" 
           class="px-4 py-2 bg-gray-300 dark:bg-gray-700 hover:bg-gray-400 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-100 rounded-lg transition">← Quay lại</a>
    </div>

    <div x-data="{ tab: 'info' }" class="bg-white dark:bg-gray-800 shadow-lg rounded-2xl p-6 max-w-5xl mx-auto">
        <!-- Tab buttons -->
        <div class="flex border-b border-gray-200 dark:border-gray-700 mb-4">
            <button @click="tab='info'" :class="tab==='info' ? 'border-b-2 border-indigo-500 text-indigo-600 dark:text-indigo-400' : 'text-gray-500 dark:text-gray-300'" class="px-4 py-2 font-medium">Thông tin</button>
            <button @click="tab='summary'" :class="tab==='summary' ? 'border-b-2 border-indigo-500 text-indigo-600 dark:text-indigo-400' : 'text-gray-500 dark:text-gray-300'" class="px-4 py-2 font-medium">Tổng quan</button>
            <button @click="tab='products'" :class="tab==='products' ? 'border-b-2 border-indigo-500 text-indigo-600 dark:text-indigo-400' : 'text-gray-500 dark:text-gray-300'" class="px-4 py-2 font-medium">Sản phẩm</button>
        </div>

        <!-- Tab content -->
        <div x-show="tab==='info'" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Thông tin khách hàng -->
                <div class="space-y-3">
                    <label class="font-medium text-gray-700 dark:text-gray-200">Tên khách hàng</label>
                    <input type="text" value="{{ $order->customer_name ?? $order->user->name ?? 'Khách' }}" readonly class="w-full border rounded-lg px-3 py-2 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100">

                    <label class="font-medium text-gray-700 dark:text-gray-200">Email</label>
                    <input type="text" value="{{ $order->customer_email ?? $order->user->email ?? '-' }}" readonly class="w-full border rounded-lg px-3 py-2 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100">

                    <label class="font-medium text-gray-700 dark:text-gray-200">SĐT</label>
                    <input type="text" value="{{ $order->customer_phone ?? '-' }}" readonly class="w-full border rounded-lg px-3 py-2 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100">

                    <label class="font-medium text-gray-700 dark:text-gray-200">Địa chỉ</label>
                    <input type="text" value="{{ $order->customer_address ?? '-' }}" readonly class="w-full border rounded-lg px-3 py-2 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100">
                </div>

                <!-- Thông tin đơn hàng -->
                <div class="space-y-3">
                    <label class="font-medium text-gray-700 dark:text-gray-200">ID đơn hàng</label>
                    <input type="text" value="#{{ $order->id }}" readonly class="w-full border rounded-lg px-3 py-2 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100">

                    <label class="font-medium text-gray-700 dark:text-gray-200">Trạng thái</label>
                    @php
                        $statusMap = [
                            'pending' => ['label'=>'Chờ xử lý','color'=>'yellow','icon'=>'⏳'],
                            'processing' => ['label'=>'Đang xử lý','color'=>'yellow','icon'=>'⏳'],
                            'completed' => ['label'=>'Hoàn thành','color'=>'green','icon'=>'✅'],
                            'cancelled' => ['label'=>'Đã hủy','color'=>'red','icon'=>'❌'],
                        ];
                        $status = $statusMap[$order->status] ?? ['label'=>ucfirst($order->status),'color'=>'gray','icon'=>'ℹ️'];
                    @endphp
                    <input type="text" value="{{ $status['icon'] }} {{ $status['label'] }}" readonly class="w-full border rounded-lg px-3 py-2 bg-{{ $status['color'] }}-100 dark:bg-{{ $status['color'] }}-600 text-{{ $status['color'] }}-800 dark:text-{{ $status['color'] }}-100">

                    <label class="font-medium text-gray-700 dark:text-gray-200">Thanh toán</label>
                    @php
                        $paymentMap = [
                            'cash' => 'Tiền mặt',
                            'bank_transfer' => 'Chuyển khoản',
                            'credit_card' => 'Thẻ tín dụng',
                            'paypal' => 'Paypal',
                        ];
                    @endphp
                    <input type="text" value="{{ $paymentMap[$order->payment_method] ?? $order->payment_method }}" readonly class="w-full border rounded-lg px-3 py-2 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100">

                    <label class="font-medium text-gray-700 dark:text-gray-200">Ngày tạo</label>
                    <input type="text" value="{{ $order->created_at->format('d/m/Y H:i') }}" readonly class="w-full border rounded-lg px-3 py-2 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100">
                </div>
            </div>

            <!-- Hành động -->
            <div class="mt-6 flex flex-col md:flex-row gap-2">
                <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="flex-1">
                    @csrf
                    @method('PATCH')
                    <select name="status" onchange="this.form.submit()" 
                            class="w-full border rounded-lg px-3 py-2 text-gray-800 dark:text-gray-100 bg-white dark:bg-gray-700">
                        <option value="pending" {{ $order->status==='pending' ? 'selected' : '' }}>Chờ xử lý</option>
                        <option value="processing" {{ $order->status==='processing' ? 'selected' : '' }}>Đang xử lý</option>
                        <option value="completed" {{ $order->status==='completed' ? 'selected' : '' }}>Hoàn thành</option>
                        <option value="cancelled" {{ $order->status==='cancelled' ? 'selected' : '' }}>Đã hủy</option>
                    </select>
                </form>

                <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST"
                      onsubmit="return confirm('Bạn có chắc muốn xóa đơn hàng này?');" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg shadow transition">🗑️ Xóa đơn hàng</button>
                </form>
            </div>
        </div>

        <!-- Tab Tổng quan -->
        <div x-show="tab==='summary'" class="space-y-3">
            <p><span class="font-medium">Tổng sản phẩm:</span> {{ $order->items->count() }}</p>
            <p><span class="font-medium">Tổng tiền:</span> <span class="text-green-600 font-bold">{{ number_format($order->total) }}₫</span></p>
        </div>

        <!-- Tab Sản phẩm -->
        <div x-show="tab==='products'" class="overflow-x-auto">
            <table class="min-w-full table-auto border-collapse">
                <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase text-sm">
                    <tr>
                        <th class="p-3 border">Hình ảnh</th>
                        <th class="p-3 border">Tên sản phẩm</th>
                        <th class="p-3 border">Số lượng</th>
                        <th class="p-3 border">Giá</th>
                        <th class="p-3 border">Tổng</th>
                    </tr>
                </thead>
                <tbody class="text-gray-800 dark:text-gray-200">
                    @foreach($order->items as $item)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        <td class="p-3 border">
                            <img src="{{ $item->product->image ? asset('img/' . $item->product->image) : 'https://via.placeholder.com/50' }}" 
                                 class="w-12 h-12 object-cover rounded-lg">
                        </td>
                        <td class="p-3 border">{{ $item->product->name ?? 'Sản phẩm đã xóa' }}</td>
                        <td class="p-3 border text-center">{{ $item->quantity }}</td>
                        <td class="p-3 border text-right">{{ number_format($item->price) }}₫</td>
                        <td class="p-3 border text-right">{{ number_format($item->price * $item->quantity) }}₫</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

</div>
@endsection
