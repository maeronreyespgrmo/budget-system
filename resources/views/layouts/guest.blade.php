<!DOCTYPE html>
<html lang="en">
<head>
    @include('layouts.partials.head')
    <style>
        .login-page {
            background: linear-gradient(135deg, #1e3a5f 0%, #0d6efd 55%, #1e7e34 100%);
        }

        .login-box .card {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.2);
        }

        .login-logo a {
            color: #fff;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .btn-login {
            background-color: #1e3a5f;
            border-color: #1e3a5f;
        }

        .btn-login:hover {
            background-color: #152a45;
            border-color: #152a45;
        }
    </style>
</head>
<body class="hold-transition login-page">
    @yield('content')
    @include('layouts.partials.scripts')
</body>
</html>
