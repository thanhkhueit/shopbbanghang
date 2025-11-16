@extends('layouts.admin')

@section('title', 'Quản lý người dùng')

@section('content')
<div class="min-h-screen p-6 bg-gray-100 dark:bg-gray-900 transition-colors duration-300">

    <div class="bg-white dark:bg-gray-800 shadow-2xl rounded-2xl p-6 mb-6">
        <div class="flex flex-col md:flex-row justify-between items-center mb-4">
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">👥 Danh sách người dùng</h1>
            <a href="{{ route('admin.users.create') }}" class="mt-2 md:mt-0 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-2xl shadow transition">
                ➕ Thêm người dùng
            </a>
        </div>

        {{-- Form tìm kiếm & lọc --}}
        <form method="GET" class="flex flex-col md:flex-row gap-3 items-center mb-4 flex-wrap">
            <input type="text" name="name" value="{{ request('name') }}" placeholder="Tên người dùng"
                   class="px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100 flex-1 min-w-[150px]">
            <input type="text" name="email" value="{{ request('email') }}" placeholder="Email"
                   class="px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100 flex-1 min-w-[150px]">
            
            @if(isset($roles)) {{-- Nếu có roles --}}
            <select name="role" class="px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100">
                <option value="">Tất cả vai trò</option>
                @foreach($roles as $role)
                <option value="{{ $role }}" {{ request('role') == $role ? 'selected' : '' }}>{{ ucfirst($role) }}</option>
                @endforeach
            </select>
            @endif

            <div class="flex gap-2 mt-2 md:mt-0">
                <button type="submit" 
                        class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded-lg shadow transition flex items-center gap-2">
                    <!-- Heroicons Magnifying Glass -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    Tìm kiếm
                </button>
                <a href="{{ route('admin.users.index') }}" class="bg-gray-300 hover:bg-gray-400 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-100 px-4 py-2 rounded-lg shadow transition">
                    ♻️ Reset
                </a>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm text-gray-800 dark:text-gray-200">
                <thead class="bg-gray-50 dark:bg-gray-700 uppercase text-gray-700 dark:text-gray-200 text-xs tracking-wide">
                    <tr>
                        <th class="px-4 py-2 text-center">ID</th>
                        <th class="px-4 py-2 text-left">Tên</th>
                        <th class="px-4 py-2 text-left">Email</th>
                        <th class="px-4 py-2 text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($users as $user)
                    <tr class="hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-200">
                        <td class="px-4 py-2 text-center font-medium">{{ $user->id }}</td>
                        <td class="px-4 py-2">{{ $user->name }}</td>
                        <td class="px-4 py-2">{{ $user->email }}</td>
                        <td class="px-4 py-2 text-center flex flex-wrap justify-center gap-2">
                            {{-- Sửa --}}
                            <a href="{{ route('admin.users.edit', $user->id) }}" 
                            class="inline-flex items-center gap-1 bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-2xl shadow transition transform hover:scale-105 text-sm">
                                <!-- Heroicons Pencil Icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2v-5m-7-7l7 7-7-7z" />
                                </svg>
                                Sửa
                            </a>

                            {{-- Xóa --}}
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" 
                                onsubmit="return confirm('Bạn chắc chắn muốn xóa?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="inline-flex items-center gap-1 bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-2xl shadow transition transform hover:scale-105 text-sm">
                                    <!-- Heroicons Trash Icon -->
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a2 2 0 00-2 2v0a2 2 0 002 2h4a2 2 0 002-2v0a2 2 0 00-2-2m-4 0v0" />
                                    </svg>
                                    Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-6 text-gray-400 dark:text-gray-300">Không có người dùng nào</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($users, 'links'))
        <div class="mt-4">
            {{ $users->withQueryString()->links('pagination::tailwind') }}
        </div>
        @endif
    </div>

</div>
@endsection
