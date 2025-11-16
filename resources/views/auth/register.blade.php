@extends('layouts.app')

@section('title', 'Đăng ký')

@section('content')
<div class="max-w-md mx-auto bg-white shadow-lg rounded-xl p-8" x-data="{ loading: false }">
  <h2 class="text-2xl font-bold mb-6 text-center">📝 Đăng ký</h2>

  @if ($errors->any())
    <div class="mb-4 text-red-600">
      <ul>
        @foreach ($errors->all() as $error)
          <li>⚠️ {{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST"
        action="{{ route('register') }}" {{-- BREEZE: tên route đăng ký --}}
        @submit="loading = true"
        class="space-y-6">
    @csrf

    <!-- Name -->
    <div class="relative">
      <input type="text" name="name" id="name" value="{{ old('name') }}" required
             placeholder=" " class="peer w-full px-4 pt-5 pb-2 border rounded-lg focus:ring-2 focus:ring-purple-400 bg-white placeholder-transparent">
      <label for="name" class="absolute left-4 top-2 text-gray-500 text-sm transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-sm peer-focus:text-purple-500">
        👤 Họ và tên
      </label>
    </div>

    <!-- Email -->
    <div class="relative">
      <input type="email" name="email" value="{{ old('email') }}" placeholder=" " class="peer w-full px-4 pt-5 pb-2 border rounded-lg focus:ring-2 focus:ring-blue-400 bg-white placeholder-transparent">
      <label class="absolute left-4 top-2 text-gray-500 text-sm transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-sm peer-focus:text-blue-500">
        📧 Email
      </label>
    </div>

    <!-- Password -->
    <div class="relative">
      <input id="password" type="password" name="password" placeholder=" " class="peer w-full px-4 pt-5 pb-2 border rounded-lg focus:ring-2 focus:ring-blue-400 bg-white placeholder-transparent">
      <label for="password" class="absolute left-4 top-2 text-gray-500 text-sm transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-sm peer-focus:text-blue-500">
        🔒 Mật khẩu
      </label>
      <button type="button" onclick="togglePassword()" aria-label="Hiển thị/ẩn mật khẩu" class="absolute right-3 top-1/2 -translate-y-1/2">
        <span id="eyeIcon">👁️</span>
      </button>
    </div>

    <!-- Confirm Password -->
    <div class="relative">
      <input id="password_confirmation" type="password" name="password_confirmation" placeholder=" " class="peer w-full px-4 pt-5 pb-2 border rounded-lg focus:ring-2 focus:ring-blue-400 bg-white placeholder-transparent">
      <label for="password_confirmation" class="absolute left-4 top-2 text-gray-500 text-sm transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-sm peer-focus:text-blue-500">
        🔒 Xác nhận mật khẩu
      </label>
      <button type="button" onclick="toggleConfirmPassword()" aria-label="Hiển thị/ẩn mật khẩu" class="absolute right-3 top-1/2 -translate-y-1/2">
        <span id="eyeConfirm">👁️</span>
      </button>
    </div>

    <!-- Submit -->
    <button type="submit" class="w-full py-3 rounded-2xl bg-gradient-to-r from-pink-600 via-purple-600 to-indigo-600 text-white font-bold shadow-lg transition transform hover:scale-105 disabled:opacity-70 flex items-center justify-center gap-2">
      <span x-show="!loading">✨ Đăng ký</span>
      <svg x-show="loading" class="animate-spin w-5 h-5 text-white" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-30" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
        <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
      </svg>
    </button>

    <p class="text-center text-sm mt-4 text-gray-600">
      Đã có tài khoản?
      <a href="{{ route('login') }}" class="font-semibold text-purple-500 hover:underline">Đăng nhập ngay</a>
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

  function toggleConfirmPassword() {
    const confirm = document.getElementById('password_confirmation');
    const eyeIcon = document.getElementById('eyeConfirm');
    confirm.type = confirm.type === "password" ? "text" : "password";
    eyeIcon.textContent = confirm.type === "password" ? "👁️" : "🙈";
  }
</script>
@endsection
