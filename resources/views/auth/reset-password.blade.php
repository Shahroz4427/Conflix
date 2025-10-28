<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <title>Conflix - Reset Password</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />

    <!-- Styles -->
    <link id="pagestyle" href="{{ asset('assets/css/argon-dashboard.css?v=2.1.0') }}" rel="stylesheet" />

    <style>
        .login-card {
            margin: auto;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .login-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 15px;
        }

        @media (max-width: 576px) {
            .login-card {
                width: 100%;
                padding: 15px;
            }

            .header h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body style="background: linear-gradient(90deg, rgb(51 164 218), #082e6f);">

<div class="login-container">
    <div class="w-100">
        <div class="card login-card col-12 col-sm-8 col-md-8 col-lg-6 col-xl-5">
            <div class="card-body pt-0">
                <div class="card-header text-center">
                    <img src="{{ asset('assets/img/conflix.png') }}" alt="Logo" style="max-width: 200px;">
                </div>

                <div class="text-center mb-3 mt-2">
                    <h5 class="text-dark">Reset Your Password</h5>
                    <p class="text-sm text-muted">Enter your new password below to reset your account credentials.</p>
                </div>

                @if ($errors->any())
                    <div class="alert bg-danger text-center text-white py-2 mb-3" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.store') }}">
                    @csrf

                    <input type="hidden" name="token" value="{{ request()->route('token') }}">

                    <div class="form-group">
                        <label for="email" class="text-sm text-black">Email:</label>
                        <input type="email" class="form-control" name="email" value="{{ old('email', request()->email) }}" required autofocus placeholder="email@example.com">
                    </div>

                    <div class="form-group mt-3">
                        <label for="password" class="text-sm text-black">New Password:</label>
                        <input type="password" class="form-control" name="password" required placeholder="********">
                    </div>

                    <div class="form-group mt-3">
                        <label for="password_confirmation" class="text-sm text-black">Confirm Password:</label>
                        <input type="password" class="form-control" name="password_confirmation" required placeholder="********">
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-lg text-white" style="background-color: #012a6c;">
                            Reset Password
                        </button>
                    </div>

                    <div class="text-center mt-3">
                        <a href="{{ route('login') }}" class="text-sm" style="color: #012a6c;">Back to login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- JS Scripts -->
<script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
<script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
<script src="{{ asset('assets/js/argon-dashboard.min.js?v=2.1.0') }}"></script>

</body>
</html>
