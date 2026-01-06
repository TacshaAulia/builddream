<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | EducareBook</title>
    <link rel="stylesheet" href="{{ asset('login.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="container">
    <!-- LEFT -->
    <div class="login-box">
        <h2 class="logo">EducareBook</h2>

        <h1>Login now</h1>
        <p class="welcome">Hi, Welcome back 👋</p>

        <button class="google-btn">
            <img src="https://www.svgrepo.com/show/475656/google-color.svg">
            Login with Google
        </button>

        <div class="divider">
            <span>or Login with Email</span>
        </div>

        <form>
            <label>Email</label>
            <input type="email" placeholder="Enter your email id">

            <label>Password</label>
            <div class="password-field">
                <input type="password" id="password" placeholder="Enter your password">
                <span class="toggle" onclick="togglePassword()">👁</span>
            </div>

            <div class="options">
                <label class="remember">
                    <input type="checkbox"> Remember Me
                </label>
                <a href="#">Forgot Password?</a>
            </div>

            <button class="login-btn">Login</button>
        </form>

        <p class="register">
            Not registered yet?
            <a href="#">Create an account</a>
            <a href="#" class="signup">SignUp</a>
        </p>
    </div>

    <!-- RIGHT -->
    <div class="illustration">
        <img src="{{ asset('images/login-illustration.png') }}" alt="Illustration">
    </div>
</div>

<script src="{{ asset('js/login.js') }}"></script>
</body>
</html>
