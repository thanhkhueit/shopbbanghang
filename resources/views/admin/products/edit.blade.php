@extends('layouts.admin')

@section('title', 'Sửa sản phẩm')

@section('content')
<div class="p-6 rounded-2xl shadow-lg max-w-2xl mx-auto bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 transition-colors duration-300">
    <h2 class="text-2xl font-bold mb-4 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-yellow-500 dark:text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h6m-6 4h6m-6 4h6m-6 4h6M5 5v14h14V5H5z" />
        </svg>
        Sửa sản phẩm
    </h2>

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 dark:bg-red-700 text-red-900 dark:text-red-100 rounded transition-colors duration-300">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        {{-- Tên sản phẩm --}}
        <div>
            <label class="block font-semibold mb-1">Tên sản phẩm</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                   class="w-full px-3 py-2 rounded border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring focus:ring-indigo-500 transition-colors duration-300">
        </div>

        {{-- Giá --}}
        <div>
            <label class="block font-semibold mb-1">Giá</label>
            <input type="number" name="price" value="{{ old('price', $product->price) }}" required
                   class="w-full px-3 py-2 rounded border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring focus:ring-indigo-500 transition-colors duration-300">
        </div>

        {{-- Giảm giá --}}
        <div>
            <label class="block font-semibold mb-1">Giảm giá (%)</label>
            <input type="number" name="discount" min="0" max="100" value="{{ old('discount', $product->discount) }}"
                   class="w-full px-3 py-2 rounded border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring focus:ring-indigo-500 transition-colors duration-300">
        </div>

        {{-- Danh mục --}}
        <div>
            <label class="block font-semibold mb-1">Danh mục</label>
            <select name="category_id" required
                    class="w-full px-3 py-2 rounded border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring focus:ring-indigo-500 transition-colors duration-300">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Thương hiệu --}}
        <div>
            <label class="block font-semibold mb-1">Thương hiệu</label>
            <select name="brand_id" required
                    class="w-full px-3 py-2 rounded border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring focus:ring-indigo-500 transition-colors duration-300">
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>
                        {{ $brand->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Trạng thái --}}
        <div>
            <label class="block font-semibold mb-1">Trạng thái</label>
            <select name="status" id="status"
                    class="w-full px-3 py-2 rounded border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring focus:ring-indigo-500 transition-colors duration-300">
                <option value="active" {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ old('status', $product->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>

            {{-- Hiển thị trạng thái --}}
            <p id="statusLabel" class="mt-2 font-medium">
                @if(old('status', $product->status) == 'active')
                    <span class="text-green-600">🟢 Active</span>
                @else
                    <span class="text-red-600">🔴 Inactive</span>
                @endif
            </p>
        </div>

        <script>
            const statusSelect = document.getElementById('status');
            const statusLabel = document.getElementById('statusLabel');

            statusSelect.addEventListener('change', function() {
                if (this.value === 'active') {
                    statusLabel.innerHTML = '<span class="text-green-600">🟢 Active</span>';
                } else {
                    statusLabel.innerHTML = '<span class="text-red-600">🔴 Inactive</span>';
                }
            });
        </script>


        {{-- Hình ảnh --}}
        <div>
            <label class="block font-semibold mb-1">Hình ảnh</label>
            @if ($product->image)
                <img src="{{ asset('img/'.$product->image) }}" alt="{{ $product->name }}" class="w-32 h-32 object-cover mb-2 rounded border border-gray-300 dark:border-gray-600">
            @endif
            <input type="file" name="image" accept="image/*" onchange="previewImage(event)"
                   class="w-full px-3 py-2 rounded border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring focus:ring-indigo-500 transition-colors duration-300">
            <img id="preview" src="#" alt="Preview" class="hidden mt-3 w-32 h-32 object-cover rounded border border-gray-300 dark:border-gray-600" />
        </div>

        {{-- Mô tả --}}
        <div>
            <label class="block font-semibold mb-1">Mô tả</label>
            <textarea name="description" rows="4"
                      class="w-full px-3 py-2 rounded border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring focus:ring-indigo-500 transition-colors duration-300">{{ old('description', $product->description) }}</textarea>
        </div>

        <button type="submit" class="flex items-center gap-2 bg-blue-600 dark:bg-blue-500 hover:bg-blue-700 dark:hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-bold transition transform hover:scale-105">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            Cập nhật sản phẩm
        </button>
    </form>
</div>

<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('preview');
        output.src = reader.result;
        output.classList.remove('hidden');
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>
@endsection
