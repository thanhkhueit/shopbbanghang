{{-- resources/views/admin/register.blade.php --}}
@extends('layouts.admin')

@section('title', 'Admin Register')

@section('content')
<div 
    x-data="{ darkMode: true, loading: false, showPass: false, showConfirm: false }" 
    :class="{ 'dark': darkMode }"
    class="min-h-screen flex items-center justify-center bg-gray-100 dark:bg-gray-900 relative overflow-hidden">

    <!-- Background gradient -->
    <div class="absolute inset-0 bg-gradient-to-r from-pink-600 via-purple-600 to-indigo-600 animate-gradient-x opacity-80"></div>
    <div class="absolute inset-0 bg-black/60 dark:bg-black/70"></div>

    <!-- Form container -->
    <div class="relative w-full max-w-md p-8 rounded-3xl shadow-2xl 
                bg-white/80 dark:bg-gray-900/40 backdrop-blur-xl 
                border border-purple-500/40
                @if(session('error')) animate-shake @endif">
                 <!-- Toggle Dark/Light -->
        <div class="mt-6 flex justify-between items-center">
            <!-- Home -->
            <a href="{{ route('home') }}" 
            class="flex items-center gap-1 text-purple-500 hover:text-purple-600 font-semibold">
                <!-- Home SVG -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7m-2 2v8a2 2 0 01-2 2h-4a2 2 0 01-2-2v-8m-4 0h16"/>
                </svg>
                Trang chủ
            </a>

            <!-- Dark Mode Toggle -->
            <button @click="darkMode = !darkMode" 
                    class="px-4 py-2 rounded-xl text-sm bg-gray-200 dark:bg-gray-800 text-gray-800 dark:text-purple-200 flex items-center gap-2">
                <svg x-show="!darkMode" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <!-- Sun icon -->
                    <path d="M10 15a5 5 0 100-10 5 5 0 000 10z"/>
                </svg>
                <svg x-show="darkMode" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <!-- Moon icon -->
                    <path d="M17.293 13.293a8 8 0 11-10.586-10.586 7 7 0 0010.586 10.586z"/>
                </svg>
                Toggle Theme
            </button>
        </div>

        <!-- Logo -->
        <div class="text-center mb-6">
            <img src="{{ asset('img/logo-admin.png') }}" alt="Admin Logo" 
                class="mx-auto w-24 h-24 rounded-full mb-3 border-4 border-purple-600/50 animate-logo-glow">

            <h2 class="text-3xl font-extrabold text-purple-600 dark:text-purple-400 flex items-center justify-center gap-2 animate-text-glow">
                <!-- Pen / Register SVG -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M12 20h9M16.5 3.5a2.121 2.121 0 113 3L7 19l-4 1 1-4L16.5 3.5z"/>
                </svg>
                Đăng ký Admin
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
        <form method="POST" action="{{ route('admin.register.submit') }}" @submit="loading = true" class="space-y-6">
            @csrf
            

        <!-- Name -->
        <div class="relative mb-4">
            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                placeholder=" "
                class="peer w-full px-4 pt-5 pb-2 border border-gray-300 dark:border-gray-600 
                    rounded-lg focus:ring-2 focus:ring-purple-400 dark:focus:ring-purple-600 
                    bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-transparent">
            <label for="name"
                class="absolute left-4 top-2 text-gray-500 dark:text-gray-400 text-sm 
                    transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-base 
                    peer-placeholder-shown:text-gray-400 peer-focus:top-2 peer-focus:text-sm 
                    peer-focus:text-purple-500 flex items-center gap-1">
                <!-- User Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A9 9 0 1118.879 6.196 9 9 0 015.121 17.804zM12 12a3 3 0 100-6 3 3 0 000 6z" />
                </svg>
                Họ và tên
            </label>
        </div>

        <!-- Email -->
        <div class="relative mb-4">
            <input type="email" name="email" value="{{ old('email') }}" placeholder=" "
                class="peer w-full px-4 pt-5 pb-2 border border-gray-300 dark:border-gray-600 
                    rounded-lg focus:ring-2 focus:ring-blue-400 dark:focus:ring-blue-600 
                    bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-transparent">
            <label class="absolute left-4 top-2 text-gray-500 dark:text-gray-400 text-sm 
                        transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-base 
                        peer-placeholder-shown:text-gray-400 peer-focus:top-2 peer-focus:text-sm 
                        peer-focus:text-blue-500 flex items-center gap-1">
                <!-- Email Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12H8m8 0a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                Email
            </label>
        </div>

        <!-- Password -->
        <div class="relative mb-4">
            <input id="password" type="password" name="password" placeholder=" "
                class="peer w-full px-4 pt-5 pb-2 border border-gray-300 dark:border-gray-600 
                    rounded-lg focus:ring-2 focus:ring-blue-400 dark:focus:ring-blue-600 
                    bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-transparent">
            <label class="absolute left-4 top-2 text-gray-500 dark:text-gray-400 text-sm 
                        transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-base 
                        peer-placeholder-shown:text-gray-400 peer-focus:top-2 peer-focus:text-sm 
                        peer-focus:text-blue-500 flex items-center gap-1">
                <!-- Lock Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c1.657 0 3 1.343 3 3v4H9v-4c0-1.657 1.343-3 3-3zM6 11V7a6 6 0 1112 0v4" />
                </svg>
                Mật khẩu
            </label>
            <button type="button" onclick="togglePassword()"
                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-300 
                    hover:text-gray-700 dark:hover:text-gray-100">
                <!-- Eye icon -->
                <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
            </button>
        </div>
        <!-- Xác nhận mật khẩu -->
        <div class="relative mb-4">
            <input id="password_confirmation" type="password" name="password_confirmation" 
                placeholder=" "
                class="peer w-full px-4 pt-5 pb-2 border border-gray-300 dark:border-gray-600 
                    rounded-lg focus:ring-2 focus:ring-blue-400 dark:focus:ring-blue-600 
                    bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-transparent">
            <label class="absolute left-4 top-2 text-gray-500 dark:text-gray-400 text-sm 
                        transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-base 
                        peer-placeholder-shown:text-gray-400 peer-focus:top-2 peer-focus:text-sm 
                        peer-focus:text-blue-500 flex items-center gap-1">
                <!-- Lock Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c1.657 0 3 1.343 3 3v4H9v-4c0-1.657 1.343-3 3-3zM6 11V7a6 6 0 1112 0v4" />
                </svg>
                Xác nhận mật khẩu
            </label>
            <button type="button" onclick="toggleConfirmPassword()"
                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-300 
                    hover:text-gray-700 dark:hover:text-gray-100">
                <!-- Eye icon -->
                <svg id="eyeConfirm" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
            </button>
        </div>

            <!-- reCAPTCHA -->
            <div>
                {!! NoCaptcha::display() !!}
                @if ($errors->has('g-recaptcha-response'))
                    <span class="text-red-400 text-sm">{{ $errors->first('g-recaptcha-response') }}</span>
                @endif
            </div>

            <!-- Submit -->
            <button type="submit" 
                    class="w-full py-3 rounded-2xl bg-gradient-to-r from-pink-600 via-purple-600 to-indigo-600 
                           text-white font-bold shadow-lg transition transform hover:scale-105 disabled:opacity-70 
                           flex items-center justify-center gap-2">
                <span x-show="!loading">✨ Đăng ký</span>
                <svg x-show="loading" class="animate-spin w-5 h-5 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-30" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                </svg>
            </button>

            <!-- Login link -->
            <p class="text-center text-sm mt-4 text-gray-600 dark:text-purple-300">
                Đã có tài khoản? 
                <a href="{{ route('admin.login') }}" class="font-semibold text-purple-500 hover:underline">
                    Đăng nhập ngay
                </a>
            </p>
        </form>

    </div>
