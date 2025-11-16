@extends('layouts.admin')

@section('title', 'Quản lý phản hồi đơn hàng')

@section('content')
<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">💬 Phản hồi đơn hàng</h2>
    <table class="table-auto w-full border">
        <thead class="bg-gray-200">
            <tr>
                <th class="border px-4 py-2">ID</th>
                <th class="border px-4 py-2">Người dùng</th>
                <th class="border px-4 py-2">Đơn hàng</th>
                <th class="border px-4 py-2">Đánh giá</th>
                <th class="border px-4 py-2">Bình luận</th>
                <th class="border px-4 py-2">Ngày gửi</th>
                <th class="border px-4 py-2">Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($feedbacks as $fb)
            <tr>
                <td class="border px-4 py-2">{{ $fb->id }}</td>
                <td class="border px-4 py-2">{{ $fb->user->name ?? 'Khách' }}</td>
                <td class="border px-4 py-2">#{{ $fb->order->id }}</td>
                <td class="border px-4 py-2">{{ str_repeat('★', $fb->rating) }}</td>
                <td class="border px-4 py-2">{{ $fb->comment }}</td>
                <td class="border px-4 py-2">{{ $fb->created_at->format('d/m/Y H:i') }}</td>
                <td class="border px-4 py-2">
                    <form action="{{ route('admin.feedbacks.destroy', $fb->id) }}" method="POST" onsubmit="return confirm('Xoá phản hồi này?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded">Xoá</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
