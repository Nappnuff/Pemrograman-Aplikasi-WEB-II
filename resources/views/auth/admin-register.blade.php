<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Register Admin SDIT Budi Luhur</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        html,
        body {
            height: 100%;
        }

        body {
            background: linear-gradient(135deg, #1a2a6c, #b21f1f, #fdbb2d);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            /* allow vertical scroll on small screens */
            padding: 20px;
        }

        @keyframes gradient {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .register-container {
            display: flex;
            width: 950px;
            max-width: 100%;
            height: 650px;
            max-height: 95vh;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: fadeIn 1s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .register-left {
            flex: 1;
            background: linear-gradient(135deg, rgba(26, 42, 108, 0.88), rgba(178, 31, 31, 0.88));
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            position: relative;
            overflow: hidden;
            min-width: 300px;
        }

        .register-left::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.06) 0%, rgba(255, 255, 255, 0) 70%);
            animation: rotate 20s linear infinite;
            pointer-events: none;
        }

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .register-left-content {
            position: relative;
            z-index: 1;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .logo i {
            font-size: 40px;
            color: #fdbb2d;
        }

        .logo h1 {
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.5px;
            margin: 0;
        }

        .welcome-text h2 {
            font-size: 26px;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .welcome-text p {
            font-size: 15px;
            line-height: 1.6;
            opacity: 0.95;
        }

        .benefits {
            margin-top: 22px;
        }

        .benefit-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .benefit-item i {
            color: #fdbb2d;
            font-size: 18px;
        }

        .register-right {
            flex: 1;
            background: rgba(255, 255, 255, 0.98);
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            overflow-y: auto;
        }

        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .register-header h2 {
            font-size: 24px;
            color: #1a2a6c;
            margin-bottom: 6px;
            font-weight: 700;
        }

        .register-header p {
            color: #666;
            font-size: 13px;
            margin: 0;
        }

        .form-group {
            margin-bottom: 18px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #444;
            font-weight: 600;
            font-size: 14px;
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
            font-size: 14px;
            pointer-events: none;
        }

        .input-with-icon input {
            width: 100%;
            padding: 13px 14px 13px 42px;
            border: 1px solid #e3e3e3;
            border-radius: 10px;
            font-size: 15px;
            transition: all .2s;
            background: #fbfbfb;
        }

        .input-with-icon input:focus {
            border-color: #1a2a6c;
            box-shadow: 0 0 0 3px rgba(26, 42, 108, 0.07);
            outline: none;
            background: #fff;
        }

        .password-strength {
            margin-top: 8px;
            height: 7px;
            border-radius: 6px;
            background: #eee;
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            width: 0%;
            transition: width .3s, background .3s;
            border-radius: 6px;
        }

        .password-requirements {
            margin-top: 10px;
            font-size: 13px;
            color: #666;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .requirement {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .requirement i {
            font-size: 12px;
        }

        .requirement.met {
            color: #2ecc71;
        }

        .requirement.unmet {
            color: #e74c3c;
        }

        .terms {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 16px;
            font-size: 14px;
        }

        .terms input[type="checkbox"] {
            margin-top: 4px;
            width: 16px;
            height: 16px;
        }

        .terms a {
            color: #1a2a6c;
            text-decoration: none;
        }

        .terms a:hover {
            color: #b21f1f;
            text-decoration: underline;
        }

        .register-button {
            background: linear-gradient(135deg, #1a2a6c, #b21f1f);
            color: white;
            border: none;
            padding: 13px 18px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: transform .15s, box-shadow .15s;
            box-shadow: 0 6px 16px rgba(26, 42, 108, 0.18);
            display: inline-flex;
            gap: 10px;
            align-items: center;
        }

        .register-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 26px rgba(26, 42, 108, 0.22);
        }

        .register-button:active {
            transform: translateY(0);
        }

        .login-link {
            text-align: center;
            margin-top: 14px;
            font-size: 13px;
            color: #666;
        }

        .login-link a {
            color: #1a2a6c;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            color: #b21f1f;
            text-decoration: underline;
        }

        /* decorative floating elements (non-interactive) */
        .floating-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            overflow: hidden;
            z-index: 0;
            pointer-events: none;
        }

        .floating-element {
            position: absolute;
            background: rgba(255, 255, 255, 0.06);
            border-radius: 50%;
            animation: float 15s infinite linear;
        }

        @keyframes float {
            0% {
                transform: translateY(0) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(180deg);
            }

            100% {
                transform: translateY(0) rotate(360deg);
            }
        }

        .element-1 {
            width: 80px;
            height: 80px;
            top: 10%;
            left: 20%;
            animation-delay: 0s;
        }

        .element-2 {
            width: 50px;
            height: 50px;
            top: 60%;
            left: 80%;
            animation-delay: 2s;
        }

        .element-3 {
            width: 100px;
            height: 100px;
            top: 40%;
            left: 10%;
            animation-delay: 4s;
        }

        .element-4 {
            width: 60px;
            height: 60px;
            top: 20%;
            left: 70%;
            animation-delay: 6s;
        }

        @media (max-width: 950px) {
            .register-container {
                flex-direction: column;
                height: auto;
                max-height: 95vh;
            }

            .register-left,
            .register-right {
                padding: 20px;
            }

            .register-right {
                max-height: 70vh;
                overflow-y: auto;
            }

            .logo h1 {
                font-size: 20px;
            }

            .welcome-text h2 {
                font-size: 20px;
            }
        }

    </style>
</head>
<body>
    <div class="register-container" role="region" aria-label="Form Registrasi Admin">
        <div class="register-left" aria-hidden="false">
            <div class="floating-elements" aria-hidden="true">
                <div class="floating-element element-1" aria-hidden="true"></div>
                <div class="floating-element element-2" aria-hidden="true"></div>
                <div class="floating-element element-3" aria-hidden="true"></div>
                <div class="floating-element element-4" aria-hidden="true"></div>
            </div>

            <div class="register-left-content">
                <div class="logo">
                    <i class="fa-solid fa-school"></i>
                    <h1>Admin <span style="color: rgba(34,137,211,0.95);">SDIT Budi Luhur</span></h1>
                </div>

                <div class="welcome-text">
                    <h2>Bergabunglah Dengan Sekolah</h2>
                    <p>Buat akun admin baru untuk mengakses dashboard lengkap dengan fitur-fitur dan kontrol penuh.</p>
                </div>

                <div class="benefits" aria-hidden="false">
                    <div class="benefit-item"><i class="fas fa-check-circle"></i><span>Akses penuh ke semua fitur admin</span></div>
                    <div class="benefit-item"><i class="fas fa-check-circle"></i><span>Dashboard sekolah lengkap</span></div>
                    <div class="benefit-item"><i class="fas fa-check-circle"></i><span>Kontrol penuh pengguna dan konten</span></div>
                </div>
            </div>
        </div>

        <div class="register-right">
            <div class="register-header">
                <h2>Buat Akun Admin</h2>
                <p>Isi formulir di bawah untuk membuat akun admin baru</p>
            </div>

            <!-- Jika Anda menggunakan Laravel Blade, biarkan directive seperti ini -->
            <form method="POST" action="{{ route('admin.register.post') }}" novalidate>
                @csrf

                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <div class="input-with-icon">
                        <i class="fas fa-user" aria-hidden="true"></i>
                        <input type="text" id="name" name="name" placeholder="Masukkan nama lengkap" required aria-required="true" autocomplete="name">
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <div class="input-with-icon">
                        <i class="fas fa-envelope" aria-hidden="true"></i>
                        <input type="email" id="email" name="email" placeholder="Masukkan email admin" required aria-required="true" autocomplete="email">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock" aria-hidden="true"></i>
                        <input type="password" id="password" name="password" placeholder="Buat password yang kuat" required aria-required="true" autocomplete="new-password" aria-describedby="password-help">
                    </div>

                    <div class="password-strength" aria-hidden="true">
                        <div class="password-strength-bar" id="password-strength-bar" style="background:#e74c3c;"></div>
                    </div>

                    <div class="password-requirements" id="password-help">
                        <div class="requirement unmet" id="length-req"><i class="fas fa-circle"></i> Minimal 8 karakter</div>
                        <div class="requirement unmet" id="number-req"><i class="fas fa-circle"></i> Mengandung angka</div>
                        <div class="requirement unmet" id="uppercase-req"><i class="fas fa-circle"></i> Mengandung huruf besar (A-Z)</div>
                        <div class="requirement unmet" id="special-req"><i class="fas fa-circle"></i> Mengandung karakter spesial (mis. !@#)</div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock" aria-hidden="true"></i>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password Anda" required aria-required="true" autocomplete="new-password">
                    </div>
                    <div id="password-match" style="font-size: 13px; margin-top: 8px;" role="status" aria-live="polite"></div>
                </div>

                <div class="terms">
                    <input type="checkbox" id="terms" name="terms" required aria-required="true">
                    <label for="terms">Saya setuju dengan <a href="#" tabindex="0">Syarat &amp; Ketentuan</a> dan <a href="#" tabindex="0">Kebijakan Privasi</a></label>
                </div>

                <button type="submit" class="register-button" aria-label="Daftar Sekarang">
                    <i class="fas fa-user-plus" aria-hidden="true"></i> Daftar Sekarang
                </button>

                <div class="login-link">
                    Sudah punya akun? <a href="{{ route('admin.login') }}">Masuk di sini</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Ambil elemen dengan pengecekan null-safe
        const passwordInput = document.getElementById('password');
        const passwordStrengthBar = document.getElementById('password-strength-bar');
        const lengthReq = document.getElementById('length-req');
        const numberReq = document.getElementById('number-req');
        const uppercaseReq = document.getElementById('uppercase-req');
        const specialReq = document.getElementById('special-req');

        const passwordConfirmationInput = document.getElementById('password_confirmation');
        const passwordMatch = document.getElementById('password-match');

        function safeAddListener(el, event, fn) {
            if (el) el.addEventListener(event, fn);
        }

        // Update bar warna & requirement states
        safeAddListener(passwordInput, 'input', function() {
            const password = this.value || '';
            let strength = 0;

            // panjang
            if (password.length >= 8) {
                strength += 30;
                if (lengthReq) {
                    lengthReq.classList.remove('unmet');
                    lengthReq.classList.add('met');
                    lengthReq.innerHTML = '<i class="fas fa-check-circle"></i> Minimal 8 karakter';
                }
            } else {
                if (lengthReq) {
                    lengthReq.classList.remove('met');
                    lengthReq.classList.add('unmet');
                    lengthReq.innerHTML = '<i class="fas fa-circle"></i> Minimal 8 karakter';
                }
            }

            // angka
            if (/[0-9]/.test(password)) {
                strength += 20;
                if (numberReq) {
                    numberReq.classList.remove('unmet');
                    numberReq.classList.add('met');
                    numberReq.innerHTML = '<i class="fas fa-check-circle"></i> Mengandung angka';
                }
            } else {
                if (numberReq) {
                    numberReq.classList.remove('met');
                    numberReq.classList.add('unmet');
                    numberReq.innerHTML = '<i class="fas fa-circle"></i> Mengandung angka';
                }
            }

            // uppercase
            if (/[A-Z]/.test(password)) {
                strength += 25;
                if (uppercaseReq) {
                    uppercaseReq.classList.remove('unmet');
                    uppercaseReq.classList.add('met');
                    uppercaseReq.innerHTML = '<i class="fas fa-check-circle"></i> Mengandung huruf besar (A-Z)';
                }
            } else {
                if (uppercaseReq) {
                    uppercaseReq.classList.remove('met');
                    uppercaseReq.classList.add('unmet');
                    uppercaseReq.innerHTML = '<i class="fas fa-circle"></i> Mengandung huruf besar (A-Z)';
                }
            }

            // special char
            if (/[!@#\$%\^\&*\)\(+=._-]/.test(password)) {
                strength += 25;
                if (specialReq) {
                    specialReq.classList.remove('unmet');
                    specialReq.classList.add('met');
                    specialReq.innerHTML = '<i class="fas fa-check-circle"></i> Mengandung karakter spesial (mis. !@#)';
                }
            } else {
                if (specialReq) {
                    specialReq.classList.remove('met');
                    specialReq.classList.add('unmet');
                    specialReq.innerHTML = '<i class="fas fa-circle"></i> Mengandung karakter spesial (mis. !@#)';
                }
            }

            // batas 100%
            if (strength > 100) strength = 100;
            if (passwordStrengthBar) {
                passwordStrengthBar.style.width = strength + '%';
                if (strength < 40) {
                    passwordStrengthBar.style.background = '#e74c3c';
                } else if (strength < 75) {
                    passwordStrengthBar.style.background = '#f39c12';
                } else {
                    passwordStrengthBar.style.background = '#2ecc71';
                }
            }
        });

        safeAddListener(passwordConfirmationInput, 'input', function() {
            const password = passwordInput ? passwordInput.value : '';
            const confirmPassword = this.value || '';

            if (!passwordMatch) return;

            if (confirmPassword === '') {
                passwordMatch.textContent = '';
                passwordMatch.style.color = '';
            } else if (password === confirmPassword) {
                passwordMatch.textContent = 'Password cocok';
                passwordMatch.style.color = '#2ecc71';
            } else {
                passwordMatch.textContent = 'Password tidak cocok';
                passwordMatch.style.color = '#e74c3c';
            }
        });

        // fokus/blur styling (menambah class 'focused' tidak diperlukan untuk contoh ini,
        // tetapi kita pertahankan behaviour agar tidak error)
        document.querySelectorAll('.input-with-icon input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            input.addEventListener('blur', function() {
                if (this.value === '') this.parentElement.classList.remove('focused');
            });
        });

    </script>
</body>
</html>
