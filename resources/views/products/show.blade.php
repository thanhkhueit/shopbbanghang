@extends('layouts.app')

@section('title', $product->name)

@section('extra-head')
    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js" defer></script>
@endsection

@section('content')
@php
    $relatedProducts = $relatedProducts ?? [];
    $comments = $comments ?? collect();

    // Bảo vệ: nếu model CHƯA có mấy hàm rating thì không bị lỗi
    $hasRatingHelpers = method_exists($product, 'averageRating') && method_exists($product, 'totalReviews');

    $avg = $hasRatingHelpers ? round($product->averageRating(), 1) : 0;

    $reviewsCount = $hasRatingHelpers
        ? (int) $product->totalReviews()
        : $comments->count();

    $total = max(1, $reviewsCount);

    $dist = method_exists($product, 'ratingDistribution')
        ? $product->ratingDistribution()
        : [
            5 => method_exists($product, 'countStars') ? $product->countStars(5) : 0,
            4 => method_exists($product, 'countStars') ? $product->countStars(4) : 0,
            3 => method_exists($product, 'countStars') ? $product->countStars(3) : 0,
            2 => method_exists($product, 'countStars') ? $product->countStars(2) : 0,
            1 => method_exists($product, 'countStars') ? $product->countStars(1) : 0,
        ];

    // Chuẩn hóa giá / giảm giá / tồn kho
    $price    = is_numeric($product->price ?? null) ? (float) $product->price : 0;
    $discount = is_numeric($product->discount ?? null) ? (float) $product->discount : 0;
    if ($discount < 0) $discount = 0;
    if ($discount > 100) $discount = 100;

    $finalPrice = $price > 0 ? $price * (1 - $discount / 100) : 0;
    $saving     = $price > 0 ? ($price - $finalPrice) : 0;

    $stock = is_numeric($product->stock ?? null) ? (int) $product->stock : null;

    // Đã yêu thích chưa?
    $inWishlist = false;
    if (auth()->check() && method_exists(auth()->user(), 'wishlist')) {
        $wishlist = auth()->user()->wishlist ?? collect();
        if ($wishlist->first() instanceof \App\Models\Product) {
            $inWishlist = $wishlist->contains('id', $product->id);
        } else {
            $inWishlist = $wishlist->contains('product_id', $product->id);
        }
    }
@endphp

