@extends('layouts.admin')

@section('content')
    <div class="container mt-4">
        <h1>Chi tiết đơn hàng #{{ $order->id }}</h1>

        <div class="card mb-4">
            <div class="card-header">
                Thông tin đơn hàng
            </div>
            <div class="card-body">
                <p><strong>Tên người dùng:</strong> {{ $order->user->name }}</p>
                <p><strong>Tổng tiền:</strong> {{ number_format($order->total, 2) }} VND</p>
                <p><strong>Trạng thái:</strong> {{ $order->status }}</p>
                <p><strong>Phương thức thanh toán:</strong> {{ $order->payment_method }}</p>
                <p><strong>Ngày mua hàng:</strong> {{ $order->created_at->format('d/m/Y') }}</p>
            </div>
        </div>

        <h2>Danh sách sản phẩm</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Số lượng</th>
                    <th>Giá</th>
                    <th>Tổng</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->orderItems as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->price, 2) }} VND</td>
                        <td>{{ number_format($item->price * $item->quantity, 2) }} VND</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary mt-3">Quay lại danh sách</a>
    </div>
@endsection
