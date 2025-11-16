@extends('layouts.app')

@section('title', 'Chi tiết đơn hàng #' . $order->id)

@section('content')
<div class="min-h-screen p-6 bg-gray-100">

  <!-- Header -->
  <div class="mb-6 flex items-center justify-between">
    <h1 class="text-3xl font-bold text-gray-800">📦 Chi tiết đơn hàng #{{ $order->id }}</h1>
    <a href="{{ route('auth.orders.index') }}" 
       class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg transition">← Quay lại</a>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

    <!-- Thông tin khách hàng -->
    <div class="bg-white shadow-lg rounded-2xl p-6">
      <h2 class="font-semibold text-lg mb-4">👤 Thông tin khách hàng</h2>
      <p><span class="font-medium">Tên:</span> {{ $order->customer_name ?? $order->user->name ?? 'Khách' }}</p>
      <p><span class="font-medium">Email:</span> {{ $order->customer_email ?? $order->user->email ?? '-' }}</p>
      <p><span class="font-medium">SĐT:</span> {{ $order->customer_phone ?? '-' }}</p>
      <p><span class="font-medium">Địa chỉ:</span> {{ $order->customer_address ?? '-' }}</p>
    </div>

    <!-- Thông tin đơn hàng -->
    <div class="bg-white shadow-lg rounded-2xl p-6">
      <h2 class="font-semibold text-lg mb-4">📝 Thông tin đơn hàng</h2>
      <p><span class="font-medium">ID:</span> #{{ $order->id }}</p>
      <p>
        <span class="font-medium">Trạng thái:</span>
        @if($order->status === 'pending')
          <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-sm">Chờ xử lý</span>
        @elseif($order->status === 'completed')
          <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-sm">Hoàn thành</span>
        @elseif($order->status === 'cancelled')
          <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-sm">Đã hủy</span>
        @else
          <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-sm">{{ $order->status }}</span>
        @endif
      </p>
      <p><span class="font-medium">Thanh toán:</span> {{ strtoupper(str_replace('_',' ',$order->payment_method)) }}</p>
      <p><span class="font-medium">Ngày tạo:</span> {{ $order->created_at->format('d/m/Y H:i') }}</p>

      <!-- Cập nhật trạng thái -->
      <form action="{{ route('auth.orders.update', $order->id) }}" method="POST" class="mt-4">
        @csrf
        @method('PATCH')
        <label class="font-medium">Cập nhật trạng thái:</label>
        <select name="status" onchange="this.form.submit()" class="border rounded-lg px-3 py-2 w-full mt-1">
          <option value="pending" {{ $order->status==='pending' ? 'selected' : '' }}>Chờ xử lý</option>
          <option value="completed" {{ $order->status==='completed' ? 'selected' : '' }}>Hoàn thành</option>
          <option value="cancelled" {{ $order->status==='cancelled' ? 'selected' : '' }}>Đã hủy</option>
        </select>
      </form>

      <!-- Xóa đơn hàng -->
      <form action="{{ route('auth.orders.destroy', $order->id) }}" method="POST" class="mt-4"
            onsubmit="return confirm('Bạn có chắc muốn xóa đơn hàng này?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="w-full py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg transition">🗑️ Xóa đơn hàng</button>
      </form>
    </div>

    <!-- Tổng quan -->
    <div class="bg-white shadow-lg rounded-2xl p-6">
      <h2 class="font-semibold text-lg mb-4">💰 Tổng quan</h2>
      <p><span class="font-medium">Tổng sản phẩm:</span> {{ $order->items->count() }}</p>
      <p><span class="font-medium">Tổng tiền:</span> <span class="text-green-600 font-bold">{{ number_format($order->total) }}₫</span></p>
    </div>
  </div>

  <!-- Danh sách sản phẩm -->
  <div class="bg-white shadow-lg rounded-2xl p-6">
    <h2 class="font-semibold text-lg mb-4">📦 Sản phẩm</h2>
    <div class="overflow-x-auto">
      <table class="min-w-full table-auto border-collapse">
        <thead class="bg-gray-50 text-gray-700 uppercase text-sm">
          <tr>
            <th class="p-3 border">Hình ảnh</th>
            <th class="p-3 border">Tên sản phẩm</th>
            <th class="p-3 border">Số lượng</th>
            <th class="p-3 border">Giá</th>
            <th class="p-3 border">Tổng</th>
          </tr>
        </thead>
        <tbody class="text-gray-800">
          @foreach($order->items as $item)
          <tr class="hover:bg-gray-50 transition">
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
