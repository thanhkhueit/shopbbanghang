@extends('layouts.admin')

@section('title', 'Trang quản trị Admin')

@section('content')
<div class="max-w-7xl mx-auto space-y-8">

    {{-- ===== Thanh top navbar ===== --}}
    <div class="flex flex-col md:flex-row items-center justify-between bg-gray-900 text-white px-6 py-4 rounded-xl shadow-md">
        <div class="flex items-center space-x-3 mb-3 md:mb-0">
            <span class="text-2xl font-bold text-indigo-400">Codefox</span>
            <span class="hidden md:inline text-gray-400">| Bảng điều khiển</span>
        </div>
        <div class="flex items-center space-x-4 w-full md:w-auto">
            <input type="text" placeholder="Tìm kiếm..."
                class="flex-1 md:flex-none bg-gray-800 text-sm px-3 py-2 rounded focus:outline-none focus:ring-1 focus:ring-indigo-500 transition">
            <button class="relative hover:text-white transition">
                <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <span class="absolute -top-1 -right-1 bg-red-500 text-xs text-white rounded-full px-1">{{ $latestOrders->count() ?? 0 }}</span>
            </button>
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=6366f1&color=fff"
                class="w-8 h-8 rounded-full border border-gray-700" alt="avatar">
        </div>
    </div>

    {{-- ===== Header Greeting ===== --}}
    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-2xl shadow-lg p-6 text-white">
        <h1 class="text-3xl font-bold">Xin chào, {{ Auth::user()->name }}</h1>
        <p class="text-white/80 mt-1">Chào mừng bạn đến với trang quản trị</p>
    </div>

    {{-- ===== 4 Thẻ thống kê nhanh ===== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
        @php
            $cards = [
                ['title'=>'Thống kê','value'=>$statistics ?? 0,'icon'=>'<svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6h6v6M4 6h16v2H4V6z"/></svg>','desc'=>'Tăng 10% so với kỳ trước','color'=>'bg-indigo-500'],
                ['title'=>'Người dùng hôm nay','value'=>$userToday ?? 0,'icon'=>'<svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A9 9 0 0112 15a9 9 0 016.879 2.804M12 7a4 4 0 100 8 4 4 0 000-8z"/></svg>','desc'=>'Tăng 5.6%','color'=>'bg-sky-500'],
                ['title'=>'Yêu cầu / phút','value'=>$requestPerMinute ?? 0,'icon'=>'<svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>','desc'=>'Tăng 7.02%','color'=>'bg-pink-500'],
                ['title'=>'Tải xuống mới','value'=>$newDownloads ?? 0,'icon'=>'<svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12v8m0 0l-4-4m4 4l4-4M12 4v6"/></svg>','desc'=>'Tăng 9.9%','color'=>'bg-green-500'],
            ];
        @endphp
        @foreach($cards as $card)
        <div class="{{ $card['color'] }} rounded-xl shadow-lg p-6 text-white text-center hover:scale-105 transform transition duration-300">
            {!! $card['icon'] !!}
            <h2 class="uppercase text-sm opacity-80">{{ $card['title'] }}</h2>
            <p class="text-3xl font-bold mt-2">{{ $card['value'] }}</p>
            <p class="text-xs mt-1">{{ $card['desc'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- ===== Thống kê chính + Trạng thái đơn hàng ===== --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        @php
            $mainStats = [
                ['title'=>'Sản phẩm','value'=>$productCount,'icon'=>'<svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V7a2 2 0 00-2-2h-4V3H10v2H6a2 2 0 00-2 2v6M4 17h16v2H4v-2z"/></svg>'],
                ['title'=>'Đơn hàng','value'=>$orderCount,'icon'=>'<svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h14l-1.35 6.45a1 1 0 01-.99.55H8a1 1 0 01-1-1V13zm0 0L5 6h16"/></svg>'],
                ['title'=>'Người dùng','value'=>$userCount,'icon'=>'<svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A9 9 0 0112 15a9 9 0 016.879 2.804M12 7a4 4 0 100 8 4 4 0 000-8z"/></svg>'],
            ];
        @endphp
        @foreach($mainStats as $stat)
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow hover:shadow-xl transition p-6 text-center hover:scale-105 transform duration-300">
            {!! $stat['icon'] !!}
            <h2 class="text-lg font-semibold text-gray-700 dark:text-gray-200">{{ $stat['title'] }}</h2>
            <p class="text-3xl font-bold mt-1">{{ $stat['value'] }}</p>
        </div>
        @endforeach

        {{-- Trạng thái đơn hàng + Donut chart --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow hover:shadow-xl transition p-6 text-center hover:scale-105 transform duration-300">
            <h2 class="text-lg font-semibold text-gray-700 dark:text-gray-200">Trạng thái đơn hàng</h2>
            <ul class="text-sm mt-2 text-gray-600 dark:text-gray-300 space-y-1">
                <li class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Chờ xử lý</span>
                    </div>
                    <span class="font-semibold text-yellow-500">{{ $ordersByStatus['pending'] ?? 0 }}</span>
                </li>
                <li class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m4 0h1a2 2 0 012 2v4a2 2 0 01-2 2h-1v-4h-1m-4 0V6h4v10"/>
                        </svg>
                        <span>Đang xử lý</span>
                    </div>
                    <span class="font-semibold text-blue-500">{{ $ordersByStatus['processing'] ?? 0 }}</span>
                </li>
                <li class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Hoàn thành</span>
                    </div>
                    <span class="font-semibold text-green-500">{{ $ordersByStatus['completed'] ?? 0 }}</span>
                </li>
                <li class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        <span>Đã hủy</span>
                    </div>
                    <span class="font-semibold text-red-500">{{ $ordersByStatus['cancelled'] ?? 0 }}</span>
                </li>
            </ul>
            <canvas id="ordersChart" class="mt-4" height="200"></canvas>
        </div>
    </div>

    {{-- ===== Biểu đồ doanh thu nâng cao ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        {{-- Line chart: doanh thu theo tháng --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">
            <h2 class="text-2xl font-bold mb-4 text-gray-800 dark:text-gray-100">Doanh thu theo tháng ({{ date('Y') }})</h2>
            <canvas id="revenueChart" height="150"></canvas>
        </div>

        {{-- Bar chart: tổng doanh thu --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">
            <h2 class="text-2xl font-bold mb-4 text-gray-800 dark:text-gray-100">Tổng doanh thu</h2>
            <canvas id="barChart" height="150"></canvas>
        </div>
    </div>

    {{-- ===== Danh sách đơn hàng mới (nâng cao hover + animation) ===== --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-6 overflow-x-auto">
        <h2 class="text-2xl font-bold mb-4 text-gray-800 dark:text-gray-100">Đơn hàng mới nhất</h2>
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
            <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase text-xs">
                <tr>
                    <th class="px-4 py-2 text-left">Mã đơn</th>
                    <th class="px-4 py-2 text-left">Khách hàng</th>
                    <th class="px-4 py-2 text-right">Tổng tiền</th>
                    <th class="px-4 py-2 text-center">Trạng thái</th>
                    <th class="px-4 py-2 text-left">Ngày tạo</th>
                    <th class="px-4 py-2 text-center">Hành động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($orders as $order)
                @php
                    $statusData = [
                        'pending' => ['label'=>'Chờ xử lý','bg'=>'bg-yellow-100','text'=>'text-yellow-800','icon'=>'<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-yellow-500 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'],
                        'processing' => ['label'=>'Đang xử lý','bg'=>'bg-blue-100','text'=>'text-blue-800','icon'=>'<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-500 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m4 0h1a2 2 0 012 2v4a2 2 0 01-2 2h-1v-4h-1m-4 0V6h4v10"/></svg>'],
                        'completed' => ['label'=>'Hoàn thành','bg'=>'bg-green-100','text'=>'text-green-800','icon'=>'<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-green-500 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>'],
                        'cancelled' => ['label'=>'Đã hủy','bg'=>'bg-red-100','text'=>'text-red-800','icon'=>'<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-red-500 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>'],
                    ];
                    $status = $statusData[$order->status] ?? ['label'=>'Không xác định','bg'=>'bg-gray-100','text'=>'text-gray-800','icon'=>''];
                @endphp
                <tr class="group hover:bg-gray-100 dark:hover:bg-gray-700 transition-all duration-200 hover:shadow-md">
                    <td class="px-4 py-2 font-medium">#{{ $order->id }}</td>
                    <td class="px-4 py-2">{{ $order->customer_name ?? $order->user->name ?? 'Khách vãng lai' }}</td>
                    <td class="px-4 py-2 text-green-600 dark:text-green-400 font-semibold text-right">
                        {{ number_format($order->total,0,',','.') }}₫
                    </td>
                    <td class="px-4 py-2 text-center">
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded text-xs font-medium {{ $status['bg'] }} {{ $status['text'] }} transition-all duration-200 group-hover:scale-105 group-hover:shadow-sm">
                            {!! $status['icon'] !!} {{ $status['label'] }}
                        </span>
                    </td>
                    <td class="px-4 py-2">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-2 text-center">
                        <a href="{{ route('admin.orders.show', $order) }}"
                        class="inline-flex items-center justify-center bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 transition-all duration-200 text-xs group">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 transition-transform group-hover:rotate-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Xem chi tiết
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // ===== Gradient cho line chart =====
    const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
    const gradientRevenue = ctxRevenue.createLinearGradient(0, 0, 0, 250);
    gradientRevenue.addColorStop(0, 'rgba(115,102,255,0.5)');
    gradientRevenue.addColorStop(1, 'rgba(115,102,255,0)');

    new Chart(ctxRevenue, {
        type: 'line',
        data: {
            labels: @json(range(1,12)),
            datasets: [{
                label: 'Doanh thu (₫)',
                data: @json(array_values($monthlyRevenue)),
                fill: true,
                backgroundColor: gradientRevenue,
                borderColor: '#7366FF',
                borderWidth: 3,
                tension: 0.4,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#7366FF',
                pointRadius: 5,
                pointHoverRadius: 7,
                pointHoverBackgroundColor: '#7366FF',
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true, labels: { color:'#333', font:{ weight:'bold' } } },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + context.formattedValue.replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '₫';
                        }
                    }
                }
            },
            interaction: { mode: 'nearest', axis: 'x', intersect: false },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { color: '#333', callback: function(val){ return val.toLocaleString() + '₫'; } },
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                x: { ticks: { color: '#333' }, grid: { color: 'rgba(0,0,0,0.05)' } }
            }
        }
    });

    // ===== Bar chart ngang: tổng doanh thu =====
    const ctxBar = document.getElementById('barChart').getContext('2d');
    const gradientBar = ctxBar.createLinearGradient(0,0,ctxBar.canvas.width,0);
    gradientBar.addColorStop(0, '#10b981');
    gradientBar.addColorStop(1, '#34d399');

    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: ['T1','T2','T3','T4','T5','T6','T7','T8','T9','T10','T11','T12'],
            datasets: [{
                label: 'Doanh thu',
                data: @json(array_values($monthlyRevenue)),
                backgroundColor: gradientBar,
                borderRadius: 6,
                barThickness: 22,
                hoverBackgroundColor: '#059669'
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: {
                legend: { display:false },
                tooltip: {
                    callbacks: {
                        label: function(context){
                            return context.dataset.label + ': ' + context.formattedValue.replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '₫';
                        }
                    }
                }
            },
            scales: {
                x: { ticks: { color:'#333', callback: function(val){ return val.toLocaleString() + '₫'; } }, grid: { color:'rgba(0,0,0,0.05)' } },
                y: { ticks: { color:'#333' }, grid: { display:false } }
            }
        }
    });
</script>
{{-- ===== Chart.js nâng cao ===== --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Gradient cho line chart
    const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
    const gradientRevenue = ctxRevenue.createLinearGradient(0,0,0,250);
    gradientRevenue.addColorStop(0, 'rgba(115,102,255,0.5)');
    gradientRevenue.addColorStop(1, 'rgba(115,102,255,0)');

    new Chart(ctxRevenue, {
        type: 'line',
        data: {
            labels: @json(range(1,12)),
            datasets: [{
                label: 'Doanh thu (₫)',
                data: @json(array_values($monthlyRevenue)),
                fill: true,
                backgroundColor: gradientRevenue,
                borderColor: '#7366FF',
                tension: 0.4,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#7366FF',
                pointHoverRadius: 6,
            }]
        },
        options: {
            responsive:true,
            plugins:{
                legend:{ display:true, labels:{ color:'#333', font:{weight:'bold'} } },
                tooltip:{ mode:'index', intersect:false }
            },
            interaction:{ mode:'nearest', axis:'x', intersect:false },
            scales:{
                y:{ beginAtZero:true, ticks:{ color:'#333' } },
                x:{ ticks:{ color:'#333' } }
            }
        }
    });

    // Donut chart: trạng thái đơn hàng
    new Chart(document.getElementById('ordersChart').getContext('2d'), {
        type: 'doughnut',
        data:{
            labels: ['Chờ xử lý','Đang xử lý','Hoàn thành','Đã hủy'],
            datasets:[{
                data: @json(array_values($ordersByStatus)),
                backgroundColor:['#fbbf24','#3b82f6','#10b981','#ef4444'],
                hoverOffset:10
            }]
        },
        options:{
            responsive:true,
            plugins:{ legend:{ position:'bottom', labels:{ color:'#333', font:{weight:'bold'} } } }
        }
    });

    // Bar chart ngang: tổng doanh thu
    new Chart(document.getElementById('barChart').getContext('2d'), {
        type:'bar',
        data:{
            labels:['T1','T2','T3','T4','T5','T6','T7','T8','T9','T10','T11','T12'],
            datasets:[{
                label:'Doanh thu',
                data:@json(array_values($monthlyRevenue)),
                backgroundColor:'#10b981',
                borderRadius:4,
                barThickness:20
            }]
        },
        options:{
            indexAxis:'y',
            responsive:true,
            plugins:{ legend:{ display:false }, tooltip:{ mode:'index', intersect:false } },
            scales:{ x:{ ticks:{ color:'#333' } }, y:{ ticks:{ color:'#333' } } }
        }
    });
</script>
@endsection
