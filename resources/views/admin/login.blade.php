{{-- resources/views/admin/login.blade.php --}}
@extends('layouts.admin')

@section('title', 'Admin Login')

@section('content')
<div 
    x-data="{ darkMode: true, loading: false, showPass: false, showForgot: false }" 
    :class="{ 'dark': darkMode }"
    class="min-h-screen flex items-center justify-center bg-gray-100 dark:bg-gray-900 relative overflow-hidden">
    

    <!-- Background gradient -->
    <div class="absolute inset-0 bg-gradient-to-r from-purple-700 via-indigo-600 to-pink-700 animate-gradient-x opacity-80"></div>
    <div class="absolute inset-0 bg-black/60 dark:bg-black/70"></div>

    <!-- Form container -->
    <div class="relative w-full max-w-md p-8 rounded-3xl shadow-2xl 
                bg-white/80 dark:bg-gray-900/40 backdrop-blur-xl 
                border border-purple-500/40
                @if(session('error')) animate-shake @endif">
        <div class="mt-6 flex justify-between items-center">
            {{-- Trang chủ --}}
            <a href="{{ route('home') }}" 
            class="inline-flex items-center gap-1 text-purple-500 hover:text-purple-600 font-semibold">
                <!-- Heroicons Home Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6M5 10v10h14V10" />
                </svg>
                Trang chủ
            </a>

            {{-- Toggle Theme --}}
            <button @click="darkMode = !darkMode"
                    class="px-4 py-2 rounded-xl text-sm bg-gray-200 dark:bg-gray-800 text-gray-800 dark:text-purple-200 flex items-center gap-2">
                <!-- Heroicons Moon/ Sun -->
                <svg x-show="!darkMode" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m8.66-8.66l-.7.7M4.34 12.34l-.7.7m15.36-6.36l-.7.7M6.34 17.66l-.7.7M21 12h-1M4 12H3" />
                </svg>
                <svg x-show="darkMode" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z" />
                </svg>
                Toggle Theme
            </button>
        </div>

        <!-- Logo -->
        <div class="text-center mb-6">
            <img src="{{ asset('img/logo-admin.png') }}" alt="Admin Logo" 
                class="mx-auto w-24 h-24 rounded-full mb-3 border-4 border-purple-600/50 animate-logo-glow">
            <h2 class="flex items-center justify-center text-3xl font-extrabold text-purple-600 dark:text-purple-400 animate-text-glow gap-2">
                <!-- Heroicons Key Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v10m0 0H7m5 0h5" />
                </svg>
                Đăng nhập Admin
            </h2>
        </div>

        {{-- Alert messages --}}
        @if(session('error'))
            <div class="alert-error">⚠️ {{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="alert-success">✅ {{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert-error">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>⚠️ {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif



        {{-- Form --}}
        <form method="POST" action="{{ route('admin.login.submit') }}" 
              @submit="loading = true" 
              class="space-y-6">
            @csrf
            <!-- Email -->
            <div class="relative mb-4">
                <input type="email" name="email" value="{{ old('email') }}" 
                    placeholder=" " {{-- placeholder rỗng để kích hoạt floating --}}
                    class="peer w-full px-4 pt-5 pb-2 border border-gray-300 dark:border-gray-600 
                        rounded-lg focus:ring-2 focus:ring-blue-400 dark:focus:ring-blue-600 
                        bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-transparent">
                <label class="absolute left-4 top-2 text-gray-500 dark:text-gray-400 text-sm 
                            transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-base 
                            peer-placeholder-shown:text-gray-400 peer-focus:top-2 peer-focus:text-sm 
                            peer-focus:text-blue-500 flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12H8m0 0v-4m0 4v4m0-4h8" />
                    </svg>
                    Email
                </label>
            </div>

            <!-- Password -->
            <div class="relative mb-4">
                <input id="password" type="password" name="password"
                    placeholder=" "
                    class="peer w-full px-4 pt-5 pb-2 border border-gray-300 dark:border-gray-600 
                            rounded-lg focus:ring-2 focus:ring-blue-400 dark:focus:ring-blue-600 
                            bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-transparent">
                <label class="absolute left-4 top-2 text-gray-500 dark:text-gray-400 text-sm 
                            transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-base 
                            peer-placeholder-shown:text-gray-400 peer-focus:top-2 peer-focus:text-sm 
                            peer-focus:text-blue-500 flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0-1.105.895-2 2-2s2 .895 2 2v2h-4v-2z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 11v2h12v-2a6 6 0 10-12 0z" />
                    </svg>
                    Mật khẩu
                </label>

                <button type="button" id="togglePassword"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-300 
                            hover:text-gray-700 dark:hover:text-gray-100">
                    <!-- Mắt mở ban đầu -->
                    <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>

                    <!-- Mắt gạch chéo ẩn đi mặc định -->
                    <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a10.05 10.05 0 011.658-3.108m3.045-2.726A9.956 9.956 0 0112 5c4.477 0 8.268 2.943 9.542 7a10.05 10.05 0 01-4.094 5.132M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18" />
                    </svg>
                </button>
            </div>

            <script>
                const toggleBtn = document.getElementById('togglePassword');
                const passwordInput = document.getElementById('password');
                const eyeOpen = document.getElementById('eyeOpen');
                const eyeClosed = document.getElementById('eyeClosed');

                toggleBtn.addEventListener('click', () => {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);

                    // Đổi icon
                    eyeOpen.classList.toggle('hidden');
                    eyeClosed.classList.toggle('hidden');
                });
            </script>

            <!-- reCAPTCHA -->
            <div>
                {!! NoCaptcha::display() !!}
                @if ($errors->has('g-recaptcha-response'))
                    <span class="text-red-400 text-sm">{{ $errors->first('g-recaptcha-response') }}</span>
                @endif
            </div>

            <!-- Remember + Forgot -->
            <div class="flex items-center justify-between text-sm text-gray-600 dark:text-purple-300">
                <label class="flex items-center space-x-2">
                    <input type="checkbox" name="remember" 
                           class="rounded text-purple-500 focus:ring-purple-400">
                    <span>Nhớ mật khẩu</span>
                </label>
                <button type="button" @click="showForgot = true" class="hover:underline font-medium">
                    Quên mật khẩu?
                </button>
            </div>

            <!-- Submit -->
            <button type="submit" 
                    class="w-full py-3 rounded-full bg-green-500 hover:bg-green-600 
                           text-black font-bold shadow-lg transition transform hover:scale-105 disabled:opacity-70 
                           flex items-center justify-center gap-2">
                <span x-show="!loading">Đăng nhập</span>
                <svg x-show="loading" class="animate-spin w-5 h-5 text-black" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-30" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                </svg>
            </button>
        </form>

                <!-- Divider -->
        <div class="flex items-center gap-3 text-gray-400 mb-6">
            <hr class="flex-1 border-gray-600">
            <span class="text-xs">OR</span>
            <hr class="flex-1 border-gray-600">
        </div>

        {{-- Social login --}}
        <div class="space-y-3 mb-6">
            <a href="{{ route('social.login', 'google') }}" 
            class="flex items-center justify-center gap-3 py-3 rounded-full bg-black text-white border border-gray-600 hover:border-white transition">
            <!-- Google SVG -->
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 533.5 544.3">
                <path fill="#4285F4" d="M533.5 278.4c0-17.4-1.6-34.1-4.6-50.4H272v95.5h146.9c-6.3 33.8-25.3 62.4-53.7 81.7v67.7h86.8c50.9-46.9 80.5-116 80.5-194.5z"/>
                <path fill="#34A853" d="M272 544.3c72.5 0 133.3-24 177.8-65.2l-86.8-67.7c-24.2 16.2-55.3 25.6-91 25.6-69.9 0-129.2-47.2-150.3-110.5H33.3v69.3C77.8 482.2 168.7 544.3 272 544.3z"/>
                <path fill="#FBBC05" d="M121.7 331.5c-10.9-32.8-10.9-68.3 0-101.1V161.1H33.3c-41.1 82.4-41.1 180.4 0 262.8l88.4-69.3z"/>
                <path fill="#EA4335" d="M272 107.9c37.2-.6 72.7 13.6 99.7 39.5l74.7-74.7C405.4 24 344.6 0 272 0 168.7 0 77.8 62.1 33.3 161.1l88.4 69.3C142.8 155.1 202.1 107.9 272 107.9z"/>
            </svg>
            Đăng nhập bằng Google
            </a>

            <a href="{{ route('social.login', 'facebook') }}" 
            class="flex items-center justify-center gap-3 py-3 rounded-full bg-black text-white border border-gray-600 hover:border-white transition">
            <!-- Facebook SVG -->
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 320 512">
                <path fill="#1877F2" d="M279.14 288l14.22-92.66h-88.91V127.61c0-25.35 12.42-50.06 52.24-50.06h40.42V6.26S272.43 0 225.36 0c-73.22 0-121 44.38-121 124.72v70.62H22.89V288h81.47v224h100.2V288z"/>
            </svg>
            Đăng nhập bằng Facebook
            </a>

            <a href="{{ route('social.login', 'apple') }}" 
            class="flex items-center justify-center gap-3 py-3 rounded-full bg-black text-white border border-gray-600 hover:border-white transition">
            <!-- Apple SVG -->
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 384 512">
                <path fill="#ffffff" d="M318.7 268.7c-.4-36.1 16.1-63.6 50.5-83.9-19.1-27.8-48.1-43.8-86.1-47.2-36.4-3.3-76.1 21.4-90.8 21.4-14.9 0-48.1-20.8-74.7-20.2-38.4.8-73.6 22.5-93.6 57.3-39.7 65.2-10.1 162.1 28.5 215.3 19.1 27.3 41.8 57.8 71.7 56.6 27.7-1.1 38.1-17.8 71.2-17.8 32.9 0 42.4 17.8 71.1 17.3 30.3-.5 49.4-27.6 68.2-55.2 21.5-31.7 30.4-62.5 30.8-64 .4-1.6-31.1-12-31.5-47.9zM258.7 94.4c16.3-19.7 27.4-47.3 24.3-74.4-23.5 1-52.1 15.6-68.8 35.2-15 18.2-28.1 47.2-24.6 74.6 26.1 2.1 52.7-13.3 69.1-35.4z"/>
            </svg>
            Đăng nhập bằng Apple
            </a>
        </div>

                    <!-- Register link -->
            <p class="text-center text-sm mt-4 text-gray-600 dark:text-purple-300">
                    Chưa có tài khoản? 
                <a href="{{ route('admin.register') }}" class="font-semibold text-purple-500 hover:underline">
                    Đăng ký ngay
                </a>
            </p>
    <!-- Modal Forgot Password -->
    <div x-show="showForgot" class="fixed inset-0 bg-black/60 flex items-center justify-center z-50" x-transition>
        <div @click.away="showForgot = false" class="bg-white dark:bg-gray-800 rounded-2xl p-6 w-96 shadow-lg">
            <h3 class="text-lg font-bold mb-3 text-purple-600 dark:text-purple-300">🔑 Quên mật khẩu</h3>

            {{-- Form gửi email reset password --}}
            <form method="POST" action="#" class="space-y-4">
                @csrf
                <div>
                    <label for="email_reset" class="block text-sm font-medium text-gray-700 dark:text-gray-200">📧 Email của bạn</label>
                    <input type="email" name="email" id="email_reset" required 
                           class="mt-1 w-full px-4 py-2 rounded-xl border focus:ring-purple-400 focus:border-purple-400 dark:bg-gray-900 dark:text-white">
                    @error('email')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" @click="showForgot = false" 
                            class="px-4 py-2 rounded-lg bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-white">❌ Hủy</button>
                    <button type="submit" 
                            class="px-4 py-2 rounded-lg bg-purple-600 text-white font-semibold hover:bg-purple-700 transition">📩 Gửi</button>
                </div>
            </form>
            <!-- Modal Forgot Password -->
            <form method="POST" action="{{ route('admin.password.email') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email_reset" class="block text-sm font-medium text-gray-700 dark:text-gray-200">📧 Email của bạn</label>
                    <input type="email" name="email" id="email_reset" required 
                        class="mt-1 w-full px-4 py-2 rounded-xl border focus:ring-purple-400 focus:border-purple-400 dark:bg-gray-900 dark:text-white">
                    @error('email')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" @click="showForgot = false" 
                            class="px-4 py-2 rounded-lg bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-white">❌ Hủy</button>
                    <button type="submit" 
                            class="px-4 py-2 rounded-lg bg-purple-600 text-white font-semibold hover:bg-purple-700 transition">📩 Gửi</button>
                </div>
            </form>


            @if (session('status'))
                <p class="mt-3 text-green-500 font-medium">{{ session('status') }}</p>
            @endif
        </div>
    </div>

</div>

{{-- CSS --}}
<style>
/* Gradient background animate */
@keyframes gradient-x { 
  0%,100% { background-position: 0% 50%; } 
  50% { background-position: 100% 50%; } 
}
.animate-gradient-x { 
  background-size: 200% 200%; 
  animation: gradient-x 15s ease infinite; 
}

/* Glow for logo & text */
@keyframes glow-gradient { 
  0% { filter: drop-shadow(0 0 10px #ff0000ff); } 
  50% { filter: drop-shadow(0 0 25px #06b6d4); } 
  100% { filter: drop-shadow(0 0 10px #d0ff00ff); } 
}
.animate-logo-glow { animation: glow-gradient 3s infinite; }
.animate-text-glow { animation: glow-gradient 2.5s infinite; }

/* Shake effect for error */
@keyframes shake { 
  0%, 100% { transform: translateX(0); } 
  20%, 60% { transform: translateX(-8px); } 
  40%, 80% { transform: translateX(8px); } 
}
.animate-shake { animation: shake 0.5s; }

/* Alerts */
.alert-error { 
  @apply mb-4 px-4 py-2 rounded-lg bg-red-600/80 text-white font-medium shadow; 
}
.alert-success { 
  @apply mb-4 px-4 py-2 rounded-lg bg-green-600/80 text-white font-medium shadow; 
}

/* Floating Label */
.floating-group { position: relative; }
.floating-input { 
  @apply w-full px-4 pt-5 pb-2 rounded-lg 
         bg-gray-100 dark:bg-gray-800 
         border border-gray-300 dark:border-gray-600 
         focus:border-purple-500 focus:ring-2 focus:ring-purple-400 
         text-gray-800 dark:text-gray-100 
         placeholder-transparent transition;
}
.floating-label { 
  @apply absolute left-4 top-4 text-gray-500 dark:text-gray-300 
         text-base transition-all pointer-events-none; 
}
.floating-input:focus ~ .floating-label,
.floating-input:not(:placeholder-shown) ~ .floating-label { 
  @apply top-1 left-3 text-xs text-purple-500; 
}
/* Social button hover */
.social-btn {
  @apply flex items-center justify-center gap-3 py-3 rounded-full 
         bg-black text-white border border-gray-600 
         transition transform;
}
.social-btn:hover {
  transform: scale(1.05);
  box-shadow: 0 0 15px rgba(255,255,255,0.3);
}

/* Modal animation */
[x-show="showForgot"] > div {
  transition: all 0.3s ease;
  transform: scale(0.9);
  opacity: 0;
}
[x-show="showForgot"].x-enter-active > div,
[x-show="showForgot"].x-leave-active > div {
  transform: scale(1);
  opacity: 1;
}

</style>
@endsection
