<!DOCTYPE html>
<html lang="zxx">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Register</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Amatic+SC:400,700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">

    <!-- CSS Files -->
    <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="css/style.css" type="text/css">
    <link rel="stylesheet" href="css/login.css" type="text/css">
</head>
<body>

    <div class="auth-section">
        <!-- Login Form -->
        <div class="auth-box" id="login-form">
            <h2>Sign In</h2>
            <form action="{{ route('login_user') }}" method="POST">
                @csrf <!-- حماية ضد هجمات CSRF -->
                <div class="form-group">
                    <input type="text" class="form-control" name="phone" placeholder="Phone Number" value="{{ old('phone') }}">
                    @error('phone')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <input type="password" class="form-control" name="password" placeholder="Password">
                    @error('password')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-dark">Login</button>
                <div class="login-link">
                    Don't have an account? <a href="{{ route('register_user') }}">Register</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
