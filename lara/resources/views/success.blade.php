@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card" style="max-width: 500px; margin: 60px auto; text-align: center;">
        <div style="margin-bottom: 32px;">
            <div style="width: 80px; height: 80px; background: #C8B6D9; border-radius: 50%; margin: 0 auto 24px; display: flex; align-items: center; justify-content: center;">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#2C2C2C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>
            
            <h2 style="font-size: 32px; color: #C8B6D9; margin-bottom: 16px; font-weight: 500;">Оплата прошла успешно!</h2>
            
            <p style="color: #F5F0E8; margin-bottom: 24px; opacity: 0.9;">
                Спасибо за бронирование. Ваш заказ подтвержден.
            </p>
        </div>

        <div style="background: rgba(200, 182, 217, 0.1); padding: 24px; border-radius: 8px; margin-bottom: 32px; text-align: left;">
            <h3 style="color: #C8B6D9; margin-bottom: 16px; font-size: 18px;">Детали бронирования</h3>
            
            <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                <span style="color: #F5F0E8; opacity: 0.7;">Номер брони:</span>
                <span style="color: #C8B6D9; font-weight: 500;">#{{ $booking->id }}</span>
            </div>
            
            <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                <span style="color: #F5F0E8; opacity: 0.7;">ФИО:</span>
                <span style="color: #F5F0E8;">{{ $booking->fio }}</span>
            </div>
            
            <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                <span style="color: #F5F0E8; opacity: 0.7;">Телефон:</span>
                <span style="color: #F5F0E8;">{{ $booking->phone }}</span>
            </div>
            
            <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                <span style="color: #F5F0E8; opacity: 0.7;">Входной билет:</span>
                <span style="color: #C8B6D9;">300₽ (оплачен)</span>
            </div>
            
            @if($booking->with_skates)
            <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                <span style="color: #F5F0E8; opacity: 0.7;">Аренда коньков:</span>
                <span style="color: #C8B6D9;">{{ $booking->hours }}ч × 150₽ = {{ $booking->hours * 150 }}₽ (оплачено)</span>
            </div>
            
            <div style="display: flex; justify-content: space-between; margin-bottom: 12px; padding-top: 12px; border-top: 1px solid rgba(200, 182, 217, 0.2);">
                <span style="color: #F5F0E8; opacity: 0.7;">Коньки:</span>
                <span style="color: #F5F0E8;">{{ $booking->skate->model }} (размер {{ $booking->skate->size }})</span>
            </div>
            @endif
            
            <div style="display: flex; justify-content: space-between; margin-top: 16px; padding-top: 16px; border-top: 2px solid #C8B6D9;">
                <span style="color: #F5F0E8; font-size: 18px;">Итого оплачено:</span>
                <span style="color: #C8B6D9; font-size: 24px; font-weight: 600;">{{ $booking->total_amount }}₽</span>
            </div>
        </div>

        <div style="display: flex; gap: 16px; justify-content: center;">
            <a href="{{ route('home') }}" class="btn">На главную</a>
            <button onclick="window.print()" class="btn-outline">Распечатать</button>
        </div>

        <p style="color: #F5F0E8; margin-top: 24px; font-size: 14px; opacity: 0.5;">
            Пожалуйста, сохраните номер брони для предъявления на катке
        </p>
    </div>
</div>
@endsection