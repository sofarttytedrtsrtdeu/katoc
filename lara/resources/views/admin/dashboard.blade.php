@extends('layouts.admin')

@section('content')
<div class="admin-header">
    <h1>Дашборд</h1>
    <button class="admin-btn" onclick="openModal()">+ Добавить коньки</button>
</div>

<!-- Секция коньков -->
<div id="skates-section" style="display: block;">
    <div class="admin-card">
        <h2 style="color: #C8B6D9; margin-bottom: 20px; font-size: 20px;">Управление коньками</h2>
        
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Модель</th>
                    <th>Размер</th>
                    <th>Количество</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($skates as $skate)
                <tr>
                    <td>#{{ $skate->id }}</td>
                    <td>{{ $skate->model }}</td>
                    <td>{{ $skate->size }}</td>
                    <td>{{ $skate->quantity }}</td>
                    <td>
                        <button onclick="editSkate({{ $skate->id }}, '{{ $skate->model }}', {{ $skate->size }}, {{ $skate->quantity }})" 
                                class="admin-btn admin-btn-outline" style="padding: 4px 12px; margin-right: 8px;">
                            ✎
                        </button>
                        <button onclick="deleteSkate({{ $skate->id }})" 
                                class="admin-btn" style="padding: 4px 12px; background-color: rgba(255, 100, 100, 0.2); color: #ff8a8a; border: 1px solid #ff8a8a;">
                            ×
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Секция бронирований -->
<div id="bookings-section" style="display: none;">
    <div class="admin-card">
        <h2 style="color: #C8B6D9; margin-bottom: 20px; font-size: 20px;">Бронирования</h2>
        
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ФИО</th>
                    <th>Телефон</th>
                    <th>Часы</th>
                    <th>Коньки</th>
                    <th>Сумма</th>
                    <th>Статус оплаты</th>
                    <th>Дата</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                <tr>
                    <td>#{{ $booking->id }}</td>
                    <td>{{ $booking->fio }}</td>
                    <td>{{ $booking->phone }}</td>
                    <td>{{ $booking->hours }} ч</td>
                    <td>
                        @if($booking->with_skates)
                            {{ $booking->skate->model ?? 'Не указано' }} ({{ $booking->skate->size ?? '-' }})
                        @else
                            <span style="opacity: 0.5;">Свои коньки</span>
                        @endif
                    </td>
                    <td>{{ $booking->total_amount }}₽</td>
                    <td>
                        @if($booking->entry_paid)
                            <span class="badge badge-paid">Вход оплачен</span>
                        @else
                            <span class="badge badge-unpaid">Не оплачен</span>
                        @endif
                        
                        @if($booking->with_skates && $booking->skates_paid)
                            <span class="badge badge-paid" style="margin-left: 4px;">Коньки оплачены</span>
                        @endif
                    </td>
                    <td>{{ $booking->created_at->format('d.m.Y H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Модальное окно для добавления/редактирования коньков -->
<div id="skateModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2 id="modal-title" style="color: #C8B6D9; margin-bottom: 24px; font-size: 24px;">Добавить коньки</h2>
        
        <form id="skateForm" action="{{ route('admin.skates.store') }}" method="POST">
            @csrf
            <input type="hidden" id="method" name="_method" value="POST">
            <input type="hidden" id="skate_id" name="skate_id">
            
            <div class="form-group">
                <label class="form-label">Модель</label>
                <input type="text" name="model" id="model" class="form-input" required placeholder="Например: Bauer Vapor">
            </div>

            <div class="form-group">
                <label class="form-label">Размер</label>
                <input type="number" name="size" id="size" class="form-input" required placeholder="39">
            </div>

            <div class="form-group">
                <label class="form-label">Количество</label>
                <input type="number" name="quantity" id="quantity" class="form-input" required min="1" placeholder="10">
            </div>

            <div style="display: flex; gap: 12px; margin-top: 24px;">
                <button type="submit" class="admin-btn" style="flex: 1;">Сохранить</button>
                <button type="button" class="admin-btn admin-btn-outline" style="flex: 1;" onclick="closeModal()">Отмена</button>
            </div>
        </form>
    </div>
</div>

<style>
    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        color: #F5F0E8;
        font-size: 14px;
    }

    .form-input {
        width: 100%;
        padding: 10px 12px;
        background-color: rgba(245, 240, 232, 0.05);
        border: 1px solid rgba(200, 182, 217, 0.3);
        border-radius: 4px;
        color: #F5F0E8;
        font-family: 'Inter', sans-serif;
    }

    .form-input:focus {
        outline: none;
        border-color: #C8B6D9;
    }
</style>
@endsection