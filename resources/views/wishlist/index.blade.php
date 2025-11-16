@extends('layouts.app')

@section('title', 'Danh sách yêu thích')

@section('content')
<div class="max-w-6xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">❤️ Sản phẩm yêu thích</h1>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if($wishlist->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($wishlist as $p)
                <div class="bg-white rounded-xl shadow hover:shadow-lg transition p-4 flex flex-col">
                    <a href="{{ route('products.show', $p->id) }}">
                        <img src="{{ $p->image ? asset('img/' . $p->image) : asset('img/no-image.png') }}" 
                             class="w-full h-40 object-contain mb-3">
                        <h3 class="font-semibold text-gray-800">{{ $p->name }}</h3>
                    </a>

                    <p class="text-green-600 font-bold mb-3">
                        ₫{{ number_format($p->price * (1 - $p->discount/100), 0, ',', '.') }}
                    </p>

<!-- Nút xóa khỏi yêu thích -->
<form action="{{ route('wishlist.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa khỏi yêu thích?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="w-full py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">
        ❌ Xóa khỏi yêu thích
    </button>
</form>

                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $wishlist->links() }}
        </div>
    @else
        <p class="text-gray-500">Bạn chưa có sản phẩm nào trong danh sách yêu thích.</p>
    @endif
</div>
@endsection
