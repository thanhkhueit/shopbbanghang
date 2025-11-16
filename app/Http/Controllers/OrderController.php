<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CartController;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller
{
    /**
     * MÀN HÌNH CHECKOUT
     */
    public function checkout(Request $request, CartController $cart)
    {
        // Lấy dữ liệu giỏ hàng
        $totals    = $cart->cartTotals();
        $cartItems = $totals['items'] ?? [];

        // Dữ liệu địa chỉ mặc định (sau này có bảng addresses thì fill vào)
        $default = [
            'ship_name'     => '',
            'ship_phone'    => '',
            'ship_province' => '',
            'ship_district' => '',
            'ship_ward'     => '',
            'ship_street'   => '',
            'ship_note'     => '',
        ];

        // Nếu request JSON (API)
        if ($request->wantsJson()) {
            return response()->json([
                'items'   => $cartItems,
                'totals'  => $totals,
                'default' => $default,
            ]);
        }

        // Render view
        return view('checkout.create', [
            'cartItems' => $cartItems,
            'totals'    => $totals,
            'default'   => $default,
        ]);
    }

    /**
     * ĐẶT HÀNG (COD)
     */
    public function place(Request $request, CartController $cart)
    {
        // Validate thông tin giao hàng
        $data = $request->validate([
            'ship_name'     => 'required|string|max:255',
            'ship_phone'    => 'required|string|max:20',
            'ship_province' => 'required|string|max:255',
            'ship_district' => 'required|string|max:255',
            'ship_ward'     => 'required|string|max:255',
            'ship_street'   => 'required|string|max:255',
            'ship_note'     => 'nullable|string',
        ]);

        // Lấy giỏ hàng
        $totals    = $cart->cartTotals();
        $cartItems = $totals['items'] ?? [];

        if (empty($cartItems)) {
            return back()->with('error', 'Giỏ hàng trống.');
        }

        // Ghép địa chỉ đầy đủ
        $fullAddress = $data['ship_street'] . ', '
            . $data['ship_ward'] . ', '
            . $data['ship_district'] . ', '
            . $data['ship_province'];

        // ===== TẠO ORDER TRONG DB (MATCH ĐÚNG CỘT) =====
        $order = new Order();
        $order->user_id          = Auth::id();
        $order->customer_name    = $data['ship_name'];
        $order->customer_phone   = $data['ship_phone'];
        $order->customer_address = $fullAddress;
        $order->total            = $totals['total'] ?? 0; // decimal(15,2)
        $order->payment_method   = 'cod';                 // bảng có cột này
        $order->status           = 'processing';          // hoặc để 'pending' tuỳ bạn
        $order->save();

        // ===== TẠO ORDER ITEMS =====
        foreach ($cartItems as $item) {
            $productId = $item['product_id'] ?? null;
            if (!$productId) {
                continue;
            }

            $price = (float)($item['unit_price'] ?? 0);
            $qty   = (int)($item['qty'] ?? 1);

            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $productId,
                'price'      => $price,
                'quantity'   => $qty,
                'total'      => $price * $qty,
            ]);
        }

        // Xoá giỏ hàng
        session()->forget('cart');

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Đặt hàng thành công!');
    }

    /**
     * MUA NGAY – BUY NOW
     */
    public function buyNow(Request $request, Product $product)
    {
        $qty = max(1, (int)$request->input('quantity', 1));

        // Xóa giỏ cũ
        session()->forget('cart');

        // Tạo giỏ mới chỉ chứa 1 sản phẩm
        session()->put('cart', [
            $product->id => $qty
        ]);

        return redirect()->route('checkout')
            ->with('success', 'Bạn đang mua ngay: ' . $product->name);
    }

    /**
     * DANH SÁCH ĐƠN HÀNG CỦA USER HIỆN TẠI
     */
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * CHI TIẾT 1 ĐƠN HÀNG
     */
    public function show(Order $order)
    {
        // Không cho xem đơn của người khác
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load('items.product');

        return view('orders.show', compact('order'));
    }
}
