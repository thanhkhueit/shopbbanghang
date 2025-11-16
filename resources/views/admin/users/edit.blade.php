@extends('layouts.admin')

@section('title', 'Sửa người dùng')

@section('content')
<div class="min-h-screen p-6 bg-gray-100 dark:bg-gray-900 transition-colors duration-300 flex justify-center">

    <div class="w-full max-w-lg bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
        <h1 class="flex items-center justify-center text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100 gap-2">
            <!-- Heroicons Pencil Icon -->
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2v-5m-7-7l7 7-7-7z" />
            </svg>
            Sửa người dùng
        </h1>
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-500 text-white rounded-lg shadow">
                ✅ {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-4 bg-red-500 text-white rounded-lg shadow">
                ⚠️ {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="mb-4 p-4 bg-red-100 dark:bg-red-700 text-red-700 dark:text-red-100 rounded-lg">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-semibold mb-1 text-gray-700 dark:text-gray-200">Tên</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100 focus:ring focus:ring-blue-200">
            </div>

            <div>
                <label class="block font-semibold mb-1 text-gray-700 dark:text-gray-200">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100 focus:ring focus:ring-blue-200">
            </div>

            <div>
                <label class="block font-semibold mb-1 text-gray-700 dark:text-gray-200">Mật khẩu (để trống nếu không đổi)</label>
                <div class="relative">
                    <input type="password" name="password" id="password"
                           class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100 focus:ring focus:ring-blue-200"
                           placeholder="Mật khẩu mới">
                    <button type="button" onclick="togglePassword('password','password-eye','password-eye-slash')"
                            class="absolute inset-y-0 right-3 flex items-center text-gray-500 dark:text-gray-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" id="password-eye">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" id="password-eye-slash">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a10.05 10.05 0 012.223-3.579M9.88 9.88a3 3 0 104.243 4.243M15 12a3 3 0 00-3-3"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div>
                <label class="block font-semibold mb-1 text-gray-700 dark:text-gray-200">Xác nhận mật khẩu</label>
                <div class="relative">
                    <input type="password" name="password_confirmation" id="password_confirmation"
                           class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100 focus:ring focus:ring-blue-200"
                           placeholder="Nhập lại mật khẩu">
                    <button type="button" onclick="togglePassword('password_confirmation','password_confirmation-eye','password_confirmation-eye-slash')"
                            class="absolute inset-y-0 right-3 flex items-center text-gray-500 dark:text-gray-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" id="password_confirmation-eye">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" id="password_confirmation-eye-slash">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a10.05 10.05 0 012.223-3.579M9.88 9.88a3 3 0 104.243 4.243M15 12a3 3 0 00-3-3"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="text-center flex flex-col md:flex-row items-center justify-center gap-4 mt-4">
                <button type="submit"
                        class="w-full md:w-auto bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg shadow transition flex items-center gap-2">
                    <!-- Heroicons Save / Check Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Lưu thay đổi
                </button>
                <a href="{{ route('admin.users.index') }}"
                   class="w-full md:w-auto text-center text-blue-500 hover:underline px-6 py-2 rounded-lg border border-blue-500 hover:bg-blue-50 dark:hover:bg-gray-700 transition">
                    🔙 Hủy
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function togglePassword(inputId, eyeId, eyeSlashId) {
    const input = document.getElementById(inputId);
    const eye = document.getElementById(eyeId);
    const eyeSlash = document.getElementById(eyeSlashId);
    if(input.type === "password") {
        input.type = "text";
        eye.classList.add('hidden');
        eyeSlash.classList.remove('hidden');
    } else {
        input.type = "password";
        eye.classList.remove('hidden');
        eyeSlash.classList.add('hidden');
    }
}
</script>
@endpush
