@extends('layouts.app')

@section('title', 'Tất cả đánh giá - ' . $product->name)

@section('content')
<div class="min-h-screen p-6 bg-gray-100 flex justify-center">
    <div class="bg-white rounded-2xl shadow-lg p-6 w-full max-w-2xl space-y-6">

        <h1 class="text-2xl font-bold mb-4 text-gray-800">⭐ Tất cả đánh giá cho {{ $product->name }}</h1>

        @if($reviews->count() > 0)
            @foreach($reviews as $rev)
            <div class="flex gap-4 p-4 border rounded-lg bg-gray-50 hover:shadow transition">
                {{-- Avatar giả định --}}
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center text-gray-700 font-bold">
                        {{ strtoupper(substr($rev->user->name ?? 'Khách', 0, 1)) }}
                    </div>
                </div>

                {{-- Nội dung đánh giá --}}
                <div class="flex-1">
                    <div class="flex items-center justify-between mb-1">
                        <span class="font-semibold text-gray-800">{{ $rev->user->name ?? 'Khách' }}</span>
                        <span class="text-yellow-400">
                            {!! str_repeat('★', $rev->rating) !!}
                            {!! str_repeat('☆', 5 - $rev->rating) !!}
                        </span>
                    </div>
                    <p class="text-gray-700 text-sm">{{ $rev->comment }}</p>
                    <p class="text-gray-400 text-xs mt-1">{{ $rev->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
            @endforeach
        @else
            <p class="text-gray-500 italic">Chưa có đánh giá nào cho sản phẩm này.</p>
        @endif

        <div class="mt-4">
            <a href="{{ url()->previous() }}" class="text-blue-500 hover:underline flex items-center gap-1">← Quay lại</a>
        </div>

    </div>
</div>
@endsection
