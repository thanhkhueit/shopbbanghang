@extends('layouts.app')

@section('title', 'Quên mật khẩu')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 p-6">
    <div class="bg-white shadow-lg rounded-xl w-full max-w-md p-6 space-y-6">
        <h1 class="text-2xl font-bold text-center text-gray-800">🔑 Quên mật khẩu</h1>
        <p class="text-sm text-gray-600 text-center">
            Nhập email của bạn để nhận liên kết đặt lại mật khẩu.
        </p>

        {{-- Hiển thị thông báo --}}
        @if (session('status'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded-lg text-sm">
                {{ session('status') }}
            </div>
        @endif

        {{-- Form --}}
        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input id="email" type="email" name="email"
                       value="{{ old('email') }}" required autofocus
                       class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200 @error('email') border-red-500 @enderror">

                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full py-2 bg-blue-500 hover:bg-blue-600 text-white font-semibold rounded-lg transition">
                Gửi liên kết đặt lại mật khẩu
            </button>
        </form>

        <div class="text-center text-sm text-gray-600">
            <a href="{{ route('checkout.index') }}" class="text-blue-500 hover:underline">← Quay lại</a>
        </div>
    </div>
</div>
@endsection
