<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Hiển thị danh sách loại sản phẩm (admin)
     * GET /admin/categories
     */
    public function index()
    {
        $categories = Category::orderByDesc('id')->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Form tạo loại sản phẩm
     * GET /admin/categories/create
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Lưu loại mới vào DB
     * POST /admin/categories
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        Category::create($data);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Thêm loại sản phẩm thành công.');
    }

    /**
     * (Tuỳ chọn) Xem chi tiết 1 category
     * GET /admin/categories/{category}
     * Nếu chưa cần trang chi tiết, có thể không dùng tới.
     */
    public function show(Category $category)
    {
        return view('admin.categories.show', compact('category'));
    }

    /**
     * Form sửa loại sản phẩm
     * GET /admin/categories/{category}/edit
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Cập nhật loại
     * PUT/PATCH /admin/categories/{category}
     */
    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $category->update($data);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Cập nhật loại sản phẩm thành công.');
    }

    /**
     * Xoá loại
     * DELETE /admin/categories/{category}
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Xoá loại sản phẩm thành công.');
    }
}
