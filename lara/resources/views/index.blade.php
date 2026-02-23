@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Hero секция -->
    <section class="text-center mb-5" style="padding: 80px 0;">
        <h1 style="font-size: 56px; font-weight: 600; color: #C8B6D9; margin-bottom: 24px; letter-spacing: -1px;">
            Ледовый каток
        </h1>
        <p style="font-size: 20px; color: #F5F0E8; max-width: 600px; margin: 0 auto; opacity: 0.9;">
            Бронируйте коньки и покупайте билеты онлайн
        </p>
    </section>

    <!-- Цены -->
    <section id="prices" class="mb-5">
        <h2 style="font-size: 32px; color: #C8B6D9; margin-bottom: 32px; font-weight: 500;">Цены</h2>
        <div class="grid">
            <div class="card text-center">
                <h3 style="font-size: 24px; color: #C8B6D9; margin-bottom: 16px;">Входной билет</h3>
                <p style="font-size: 48px; font-weight: 600; color: #F5F0E8; margin-bottom: 16px;">300₽</p>
                <p style="color: rgba(245, 240, 232, 0.7);">Один вход на каток</p>
            </div>
            <div class="card text-center">
                <h3 style="font-size: 24px; color: #C8B6D9; margin-bottom: 16px;">Аренда коньков</h3>
                <p style="font-size: 48px; font-weight: 600; color: #F5F0E8; margin-bottom: 16px;">150₽/час</p>
                <p style="color: rgba(245, 240, 232, 0.7);">Профессиональные коньки</p>
            </div>
        </div>
    </section>

    <!-- Форма бронирования -->
    <section id="booking" class="mb-5">
        <div class="card" style="max-width: 600px; margin: 0 auto;">
            <h2 style="font-size: 32px; color: #C8B6D9; margin-bottom: 32px; font-weight: 500;">Бронирование</h2>
            
            <form action="{{ route('booking.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label class="form-label">ФИО</label>
                    <input type="text" name="fio" class="form-input" required placeholder="Иванов Иван Иванович">
                </div>

                <div class="form-group">
                    <label class="form-label">Телефон</label>
                    <input type="tel" name="phone" class="form-input phone-input" required placeholder="+7 (___) ___-__-__">
                </div>

                <div class="form-group">
                    <label class="form-label">Количество часов</label>
                    <select name="hours" class="form-select" required>
                        <option value="1">1 час</option>
                        <option value="2">2 часа</option>
                        <option value="3">3 часа</option>
                        <option value="4">4 часа</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" style="display: flex; align-items: center; gap: 8px;">
                        <input type="checkbox" name="with_skates" value="1" checked id="withSkates">
                        <span>Мне нужны коньки</span>
                    </label>
                </div>

                <div class="form-group" id="skatesSelect" style="display: block;">
                    <label class="form-label">Выберите коньки</label>
                    <select name="skate_id" class="form-select">
                        <option value="">Выберите модель и размер</option>
                        @foreach($skates as $skate)
                            @if($skate->quantity > 0)
                                <option value="{{ $skate->id }}">
                                    {{ $skate->model }} - размер {{ $skate->size }} ({{ $skate->quantity }} шт.)
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn" style="width: 100%;">Перейти к оплате</button>
            </form>
        </div>
    </section>

    <!-- Коньки -->
    <section id="skates" class="mb-5">
        <h2 style="font-size: 32px; color: #C8B6D9; margin-bottom: 32px; font-weight: 500;">Наши коньки</h2>
        <div class="grid">
            @foreach($skates as $skate)
                <div class="card">
                    <h3 style="font-size: 20px; color: #C8B6D9; margin-bottom: 8px;">{{ $skate->model }}</h3>
                    <p style="color: #F5F0E8; margin-bottom: 4px;">Размер: {{ $skate->size }}</p>
                    <p style="color: rgba(245, 240, 232, 0.7);">В наличии: {{ $skate->quantity }} шт.</p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Контакты -->
    <section id="contacts" class="mb-5 text-center">
        <div class="card">
            <h2 style="font-size: 32px; color: #C8B6D9; margin-bottom: 24px;">Контакты</h2>
            <p style="margin-bottom: 8px;">ул. Ледовая, 1</p>
            <p style="margin-bottom: 8px;">Ежедневно с 10:00 до 22:00</p>
            <p>+7 (999) 123-45-67</p>
        </div>
    </section>
</div>

<div class="divider"></div>
@endsection

@push('scripts')
<script>
    document.getElementById('withSkates').addEventListener('change', function(e) {
        document.getElementById('skatesSelect').style.display = e.target.checked ? 'block' : 'none';
    });
</script>
@endpush