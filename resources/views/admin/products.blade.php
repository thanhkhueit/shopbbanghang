@extends('layouts.admin')

@section('title', 'Quản lý Sản phẩm')

@section('content')
<div class="bg-white rounded-xl shadow p-6">
    <h1 class="text-2xl font-bold mb-4">🛍️ Quản lý Sản phẩm</h1>

    <div class="overflow-x-auto">
        <table class="w-full border border-gray-200 rounded-lg">
            <thead>
                <tr class="bg-gray-50 text-gray-700 uppercase text-sm">
                    <th class="p-3 text-left">Tên sản phẩm</th>
                    <th class="p-3 text-center">Giá</th>
                    <th class="p-3 text-center">Ngày tạo</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr class="border-t hover:bg-gray-50 transition">
                    <td class="p-3">{{ $product->name }}</td>
                    <td class="p-3 text-center text-green-600">{{ number_format($product->price,0,',','.') }}₫</td>
                    <td class="p-3 text-center">{{ $product->created_at->format('d/m/Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
