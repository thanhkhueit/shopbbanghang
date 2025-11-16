<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Comment;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Trang chủ: show sản phẩm mới + flash sale + bộ lọc
     */
    public function home()
    {
        // Sản phẩm mới nhất
        $latestProducts = Product::latest('id')
            ->take(12)
            ->get();

        // Sản phẩm nổi bật
        $featuredProducts = Product::where('is_featured', 1)
            ->latest('id')
            ->take(8)
            ->get();

        // Sản phẩm flash sale
        $flashSaleProducts = Product::where('is_flashsale', 1)
            ->where(function ($q) {
                $q->whereNull('flashsale_ends_at')
                  ->orWhere('flashsale_ends_at', '>', now());
            })
            ->orderBy('flashsale_ends_at', 'asc')
            ->take(8)
            ->get();

        // Filter brand / category
        $brands     = Brand::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('home', compact(
            'latestProducts',
            'featuredProducts',
            'flashSaleProducts',
            'brands',
            'categories'
        ));
    }

    /**
     * Danh sách sản phẩm
     */
    public function index(Request $request)
    {
        $query = Product::query()
            ->with(['brand', 'category'])
            ->latest('id');

        // Tìm kiếm theo tên sản phẩm
        if ($search = $request->input('q')) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        // Lọc theo brand
        if ($brandId = $request->input('brand_id')) {
            $query->where('brand_id', $brandId);
        }

        // Lọc theo danh mục
        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }

        $products   = $query->paginate(12)->appends($request->query());
        $brands     = Brand::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'brands', 'categories'));
    }

    /**
     * Chi tiết sản phẩm
     * - /products/27          => tìm theo ID
     * - /products/ao-thun-t1  => tìm theo slug
     */
    public function show($key)
    {
        $baseQuery = Product::with(['brand', 'category']);

        if (is_numeric($key)) {
            // URL dạng /products/27
            $product = $baseQuery->findOrFail((int) $key);
        } else {
            // URL dạng /products/ao-thun-t1
            $product = $baseQuery->where('slug', $key)->firstOrFail();
        }

        $comments = Comment::where('product_id', $product->id)
            ->latest()
            ->get();

        return view('products.show', compact('product', 'comments'));
    }

    /**
     * Tìm kiếm sản phẩm
     */
    public function search(Request $request)
    {
        $queryText = trim($request->input('q', ''));

        $query = Product::query()->with(['brand', 'category']);

        if ($queryText !== '') {
            $query->where(function ($q) use ($queryText) {
                $q->where('name', 'like', "%{$queryText}%")
                  ->orWhere('description', 'like', "%{$queryText}%");
            });
        }

        $products   = $query->paginate(12)->appends(['q' => $queryText]);
        $brands     = Brand::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'queryText', 'brands', 'categories'));
    }
}