</div>


{{-- CSS --}}
<style>
@keyframes gradient-x { 0%,100%{background-position:0% 50%;}50%{background-position:100% 50%;} }
.animate-gradient-x { background-size:200% 200%; animation: gradient-x 15s ease infinite; }

@keyframes glow-gradient { 0%{filter:drop-shadow(0 0 10px #ff00ff);}50%{filter:drop-shadow(0 0 25px #00ffff);}100%{filter:drop-shadow(0 0 10px #ff00ff);} }
.animate-logo-glow { animation: glow-gradient 3s infinite; }
.animate-text-glow { animation: glow-gradient 2.5s infinite; }

@keyframes shake {
  0%, 100% { transform: translateX(0); }
  20%, 60% { transform: translateX(-8px); }
  40%, 80% { transform: translateX(8px); }
}
.animate-shake { animation: shake 0.5s; }

.alert-error { @apply mb-4 px-4 py-2 rounded-xl bg-red-700/60 text-red-200 font-medium shadow-inner; }
.alert-success { @apply mb-4 px-4 py-2 rounded-xl bg-green-700/60 text-green-200 font-medium shadow-inner; }

/* Floating input */
.floating-group { position: relative; }
.floating-input { @apply w-full px-4 pt-5 pb-2 rounded-xl bg-gray-100 dark:bg-gray-800 border border-purple-400/50 focus:border-purple-500 focus:ring-2 focus:ring-purple-400 text-gray-800 dark:text-purple-100 placeholder-transparent transition; }
.floating-label { @apply absolute left-4 top-2 text-gray-500 dark:text-purple-300 text-sm transition-all pointer-events-none; }
.floating-input:focus ~ .floating-label,
.floating-input:not(:placeholder-shown) ~ .floating-label { @apply top-1 left-3 text-xs text-purple-500; }
</style>
<script>
  function togglePassword() {
    const password = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');
    if (password.type === "password") {
      password.type = "text";
      eyeIcon.textContent = "🙈"; // Mắt đóng
    } else {
      password.type = "password";
      eyeIcon.textContent = "👁️"; // Mắt mở
    }
  }
</script>
 <script>
  function togglePassword() {
    const password = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');
    if (password.type === "password") {
      password.type = "text";
      eyeIcon.textContent = "🙈";
    } else {
      password.type = "password";
      eyeIcon.textContent = "👁️";
    }
  }

  function toggleConfirmPassword() {
    const confirm = document.getElementById('password_confirmation');
    const eyeIcon = document.getElementById('eyeConfirm');
    if (confirm.type === "password") {
      confirm.type = "text";
      eyeIcon.textContent = "🙈";
    } else {
      confirm.type = "password";
      eyeIcon.textContent = "👁️";
    }
  }
</script>

@endsection

