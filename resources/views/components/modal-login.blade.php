<div x-show="loginModal" 
     x-cloak
     class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
     x-transition>
  <div class="bg-white dark:bg-gray-900 rounded-lg shadow-lg p-8 w-full max-w-md relative">
    
    {{-- Close --}}
    <button @click="loginModal=false" class="absolute top-3 right-3 text-gray-500 hover:text-red-500">✖</button>

    <h2 class="text-2xl font-bold mb-6 text-center text-primary">Đăng nhập</h2>

    <form method="POST" action="{{ route('auth.login') }}" class="space-y-4">
      @csrf
      <div>
        <label class="block text-sm mb-1">Email</label>
        <input type="email" name="email" required class="w-full px-4 py-2 border rounded dark:bg-gray-800 dark:border-gray-700">
      </div>
      <div>
        <label class="block text-sm mb-1">Mật khẩu</label>
        <input type="password" name="password" required class="w-full px-4 py-2 border rounded dark:bg-gray-800 dark:border-gray-700">
      </div>
      <button type="submit" class="w-full bg-primary text-white py-2 rounded hover:bg-red-600">Đăng nhập</button>
    </form>

    <p class="text-sm mt-4 text-center">
      Chưa có tài khoản? 
      <a href="{{ route('auth.register') }}" class="text-blue-600 hover:underline">Đăng ký ngay</a>
    </p>
  </div>
</div>
