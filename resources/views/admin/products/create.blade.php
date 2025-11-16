@extends('layouts.admin')

@section('title', 'Thêm sản phẩm mới')

@section('content')
<div class="max-w-3xl mx-auto mt-8 bg-white dark:bg-gray-900 p-6 rounded-2xl shadow-lg text-gray-900 dark:text-gray-100 transition-colors duration-300">
    <h1 class="text-2xl font-bold mb-6 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-indigo-500 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Thêm sản phẩm mới
    </h1>

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 dark:bg-red-700 text-red-900 dark:text-red-100 rounded transition-colors duration-300">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        {{-- Tên sản phẩm --}}
        <div>
            <label for="name" class="block mb-1 font-medium">Tên sản phẩm</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}"
                   class="w-full px-3 py-2 rounded border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring focus:ring-indigo-500 transition-colors duration-300">
        </div>

        {{-- Giá --}}
        <div>
            <label for="price" class="block mb-1 font-medium">Giá</label>
            <input type="number" name="price" id="price" value="{{ old('price') }}" min="0"
                   class="w-full px-3 py-2 rounded border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring focus:ring-indigo-500 transition-colors duration-300">
        </div>

        {{-- Giảm giá --}}
        <div>
            <label for="discount" class="block mb-1 font-medium">Giảm giá (%)</label>
            <input type="number" name="discount" id="discount" value="{{ old('discount',0) }}" min="0" max="100"
                   class="w-full px-3 py-2 rounded border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring focus:ring-indigo-500 transition-colors duration-300">
        </div>

        {{-- Thương hiệu --}}
        <div>
            <label for="brand_id" class="block mb-1 font-medium">Thương hiệu</label>
            <select name="brand_id" id="brand_id"
                    class="w-full px-3 py-2 rounded border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring focus:ring-indigo-500 transition-colors duration-300">
                <option value="">-- Chọn thương hiệu --</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                        {{ $brand->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Danh mục --}}
        <div>
            <label for="category_id" class="block mb-1 font-medium">Danh mục</label>
            <select name="category_id" id="category_id"
                    class="w-full px-3 py-2 rounded border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring focus:ring-indigo-500 transition-colors duration-300">
                <option value="">-- Chọn danh mục --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Trạng thái --}}
        <div>
            <label class="block mb-1 font-medium">Trạng thái</label>
            <div class="flex gap-4">
                <label class="inline-flex items-center gap-1">
                    <input type="radio" name="status" value="active" {{ old('status','active') == 'active' ? 'checked' : '' }} class="accent-indigo-500">
                    Active
                </label>
                <label class="inline-flex items-center gap-1">
                    <input type="radio" name="status" value="inactive" {{ old('status') == 'inactive' ? 'checked' : '' }} class="accent-red-500">
                    Inactive
                </label>
            </div>
        </div>

        {{-- Ảnh sản phẩm --}}
        <div>
            <label for="image" class="block mb-1 font-medium">Ảnh sản phẩm</label>
            <input type="file" name="image" id="image"
                class="w-full text-gray-900 dark:text-gray-100 border border-gray-300 dark:border-gray-600 rounded px-3 py-2 bg-gray-100 dark:bg-gray-800 focus:ring focus:ring-indigo-500 transition-colors duration-300"
                accept="image/*">
            
            {{-- Preview --}}
            <div class="mt-2">
                <img id="preview" src="" alt="Preview" class="max-h-48 rounded shadow hidden">
            </div>
        </div>

        <script>
            const imageInput = document.getElementById('image');
            const preview = document.getElementById('preview');

            imageInput.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.classList.remove('hidden');
                    }
                    reader.readAsDataURL(file);
                } else {
                    preview.src = '';
                    preview.classList.add('hidden');
                }
            });
        </script>

        {{-- Mô tả --}}
        <div>
            <label for="description" class="block mb-1 font-medium">Mô tả</label>
            <textarea name="description" id="description" rows="4"
                      class="w-full px-3 py-2 rounded border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring focus:ring-indigo-500 transition-colors duration-300">{{ old('description') }}</textarea>
        </div>

        <button type="submit" class="flex items-center gap-2 bg-green-600 dark:bg-green-500 hover:bg-green-700 dark:hover:bg-green-600 text-white px-6 py-3 rounded-lg font-bold transition transform hover:scale-105">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            Thêm sản phẩm
        </button>
    </form>
</div>
@endsection
