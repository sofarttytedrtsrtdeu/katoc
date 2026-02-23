<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход в админ-панель</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Helvetica Neue', sans-serif;
            background-color: #2C2C2C;
            color: #F5F0E8;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                repeating-linear-gradient(
                    45deg,
                    rgba(200, 182, 217, 0.02) 0px,
                    rgba(200, 182, 217, 0.02) 2px,
                    transparent 2px,
                    transparent 8px
                );
            pointer-events: none;
        }

        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 20px;
            position: relative;
            z-index: 1;
        }

        .login-card {
            background-color: rgba(245, 240, 232, 0.05);
            border: 1px solid rgba(200, 182, 217, 0.2);
            border-radius: 12px;
            padding: 40px;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }

        h1 {
            color: #C8B6D9;
            font-size: 28px;
            font-weight: 500;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .subtitle {
            color: #F5F0E8;
            opacity: 0.6;
            font-size: 14px;
            margin-bottom: 32px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #F5F0E8;
            font-size: 14px;
            font-weight: 400;
        }

        .form-input {
            width: 100%;
            padding: 12px 16px;
            background-color: rgba(245, 240, 232, 0.05);
            border: 1px solid rgba(200, 182, 217, 0.3);
            border-radius: 6px;
            color: #F5F0E8;
            font-family: 'Inter', sans-serif;
            font-size: 16px;
            transition: all 0.2s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: #C8B6D9;
            background-color: rgba(245, 240, 232, 0.1);
        }

        .btn {
            width: 100%;
            padding: 14px 24px;
            background-color: #C8B6D9;
            color: #2C2C2C;
            border: none;
            border-radius: 6px;
            font-family: 'Inter', sans-serif;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .btn:hover {
            background-color: #F5F0E8;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .error-message {
            background-color: rgba(255, 100, 100, 0.1);
            border: 1px solid #ff8a8a;
            color: #ff8a8a;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 24px;
            font-size: 14px;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 24px;
            color: #F5F0E8;
            text-decoration: none;
            font-size: 14px;
            opacity: 0.6;
            transition: opacity 0.2s ease;
        }

        .back-link:hover {
            opacity: 1;
            color: #C8B6D9;
        }

        .demo-hint {
            margin-top: 24px;
            padding: 16px;
            background-color: rgba(200, 182, 217, 0.05);
            border-radius: 6px;
            font-size: 13px;
            color: #F5F0E8;
            opacity: 0.5;
            text-align: center;
            border: 1px dashed rgba(200, 182, 217, 0.2);
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <h1>Админ-панель</h1>
            <p class="subtitle">Введите пароль для доступа</p>

            @if(session('error'))
                <div class="error-message">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf
                
                <div class="form-group">
                    <label class="form-label">Пароль</label>
                    <input type="password" name="password" class="form-input" required placeholder="••••••••">
                </div>

                <button type="submit" class="btn">Войти</button>
            </form>

            <a href="{{ route('home') }}" class="back-link">← Вернуться на сайт</a>

        </div>
    </div>
</body>
</html>