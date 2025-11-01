<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Sign In</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="../CSS-FLASHCARD/css-flashcard.css" />
    <link rel="stylesheet" href="{{ asset('css/SIGNIN-FLASHCARD.CSS') }}">
    <link rel="stylesheet" href="{{ asset('IMG-FLASHCARD') }}">
    <link rel="stylesheet" href="{{ asset('css/css-flashcard.css') }}">
</head>

<body>
    <div class="container">
        <!-- Left section -->
        <div class="left"></div>

        <!-- Right section -->
        <div class="right">
            <form action="{{ route('signin') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <h2>SIGN IN</h2>
                <div id="alert" class="alert">
                    Incorrect email or password. Please check your information and try
                    again or forgot password
                </div>

                <div class="form-group">
                    <label>Email Address*</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required />
                </div>

                <div class="form-group">
                    <label>Password*</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required />
                </div>
                <div class="flex_btn">
                    <div class="links">
                        <a href="#">Forgot password ?</a><br />
                        You don't have account? <a href="{{ route('signup.form') }}">Sign up</a>
                    </div>
                    <button type="submit" class="btn">SIGN IN</button>
                </div>

                <div class="divider">OR</div>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-pinterest-p"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                </div>
            </form>
        </div>
    </div>
    {{-- Modal tài khoản chưa đăng ký --}}
    @if (session('showRegisterModal'))
        <div id="register-modal" class="fixed inset-0 flex items-center justify-center bg-black/50 z-50 animate-fadeIn">
            <div class="bg-white rounded-xl shadow-lg p-6 w-96 text-center">
                <h2 class="text-xl font-semibold mb-3 text-gray-800">Tài khoản chưa được đăng ký!</h2>
                <p class="text-gray-600 mb-6">
                    Email <strong>{{ session('emailInput') }}</strong> chưa có trong hệ thống.<br>
                    Bạn có muốn đăng ký tài khoản ngay không?
                </p>
                <div class="flex justify-center gap-3">
                    <a href="{{ route('signup.form') }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg px-5 py-2.5">
                        Đăng ký ngay
                    </a>
                    <button onclick="closeModal()"
                        class="border border-gray-300 hover:bg-gray-100 text-gray-700 rounded-lg px-5 py-2.5">
                        Hủy
                    </button>
                </div>
            </div>
        </div>

        <script>
            function closeModal() {
                document.getElementById('register-modal').remove();
            }
        </script>
    @endif
    <script src="./index.js"></script>
</body>

</html>
