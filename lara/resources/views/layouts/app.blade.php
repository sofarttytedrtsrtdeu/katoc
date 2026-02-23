<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ледовый каток - Бронирование коньков</title>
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
            line-height: 1.5;
            position: relative;
        }

        /* Текстурный фон */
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
                ),
                repeating-linear-gradient(
                    135deg,
                    rgba(245, 240, 232, 0.02) 0px,
                    rgba(245, 240, 232, 0.02) 1px,
                    transparent 1px,
                    transparent 4px
                );
            pointer-events: none;
            z-index: 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 16px;
            position: relative;
            z-index: 1;
        }

        /* Шапка */
        .header {
            padding: 24px 0;
            border-bottom: 1px solid rgba(200, 182, 217, 0.2);
            margin-bottom: 48px;
            position: sticky;
            top: 0;
            background-color: rgba(44, 44, 44, 0.95);
            backdrop-filter: blur(10px);
            z-index: 100;
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            font-size: 24px;
            font-weight: 600;
            color: #C8B6D9;
            text-decoration: none;
            letter-spacing: -0.5px;
            transition: color 0.2s ease;
        }

        .logo:hover {
            color: #F5F0E8;
        }

        .nav {
            display: flex;
            gap: 32px;
            align-items: center;
        }

        .nav-link {
            color: #F5F0E8;
            text-decoration: none;
            font-size: 16px;
            font-weight: 400;
            transition: color 0.2s ease;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 1px;
            background-color: #C8B6D9;
            transition: width 0.2s ease;
        }

        .nav-link:hover {
            color: #C8B6D9;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            background-color: #C8B6D9;
            color: #2C2C2C;
            text-decoration: none;
            border-radius: 4px;
            font-weight: 500;
            font-size: 16px;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .btn:hover {
            background-color: #F5F0E8;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .btn-outline {
            background-color: transparent;
            border: 1px solid #C8B6D9;
            color: #C8B6D9;
        }

        .btn-outline:hover {
            background-color: #C8B6D9;
            color: #2C2C2C;
        }

        /* Карточки */
        .card {
            background-color: rgba(245, 240, 232, 0.05);
            border: 1px solid rgba(200, 182, 217, 0.15);
            border-radius: 8px;
            padding: 24px;
            backdrop-filter: blur(5px);
            transition: all 0.2s ease;
        }

        .card:hover {
            border-color: #C8B6D9;
            background-color: rgba(245, 240, 232, 0.08);
            transform: translateY(-2px);
        }

        /* Формы */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #F5F0E8;
            font-size: 14px;
            font-weight: 400;
            letter-spacing: 0.3px;
        }

        .form-input,
        .form-select {
            width: 100%;
            padding: 12px 16px;
            background-color: rgba(245, 240, 232, 0.05);
            border: 1px solid rgba(200, 182, 217, 0.3);
            border-radius: 4px;
            color: #F5F0E8;
            font-family: 'Inter', sans-serif;
            font-size: 16px;
            transition: all 0.2s ease;
        }

        .form-input:focus,
        .form-select:focus {
            outline: none;
            border-color: #C8B6D9;
            background-color: rgba(245, 240, 232, 0.1);
        }

        .form-input::placeholder {
            color: rgba(245, 240, 232, 0.3);
        }

        /* Маска телефона */
        .phone-input {
            font-family: monospace;
        }

        /* Адаптив */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 16px;
            }

            .nav {
                flex-wrap: wrap;
                justify-content: center;
                gap: 16px;
            }

            .container {
                padding: 0 12px;
            }
        }

        /* Сетка */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin: 32px 0;
        }

        /* Утилиты */
        .mt-1 { margin-top: 8px; }
        .mt-2 { margin-top: 16px; }
        .mt-3 { margin-top: 24px; }
        .mt-4 { margin-top: 32px; }
        .mt-5 { margin-top: 40px; }
        
        .mb-1 { margin-bottom: 8px; }
        .mb-2 { margin-bottom: 16px; }
        .mb-3 { margin-bottom: 24px; }
        .mb-4 { margin-bottom: 32px; }
        .mb-5 { margin-bottom: 40px; }

        .text-center { text-align: center; }
        .text-beige { color: #F5F0E8; }
        .text-lilac { color: #C8B6D9; }
        
        /* Тонкие линии */
        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, #C8B6D9, transparent);
            margin: 32px 0;
        }
    </style>
    @stack('styles')
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="/" class="logo">ICE RINK</a>
                <nav class="nav">
                    <a href="#booking" class="nav-link">Бронирование</a>
                    <a href="#skates" class="nav-link">Коньки</a>
                    <a href="#prices" class="nav-link">Цены</a>
                    <a href="#contacts" class="nav-link">Контакты</a>
                    <a href="{{ route('admin.login') }}" class="btn btn-outline">Админ</a>
                    <a href="#booking" class="btn">Купить билет</a>
                </nav>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <script>
        // Маска для телефона
        document.addEventListener('DOMContentLoaded', function() {
            const phoneInputs = document.querySelectorAll('input[type="tel"]');
            phoneInputs.forEach(input => {
                input.addEventListener('input', function(e) {
                    let x = e.target.value.replace(/\D/g, '').match(/(\d{0,1})(\d{0,3})(\d{0,3})(\d{0,2})(\d{0,2})/);
                    e.target.value = !x[2] ? x[1] : '+7 (' + x[2] + (x[3] ? ') ' + x[3] : '') + (x[4] ? '-' + x[4] : '') + (x[5] ? '-' + x[5] : '');
                });
            });
        });
    </script>
    @stack('scripts')
</body>
</html>