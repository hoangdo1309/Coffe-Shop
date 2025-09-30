<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f0f4f8;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Open Sans', sans-serif;
        }

        .card {
            border-radius: 1.2rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 100%;
            max-width: 420px;
            transition: transform 0.3s, box-shadow 0.3s;
            background-color: #ffffff;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: #fff;
            text-align: center;
            padding: 1.75rem 1.5rem;
        }

        .card-header h4 {
            font-size: 1.75rem;
            font-weight: 600;
            margin: 0;
        }

        .card-body {
            padding: 2rem 1.5rem;
        }

        .form-control {
            border-radius: 0.5rem;
            box-shadow: none;
            border: 1px solid #ced4da;
            height: 50px;
            padding-left: 2.5rem;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .form-control:focus {
            border-color: #6a11cb;
            box-shadow: 0 0 0 0.2rem rgba(106, 17, 203, 0.25);
        }

        .form-group {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .form-group .fa-envelope,
        .form-group .fa-lock {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: #6a11cb;
            font-size: 1.1rem;
        }

        .btn-primary {
            background-color: #6a11cb;
            border: none;
            border-radius: 0.5rem;
            padding: 0.75rem 1.5rem;
            transition: background-color 0.3s ease, transform 0.3s ease;
            font-size: 1rem;
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: #2575fc;
            transform: translateY(-2px);
        }

        .forgot-password {
            text-align: right;
            margin-top: 0.5rem;
        }

        .forgot-password a {
            color: #6a11cb;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s;
        }

        .forgot-password a:hover {
            color: #2575fc;
            text-decoration: underline;
        }

        .register-link {
            color: #2575fc;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .register-link:hover {
            color: #6a11cb;
            text-decoration: underline;
        }

        .text-center {
            margin-top: 1.5rem;
            font-size: 0.95rem;
            color: #6c757d;
        }

        /* Responsive adjustments */
        @media (max-width: 576px) {
            .card {
                margin: 1rem;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center w-100">
            <div class="col-md-8 col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Đăng Nhập</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ url('login') }}">
                            @csrf
                            <div class="form-group">
                                <i class="fa fa-envelope"></i>
                                <label for="email" class="visually-hidden">Email</label>
                                <input id="email" type="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror" placeholder="Email"
                                    value="{{ old('email') }}" required autofocus>
                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <i class="fa fa-lock"></i>
                                <label for="password" class="visually-hidden">Mật khẩu</label>
                                <input id="password" type="password" name="password"
                                    class="form-control @error('password') is-invalid @enderror" placeholder="Mật khẩu"
                                    required>
                                @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary btn-block w-100">Đăng Nhập</button>

                            <div class="forgot-password">
                                <a href="#">.</a>
                            </div>
                        </form>
                        <div class="text-center">
                            <span>Bạn chưa có tài khoản? </span>
                            <a href="{{ url('register') }}" class="register-link">Đăng ký tại đây</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
