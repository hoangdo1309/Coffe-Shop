@extends('layouts.admin')
@section('title', 'Admin Dashboard')

@section('content')
<div class="container my-5">
    <h1 class="mb-4">Admin Dashboard</h1>
    <p class="lead">Chào mừng đến với trang quản trị! Từ đây, bạn có thể quản lý sản phẩm, danh mục, đơn hàng, và các chức năng khác.</p>

    <!-- Tạo bố cục với một cột bên trái cho các chức năng quản lý -->
    <div class="row">
        <!-- Sidebar quản lý bên trái -->
        <div class="col-md-3">
            <div class="card-container">
                <!-- Quản lý Sản phẩm -->
                <div class="card text-center shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-box"></i> Sản phẩm</h5>
                        <p class="card-text">Quản lý sản phẩm trong cửa hàng.</p>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-primary">
                            <i class="fas fa-cogs"></i> Quản lý Sản phẩm
                        </a>
                    </div>
                </div>

                <!-- Quản lý Danh mục -->
                <div class="card text-center shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-list"></i> Danh mục</h5>
                        <p class="card-text">Quản lý danh mục sản phẩm.</p>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                            <i class="fas fa-cogs"></i> Quản lý Danh mục
                        </a>
                    </div>
                </div>

                <!-- Quản lý Đơn hàng -->
                <div class="card text-center shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-shopping-cart"></i> Đơn hàng</h5>
                        <p class="card-text">Quản lý các đơn hàng từ khách hàng.</p>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-success">
                            <i class="fas fa-shopping-bag"></i> Quản lý Đơn hàng
                        </a>
                    </div>
                </div>

                <!-- Báo cáo -->
                <div class="card text-center shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-chart-line"></i> Báo cáo</h5>
                        <p class="card-text">Xem báo cáo doanh thu và phân tích dữ liệu.</p>
                        <a href="{{ route('admin.reports.index') }}" class="btn btn-info">
                            <i class="fas fa-chart-bar"></i> Xem Báo cáo
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Nội dung chính bên phải -->
        <div class="col-md-9">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Thông tin chung</h5>
                    <p class="card-text">Đây là bảng thông tin tổng quan về hệ thống và các hoạt động gần đây.</p>
                    <!-- Thêm nội dung quản trị chính -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
