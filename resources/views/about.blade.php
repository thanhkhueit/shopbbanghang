@extends('layouts.app')

@section('title', 'Giới thiệu')

@section('content')
<div class="max-w-5xl mx-auto p-8 bg-white rounded-2xl shadow-md">
    <!-- Tiêu đề -->
    <h1 class="text-3xl font-extrabold text-green-700 mb-6 text-center">
        🌟 Giới thiệu về MyShop
    </h1>

    <!-- Phần giới thiệu -->
    <p class="text-gray-700 leading-7 mb-6 text-lg text-center">
        <strong>MyShop</strong> ra đời với sứ mệnh mang đến cho khách hàng những sản phẩm chất lượng, 
        giá cả hợp lý và dịch vụ tận tâm. Chúng tôi luôn nỗ lực không ngừng để tạo ra trải nghiệm mua sắm 
        trực tuyến nhanh chóng, tiện lợi và an toàn.
    </p>

    <!-- Hình ảnh -->
    <div class="mb-8">
        <img src="img/myshop.jpg" 
             alt="Giới thiệu MyShopOnline" 
             class="rounded-xl shadow-lg mx-auto">
    </div>

    <!-- Giá trị cốt lõi -->
    <h2 class="text-2xl font-bold text-gray-800 mb-4">💡 Giá trị cốt lõi</h2>
    <ul class="grid md:grid-cols-3 gap-6 mb-10">
        <li class="p-6 border rounded-xl shadow-sm hover:shadow-lg transition">
            <h3 class="font-semibold text-green-600 mb-2">Chất lượng</h3>
            <p class="text-gray-600">Cam kết cung cấp sản phẩm chính hãng, đảm bảo uy tín và độ bền.</p>
        </li>
        <li class="p-6 border rounded-xl shadow-sm hover:shadow-lg transition">
            <h3 class="font-semibold text-green-600 mb-2">Giá cả hợp lý</h3>
            <p class="text-gray-600">Luôn mang đến mức giá cạnh tranh cùng nhiều ưu đãi hấp dẫn.</p>
        </li>
        <li class="p-6 border rounded-xl shadow-sm hover:shadow-lg transition">
            <h3 class="font-semibold text-green-600 mb-2">Dịch vụ tận tâm</h3>
            <p class="text-gray-600">Đội ngũ hỗ trợ 24/7 luôn sẵn sàng giải đáp và chăm sóc khách hàng.</p>
        </li>
    </ul>

    <!-- Timeline lịch sử phát triển -->
    <h2 class="text-2xl font-bold text-gray-800 mb-6">📅 Hành trình phát triển</h2>
    <div class="relative border-l border-gray-300 pl-6 space-y-8 mb-12">
        <div>
            <span class="absolute -left-3 top-1 w-6 h-6 bg-green-600 rounded-full"></span>
            <h3 class="font-semibold text-green-700">2018 - Thành lập</h3>
            <p class="text-gray-600">MyShopOnline chính thức được thành lập với mục tiêu xây dựng một sàn thương mại điện tử uy tín tại Việt Nam.</p>
        </div>
        <div>
            <span class="absolute -left-3 top-1 w-6 h-6 bg-green-600 rounded-full"></span>
            <h3 class="font-semibold text-green-700">2020 - Bứt phá</h3>
            <p class="text-gray-600">Đạt mốc 100.000 khách hàng và mở rộng mạng lưới hợp tác với nhiều thương hiệu lớn.</p>
        </div>
        <div>
            <span class="absolute -left-3 top-1 w-6 h-6 bg-green-600 rounded-full"></span>
            <h3 class="font-semibold text-green-700">2022 - Đổi mới</h3>
            <p class="text-gray-600">Ra mắt ứng dụng mua sắm trên di động, nâng cao trải nghiệm người dùng.</p>
        </div>
        <div>
            <span class="absolute -left-3 top-1 w-6 h-6 bg-green-600 rounded-full"></span>
            <h3 class="font-semibold text-green-700">2025 - Vươn xa</h3>
            <p class="text-gray-600">Mục tiêu mở rộng ra thị trường quốc tế, khẳng định vị thế trên bản đồ thương mại điện tử.</p>
        </div>
    </div>

    <!-- Video giới thiệu -->
    <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">🎥 Video giới thiệu</h2>
    <div class="relative pb-[56.25%] h-0 overflow-hidden rounded-xl shadow-lg mb-12">
        <iframe class="absolute top-0 left-0 w-full h-full"
                src="https://www.youtube.com/embed/_pHz9CNrOBg"
                title="Giới thiệu MyShopOnline"
                frameborder="0"
                allowfullscreen></iframe>
    </div>

    <!-- Lời kết -->
    <div class="mt-10 text-center">
        <p class="text-lg text-gray-700 mb-4">
            Cảm ơn bạn đã tin tưởng <span class="font-bold text-green-600">MyShop</span>.  
            Chúng tôi luôn nỗ lực từng ngày để mang lại trải nghiệm mua sắm tốt nhất!
        </p>
        <a href="{{ route('home') }}" 
           class="inline-block mt-4 px-6 py-3 bg-green-600 text-white rounded-lg shadow hover:bg-green-700 transition">
            🛒 Bắt đầu mua sắm
        </a>
    </div>
</div>
@endsection
