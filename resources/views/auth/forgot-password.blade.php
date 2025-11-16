@extends('layouts.admin')

@section('title', 'Quên mật khẩu')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-r from-indigo-500 via-purple-600 to-pink-500 animate-gradient-x">
    <div class="w-full max-w-md bg-white/40 backdrop-blur-xl rounded-3xl shadow-2xl p-10 border border-white/20">

        <!-- Logo / Title -->
        <div class="text-center mb-8">
            <h2 class="text-3xl font-extrabold text-white drop-shadow-lg">🔐 Quên mật khẩu</h2>
            <p class="text-sm text-white/80 mt-2">Nhập email để nhận link đặt lại mật khẩu</p>
        </div>

        {{-- Hiển thị thông báo --}}
        @if (session('status'))
            <div class="mb-4 px-4 py-2 rounded bg-green-500/25 text-green-800 text-sm font-medium shadow-inner">
                {{ session('status') }}
            </div>
        @endif

        {{-- Hiển thị lỗi validate --}}
        @if ($errors->any())
            <div class="mb-4 px-4 py-2 rounded bg-red-500/25 text-red-800 text-sm font-medium shadow-inner">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form quên mật khẩu --}}
        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
            @csrf
            <div>
                <input type="email" name="email" value="{{ old('email') }}"
                       placeholder="📧 Nhập email của bạn"
                       class="w-full px-5 py-3 rounded-2xl bg-white/80 border border-gray-300 focus:ring-2 focus:ring-indigo-400 focus:outline-none placeholder-gray-500 text-gray-800 shadow-lg transition transform duration-300 hover:scale-105">
            </div>

            <button type="submit"
                    class="w-full py-3 rounded-2xl bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 text-white font-bold shadow-xl hover:opacity-95 hover:scale-105 transition transform duration-300">
                📩 Gửi link đặt lại mật khẩu
            </button>
        </form>

        <!-- Nút quay lại -->
        <div class="mt-8 text-center">
            <a href="{{ route('admin.login') }}" 
               class="inline-block bg-white/40 backdrop-blur-lg text-white px-6 py-3 rounded-2xl font-semibold shadow-lg hover:bg-white/60 transition transform hover:scale-105">
                ⬅️ Quay lại đăng nhập
            </a>
        </div>
    </div>
</div>

{{-- CSS animation gradient --}}
<style>
    @keyframes gradient-x {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }
    .animate-gradient-x {
        background-size: 200% 200%;
        animation: gradient-x 10s ease infinite;
    }
</style>
@endsection
