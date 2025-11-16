@extends('layouts.admin')

@section('title', 'Quản lý Bình luận')

@section('content')
<div class="min-h-screen p-6 bg-gray-100 dark:bg-gray-900 transition-colors duration-300" x-data="{ openModal: false, modalContent: {} }">
    <h2 class="flex items-center text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100 gap-2">
        <!-- Heroicons Chat Bubble Icon -->
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.953 9.953 0 01-4-.8L3 20l1.8-4a9.953 9.953 0 01-.8-4c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
        </svg>
        Danh sách Bình luận
    </h2>
    <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded-2xl shadow-lg">
        <table class="min-w-full table-auto border-collapse">
            <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase text-sm">
                <tr>
                    <th class="p-3 border">ID</th>
                    <th class="p-3 border">Người dùng</th>
                    <th class="p-3 border">Sản phẩm</th>
                    <th class="p-3 border">Nội dung</th>
                    <th class="p-3 border">Rating</th>
                    <th class="p-3 border">Trạng thái</th>
                    <th class="p-3 border">Hành động</th>
                </tr>
            </thead>
            <tbody class="text-gray-800 dark:text-gray-200">
                @foreach($comments as $comment)
                @php
                    $statusMap = [
                        'approved' => ['label'=>'Đã duyệt','color'=>'green','icon'=>'✅'],
                        'pending'  => ['label'=>'Chờ duyệt','color'=>'yellow','icon'=>'⏳'],
                    ];
                    $status = $statusMap[$comment->status] ?? ['label'=>ucfirst($comment->status),'color'=>'gray','icon'=>'ℹ️'];
                @endphp
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <td class="p-3 border">{{ $comment->id }}</td>
                    <td class="p-3 border">{{ $comment->user->name ?? 'Khách' }}</td>
                    <td class="p-3 border">{{ $comment->product->name ?? '-' }}</td>
                    <td class="p-3 border cursor-pointer text-blue-500 hover:underline"
                        @click="modalContent = {{ json_encode($comment) }}; openModal = true">
                        {{ Str::limit($comment->content, 50) }}
                    </td>
                    <td class="p-3 border">{{ $comment->rating }} ⭐</td>
                    <td class="p-3 border">
                        <span class="inline-flex items-center gap-1 px-2 py-1 text-xs rounded-full
                                     bg-{{ $status['color'] }}-100 text-{{ $status['color'] }}-800
                                     dark:bg-{{ $status['color'] }}-600 dark:text-{{ $status['color'] }}-100">
                            {{ $status['icon'] }} {{ $status['label'] }}
                        </span>
                    </td>
                    <td class="p-3 border flex gap-2">
                        @if($comment->status !== 'approved')
                        <form action="{{ route('admin.comments.approve', $comment->id) }}" method="POST">
                            @csrf
                            <button class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg shadow transition">Duyệt</button>
                        </form>
                        @endif

                        <form action="{{ route('admin.comments.destroy', $comment->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa bình luận này?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg shadow transition">Xóa</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $comments->links() }}
    </div>

    {{-- Modal Chi tiết bình luận với nút Duyệt/Xóa --}}
    <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
         x-transition.opacity>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 w-full max-w-md"
             @click.away="openModal = false">
            <h3 class="text-xl font-bold mb-4 text-gray-800 dark:text-gray-100">💬 Chi tiết bình luận</h3>
            <p><span class="font-semibold">ID:</span> <span x-text="modalContent.id"></span></p>
            <p><span class="font-semibold">Người dùng:</span> <span x-text="modalContent.user ? modalContent.user.name : 'Khách'"></span></p>
            <p><span class="font-semibold">Sản phẩm:</span> <span x-text="modalContent.product ? modalContent.product.name : '-'"></span></p>
            <p><span class="font-semibold">Nội dung:</span> <span x-text="modalContent.content"></span></p>
            <p><span class="font-semibold">Rating:</span> <span x-text="modalContent.rating + ' ⭐'"></span></p>
            <p><span class="font-semibold">Trạng thái:</span>
                <span x-text="modalContent.status === 'approved' ? '✅ Đã duyệt' : '⏳ Chờ duyệt'"></span>
            </p>

            <div class="mt-4 flex flex-col md:flex-row gap-2">
                {{-- Duyệt --}}
                <template x-if="modalContent.status !== 'approved'">
                    <form :action="`/admin/comments/${modalContent.id}/approve`" method="POST" class="flex-1">
                        @csrf
                        <button class="w-full bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow transition">Duyệt</button>
                    </form>
                </template>

                {{-- Xóa --}}
                <form :action="`/admin/comments/${modalContent.id}`" method="POST" class="flex-1"
                      onsubmit="return confirm('Bạn có chắc muốn xóa bình luận này?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow transition">Xóa</button>
                </form>
            </div>

            <div class="text-right mt-4">
                <button @click="openModal = false"
                        class="px-4 py-2 bg-gray-300 dark:bg-gray-700 hover:bg-gray-400 dark:hover:bg-gray-600 rounded-lg shadow">
                    Đóng
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
