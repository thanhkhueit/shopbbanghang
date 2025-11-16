<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * FRONTEND: Hiển thị sản phẩm theo danh mục
     * Route: GET /categories/{category:slug}
     */
    public function show(Category $category)
    {
        // Lấy sản phẩm thuộc category này
        $products = Product::where('category_id', $category->id)
            ->latest('id')
            ->paginate(12);

        return view('categories.show', compact('category', 'products'));
    }

    /**
     * ADMIN: Danh sách loại sản phẩm
     */
    public function index()
    {
        $categories = Category::orderByDesc('id')->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * ADMIN: Form tạo mới
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * ADMIN: Lưu loại mới
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        Category::create($data);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Thêm loại sản phẩm thành công.');
    }

    /**
     * ADMIN: Form sửa
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * ADMIN: Cập nhật
     */
    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $category->update($data);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Cập nhật loại sản phẩm thành công.');
    }

    /**
     * ADMIN: Xoá
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Xoá loại sản phẩm thành công.');
    }
}
