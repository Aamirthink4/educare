<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>MBBS Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('adminlte/css/bootstrap.min.css') }}">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="{{ asset('adminlte/css/adminlte.min.css') }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #1d2b64, #f8cdda);
        }

        .login-box {
            width: 420px;
        }

        .login-logo {
            font-size: 28px;
            font-weight: 600;
            color: #fff;
        }

        .login-card-body {
            padding: 2rem;
            border-radius: 12px;
        }

        .form-control {
            height: 48px;
            font-size: 16px;
        }

        .btn-primary {
            height: 48px;
            font-size: 16px;
            font-weight: 600;
        }
    </style>
</head>

<body class="hold-transition login-page">

    <div class="login-box">
        <!-- Logo -->
        <div class="login-logo mb-3">
            <i class="fa-solid fa-user-doctor"></i>
            MBBS <b>Admin</b>
        </div>

        <!-- Card -->
        <div class="card shadow-lg">
            <div class="card-body login-card-body">

                <p class="login-box-msg fs-5 mb-4">
                    Sign in to manage your Project
                </p>

                {{-- Errors --}}
                @if ($errors->any())
                    <div class="alert alert-danger text-center">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div class="input-group mb-4">
                        <input type="email" name="email" class="form-control" placeholder="Email address" required
                            autofocus>
                        <span class="input-group-text">
                            <i class="fa fa-envelope"></i>
                        </span>
                    </div>

                    <!-- Password -->
                    <div class="input-group mb-4">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                        <span class="input-group-text">
                            <i class="fa fa-lock"></i>
                        </span>
                    </div>

                    <!-- Remember + Button -->
                    <div class="row align-items-center">
                        <div class="col-7">
                            <div class="form-check">
                                <input type="checkbox" name="remember" class="form-check-input">
                                <label class="form-check-label">
                                    Remember Me
                                </label>
                            </div>
                        </div>
                        <div class="col-5">
                            <button type="submit" class="btn btn-primary w-100">
                                Sign In
                            </button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('adminlte/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('adminlte/js/adminlte.min.js') }}"></script>

</body>

</html>
