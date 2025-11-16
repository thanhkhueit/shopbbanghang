<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    /**
     * Hiển thị danh sách sản phẩm yêu thích (nếu cần).
     * Có thể dùng route: wishlist.index
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if (! method_exists($user, 'wishlist')) {
            abort(500, 'Chưa khai báo quan hệ wishlist() trong User model.');
        }

        $products = $user->wishlist()->with('brand', 'category')->get();

        return view('wishlist.index', compact('products'));
    }

    /**
     * Thêm / xóa sản phẩm khỏi wishlist (toggle).
     * Route: POST /wishlist/toggle/{product}  name: wishlist.toggle
     */
    public function toggle(Request $request, Product $product)
    {
        // Nếu chưa login thì trả lỗi hoặc redirect
        if (! $request->user()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'inWishlist' => false,
                    'message'    => 'Bạn cần đăng nhập để sử dụng chức năng yêu thích.',
                ], 401);
            }

            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập.');
        }

        $user = $request->user();

        // Đảm bảo User có khai báo quan hệ wishlist()
        if (! method_exists($user, 'wishlist')) {
            abort(500, 'Chưa khai báo quan hệ wishlist() trong User model.');
        }

        // Kiểm tra xem sản phẩm đã có trong wishlist chưa
        $exists = $user->wishlist()->where('product_id', $product->id)->exists();

        if ($exists) {
            // Nếu có rồi → xóa
            $user->wishlist()->detach($product->id);
            $inWishlist = false;
            $message = 'Đã xóa khỏi yêu thích';
        } else {
            // Nếu chưa có → thêm
            $user->wishlist()->attach($product->id);
            $inWishlist = true;
            $message = 'Đã thêm vào yêu thích';
        }

        // Nếu request AJAX (JS của em dùng fetch + Accept: application/json) → trả JSON
        if ($request->wantsJson()) {
            return response()->json([
                'inWishlist' => $inWishlist,
                'message'    => $message,
            ]);
        }

        // Nếu submit form bình thường → redirect lại trang trước
        return back()->with('status', $message);
    }
}
