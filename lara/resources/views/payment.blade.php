@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card" style="max-width: 500px; margin: 40px auto;">
        <h2 style="font-size: 32px; color: #C8B6D9; margin-bottom: 32px; font-weight: 500;">Оплата</h2>
        
        <div style="margin-bottom: 32px;">
            <div style="background: rgba(200, 182, 217, 0.1); padding: 20px; border-radius: 8px; margin-bottom: 24px;">
                <h3 style="color: #F5F0E8; margin-bottom: 16px; font-size: 18px;">Детали бронирования</h3>
                <p style="margin-bottom: 8px;"><span style="color: #C8B6D9;">ФИО:</span> {{ $booking->fio }}</p>
                <p style="margin-bottom: 8px;"><span style="color: #C8B6D9;">Телефон:</span> {{ $booking->phone }}</p>
                <p style="margin-bottom: 8px;"><span style="color: #C8B6D9;">Часов аренды:</span> {{ $booking->hours }}</p>
                @if($booking->with_skates)
                    <p style="margin-bottom: 8px;"><span style="color: #C8B6D9;">Коньки:</span> {{ $booking->skate->model }} (размер {{ $booking->skate->size }})</p>
                @endif
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; padding: 16px 0; border-top: 1px solid rgba(200, 182, 217, 0.2); border-bottom: 1px solid rgba(200, 182, 217, 0.2);">
                <span style="color: #F5F0E8; font-size: 18px;">Итого к оплате:</span>
                <span style="color: #C8B6D9; font-size: 32px; font-weight: 600;">{{ $booking->total_amount }}₽</span>
            </div>
        </div>

        <form action="{{ route('payment.process', $booking) }}" method="POST">
            @csrf
            
            <!-- Детали платежа (имитация ЮKassa) -->
            <div style="margin-bottom: 24px;">
                <div style="background: rgba(200, 182, 217, 0.05); padding: 16px; border-radius: 4px;">
                    <p style="color: #C8B6D9; margin-bottom: 8px; font-size: 14px;">Тестовый режим ЮKassa</p>
                    <p style="color: #F5F0E8; font-size: 14px; opacity: 0.7;">Номер карты: 4242 4242 4242 4242</p>
                    <p style="color: #F5F0E8; font-size: 14px; opacity: 0.7;">Срок: 12/25, CVV: 123</p>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Номер карты</label>
                <input type="text" class="form-input" placeholder="4242 4242 4242 4242" value="4242 4242 4242 4242">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label class="form-label">Срок</label>
                    <input type="text" class="form-input" placeholder="MM/YY" value="12/25">
                </div>
                <div class="form-group">
                    <label class="form-label">CVV</label>
                    <input type="text" class="form-input" placeholder="123" value="123">
                </div>
            </div>

            <button type="submit" class="btn" style="width: 100%; margin-top: 16px;">
                Оплатить {{ $booking->total_amount }}₽
            </button>
        </form>

        <a href="{{ route('home') }}" class="btn-outline" style="display: block; text-align: center; margin-top: 16px; text-decoration: none; padding: 12px;">
            Вернуться на главную
        </a>
    </div>
</div>
@endsection