<div class="bg-gray-50 min-h-screen py-10">
    <div class="max-w-7xl mx-auto bg-white rounded-2xl shadow-lg overflow-hidden">

        <!-- Breadcrumb -->
        <div class="px-6 py-3 text-sm text-gray-500 border-b flex items-center justify-between">
            <div>
                <a href="{{ route('home') }}" class="hover:text-green-600">Trang chủ</a> /
                <a href="#" class="hover:text-green-600">{{ optional($product->category)->name ?? 'Danh mục' }}</a> /
                <span class="text-gray-700">{{ $product->name }}</span>
            </div>
            <a href="{{ url()->previous() }}"
               class="text-sm bg-gray-100 hover:bg-gray-200 px-4 py-1.5 rounded-lg transition">
                ⬅ Quay lại
            </a>
        </div>

        <!-- Main content -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 p-8">
            <!-- LEFT: Gallery -->
            <div>
                <div class="relative bg-gray-50 flex justify-center items-center rounded-2xl shadow-md p-5 overflow-hidden">
                    <img src="{{ asset('img/' . $product->image) }}"
                         alt="{{ $product->name }}"
                         class="w-full max-w-[480px] aspect-square object-contain rounded-xl">
                    @if($discount > 0)
                        <span class="absolute top-4 left-4 bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-lg shadow">
                            -{{ $discount }}%
                        </span>
                    @endif
                </div>
            </div>

            <!-- RIGHT: Info -->
            <div class="flex flex-col gap-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 leading-snug">{{ $product->name }}</h1>
                    <div class="flex items-center gap-3 mt-2">
                        <span class="text-yellow-400 mr-2 text-lg">★</span>
                        <span class="text-gray-700 font-semibold">{{ $avg }}</span>
                        <span class="text-gray-400 ml-2">({{ $reviewsCount }} đánh giá)</span>
                    </div>
                    <div class="flex flex-wrap gap-2 mt-3 text-sm">
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full font-medium">
                            🌿 {{ optional($product->brand)->name ?? 'Thương hiệu' }}
                        </span>
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full font-medium">
                            📦 {{ optional($product->category)->name ?? 'Danh mục' }}
                        </span>
                    </div>
                </div>

                <!-- Price block -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="flex items-center gap-3">
                        @if($price > 0)
                            <span class="text-4xl font-extrabold text-green-600">
                                {{ number_format($finalPrice, 0, ',', '.') }}₫
                            </span>
                            @if($discount > 0)
                                <span class="text-gray-400 text-lg line-through">
                                    {{ number_format($price, 0, ',', '.') }}₫
                                </span>
                            @endif
                        @else
                            <span class="text-gray-500 font-bold">Liên hệ</span>
                        @endif
                    </div>
                    @if($discount > 0 && $saving > 0)
                        <p class="text-sm text-red-600 mt-1">
                            Tiết kiệm {{ number_format($saving, 0, ',', '.') }}₫
                        </p>
                    @endif
                    <p class="text-gray-400 text-sm">Đã bao gồm VAT</p>
                </div>

                <!-- Description -->
                <p class="text-gray-600 leading-relaxed">{{ $product->description }}</p>

                <!-- Add to cart & Buy now -->
                <div class="flex flex-col gap-4 md:flex-row items-stretch">
                    {{-- THÊM VÀO GIỎ HÀNG (AJAX) --}}
                    <form
                        action="{{ route('cart.add') }}"
                        method="POST"
                        class="flex items-center gap-4 flex-1 cart-form"
                    >
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div class="flex border rounded-lg overflow-hidden">
                            <button type="button"
                                    onclick="changeQty(this, this.nextElementSibling, -1, {{ $stock !== null ? $stock : 'null' }})"
                                    class="px-3 bg-gray-100 hover:bg-gray-200">-</button>
                            <input
                                type="number"
                                id="quantityInput"
                                name="quantity"
                                value="1"
                                min="1"
                                @if($stock !== null) max="{{ $stock }}" @endif
                                class="w-20 border-0 text-center focus:ring-0"
                            />
                            <button type="button"
                                    onclick="changeQty(this, this.previousElementSibling, 1, {{ $stock !== null ? $stock : 'null' }})"
                                    class="px-3 bg-gray-100 hover:bg-gray-200">+</button>
                        </div>
                        <button type="submit"
                            class="flex-1 bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl shadow font-semibold transition transform hover:scale-105">
                            <span class="cart-btn-text">🛒 Thêm vào giỏ</span>
                        </button>
                    </form>

                    {{-- MUA NGAY: add vào giỏ xong chuyển sang checkout --}}
                    <form
                        action="#"
                        method="POST"
                        class="flex-1 buy-form"
                        data-add-url="{{ route('cart.add') }}"
                        data-checkout-url="{{ route('checkout') }}"
                    >
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" id="buyNowQuantity" name="quantity" value="1">
                        <button type="submit"
                            class="w-full bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-lg shadow transition font-semibold">
                            <span class="buy-btn-text">⚡ Mua ngay</span>
                        </button>
                    </form>
                </div>

                <!-- Wishlist & Share -->
                <div class="flex gap-3 mt-4">
                    <form action="{{ route('wishlist.store', $product->slug) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full bg-pink-100 hover:bg-pink-200 px-4 py-2 rounded-lg transition font-medium flex items-center justify-center gap-2">
                            @if($inWishlist)
                                ❤️ Đã yêu thích
                            @else
                                🤍 Yêu thích
                            @endif
                        </button>
                    </form>

                    <button onclick="toggleShare()" class="flex-1 bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg transition font-medium">
                        🔗 Chia sẻ
                    </button>
                </div>

                <!-- Policy -->
                <div class="bg-gray-50 p-4 rounded-lg mt-4 text-sm text-gray-600 space-y-2">
                    <p>✔ Bảo hành chính hãng 12 tháng</p>
                    <p>✔ Đổi trả trong 7 ngày nếu lỗi</p>
                    <p>✔ Giao hàng miễn phí toàn quốc</p>
                </div>
            </div>
        </div>

        {{-- ... PHẦN rating, related products, comments GIỮ NGUYÊN ... --}}
        {{-- (mình không cắt bớt trong câu trả lời cho đỡ dài, bạn giữ nguyên y như file cũ) --}}
    </div>
