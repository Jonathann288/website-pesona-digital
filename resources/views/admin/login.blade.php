<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Pesona Digital</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --primary-color: #1a2e44;
            --secondary-color: #4a90e2;
            --background-color: #f7f8fa;
            --card-background: #ffffff;
            --text-color-dark: #1a2e44;
            --text-color-light: #ffffff;
            --text-color-muted: #888;
            --input-border: #e0e0e0;
            --button-dark: #2d3748;
            --button-dark-hover: #1a202c;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: var(--background-color);
            padding: 20px;
        }

        .login-container {
            display: flex;
            max-width: 1000px;
            width: 100%;
            min-height: 600px;
            background: var(--card-background);
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        /* Kolom Kiri (Banner Biru) */
        .login-banner {
            flex: 1;
            background-color: #333333;
            color: var(--text-color-light);
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }

        /* Style untuk logo di banner */
        .banner-logo {
            margin-bottom: 50px;
            /* Jarak antara logo dan teks */
        }

        .banner-logo img {
            max-width: 140px;
            /* Atur ukuran logo */
            height: auto;
            margin-bottom: 10px;
            margin-left: 110px;
        }

        .banner-content h1 {
            font-size: 42px;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .banner-content p {
            font-size: 16px;
            opacity: 0.8;
            max-width: 350px;
        }

        .banner-footer {
            font-size: 14px;
            opacity: 0.7;
        }

        /* Kolom Kanan (Form Login) */
        .login-form-wrapper {
            flex: 1.2;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header h2 {
            color: #333333;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .form-header p {
            color: var(--text-color-muted);
            font-size: 14px;
            margin-bottom: 30px;
        }

        .input-group {
            margin-bottom: 25px;
        }

        .input-field {
            width: 100%;
            padding: 15px;
            border: 1px solid var(--input-border);
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .input-field:focus {
            outline: none;
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.2);
        }

        .login-btn {
            width: 100%;
            padding: 15px;
            border: none;
            background: #333333;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }

        .login-btn:hover {
            background: #616060ff;
        }

        .forgot-password {
            text-align: right;
            margin-top: 15px;
        }

        .forgot-password a {
            color: var(--secondary-color);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }

        @media (max-width: 850px) {
            .login-banner {
                display: none;
            }

            .login-container {
                min-height: auto;
            }

            .login-form-wrapper {
                padding: 40px;
            }
        }

        /* Pastikan container pembungkusnya memiliki posisi relatif */
        .login-form-wrapper {
            position: relative;
            /* ...properti lain... */
        }

        /* Style untuk tombol kembali */
        .back-to-home {
            position: absolute;
            top: 30px;
            left: 30px;
            text-decoration: none;
            color: #888;
            /* Warna teks abu-abu */
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            /* Jarak antara ikon dan teks */
            transition: color 0.3s ease;
        }

        .back-to-home:hover {
            color: #333333;
            /* Warna biru saat kursor di atas */
        }
    </style>
</head>

<body>
    <div class="login-container">
        <!-- Kolom Kiri -->
        <div class="login-banner">
            <div>
                <div class="banner-logo">
                    <img src="{{ asset('assets/images/logoPPS.png') }}" alt="Logo Pesona Digital">
                </div>
                <div class="banner-content">
                    <h1>Hello Admin!</h1>
                    <p>Kelola semua data dan konten website melalui panel admin yang produktif dan efisien.</p>
                </div>
            </div>
            <div class="banner-footer">
                &copy; {{ date('Y') }} Pesona Digital. All rights reserved.
            </div>
        </div>

        <div class="login-form-wrapper">

            <a href="{{ route('home') }}" class="back-to-home">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>

            <div class="form-header">
                <h2>Welcome Back!</h2>
                <p>Silakan masuk untuk melanjutkan.</p>
            </div>

            @if ($errors->any())
                <div
                    style="color: #c62828; font-size: 14px; padding: 12px; background-color: #ffebee; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="input-group">
                    <input id="username" type="text" name="username" class="input-field" value="{{ old('username') }}"
                        required autofocus placeholder="Username">
                </div>

                <div class="input-group">
                    <input id="password" type="password" name="password" class="input-field" required
                        placeholder="Password">
                </div>

                <button type="submit" class="login-btn">Login</button>
            </form>
        </div>
    </div>
</body>

</html>