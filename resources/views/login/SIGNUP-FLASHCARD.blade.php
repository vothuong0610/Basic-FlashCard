<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Sign up</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="../CSS-FLASHCARD/css-flashcard.css" />
    <link rel="stylesheet" href="{{ asset('css/SIGNUP-FLASHCARD.CSS') }}">
    <link rel="stylesheet" href="{{ asset('IMG-FLASHCARD') }}">
    <link rel="stylesheet" href="{{ asset('css/css-flashcard.css') }}">
</head>

<body>
    <div class="container">
        <!-- Left section -->
        <div class="left"></div>

        <!-- Right section -->
        <div class="right">
            <h2>SIGN UP</h2>
            <div id="alert" class="alert">
                Incorrect email or password. Please check your information and try
                again or forgot password
            </div>

            <form method="POST" action="{{ route('signup') }}" enctype="multipart/form-data"
                onsubmit="return validateForm()" id="registerForm">
                @csrf
                <div class="form-group">
                    <label>User Name*</label>
                    <input type="text" id="username" name="user_name" placeholder="Enter your username" />
                    <div id="usernameError" style="color: red"></div>
                </div>

                <div class="form-group">
                    <label>Email Address*</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" />
                    <div id="emailError" style="color: red"></div>
                </div>

                <div class="form-group">
                    <label>Password*</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" />
                    <div id="passwordError" style="color: red"></div>
                </div>

                <div class="form-group">
                    <label>Confirm Password*</label>
                    <input type="password" id="password" name="password_confirmation"
                        placeholder="Confirm your password" />
                    <div id="passwordError" style="color: red"></div>
                </div>

                <div class="flex_btn">
                    <div class="links">You have account? <a href="{{ route('signin.form') }}">Sign in</a></div>
                    <button type="submit" class="btn">SIGN UP</button>
                </div>
            </form>


            <div class="divider">OR</div>
            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-pinterest-p"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
            </div>
            <div class="back-home">
                <a href="{{ url('/') }}" class="btn-home">← Back to Home</a>
            </div>
        </div>
    </div>
    <script>
        function validateForm() {
            // Lấy giá trị
            const username = document.getElementById("username").value.trim();
            const email = document.getElementById("email").value.trim();
            const password = document.getElementById("password").value.trim();

            // Vị trí hiển thị lỗi
            const usernameError = document.getElementById("usernameError");
            const emailError = document.getElementById("emailError");
            const passwordError = document.getElementById("passwordError");

            // Xóa lỗi cũ
            usernameError.textContent = "";
            emailError.textContent = "";
            passwordError.textContent = "";

            let valid = true;

            // Kiểm tra username
            if (username === "") {
                usernameError.textContent = "Vui lòng nhập tên đăng nhập.";
                valid = false;
            } else if (username.length < 3) {
                usernameError.textContent = "Tên đăng nhập phải có ít nhất 3 ký tự.";
                valid = false;
            }

            // Kiểm tra email
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (email === "") {
                emailError.textContent = "Vui lòng nhập email.";
                valid = false;
            } else if (!emailPattern.test(email)) {
                emailError.textContent = "Email không hợp lệ.";
                valid = false;
            }

            // Kiểm tra password
            if (password === "") {
                passwordError.textContent = "Vui lòng nhập mật khẩu.";
                valid = false;
            } else if (password.length < 6) {
                passwordError.textContent = "Mật khẩu phải có ít nhất 6 ký tự.";
                valid = false;
            }

            return valid;
        }
    </script>
</body>

</html>
