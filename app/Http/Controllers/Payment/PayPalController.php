<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

class PayPalController extends Controller
{
    /**
     * Bước 1: Tạo order trên PayPal & redirect user sang PayPal
     */
    public function pay(Request $request)
    {
        // Lấy giỏ hàng từ session
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Giỏ hàng đang trống.');
        }

        // Tính tổng VNĐ từ giỏ
        $subtotal = 0;
        foreach ($cart as $item) {
            $price = is_numeric($item['price'] ?? null) ? (float) $item['price'] : 0;
            $qty   = (int)($item['qty'] ?? 0);
            $subtotal += $price * $qty;
        }

        $shipping = 0;   // tuỳ bạn sau này
        $discount = 0;   // tuỳ bạn sau này
        $totalVnd = $subtotal + $shipping - $discount;

        // Tỉ giá tạm: 1 USD = 24000 VND
        $totalUsd = round($totalVnd / 24000, 2);

        // Lưu thông tin checkout vào session
        session([
            'paypal_checkout' => [
                'customer_name'    => $request->customer_name,
                'customer_email'   => $request->customer_email,
                'customer_phone'   => $request->customer_phone,
                'customer_address' => $request->customer_address,
                'note'             => $request->note,
                'shipping_fee'     => $shipping,
                'discount'         => $discount,
                'total_vnd'        => $totalVnd,
            ]
        ]);

        // Gọi PayPal
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        $response = $provider->createOrder([
            'intent' => 'CAPTURE',
            'purchase_units' => [[
                'amount' => [
                    'currency_code' => config('paypal.currency', 'USD'),
                    'value'         => number_format($totalUsd, 2, '.', ''),
                ],
            ]],
            'application_context' => [
                'brand_name'          => config('app.name'),
                'return_url'          => route('paypal.success'),
                'cancel_url'          => route('paypal.cancel'),
                'shipping_preference' => 'NO_SHIPPING',
            ],
        ]);

        if (isset($response['id']) && $response['id'] != null) {
            foreach ($response['links'] as $link) {
                if ($link['rel'] === 'approve') {
                    return redirect()->away($link['href']);
                }
            }
        }

        return redirect()->route('checkout')
            ->with('error', 'Không tạo được phiên thanh toán PayPal.');
    }

    /**
     * Bước 2: PayPal redirect về đây khi thanh toán thành công
     */
    public function success(Request $request)
    {
        $token = $request->query('token');
        if (!$token) {
            return redirect()->route('checkout')->with('error', 'Token PayPal không hợp lệ.');
        }

        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        $result = $provider->capturePaymentOrder($token);

        if (!isset($result['status']) || $result['status'] !== 'COMPLETED') {
            return redirect()->route('checkout')->with('error', 'Thanh toán PayPal thất bại.');
        }

        // Lấy lại giỏ hàng & thông tin checkout
        $cart     = session('cart', []);
        $checkout = session('paypal_checkout', []);

        if (empty($cart) || empty($checkout)) {
            return redirect()->route('home')->with('error', 'Không tìm thấy dữ liệu đơn hàng.');
        }

        // ===== TẠO ORDER TRONG DB =====
        $order = new Order();
        $order->user_id          = auth()->id();
        $order->customer_name    = $checkout['customer_name']    ?? null;
        $order->customer_email   = $checkout['customer_email']   ?? null;
        $order->customer_phone   = $checkout['customer_phone']   ?? null;
        $order->customer_address = $checkout['customer_address'] ?? null;
        $order->note             = $checkout['note']             ?? null;
        $order->shipping_fee     = $checkout['shipping_fee']     ?? 0;
        $order->discount         = $checkout['discount']         ?? 0;
        $order->total            = $checkout['total_vnd']        ?? 0;
        $order->payment_method   = 'paypal';
        $order->status           = 'processing'; // hoặc 'completed'
        $order->save();

        // Tạo các OrderItem
        foreach ($cart as $item) {
            $productId = $item['product_id'] ?? $item['id'] ?? null;
            if (!$productId) continue;

            $price = is_numeric($item['price'] ?? null) ? (float) $item['price'] : 0;
            $qty   = (int)($item['qty'] ?? 1);

            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $productId,
                'price'      => $price,
                'quantity'   => $qty,
                'total'      => $price * $qty,
            ]);
        }

        // Xoá session
        session()->forget('cart');
        session()->forget('paypal_checkout');

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Thanh toán PayPal thành công!');
    }

    /**
     * Người dùng bấm Cancel bên PayPal
     */
    public function cancel()
    {
        return redirect()->route('checkout')
            ->with('error', 'Bạn đã huỷ thanh toán PayPal.');
    }
}
