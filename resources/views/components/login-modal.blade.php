<div x-show="loginModal" x-transition.opacity 
     class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50">
  <div @click.away="loginModal=false" x-transition.scale 
       class="bg-white dark:bg-gray-700 p-8 rounded-lg w-96 text-center relative">
    <h2 class="text-2xl font-bold mb-6">Chọn hình thức đăng nhập</h2>
    <div class="flex justify-around">
      <a href="{{ route('auth.login') }}" 
         class="px-4 py-2 bg-secondary text-white rounded hover:bg-blue-700">Người dùng</a>
      <a href="{{ route('admin.login') }}" 
         class="px-4 py-2 bg-primary text-white rounded hover:bg-red-600">Quản trị viên</a>
    </div>
    <button @click="loginModal=false" class="absolute top-3 right-3 text-xl">&times;</button>
  </div>
</div>
