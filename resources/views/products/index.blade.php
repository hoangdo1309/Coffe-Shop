@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="row">
            @forelse ($products->unique('id') as $product)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card h-100 shadow-sm border-0 position-relative" style="border-radius: 15px; overflow: hidden;">
                        <a href="{{ route('products.show', $product->id) }}" class="card-img-link">
                            <img src="{{ $product->image ? Storage::url($product->image) : asset('storage/images/default.png') }}" 
                                 alt="{{ $product->name }}" 
                                 class="card-img-top" 
                                 style="height: 250px; object-fit: cover;">
                            <div class="overlay d-flex align-items-center justify-content-center">
                                <span class="view-text">Xem sản phẩm</span>
                            </div>
                        </a>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title mb-2 text-truncate" style="font-size: 1.1rem;">{{ $product->name }}</h5>
                            <p class="card-text text-primary font-weight-bold mb-4">{{ number_format($product->price, 0, '', '.') }} đ</p>
                            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-auto">
                                @csrf
                                <button type="submit" class="btn btn-outline-primary btn-block d-flex align-items-center justify-content-center">
                                    <img src="{{ asset('storage/images/themgio.png') }}" alt="Thêm vào Giỏ" style="width: 20px; height: 20px; margin-right: 8px;">
                                    Thêm vào Giỏ
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center">Không có sản phẩm nào.</p>
                </div>
            @endforelse
        </div>
    </div>

    <style>
        /* Tổng quan về card */
        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background-color: #fff;
        }

        .card:hover {
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            transform: translateY(-5px);
        }

        /* Link hình ảnh và overlay */
        .card-img-link {
            position: relative;
            display: block;
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 123, 255, 0.6); /* Màu xanh Bootstrap */
            color: #fff;
            opacity: 0;
            transition: opacity 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px 15px 0 0;
        }

        .card-img-link:hover .overlay {
            opacity: 1;
        }

        .view-text {
            font-size: 1rem;
            font-weight: bold;
            text-align: center;
        }

        /* Nút Thêm vào Giỏ */
        .btn-outline-primary {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px;
            font-size: 0.9rem;
        }

        .btn-outline-primary img {
            margin-right: 8px;
        }

        /* Giá sản phẩm */
        .text-primary {
            color: #007bff !important; /* Màu xanh Bootstrap */
        }

        /* Đảm bảo card-body luôn có chiều cao đủ để nút nằm ở dưới cùng */
        .card-body {
            display: flex;
            flex-direction: column;
        }
    </style>
@endsection
