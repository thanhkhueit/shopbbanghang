{{-- resources/views/checkout/create.blade.php --}}
@extends('layouts.app')
@section('title','Thanh toán')

@section('content')

@php
    // Lấy giỏ hàng
    $cartData  = app(\App\Http\Controllers\CartController::class)->cartTotals();
    $items     = $cartData['items'] ?? [];
    $totals    = $cartData;

    // Đổi VNĐ → USD (PayPal bắt buộc dùng USD)
    $usdAmount = number_format($totals['total'] / 24000, 2, '.', '');
@endphp

<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 grid gap-8 lg:grid-cols-3">

  {{-- LEFT: FORM ĐỊA CHỈ + COD --}}
  <div class="lg:col-span-2 space-y-6">

    {{-- FORM ĐẶT HÀNG COD --}}
    <form action="{{ route('checkout.place') }}" method="POST" class="space-y-6">
      @csrf

      <div class="rounded-2xl border border-gray-200 bg-white p-6">
        <h2 class="text-lg font-semibold text-gray-900">Địa chỉ giao hàng</h2>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">

          <div>
            <label class="block text-sm text-gray-700">Họ tên</label>
            <input name="ship_name" required class="mt-1 w-full rounded-md border-gray-300" />
          </div>

          <div>
            <label class="block text-sm text-gray-700">Điện thoại</label>
            <input name="ship_phone" required class="mt-1 w-full rounded-md border-gray-300" />
          </div>

          <div>
            <label class="block text-sm text-gray-700">Tỉnh/Thành</label>
            <input name="ship_province" required class="mt-1 w-full rounded-md border-gray-300" />
          </div>

          <div>
            <label class="block text-sm text-gray-700">Quận/Huyện</label>
            <input name="ship_district" required class="mt-1 w-full rounded-md border-gray-300" />
          </div>

          <div>
            <label class="block text-sm text-gray-700">Phường/Xã</label>
            <input name="ship_ward" required class="mt-1 w-full rounded-md border-gray-300" />
          </div>

          <div class="sm:col-span-2">
            <label class="block text-sm text-gray-700">Địa chỉ chi tiết</label>
            <input name="ship_street" required class="mt-1 w-full rounded-md border-gray-300" />
          </div>

          <div class="sm:col-span-2">
            <label class="block text-sm text-gray-700">Ghi chú</label>
            <textarea name="ship_note" rows="3" class="mt-1 w-full rounded-md border-gray-300"></textarea>
          </div>

        </div>
      </div>

      <div class="flex gap-3">
        <a href="{{ route('cart.index') }}" class="rounded-md border px-4 py-2 text-sm">← Giỏ hàng</a>

        <button type="submit"
                class="rounded-md bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
          Đặt hàng (COD)
        </button>
      </div>
    </form>

  </div>

  {{-- RIGHT: TÓM TẮT + THANH TOÁN ONLINE --}}
  <aside class="rounded-2xl border border-gray-200 bg-white flex flex-col justify-between">
    <div>
      <div class="border-b p-5">
        <h2 class="text-sm font-semibold text-gray-900">Đơn hàng của bạn</h2>
      </div>

      @if(empty($items))
        <div class="p-5 text-sm text-gray-600">Không có sản phẩm.</div>
      @else
        <div class="divide-y">
          @foreach($items as $it)
            <div class="p-5 flex items-start gap-4">
              <div class="h-16 w-16 overflow-hidden rounded ring-1 ring-gray-200 bg-gray-100">
                <img src="{{ $it['image'] }}" class="h-full w-full object-cover" alt="">
              </div>

              <div class="min-w-0 flex-1">
                <div class="line-clamp-2 text-sm font-medium text-gray-900">{{ $it['name'] }}</div>
                <div class="mt-1 text-xs text-gray-600">SL: {{ $it['qty'] }}</div>
              </div>

              <div class="min-w-[110px] text-right font-semibold">
                {{ number_format($it['total'],0,',','.') }} ₫
              </div>
            </div>
          @endforeach
        </div>

        <div class="border-t p-5 text-sm space-y-2">
          <div class="flex justify-between">
            <span>Tạm tính</span>
            <span class="font-semibold">{{ number_format($totals['subtotal'],0,',','.') }} ₫</span>
          </div>

          <div class="flex justify-between font-semibold border-t pt-2 text-base">
            <span>Thành tiền</span>
            <span>{{ number_format($totals['total'],0,',','.') }} ₫</span>
          </div>
        </div>
      @endif
    </div>

    {{-- KHỐI THANH TOÁN ONLINE ĐƯA XUỐNG GÓC DƯỚI --}}
    <div class="border-t bg-gray-50 p-4 space-y-3">
      <p class="text-xs font-semibold text-gray-500 uppercase">Thanh toán online</p>

      {{-- MoMo (full width) --}}
      <form action="{{ route('momo.pay') }}" method="POST" class="w-full">
        @csrf
        <input type="hidden" name="amount" value="{{ $totals['total'] }}">
        <button type="submit"
                class="w-full inline-flex items-center justify-center gap-2 rounded-md bg-pink-500 px-4 py-2 text-sm font-medium text-white hover:bg-pink-600">
          Ví MoMo
        </button>
      </form>

      {{-- PAYPAL SMART BUTTON (full width) --}}
      <div id="paypal-button-container" class="w-full"></div>
    </div>

  </aside>

</div>


{{-- ===================== PAYPAL JS SDK ===================== --}}
<script src="https://www.paypal.com/sdk/js?client-id=AZNrlntJrp3Y18KRhAEwJXIDscKRBdJC4MmsojjV-Nmv1vydnecsHMG0YsRpLl9tS_pNTO9JvXv9ksTd&currency=USD"></script>

<script>
paypal.Buttons({

    // Tạo order trên PayPal (JS)
    createOrder: function (data, actions) {
        return actions.order.create({
            purchase_units: [{
                amount: {
                    value: "{{ $usdAmount }}" // USD
                }
            }]
        });
    },

    // Khi thanh toán thành công
    onApprove: function (data, actions) {
        return actions.order.capture().then(function (details) {
            window.location.href = "{{ route('paypal.success') }}?order_id=" + data.orderID;
        });
    },

    // Nếu người dùng hủy
    onCancel: function (data) {
        window.location.href = "{{ route('paypal.cancel') }}";
    }

}).render('#paypal-button-container');
</script>

@endsection
