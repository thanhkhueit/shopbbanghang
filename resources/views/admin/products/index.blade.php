{{-- resources/views/admin/products/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Quản lý sản phẩm')

@section('content')
<div class="max-w-7xl mx-auto mt-8 space-y-6 p-4 rounded-2xl bg-white text-gray-900 dark:bg-gray-900 dark:text-gray-100">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <h1 class="text-2xl font-bold flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9h14l-2-9M7 13h10" />
            </svg>
            Danh sách sản phẩm
        </h1>
        <a href="{{ route('admin.products.create') }}" 
           class="flex items-center gap-2 bg-indigo-500 text-white dark:bg-indigo-600 dark:text-gray-100 px-4 py-2 rounded-2xl hover:bg-indigo-600 dark:hover:bg-indigo-500 shadow transition transform hover:scale-105">
           <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
           </svg>
           Thêm sản phẩm
        </a>
    </div>

    {{-- Form tìm kiếm & lọc --}}
    <form method="GET" action="{{ route('admin.search') }}" class="flex flex-col md:flex-row gap-3 items-center">
        <div class="flex-1 relative">
            <input type="text" name="keyword" value="{{ request('keyword') }}"
                placeholder="Tìm sản phẩm..."
                class="w-full px-4 py-2 rounded-2xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-200 focus:ring-2 focus:ring-indigo-500 transition duration-300">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
        
        <select name="category_id" 
                class="px-4 py-2 rounded-2xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-200 focus:ring-2 focus:ring-indigo-500 transition duration-300">
            <option value="">-- Tất cả danh mục --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" 
                        {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" 
                class="flex items-center px-4 py-2 bg-green-500 text-white dark:bg-green-600 dark:text-gray-100 rounded-2xl hover:bg-green-600 dark:hover:bg-green-500 shadow transition transform hover:scale-105">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 inline-block mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            Lọc
        </button>
    </form>

    {{-- Thông báo --}}
    @if (session('success'))
        <div class="mb-4 p-3 bg-green-100 dark:bg-green-700 text-green-900 dark:text-green-100 rounded-2xl border border-green-300 dark:border-green-600">
            {{ session('success') }}
        </div>
    @endif

    {{-- Bảng sản phẩm --}}
    <div class="overflow-x-auto shadow-2xl rounded-2xl">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
            <thead class="bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-gray-200 uppercase text-xs tracking-wide">
                <tr>
                    <th class="px-4 py-2 text-center">ID</th>
                    <th class="px-4 py-2 text-center">Ảnh</th>
                    <th class="px-4 py-2 text-left">Tên sản phẩm</th>
                    <th class="px-4 py-2 text-right">Giá</th>
                    <th class="px-4 py-2 text-left">Thương hiệu</th>
                    <th class="px-4 py-2 text-left">Danh mục</th>
                    <th class="px-4 py-2 text-center">Trạng thái</th>
                    <th class="px-4 py-2 text-center">Ngày tạo</th>
                    <th class="px-4 py-2 text-center">Hành động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse ($products as $product)
                    <tr class="hover:bg-gray-200 dark:hover:bg-gray-800 transition duration-200 hover:shadow-lg rounded-lg">
                        <td class="px-4 py-2 text-center font-medium">{{ $product->id }}</td>
                        <td class="px-4 py-2 text-center">
                            @if ($product->image)
                                <img src="{{ asset('img/' . $product->image) }}" 
                                     alt="{{ $product->name }}" 
                                     class="w-16 h-16 object-cover rounded-xl border border-gray-300 dark:border-gray-700 hover:scale-110 transition duration-300">
                            @else
                                <span class="text-gray-400 dark:text-gray-500 text-xs">No image</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 font-semibold">{{ $product->name }}</td>
                        <td class="px-4 py-2 text-right font-bold text-green-600 dark:text-green-400">
                            {{ number_format($product->price,0,',','.') }} ₫
                        </td>

                        {{-- Brand --}}
                        <td class="px-4 py-2">
                            @if ($product->brand)
                                <div x-data="{ tooltip: false }" class="relative inline-block">
                                    <span class="inline-flex items-center gap-1 px-2 py-1 text-xs rounded-full bg-purple-200 text-purple-900 dark:bg-purple-600 dark:text-white transition-transform transform hover:scale-110 hover:bg-purple-300 dark:hover:bg-purple-500 cursor-pointer"
                                          @mouseenter="tooltip = true" @mouseleave="tooltip = false">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h10v10H7z" />
                                        </svg>
                                        {{ $product->brand->name }}
                                    </span>
                                    <div x-show="tooltip" x-transition class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-gray-200 dark:bg-gray-800 text-gray-900 dark:text-gray-200 text-xs rounded px-2 py-1 whitespace-nowrap z-50">
                                        Thương hiệu sản phẩm
                                    </div>
                                </div>
                            @else
                                <span class="text-gray-400 dark:text-gray-500 text-xs">-</span>
                            @endif
                        </td>

                        {{-- Category --}}
                        <td class="px-4 py-2">
                            @if ($product->category)
                                <div x-data="{ tooltip: false }" class="relative inline-block">
                                    <span class="inline-flex items-center gap-1 px-2 py-1 text-xs rounded-full bg-blue-200 text-blue-900 dark:bg-blue-600 dark:text-white transition-transform transform hover:scale-110 hover:bg-blue-300 dark:hover:bg-blue-500 cursor-pointer"
                                          @mouseenter="tooltip = true" @mouseleave="tooltip = false">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h6l2 2h10v10H3V7z" />
                                        </svg>
                                        {{ $product->category->name }}
                                    </span>
                                    <div x-show="tooltip" x-transition class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-gray-200 dark:bg-gray-800 text-gray-900 dark:text-gray-200 text-xs rounded px-2 py-1 whitespace-nowrap z-50">
                                        Danh mục sản phẩm
                                    </div>
                                </div>
                            @else
                                <span class="text-gray-400 dark:text-gray-500 text-xs">-</span>
                            @endif
                        </td>

                        <td class="px-4 py-2 text-center">
                            <div x-data="{ tooltip: false, status: '{{ $product->status }}' }" class="relative inline-block">
                                <span 
                                    x-on:click="updateStatus()"
                                    :class="status === 'active' 
                                            ? 'inline-flex items-center gap-1 px-2 py-1 text-xs bg-green-200 text-green-900 dark:bg-green-600 dark:text-white rounded-full transition-transform transform hover:scale-110 hover:bg-green-300 dark:hover:bg-green-500 cursor-pointer'
                                            : 'inline-flex items-center gap-1 px-2 py-1 text-xs bg-red-200 text-red-900 dark:bg-red-600 dark:text-white rounded-full transition-transform transform hover:scale-110 hover:bg-red-300 dark:hover:bg-red-500 cursor-pointer'"
                                    @mouseenter="tooltip = true" @mouseleave="tooltip = false"
                                >
                                    <template x-if="status === 'active'">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </template>
                                    <template x-if="status === 'inactive'">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </template>
                                    <span x-text="status === 'active' ? 'Active' : 'Inactive'"></span>
                                </span>

                                <div x-show="tooltip" x-transition class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-gray-200 dark:bg-gray-800 text-gray-900 dark:text-gray-200 text-xs rounded px-2 py-1 whitespace-nowrap z-50">
                                    <span x-text="status === 'active' ? 'Sản phẩm đang hoạt động' : 'Sản phẩm không hoạt động'"></span>
                                </div>

                                <script>
                                    function updateStatus() {
                                        const productId = {{ $product->id }};
                                        const newStatus = this.status === 'active' ? 'inactive' : 'active';

                                        fetch(`/admin/products/${productId}/status`, {
                                            method: 'PATCH',
                                            headers: {
                                                'Content-Type': 'application/json',
                                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                            },
                                            body: JSON.stringify({ status: newStatus })
                                        })
                                        .then(res => res.json())
                                        .then(data => {
                                            if (data.success) {
                                                this.status = newStatus; // cập nhật UI ngay lập tức
                                            } else {
                                                alert('Cập nhật trạng thái thất bại');
                                            }
                                        });
                                    }
                                </script>
                            </div>
                        </td>

                        {{-- Ngày tạo --}}
                        <td class="px-4 py-2 text-center">{{ $product->created_at->format('d/m/Y') }}</td>

                        {{-- Hành động --}}
                        <td class="px-4 py-2 text-center space-x-2">
                            <a href="{{ route('admin.products.edit', $product) }}" 
                               class="inline-flex items-center gap-1 bg-yellow-200 text-yellow-900 dark:bg-yellow-500 dark:text-gray-100 px-3 py-1 rounded-2xl hover:bg-yellow-300 dark:hover:bg-yellow-600 shadow transition transform hover:scale-105">
                               <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h6m-6 4h6m-6 4h6m-6 4h6M5 5v14h14V5H5z" />
                               </svg>
                               Sửa
                            </a>

                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline-block" onsubmit="return confirm('Bạn có chắc chắn muốn xóa?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="inline-flex items-center gap-1 bg-red-200 text-red-900 dark:bg-red-600 dark:text-white px-3 py-1 rounded-2xl hover:bg-red-300 dark:hover:bg-red-700 shadow transition transform hover:scale-105">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-6 text-gray-500 dark:text-gray-400">Không có sản phẩm nào</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $products->withQueryString()->links('pagination::tailwind') }}
    </div>

</div>
@endsection
