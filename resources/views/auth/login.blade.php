<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | ProjectMilestone</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f4f7ff;
        }

        .login-wrapper { min-height: 100vh; display: flex; }

        .brand-panel {
            width: 48%;
            background: linear-gradient(145deg, #102d68, #0755c9, #2785f5);
            color: white;
            padding: 65px 8%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-logo {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .brand-logo i { margin-right: 10px; }

        .brand-tagline {
            font-size: 14px;
            letter-spacing: 2px;
            color: #c7ddff;
            margin-bottom: 55px;
        }

        .brand-panel h1 {
            font-size: 42px;
            font-weight: 750;
            line-height: 1.25;
            margin-bottom: 22px;
        }

        .brand-description {
            font-size: 17px;
            color: #dceaff;
            line-height: 1.7;
            margin-bottom: 40px;
        }

        .feature {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
        }

        .feature-icon {
            width: 55px;
            height: 55px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            margin-right: 18px;
            flex-shrink: 0;
        }

        .feature h6 { font-size: 16px; font-weight: 700; margin-bottom: 5px; }
        .feature p { font-size: 14px; color: #dceaff; margin: 0; }

        .form-panel {
            width: 52%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .login-card {
            width: 100%;
            max-width: 480px;
            background: white;
            padding: 45px;
            border-radius: 18px;
            box-shadow: 0 12px 45px rgba(30,65,120,0.10);
        }

        .login-logo {
            text-align: center;
            color: #102d68;
            font-size: 35px;
            font-weight: 800;
            margin-bottom: 30px;
        }

        .login-logo span { color: #0865e9; }

        .login-logo i {
            display: block;
            font-size: 42px;
            color: #0865e9;
            margin-bottom: 5px;
        }

        .login-card h2 {
            font-size: 28px;
            font-weight: 750;
            color: #14264b;
            text-align: center;
        }

        .subtitle {
            color: #71809d;
            text-align: center;
            margin-bottom: 32px;
        }

        .form-label {
            font-weight: 650;
            color: #172747;
            margin-bottom: 9px;
        }

        .form-control {
            height: 54px;
            border: 1px solid #d6dfed;
            border-radius: 9px;
            padding: 12px 15px;
            font-size: 15px;
        }

        .form-control:focus {
            border-color: #0865e9;
            box-shadow: 0 0 0 3px rgba(8,101,233,0.10);
        }

        .password-wrapper { position: relative; }
        .password-wrapper .form-control { padding-right: 48px; }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #64748b;
            cursor: pointer;
            font-size: 19px;
        }

        .btn-login {
            width: 100%;
            height: 55px;
            border: none;
            border-radius: 9px;
            background: linear-gradient(90deg, #075ce5, #287df0);
            color: white;
            font-size: 17px;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: linear-gradient(90deg, #0647b4, #1764d1);
            transform: translateY(-2px);
        }

        .security-box {
            background: #edf4ff;
            color: #075ce5;
            padding: 13px;
            border-radius: 9px;
            text-align: center;
            font-size: 14px;
            font-weight: 650;
            margin-top: 25px;
        }

        .footer-text {
            text-align: center;
            color: #8793a8;
            font-size: 13px;
            margin-top: 25px;
        }

        @media(max-width: 900px) {
            .brand-panel { width: 42%; padding: 40px 5%; }
            .form-panel { width: 58%; padding: 25px; }
            .brand-panel h1 { font-size: 32px; }
            .login-card { padding: 30px; }
        }

        @media(max-width: 650px) {
            .brand-panel { display: none; }
            .form-panel { width: 100%; min-height: 100vh; padding: 20px; }
            .login-card { padding: 30px 23px; }
        }
    </style>
</head>

<body>
<div class="login-wrapper">

    <div class="brand-panel">
        <div class="brand-logo">
            <i class="bi bi-check2-square"></i>ProjectMilestone
        </div>

        <div class="brand-tagline">PLAN • TRACK • ACHIEVE</div>

        <h1>Smart Project Management for a More Productive Team</h1>

        <p class="brand-description">
            Organize your projects, track milestones, and achieve your goals together.
        </p>

        <div class="feature">
            <div class="feature-icon"><i class="bi bi-folder-check"></i></div>
            <div>
                <h6>Manage Projects</h6>
                <p>Keep everything organized in one place.</p>
            </div>
        </div>

        <div class="feature">
            <div class="feature-icon"><i class="bi bi-calendar-check"></i></div>
            <div>
                <h6>Track Milestones</h6>
                <p>Monitor progress and meet deadlines.</p>
            </div>
        </div>

        <div class="feature">
            <div class="feature-icon"><i class="bi bi-people"></i></div>
            <div>
                <h6>Collaborate Better</h6>
                <p>Work together and achieve more.</p>
            </div>
        </div>
    </div>

    <div class="form-panel">
        <div class="login-card">

            <div class="login-logo">
                <i class="bi bi-check2-square"></i>
                Project<span>Milestone</span>
            </div>

            <h2>Welcome Back!</h2>
            <p class="subtitle">Sign in to your account to continue</p>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label">
                        <i class="bi bi-envelope me-2"></i>Email Address
                    </label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email') }}"
                           placeholder="Enter your email address" required autofocus>
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        <i class="bi bi-lock me-2"></i>Password
                    </label>

                    <div class="password-wrapper">
                        <input type="password" name="password" id="password"
                               class="form-control"
                               placeholder="Enter your password" required>

                        <button type="button" class="toggle-password"
                                onclick="togglePassword()">
                            <i class="bi bi-eye-slash" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Login
                </button>
            </form>

            <div class="security-box">
                <i class="bi bi-shield-check me-2"></i>
                Secure & Trusted Platform
            </div>

            <div class="footer-text">
                © {{ date('Y') }} ProjectMilestone. All rights reserved.
            </div>

        </div>
    </div>
</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');

        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        } else {
            password.type = 'password';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        }
    }
</script>

</body>
</html>