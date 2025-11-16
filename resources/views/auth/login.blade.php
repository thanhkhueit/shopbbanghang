@extends('layouts.app')

@section('title', 'Đăng nhập Người dùng')

@section('content')
<div class="max-w-md mx-auto bg-white dark:bg-gray-800 shadow-lg rounded-xl p-8 mt-10 transition-colors"
     x-data="{ loading: false, showForgot: false }">

    <!-- Quên mật khẩu modal -->
    <div x-show="showForgot"
         x-transition
         class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
         style="display: none;">
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 w-full max-w-md relative">
            <button @click="showForgot = false"
                    class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 dark:hover:text-gray-100 text-2xl">&times;</button>
            <h3 class="text-xl font-bold mb-4 text-gray-800 dark:text-gray-100">🔑 Quên mật khẩu</h3>

            <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                @csrf
                <div>
                    <input type="email" name="email" placeholder="Nhập email của bạn" required
                           class="w-full border rounded px-3 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                </div>
                <button type="submit" class="w-full py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Gửi link đặt lại mật khẩu
                </button>
            </form>

            @if ($errors->has('email'))
                <p class="mt-2 text-red-500 text-sm">{{ $errors->first('email') }}</p>
            @endif
            @if (session('status'))
                <p class="mt-2 text-green-600 text-sm">{{ session('status') }}</p>
            @endif
        </div>
    </div>

    <!-- Header -->
    <h2 class="text-2xl font-bold mb-6 text-center text-gray-800 dark:text-gray-100 transition-colors animate-fade-in">
        👤 Đăng nhập Người dùng
    </h2>

    <!-- Errors -->
    @if ($errors->any())
        <div class="mb-4 text-red-600 bg-red-100 dark:bg-red-800 p-3 rounded-lg animate-fade-in">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>⚠️ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('login') }}"
          @submit="loading = true"
          class="space-y-6">

        @csrf

        <!-- Email -->
        <div class="relative animate-slide-up">
            <input type="email" name="email" value="{{ old('email') }}" placeholder=" "
                   class="peer w-full px-4 pt-5 pb-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-400 dark:focus:ring-blue-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-transparent transition">
            <label class="absolute left-4 top-2 text-gray-500 dark:text-gray-400 text-sm transition-all
                        peer-placeholder-shown:top-4 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-sm peer-focus:text-blue-500">
                📧 Email
            </label>
        </div>

        <!-- Password -->
        <div class="relative animate-slide-up delay-75">
            <input id="password" type="password" name="password" placeholder=" "
                   class="peer w-full px-4 pt-5 pb-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-400 dark:focus:ring-blue-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-transparent transition">
            <label for="password" class="absolute left-4 top-2 text-gray-500 dark:text-gray-400 text-sm transition-all
                            peer-placeholder-shown:top-4 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-sm peer-focus:text-blue-500">
                🔒 Mật khẩu
            </label>
            <button type="button" onclick="togglePassword()" aria-label="Hiển thị/ẩn mật khẩu"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-300 hover:text-gray-700 dark:hover:text-gray-100 transition">
                <span id="eyeIcon">👁️</span>
            </button>
        </div>

        <!-- Remember + Forgot -->
        <div class="flex items-center justify-between text-sm text-gray-600 dark:text-purple-300 animate-slide-up delay-200">
            <label class="flex items-center space-x-2">
                <input type="checkbox" name="remember" class="rounded text-purple-500 focus:ring-purple-400">
                <span>Nhớ mật khẩu</span>
            </label>
            <button type="button" @click="showForgot = true" class="hover:underline font-medium">
                Quên mật khẩu?
            </button>
        </div>

        <!-- Submit -->
        <button type="submit"
                class="w-full py-3 rounded-2xl bg-gradient-to-r from-green-500 to-blue-500 text-white font-bold shadow-lg transition transform hover:scale-105 disabled:opacity-70 flex items-center justify-center gap-2 animate-slide-up delay-250">
            <span x-show="!loading">Đăng nhập</span>
            <svg x-show="loading" class="animate-spin w-5 h-5 text-white" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-30" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-90" fill="currentColor" d="M4 12a 8 8 0 018-8v8z"/>
            </svg>
        </button>

        <!-- Divider -->
        <div class="flex items-center gap-3 text-gray-400 mb-6 animate-slide-up delay-300">
            <hr class="flex-1 border-gray-600">
            <span class="text-xs">OR</span>
            <hr class="flex-1 border-gray-600">
        </div>

        {{-- Social login (CHƯA LÀM, ĐỂ href="#" CHO ĐỠ LỖI ROUTE) --}}
        <div class="space-y-3 mb-6">
            <a href="#"
               class="flex items-center justify-center gap-3 py-3 rounded-full bg-black text-white border border-gray-600 hover:border-white transition">
                {{-- Google SVG --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 533.5 544.3">
                    <path fill="#4285F4" d="M533.5 278.4c0-17.4-1.6-34.1-4.6-50.4H272v95.5h146.9c-6.3 33.8-25.3 62.4-53.7 81.7v67.7h86.8c50.9-46.9 80.5-116 80.5-194.5z"/>
                    <path fill="#34A853" d="M272 544.3c72.5 0 133.3-24 177.8-65.2l-86.8-67.7c-24.2 16.2-55.3 25.6-91 25.6-69.9 0-129.2-47.2-150.3-110.5H33.3v69.3C77.8 482.2 168.7 544.3 272 544.3z"/>
                    <path fill="#FBBC05" d="M121.7 331.5c-10.9-32.8-10.9-68.3 0-101.1V161.1H33.3c-41.1 82.4-41.1 180.4 0 262.8l88.4-69.3z"/>
                    <path fill="#EA4335" d="M272 107.9c37.2-.6 72.7 13.6 99.7 39.5l74.7-74.7C405.4 24 344.6 0 272 0 168.7 0 77.8 62.1 33.3 161.1l88.4 69.3C142.8 155.1 202.1 107.9 272 107.9z"/>
                </svg>
                Đăng nhập bằng Google (coming soon)
            </a>

            <a href="#"
               class="flex items-center justify-center gap-3 py-3 rounded-full bg-black text-white border border-gray-600 hover:border-white transition">
                {{-- Facebook SVG --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 320 512">
                    <path fill="#1877F2" d="M279.14 288l14.22-92.66h-88.91V127.61c0-25.35 12.42-50.06 52.24-50.06h40.42V6.26S272.43 0 225.36 0c-73.22 0-121 44.38-121 124.72v70.62H22.89V288h81.47v224h100.2V288z"/>
                </svg>
                Đăng nhập bằng Facebook (coming soon)
            </a>

            <a href="#"
               class="flex items-center justify-center gap-3 py-3 rounded-full bg-black text-white border border-gray-600 hover:border-white transition">
                {{-- Apple SVG --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 384 512">
                    <path fill="#ffffff" d="M318.7 268.7c-.4-36.1 16.1-63.6 50.5-83.9-19.1-27.8-48.1-43.8-86.1-47.2-36.4-3.3-76.1 21.4-90.8 21.4-14.9 0-48.1-20.8-74.7-20.2-38.4.8-73.6 22.5-93.6 57.3-39.7 65.2-10.1 162.1 28.5 215.3 19.1 27.3 41.8 57.8 71.7 56.6 27.7-1.1 38.1-17.8 71.2-17.8 32.9 0 42.4 17.8 71.1 17.3 30.3-.5 49.4-27.6 68.2-55.2 21.5-31.7 30.4-62.5 30.8-64 .4-1.6-31.1-12-31.5-47.9zM258.7 94.4c16.3-19.7 27.4-47.3 24.3-74.4-23.5 1-52.1 15.6-68.8 35.2-15 18.2-28.1 47.2-24.6 74.6 26.1 2.1 52.7-13.3 69.1-35.4z"/>
                </svg>
                Đăng nhập bằng Apple (coming soon)
            </a>
        </div>

        <!-- Register link -->
        <p class="text-center text-sm mt-4 text-gray-600 dark:text-purple-300 animate-slide-up delay-400">
            Chưa có tài khoản?
            <a href="{{ route('register') }}" class="font-semibold text-purple-500 hover:underline">Đăng ký ngay</a>
        </p>

    </form>
</div>

<script>
function togglePassword() {
    const password = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');
    password.type = password.type === "password" ? "text" : "password";
    eyeIcon.textContent = password.type === "password" ? "👁️" : "🙈";
}
</script>

<style>
  @keyframes slide-up {
    0% { opacity: 0; transform: translateY(20px); }
    100% { opacity: 1; transform: translateY(0); }
  }
  .animate-slide-up { animation: slide-up 0.5s ease forwards; }
  .animate-fade-in { animation: fade-in 0.5s ease forwards; }
  @keyframes fade-in { 0% { opacity: 0 } 100% { opacity: 1 } }
  .delay-75 { animation-delay: 0.075s; }
  .delay-150 { animation-delay: 0.15s; }
  .delay-200 { animation-delay: 0.2s; }
  .delay-250 { animation-delay: 0.25s; }
  .delay-300 { animation-delay: 0.3s; }
  .delay-350 { animation-delay: 0.35s; }
  .delay-400 { animation-delay: 0.4s; }
</style>
@endsection
