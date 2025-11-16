@extends('layouts.app')

@section('title', 'Liên hệ')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col items-center px-4 py-10 space-y-10">

    {{-- Form liên hệ --}}
    <div class="w-full max-w-md bg-white rounded-3xl shadow-lg p-6 space-y-6 transform transition duration-500 scale-95 hover:scale-100">
        <h1 class="text-2xl font-bold text-gray-800 text-center">📩 Liên hệ với chúng tôi</h1>

        @if(session('success'))
            <div class="p-3 bg-green-100 text-green-700 rounded text-center animate-pulse">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('contact.send') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Họ và tên --}}
            <div class="relative">
                <input type="text" name="name" id="name" value="{{ old('name') }}"
                       class="peer w-full p-4 pl-12 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary placeholder-transparent"
                       placeholder="Họ và tên" required>
                <label for="name" class="absolute left-12 top-4 text-gray-400 text-sm transition-all
                        peer-placeholder-shown:top-4 peer-placeholder-shown:text-gray-400 peer-placeholder-shown:text-sm
                        peer-focus:-top-2 peer-focus:text-primary peer-focus:text-sm">Họ và tên</label>
                <div class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                    {{-- SVG icon --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 15c2.5 0 4.847.58 6.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email người gửi --}}
            <div class="relative">
                <input type="email" name="email" id="email" value="{{ old('email') }}"
                       class="peer w-full p-4 pl-12 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary placeholder-transparent"
                       placeholder="Email người gửi" required>
                <label for="email" class="absolute left-12 top-4 text-gray-400 text-sm transition-all
                        peer-placeholder-shown:top-4 peer-placeholder-shown:text-gray-400 peer-placeholder-shown:text-sm
                        peer-focus:-top-2 peer-focus:text-primary peer-focus:text-sm">Email người gửi</label>
                <div class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                    {{-- SVG icon --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12H8m0 0l4-4m0 8l-4-4" />
                    </svg>
                </div>
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email người nhận --}}
            <div class="relative">
                <input type="email" name="recipient" id="recipient" value="{{ old('recipient') }}"
                       class="peer w-full p-4 pl-12 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary placeholder-transparent"
                       placeholder="Email người nhận" required>
                <label for="recipient" class="absolute left-12 top-4 text-gray-400 text-sm transition-all
                        peer-placeholder-shown:top-4 peer-placeholder-shown:text-gray-400 peer-placeholder-shown:text-sm
                        peer-focus:-top-2 peer-focus:text-primary peer-focus:text-sm">Email người nhận</label>
                <div class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                    {{-- SVG icon --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12H8m0 0l4-4m0 8l-4-4" />
                    </svg>
                </div>
                @error('recipient')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nội dung --}}
            <div class="relative">
                <textarea name="message" id="message" rows="4"
                          class="peer w-full p-4 pl-12 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary placeholder-transparent"
                          placeholder="Nội dung liên hệ" required>{{ old('message') }}</textarea>
                <label for="message" class="absolute left-12 top-4 text-gray-400 text-sm transition-all
                        peer-placeholder-shown:top-4 peer-placeholder-shown:text-gray-400 peer-placeholder-shown:text-sm
                        peer-focus:-top-2 peer-focus:text-primary peer-focus:text-sm">Nội dung</label>
                <div class="absolute left-3 top-4 text-gray-400">
                    {{-- SVG icon --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h8m-8 4h6" />
                    </svg>
                </div>
                @error('message')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full py-3 font-semibold rounded-xl text-white bg-gradient-to-r from-pink-500 via-red-500 to-yellow-500 hover:from-pink-600 hover:to-yellow-600 shadow-lg transition transform hover:-translate-y-1">
                Gửi liên hệ
            </button>
        </form>
    </div>

    {{-- Danh sách sản phẩm mới --}}
    @if(isset($latestProducts) && $latestProducts->count() > 0)
        <div class="w-full max-w-4xl grid grid-cols-1 sm:grid-cols-2 gap-6">
            @foreach($latestProducts as $product)
                <div class="bg-white rounded-xl shadow p-4 flex flex-col items-center transition transform hover:scale-105 hover:shadow-xl">
                    <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-32 h-32 object-cover rounded-lg mb-2">
                    <h3 class="text-gray-800 font-medium">{{ $product->name }}</h3>
                    <p class="text-red-500 font-bold">{{ number_format($product->price) }}₫</p>
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