</div>

{{-- Share popup, lightbox, toast container giữ nguyên --}}

<!-- Scripts -->
<script>
const CSRF_TOKEN = '{{ csrf_token() }}';

// ==== Toast helper ====
function showToast(message, type='success') {
    const toastContainer = document.getElementById('toast-container');
    const toast = document.createElement('div');
    const bg = type==='error' ? 'bg-red-500' : type==='info' ? 'bg-blue-500' : 'bg-green-500';
    toast.className = `${bg} text-white px-5 py-3 rounded-lg shadow-lg flex items-center gap-3 transition-opacity`;
    toast.innerHTML = `<span>${message}</span>`;
    toastContainer.appendChild(toast);
    setTimeout(() => { toast.classList.add('opacity-0'); }, 3000);
    setTimeout(() => { toast.remove(); }, 3800);
}

// ==== Share popup ====
function toggleShare(){
    const el = document.getElementById('shareBox');
    el.classList.toggle('hidden');
    el.classList.toggle('flex');
}
function copyLink(){
    const input = document.getElementById('shareLink');
    input.focus();
    input.select();
    document.execCommand('copy');
    showToast('Đã copy link', 'info');
}

// ==== Quantity change ====
function changeQty(btn, input, delta, max) {
    let val = parseInt(input.value) + delta;
    if(isNaN(val) || val < 1) val = 1;
    if(max !== null && max !== undefined && val > max) val = max;
    input.value = val;

    // sync với "Mua ngay"
    const buyInput = document.getElementById('buyNowQuantity');
    if(buyInput) buyInput.value = val;
}

document.addEventListener('DOMContentLoaded', function(){
    // Swiper nếu có
    if (document.querySelector('.gallery-swiper')) {
        new Swiper('.gallery-swiper', {
            slidesPerView: 4,
            spaceBetween: 10,
            breakpoints: {
                320: { slidesPerView: 3 },
                640: { slidesPerView: 4 },
                1024: { slidesPerView: 5 }
            }
        });
    }

    // ==== THÊM VÀO GIỎ (AJAX) ====
    document.querySelectorAll('.cart-form').forEach(form => {
        form.addEventListener('submit', e => {
            e.preventDefault();

            const btn = form.querySelector('button[type="submit"]') || form.querySelector('button');
            const origText = btn.innerText;
            btn.disabled = true;
            btn.innerText = '⏳...';

            fetch(form.action, {
                method: form.method || 'POST',
                headers: {'X-CSRF-TOKEN': CSRF_TOKEN},
                body: new FormData(form)
            })
            .then(res=>{
                if(res.redirected){
                    window.location.href = res.url;
                } else {
                    showToast('Đã thêm vào giỏ', 'success');
                }
            })
            .catch(err=>{
                console.error(err);
                showToast('Lỗi thêm giỏ', 'error');
            })
            .finally(()=>{
                btn.disabled = false;
                btn.innerText = origText;
            });
        });
    });

    // ==== MUA NGAY: add vào giỏ + redirect checkout ====
    document.querySelectorAll('.buy-form').forEach(form => {
        form.addEventListener('submit', async e => {
            e.preventDefault();

            const btn = form.querySelector('button[type="submit"]') || form.querySelector('button');
            const origText = btn.innerText;
            const addUrl = form.dataset.addUrl;
            const checkoutUrl = form.dataset.checkoutUrl;
            const productId = form.querySelector('input[name="product_id"]').value;
            const qty = form.querySelector('input[name="quantity"]').value || 1;

            btn.disabled = true;
            btn.innerText = '⏳ Đang xử lý...';

            try {
                const fd = new FormData();
                fd.append('_token', CSRF_TOKEN);
                fd.append('product_id', productId);
                fd.append('quantity', qty);

                await fetch(addUrl, {
                    method: 'POST',
                    headers: {'X-CSRF-TOKEN': CSRF_TOKEN},
                    body: fd
                });

                window.location.href = checkoutUrl;
            } catch (err) {
                console.error(err);
                showToast('Không thể mua ngay. Vui lòng thử lại.', 'error');
            } finally {
                btn.disabled = false;
                btn.innerText = origText;
            }
        });
    });
}
);
</script>
@endsection
