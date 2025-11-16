<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    /**
     * Hiển thị danh sách brand.
     */
    public function index()
    {
        $brands = Brand::orderByDesc('id')->paginate(10);

        return view('admin.brands.index', compact('brands'));
    }

    /**
     * Form tạo brand mới.
     */
    public function create()
    {
        return view('admin.brands.create');
    }

    /**
     * Lưu brand mới vào DB.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'string', 'max:255'],
        ]);

        Brand::create($data);

        return redirect()
            ->route('admin.brands.index')
            ->with('success', 'Thêm thương hiệu thành công.');
    }

    /**
     * Form chỉnh sửa brand.
     */
    public function edit(Brand $brand)
    {
        return view('admin.brands.edit', compact('brand'));
    }

    /**
     * Cập nhật brand.
     */
    public function update(Request $request, Brand $brand)
    {
        $data = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'string', 'max:255'],
        ]);

        $brand->update($data);

        return redirect()
            ->route('admin.brands.index')
            ->with('success', 'Cập nhật thương hiệu thành công.');
    }

    /**
     * Xoá brand.
     */
    public function destroy(Brand $brand)
    {
        $brand->delete();

        return redirect()
            ->route('admin.brands.index')
            ->with('success', 'Xoá thương hiệu thành công.');
    }
}
