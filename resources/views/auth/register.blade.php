<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <!-- Add Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Arial', sans-serif;
        }

        .card {
            border-radius: 1.5rem;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            width: 100%;
            max-width: 550px; /* Chiều rộng tối đa cho card */
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-10px); /* Nâng card lên khi hover */
        }

        .card-header {
            background-color: orange; /* Màu hồng nổi bật */
            color: #fff;
            text-align: center;
            padding: 1rem;
        }

        .card-header h4 {
            font-size: 2.5rem; /* Kích thước tiêu đề lớn hơn */
            font-weight: 700;
            margin-bottom: 0.5rem; /* Khoảng cách dưới tiêu đề */
        }

        .card-body {
            padding: 2rem; /* Padding cho thân card */
            background-color: #fff; /* Nền trắng cho thân card */
        }

        .form-control {
            border-radius: 0.5rem;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #ced4da; /* Màu viền cho trường nhập */
        }

        .btn-primary {
            background-color: #1E90FF; /* Màu xanh nước biển nổi bật */
            border: none;
            border-radius: 0.5rem;
            padding: 1rem 1.5rem; /* Padding cho nút */
            font-size: 1.2rem; /* Kích thước chữ lớn */
            font-weight: 600;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .btn-primary:hover {
            background-color: #218838; /* Màu xanh đậm hơn khi hover */
            transform: scale(1.05); /* Nâng nút khi hover */
        }

        .btn-primary:active {
            background-color: #1e7e34; /* Màu xanh khi nhấn */
            transform: scale(0.95); /* Giảm kích thước nút khi nhấn */
        }

        .form-group label {
            color: #495057; /* Màu chữ cho label */
            font-size: 1.1rem; /* Kích thước chữ lớn hơn */
            font-weight: 500;
        }

        .text-center {
            margin-top: 1rem; /* Khoảng cách giữa các phần */
        }

        .alert {
            margin-top: 1rem; /* Khoảng cách cho thông báo */
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12 d-flex justify-content-center">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Đăng Ký</h4>
                    </div>
                    <div class="card-body">
                        <!-- Kiểm tra và hiển thị thông báo lỗi từ session -->
                        @if (session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif

                        <!-- Kiểm tra và hiển thị thông báo thành công từ session -->
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <!-- Form đăng ký -->
                        <form method="POST" action="{{ url('register') }}">
                            @csrf
                            <div class="form-group">
                                <label for="name">Họ Tên</label>
                                <input id="name" type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                            </div>

                            <div class="form-group">
                                <label for="password">Mật khẩu</label>
                                <input id="password" type="password" name="password" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="password_confirmation">Nhập lại mật khẩu</label>
                                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block">Đăng Ký</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>
