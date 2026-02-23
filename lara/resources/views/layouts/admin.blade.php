<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель - Ледовый каток</title>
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
        }

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        /* Сайдбар */
        .sidebar {
            width: 260px;
            background-color: rgba(0, 0, 0, 0.2);
            border-right: 1px solid rgba(200, 182, 217, 0.2);
            padding: 32px 0;
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            padding: 0 24px;
            margin-bottom: 32px;
        }

        .sidebar-header h2 {
            color: #C8B6D9;
            font-size: 20px;
            font-weight: 500;
            letter-spacing: -0.5px;
        }

        .sidebar-nav {
            list-style: none;
            flex: 1;
        }

        .sidebar-nav li {
            margin-bottom: 4px;
        }

        .sidebar-nav a {
            display: block;
            padding: 12px 24px;
            color: #F5F0E8;
            text-decoration: none;
            transition: all 0.2s ease;
            border-left: 2px solid transparent;
        }

        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            background-color: rgba(200, 182, 217, 0.1);
            border-left-color: #C8B6D9;
            color: #C8B6D9;
        }

        .sidebar-footer {
            padding: 24px;
            border-top: 1px solid rgba(200, 182, 217, 0.2);
        }

        .logout-form {
            width: 100%;
        }

        .logout-btn {
            width: 100%;
            padding: 10px;
            background-color: transparent;
            border: 1px solid rgba(200, 182, 217, 0.3);
            color: #F5F0E8;
            border-radius: 4px;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .logout-btn:hover {
            background-color: rgba(200, 182, 217, 0.1);
            border-color: #C8B6D9;
            color: #C8B6D9;
        }

        /* Основной контент */
        .main-content {
            flex: 1;
            padding: 32px;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
            padding-bottom: 16px;
            border-bottom: 1px solid rgba(200, 182, 217, 0.2);
        }

        .admin-header h1 {
            color: #C8B6D9;
            font-size: 28px;
            font-weight: 500;
        }

        .admin-btn {
            padding: 8px 16px;
            background-color: #C8B6D9;
            color: #2C2C2C;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .admin-btn:hover {
            background-color: #F5F0E8;
        }

        .admin-btn-outline {
            background-color: transparent;
            border: 1px solid #C8B6D9;
            color: #C8B6D9;
        }

        .admin-btn-outline:hover {
            background-color: #C8B6D9;
            color: #2C2C2C;
        }

        .admin-card {
            background-color: rgba(245, 240, 232, 0.05);
            border: 1px solid rgba(200, 182, 217, 0.15);
            border-radius: 8px;
            padding: 24px;
            margin-bottom: 24px;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table th {
            text-align: left;
            padding: 12px;
            color: #C8B6D9;
            font-weight: 500;
            font-size: 14px;
            border-bottom: 1px solid rgba(200, 182, 217, 0.2);
        }

        .admin-table td {
            padding: 12px;
            border-bottom: 1px solid rgba(200, 182, 217, 0.1);
        }

        .admin-table tr:hover td {
            background-color: rgba(200, 182, 217, 0.05);
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
        }

        .badge-paid {
            background-color: rgba(200, 182, 217, 0.2);
            color: #C8B6D9;
        }

        .badge-unpaid {
            background-color: rgba(255, 100, 100, 0.2);
            color: #ff8a8a;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(5px);
            z-index: 1000;
        }

        .modal-content {
            position: relative;
            background-color: #2C2C2C;
            border: 1px solid #C8B6D9;
            border-radius: 8px;
            max-width: 500px;
            margin: 50px auto;
            padding: 32px;
        }

        .close {
            position: absolute;
            top: 16px;
            right: 16px;
            color: #F5F0E8;
            font-size: 24px;
            cursor: pointer;
            opacity: 0.5;
            transition: opacity 0.2s ease;
        }

        .close:hover {
            opacity: 1;
        }

        @media (max-width: 768px) {
            .admin-container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid rgba(200, 182, 217, 0.2);
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="admin-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>ICE RINK ADMIN</h2>
            </div>
            <ul class="sidebar-nav">
                <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Дашборд</a></li>
                <li><a href="#skates" onclick="showSkates()">Управление коньками</a></li>
                <li><a href="#bookings" onclick="showBookings()">Бронирования</a></li>
            </ul>
            <div class="sidebar-footer">
                <form method="POST" action="{{ route('admin.logout') }}" class="logout-form">
                    @csrf
                    <button type="submit" class="logout-btn">Выйти</button>
                </form>
            </div>
        </aside>

        <main class="main-content">
            @if(session('success'))
                <div style="background-color: rgba(200, 182, 217, 0.2); border: 1px solid #C8B6D9; color: #C8B6D9; padding: 16px; border-radius: 4px; margin-bottom: 24px;">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        function showSkates() {
            document.getElementById('skates-section').style.display = 'block';
            document.getElementById('bookings-section').style.display = 'none';
        }

        function showBookings() {
            document.getElementById('skates-section').style.display = 'none';
            document.getElementById('bookings-section').style.display = 'block';
        }

        function openModal() {
            document.getElementById('skateModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('skateModal').style.display = 'none';
        }

        function editSkate(id, model, size, quantity) {
            document.getElementById('skate_id').value = id;
            document.getElementById('model').value = model;
            document.getElementById('size').value = size;
            document.getElementById('quantity').value = quantity;
            document.getElementById('modal-title').textContent = 'Редактировать коньки';
            document.getElementById('skateForm').action = '/admin/skates/' + id;
            document.getElementById('method').value = 'PUT';
            openModal();
        }

        function deleteSkate(id) {
            if (confirm('Вы уверены, что хотите удалить эти коньки?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/admin/skates/' + id;
                
                const csrf = document.createElement('input');
                csrf.name = '_token';
                csrf.value = '{{ csrf_token() }}';
                
                const method = document.createElement('input');
                method.name = '_method';
                method.value = 'DELETE';
                
                form.appendChild(csrf);
                form.appendChild(method);
                document.body.appendChild(form);
                form.submit();
            }
        }

        window.onclick = function(event) {
            const modal = document.getElementById('skateModal');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>
    @stack('scripts')
</body>
</html>