@extends('layouts.admin')

@section('title', 'Kết quả tìm kiếm')

@section('content')
<div class="bg-gray-100 min-h-screen py-10">
    <div class="max-w-6xl mx-auto bg-white rounded-xl shadow-lg p-8">
        <h1 class="text-2xl font-bold mb-6">🔍 Kết quả tìm kiếm</h1>

        {{-- Form lọc --}}
        <form action="{{ route('admin.search') }}" method="GET" class="flex gap-4 mb-6">
            <input type="text" name="q" value="{{ request('q') }}" 
                   placeholder="Nhập tên sản phẩm..." 
                   class="flex-1 border rounded px-3 py-2"/>

            <select name="brand" class="border px-3 py-2 rounded">
                <option value="">-- Tất cả hãng --</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" {{ request('brand') == $brand->id ? 'selected' : '' }}>
                        {{ $brand->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="bg-blue-600 hover:bg-blue-800 text-white px-4 py-2 rounded">
                Tìm kiếm
            </button>
        </form>

        {{-- Kết quả --}}
        @if($products->isEmpty())
            <p class="text-gray-600">Không tìm thấy sản phẩm nào phù hợp.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                    <div class="border rounded-lg shadow hover:shadow-lg transition p-4">
                        <img src="{{ asset('img/' . $product->image) }}" 
                             class="w-full h-40 object-cover rounded mb-3">
                        <h2 class="text-lg font-semibold">{{ $product->name }}</h2>
                        <p class="text-red-500 font-bold">
                            {{ number_format($product->price, 0, ',', '.') }} đ
                        </p>
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-3">
                            @csrf
                            <button type="submit" class="bg-blue-600 hover:bg-blue-800 text-white px-4 py-2 rounded">
                                🛒 Thêm vào giỏ
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
