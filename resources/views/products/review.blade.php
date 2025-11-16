@extends('layouts.app')

@section('title', 'Đặt hàng thành công')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center bg-gray-50 px-6 py-10 space-y-8">

    {{-- Icon check thành công --}}
    <div class="w-24 h-24 rounded-full bg-green-100 flex items-center justify-center animate-bounce">
        <span class="text-5xl">✅</span>
    </div>

    {{-- Tiêu đề --}}
    <h1 class="text-3xl font-extrabold text-gray-800 text-center">
        Đặt hàng thành công!
    </h1>
    <p class="text-gray-500 text-lg text-center max-w-md">
        Cảm ơn bạn đã tin tưởng mua hàng tại <span class="font-semibold text-black">MyShop</span>.
    </p>

    {{-- Mã đơn hàng --}}
    @if($order)
        <div class="bg-white rounded-xl shadow-md px-6 py-4 text-center">
            <p class="text-gray-600">Mã đơn hàng của bạn</p>
            <p class="text-xl font-bold text-gray-900"> {{ $order->id }}</p>
        </div>
    @endif

    
    {{-- Nút hành động --}}
    <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto justify-center mt-6">
        <a href="{{ url()->previous() }}"
           class="w-full sm:w-auto flex items-center justify-center gap-2 bg-gray-300 text-gray-800 px-8 py-3 rounded-xl font-semibold hover:bg-gray-400 hover:scale-105 transition transform">
           🔙 Quay lại
        </a>

        {{-- Nút về trang chủ --}}
        <a href="{{ route('home') }}" 
        class="w-full sm:w-auto flex items-center justify-center gap-2 bg-black text-white px-8 py-3 rounded-xl font-semibold hover:opacity-90 hover:scale-105 transition transform">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7m-9 2v8m0-8h8v8"/>
            </svg>
            Về trang chủ
        </a>

        {{-- Nút xem đơn hàng --}}
        <a href="{{ route('orders.show', $order->id ?? 0) }}" 
        class="w-full sm:w-auto flex items-center justify-center gap-2 bg-gray-200 text-gray-800 dark:bg-gray-700 dark:text-gray-100 px-8 py-3 rounded-xl font-semibold hover:bg-gray-300 dark:hover:bg-gray-600 hover:scale-105 transition transform">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0H4"/>
            </svg>
            Xem đơn hàng
        </a>

        {{-- Nút liên hệ hỗ trợ --}}
        <a href="{{ route('contact') }}" 
        class="w-full sm:w-auto flex items-center justify-center gap-2 bg-purple-600 text-white px-8 py-3 rounded-xl font-semibold hover:bg-purple-700 hover:scale-105 transition transform">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h2l3.6 7.59a1 1 0 01-.17 1.11l-2.45 2.45a1 1 0 000 1.41l4.24 4.24a1 1 0 001.41 0l2.45-2.45a1 1 0 011.11-.17L19 19h2a2 2 0 002-2V7a2 2 0 00-2-2h-2"/>
            </svg>
            Liên hệ hỗ trợ
        </a>
    </div>
    
    {{-- Hiển thị sản phẩm trong đơn hàng --}}
    @if($order && $order->items->count() > 0)
        @php $user = auth()->user(); @endphp
        <div class="w-full max-w-3xl space-y-8 mt-10">
            @foreach($order->items as $item)
                @if($item->product)
                    @php
                        $prod = $item->product;
                        $comments = $prod->comments()->where('order_id', $order->id)->latest()->get();
                        $initialComments = $comments->take(3);
                        $moreComments = $comments->slice(3);

                        $hasReviewed = $user 
                            && $prod->reviews()->where('user_id', $user->id)
                                            ->where('order_id', $order->id)
                                            ->exists();
                        $hasCommented = $user 
                            && $prod->comments()->where('user_id', $user->id)
                                            ->where('order_id', $order->id)
                                            ->exists();
                    @endphp

                    <div class="bg-white rounded-2xl shadow-lg p-6 space-y-6">

                        {{-- Thông tin sản phẩm --}}
                        <div class="flex items-center gap-4">
                            <img src="{{ asset('img/' . $prod->image) }}" 
                                 alt="{{ $prod->name }}" 
                                 class="w-20 h-20 object-cover rounded-lg">
                            <div>
                                <p class="font-semibold text-gray-800 text-lg">{{ $prod->name }}</p>
                                <p class="text-sm text-gray-500">Số lượng: {{ $item->quantity }}</p>
                            </div>
                        </div>

                        {{-- Form đánh giá --}}
                        @auth
                            @if(!$hasReviewed)
                                <form action="{{ route('reviews.store', $prod->id) }}" 
                                      method="POST" 
                                      class="space-y-3 mt-2 p-4 border rounded-lg bg-gray-50">
                                    @csrf
                                    <input type="hidden" name="order_id" value="{{ $order->id }}">
                                    <div class="flex items-center space-x-2">
                                        <label class="font-medium text-gray-700">Đánh giá:</label>
                                        <div class="flex space-x-1">
                                            @for($i=5; $i>=1; $i--)
                                                <input type="radio" 
                                                       name="rating" 
                                                       value="{{ $i }}" 
                                                       id="star-{{ $prod->id }}-{{ $i }}" 
                                                       class="hidden peer" required>
                                                <label for="star-{{ $prod->id }}-{{ $i }}" 
                                                       class="cursor-pointer text-gray-300 hover:text-yellow-400 peer-checked:text-yellow-400 text-2xl">
                                                    ★
                                                </label>
                                            @endfor
                                        </div>
                                    </div>
                                    <button type="submit" 
                                            class="w-full bg-yellow-400 hover:bg-yellow-500 text-white px-4 py-2 rounded-lg font-semibold transition">
                                        Gửi đánh giá
                                    </button>
                                </form>
                            @else
                                <p class="text-gray-500 mt-2">✅ Bạn đã đánh giá sản phẩm này trong đơn hàng này.</p>
                            @endif
                        @endauth

                        {{-- Form bình luận --}}
                        @auth
                            @if(!$hasCommented)
                                <form action="{{ route('products.comment', $prod->id) }}" 
                                      method="POST" 
                                      class="p-4 border rounded-lg bg-gray-50">
                                    @csrf
                                    <input type="hidden" name="order_id" value="{{ $order->id }}">
                                    <textarea name="content" rows="3" required 
                                              class="w-full border rounded-lg p-3 mb-3 focus:ring-2 focus:ring-green-500" 
                                              placeholder="Viết bình luận..."></textarea>
                                    <label class="block mb-3">
                                        Đánh giá:
                                        <select name="rating" class="border rounded p-2 ml-2">
                                            @for ($i=5;$i>=1;$i--)
                                                <option value="{{ $i }}">{{ str_repeat('⭐', $i) }} - {{ $i }} sao</option>
                                            @endfor
                                        </select>
                                    </label>
                                    <button type="submit" 
                                            class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg">
                                        Gửi bình luận
                                    </button>
                                </form>
                            @else
                                <p class="text-gray-500 mt-2">✅ Bạn đã bình luận sản phẩm này trong đơn hàng này.</p>
                            @endif
                        @endauth

                        {{-- Danh sách bình luận --}}
                        <div id="comment-list-{{ $prod->id }}">
                            @foreach($initialComments as $comment)
                                <div class="border-b pb-2 mb-2">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-semibold">
                                                {{ strtoupper(substr($comment->user->name ?? 'K', 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="font-semibold">{{ $comment->user->name ?? 'Khách' }}</div>
                                                <div class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</div>
                                            </div>
                                        </div>
                                        <div class="text-sm text-gray-600">
                                            @for($i=1;$i<=5;$i++)
                                                <span class="{{ $i <= $comment->rating ? 'text-yellow-400' : 'text-gray-300' }}">★</span>
                                            @endfor
                                        </div>
                                    </div>
                                    <p class="mt-1 text-gray-700">{{ $comment->content }}</p>
                                </div>
                            @endforeach

                            @foreach($moreComments as $comment)
                                <div class="border-b pb-2 mb-2 hidden extra-comment">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-semibold">
                                                {{ strtoupper(substr($comment->user->name ?? 'K', 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="font-semibold">{{ $comment->user->name ?? 'Khách' }}</div>
                                                <div class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</div>
                                            </div>
                                        </div>
                                        <div class="text-sm text-gray-600">
                                            @for($i=1;$i<=5;$i++)
                                                <span class="{{ $i <= $comment->rating ? 'text-yellow-400' : 'text-gray-300' }}">★</span>
                                            @endfor
                                        </div>
                                    </div>
                                    <p class="mt-1 text-gray-700">{{ $comment->content }}</p>
                                </div>
                            @endforeach

                            @if($moreComments->count() > 0)
                                <button type="button" 
                                        data-product-id="{{ $prod->id }}" 
                                        class="toggle-comments-btn text-blue-500 text-sm mt-2 underline">
                                    Xem tất cả {{ $comments->count() }} bình luận
                                </button>
                            @endif
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @endif

</div>

{{-- Toast container --}}
<div id="toast-container" class="fixed top-5 right-5 z-50 space-y-2"></div>
@endsection

@section('extra-scripts')
<script>
    // Toggle bình luận
    document.querySelectorAll('.toggle-comments-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const productId = this.dataset.productId;
            const container = document.getElementById('comment-list-' + productId);
            container.querySelectorAll('.extra-comment').forEach(el => el.classList.toggle('hidden'));
            if(this.innerText.startsWith('Xem')) {
                this.innerText = 'Thu gọn bình luận';
            } else {
                const allCount = container.querySelectorAll('.extra-comment').length + 3;
                this.innerText = `Xem tất cả ${allCount} bình luận`;
            }
        });
    });

    // Toast function
    function showToast(message, type='success'){
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        let bg = 'bg-green-500';
        if(type==='error') bg='bg-red-500';
        if(type==='info') bg='bg-blue-500';
        toast.className = `${bg} text-white px-6 py-3 rounded-lg shadow-lg opacity-90 transform transition-all duration-500`;
        toast.innerText = message;
        container.appendChild(toast);
        setTimeout(() => toast.classList.add('opacity-0', '-translate-y-5'), 3000);
        setTimeout(() => toast.remove(), 4000);
    }

    window.addEventListener('DOMContentLoaded', () => {
        @if(session('success'))
            showToast("{{ session('success') }}", 'success');
        @endif
        @if(session('info'))
            showToast("{{ session('info') }}", 'info');
        @endif
        @if(session('error'))
            showToast("{{ session('error') }}", 'error');
        @endif
        @if($errors->any())
            showToast("{{ implode(' | ', $errors->all()) }}", 'error');
        @endif
    });
</script>
@endsection
