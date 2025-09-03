<!DOCTYPE html>
<html lang="zxx">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | Violet</title>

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

    <div class="register-section">
        <div class="register-form">
            <h2>Create Your Account</h2>
            <form action="{{ route('store_user') }}" method="POST">
                @csrf <!-- إضافة حماية ضد هجمات CSRF -->

                <!-- الاسم -->
                <div class="form-group mb-3">
                    <input type="text" name="name" class="form-control" placeholder="Full Name" value="{{ old('name') }}">
                    @error('name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- البريد الإلكتروني -->
                <div class="form-group mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email Address" value="{{ old('email') }}">
                    @error('email')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- رقم الهاتف -->
                <div class="form-group mb-3">
                    <input type="text" name="phone" class="form-control" placeholder="Phone Number" value="{{ old('phone') }}">
                    @error('phone')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- العنوان -->
                <div class="form-group mb-3">
                    <input type="text" name="address" class="form-control" placeholder="Address" value="{{ old('address') }}">
                    @error('address')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- كلمة المرور -->
                <div class="form-group mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password">
                    @error('password')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- تأكيد كلمة المرور -->
                <div class="form-group mb-4">
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password">
                    @error('password_confirmation')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-custom">Register</button>

                <div class="login-link">
                    Already have an account? <a href="{{ route('login_user') }}">Login here</a>
                </div>
            </form>
        </div>
    </div>

    <!-- JS Plugins -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>
</html>
