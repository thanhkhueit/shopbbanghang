@extends('layouts.app')

@section('title', 'Lịch sử đơn hàng')

@section('content')
<h2>Lịch sử đơn hàng</h2>
<table border="1" cellpadding="10" width="100%">
    <tr>
        <th>Mã đơn</th>
        <th>Tổng tiền</th>
        <th>Trạng thái</th>
        <th>Ngày đặt</th>
    </tr>
    @foreach($orders as $o)
    <tr>
        <td>#{{ $o->id }}</td>
        <td>{{ number_format($o->total, 0, ',', '.') }}₫</td>
        <td>{{ $o->status }}</td>
        <td>{{ $o->created_at }}</td>
    </tr>
    @endforeach
</table>
@endsection
