@extends('layouts')

@section('title', 'Cài đặt Hệ thống')

@section('content')
<div class="bg-white rounded-xl shadow p-6">
    <h1 class="text-2xl font-bold mb-4">⚙️ Cài đặt Hệ thống</h1>

    <form action="#" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-gray-700">Tên website</label>
            <input type="text" name="site_name" class="w-full border rounded px-3 py-2 mt-1" value="My ShopOnline">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Email liên hệ</label>
            <input type="email" name="contact_email" class="w-full border rounded px-3 py-2 mt-1" value="hothanhphuong@gmail.com">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Hotline</label>
            <input type="text" name="hotline" class="w-full border rounded px-3 py-2 mt-1" value="0366066525">
        </div>

        <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg shadow">
            💾 Lưu thay đổi
        </button>
    </form>
</div>
@endsection
