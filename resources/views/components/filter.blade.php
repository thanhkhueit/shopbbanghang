{{-- resources/views/partials/filter.blade.php --}}
<form action="{{ route('products.index') }}" method="GET" class="space-y-4">
    <!-- Tìm kiếm -->
    <div>
        <label for="keyword" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Từ khóa</label>
        <input type="text" name="keyword" id="keyword"
               value="{{ request('keyword') }}"
               class="w-full px-3 py-2 border rounded-lg focus:ring focus:ring-primary focus:border-primary dark:bg-gray-800 dark:border-gray-600">
    </div>

    <!-- Danh mục -->
    <div>
        <label for="category" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Danh mục</label>
        <select name="category" id="category"
                class="w-full px-3 py-2 border rounded-lg focus:ring focus:ring-primary focus:border-primary dark:bg-gray-800 dark:border-gray-600">
            <option value="">-- Tất cả --</option>
            @foreach($categories ?? [] as $category)
                <option value="{{ $category->id }}" {{ request('category')==$category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Giá -->
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label for="min_price" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Giá từ</label>
            <input type="number" name="min_price" id="min_price" value="{{ request('min_price') }}"
                   class="w-full px-3 py-2 border rounded-lg focus:ring focus:ring-primary focus:border-primary dark:bg-gray-800 dark:border-gray-600">
        </div>
        <div>
            <label for="max_price" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Đến</label>
            <input type="number" name="max_price" id="max_price" value="{{ request('max_price') }}"
                   class="w-full px-3 py-2 border rounded-lg focus:ring focus:ring-primary focus:border-primary dark:bg-gray-800 dark:border-gray-600">
        </div>
    </div>

    <!-- Nút lọc -->
    <div class="flex justify-end">
        <button type="submit"
                class="px-5 py-2 bg-gradient-to-r from-green-400 to-blue-500 text-white rounded-lg shadow hover:shadow-lg hover:scale-105 transition">
            Áp dụng
        </button>
    </div>
</form>
