<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CartController extends Controller
{
    private string $key = 'cart';
    private int $maxPerItem = 999;

    /** ==============================
     * GET /cart
     * ============================== */
    public function index(Request $request)
    {
        $totals = $this->cartTotals();

        if ($request->wantsJson()) {
            return response()->json($totals);
        }

        return view('cart.index', [
            'totals' => $totals
        ]);
    }

    /** ==============================
     * Thêm sản phẩm vào giỏ
     * ============================== */
    public function add(Request $request, ?Product $product = null)
    {
        if (!$product) {
            $pid = (int)$request->input('product_id');
            $product = Product::findOrFail($pid);
        }

        if ($this->isInactive($product)) {
            return back()->with('error', 'Sản phẩm không khả dụng.');
        }

        $qty = max(1, min((int)$request->input('qty', 1), $this->maxPerItem));

        $cart = session($this->key, []);
        $cart[$product->id] = min(($cart[$product->id] ?? 0) + $qty, $this->maxPerItem);

        session([$this->key => $cart]);

        return redirect()->route('cart.index')->with('success', 'Đã thêm sản phẩm vào giỏ hàng!');
    }

    /** ==============================
     * Cập nhật số lượng
     * ============================== */
    public function update(Request $request, Product $product)
    {
        $qty = max(0, min((int)$request->input('quantity', 1), $this->maxPerItem));

        $cart = session($this->key, []);

        if ($qty === 0) {
            unset($cart[$product->id]);
        } else {
            if ($this->isInactive($product)) {
                unset($cart[$product->id]);
            } else {
                $cart[$product->id] = $qty;
            }
        }

        session([$this->key => $cart]);

        return response()->json($this->cartTotals());
    }

    /** ==============================
     * Xóa 1 sản phẩm
     * ============================== */
    public function remove(Product $product)
    {
        $cart = session($this->key, []);
        unset($cart[$product->id]);

        session([$this->key => $cart]);

        return back()->with('success', 'Đã xoá sản phẩm.');
    }

    /** ==============================
     * Xóa toàn bộ giỏ hàng
     * ============================== */
    public function clear()
    {
        session()->forget($this->key);
        return back()->with('success', 'Đã xoá toàn bộ giỏ hàng.');
    }

    /** ==============================
     * Build cart items + subtotal
     * ============================== */
    private function buildCart(): array
    {
        $cart = session($this->key, []);
        $items = [];
        $subtotal = 0;

        if (empty($cart)) return [$items, 0];

        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');

        foreach ($cart as $pid => $qty) {
            $p = $products->get($pid);
            if (!$p) continue;

            $qty = max(1, min($qty, $this->maxPerItem));
            $price = (int)($p->final_price ?? $p->sale_price ?? $p->price ?? 0);

            if ($this->isInactive($p) || $price <= 0) continue;

            $items[$pid] = [
                'product_id' => $p->id,
                'name'       => $p->name,
                'unit_price' => $price,
                'qty'        => $qty,
                'total'      => $price * $qty,
                'image'      => $this->image($p),
                'url'        => route('products.show', $p),
            ];

            $subtotal += $price * $qty;
        }

        return [$items, $subtotal];
    }

    /** ==============================
     * Check sản phẩm inactive
     * ============================== */
    private function isInactive(Product $p): bool
    {
        return isset($p->active) && (int)$p->active === 0;
    }

    /** ==============================
     * Lấy ảnh sản phẩm
     * ============================== */
    private function image(Product $p): string
    {
        $raw = $p->image_url ?? $p->image ?? null;
        $fallback = asset('images/no-image.png');

        if (!$raw) return $fallback;

        $s = Str::of($raw)->replace('\\', '/')->trim();

        if ($s->startsWith(['http://', 'https://'])) {
            return (string)$s;
        }

        $rel = Str::of($s)->after('storage/')->ltrim('/');

        return $rel ? asset('storage/'.$rel) : $fallback;
    }

    /** ==============================
     * Tổng giỏ hàng
     * ============================== */
    public function cartTotals(?array $items = null): array
    {
        if ($items === null) {
            [$items, $subtotal] = $this->buildCart();
        } else {
            $subtotal = array_sum(array_column($items, 'total'));
        }

        $discount = 0;
        $total = max(0, $subtotal - $discount);

        return [
            'items'    => $items,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total'    => $total,
            'count'    => array_sum(array_column($items, 'qty')),
            'coupon'   => null,
        ];
    }

    /** ==============================
     * API totals
     * ============================== */
    public function totals(): JsonResponse
    {
        return response()->json($this->cartTotals());
    }
}
