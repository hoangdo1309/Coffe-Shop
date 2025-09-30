@extends('layouts.admin')

@section('content')
    <div class="container">
        <h1 class="text-center mb-4 text-uppercase">Thêm sản phẩm mới</h1>
        <!-- Thêm enctype để form hỗ trợ tải lên file -->
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group mb-3">
                <label for="name">Tên sản phẩm:</label>
                <input type="text" name="name" id="name" class="form-control" required>
            </div>

            <div class="form-group mb-3">
                <label for="description">Mô tả:</label>
                <textarea name="description" id="description" class="form-control" rows="4" required></textarea>
            </div>

            <div class="form-group mb-3">
                <label for="quantity">Số lượng:</label>
                <input type="number" name="quantity" id="quantity" class="form-control" min="0" required>
            </div>

            <div class="form-group mb-3">
                <label for="price">Giá:</label>
                <input type="number" name="price" id="price" class="form-control" step="0.01" min="0" required>
            </div>

            <div class="form-group mb-3">
                <label for="category">Danh mục:</label>
                <select name="category_id" id="category" class="form-control" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Thêm phần chọn Size (S, M, L) -->
            <div class="form-group mb-3">
                <label for="size">Kích cỡ:</label>
                <div>
                    <label class="me-3">
                        <input type="radio" name="size" value="S" required> S
                    </label>
                    <label class="me-3">
                        <input type="radio" name="size" value="M" required> M
                    </label>
                    <label>
                        <input type="radio" name="size" value="L" required> L
                    </label>
                </div>
            </div>

            <!-- Trường tải lên hình ảnh -->
            <div class="form-group mb-3">
                <label for="image">Hình ảnh sản phẩm:</label>
                <input type="file" name="image" id="image" class="form-control" accept="image/*">
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary">Lưu sản phẩm</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Quay lại danh sách</a>
            </div>
        </form>
    </div>
@endsection
