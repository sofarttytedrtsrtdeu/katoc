<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skate;
use App\Models\Booking;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Создаем тестовые коньки
        $skates = [
            ['model' => 'Bauer Vapor X3', 'size' => 39, 'quantity' => 5],
            ['model' => 'Bauer Vapor X3', 'size' => 40, 'quantity' => 7],
            ['model' => 'Bauer Vapor X3', 'size' => 41, 'quantity' => 6],
            ['model' => 'Bauer Vapor X3', 'size' => 42, 'quantity' => 8],
            ['model' => 'Bauer Vapor X3', 'size' => 43, 'quantity' => 4],
            ['model' => 'CCM Jetspeed', 'size' => 39, 'quantity' => 3],
            ['model' => 'CCM Jetspeed', 'size' => 40, 'quantity' => 4],
            ['model' => 'CCM Jetspeed', 'size' => 41, 'quantity' => 5],
            ['model' => 'CCM Jetspeed', 'size' => 42, 'quantity' => 4],
            ['model' => 'CCM Jetspeed', 'size' => 43, 'quantity' => 2],
            ['model' => 'Graf Super', 'size' => 40, 'quantity' => 3],
            ['model' => 'Graf Super', 'size' => 41, 'quantity' => 4],
            ['model' => 'Graf Super', 'size' => 42, 'quantity' => 3],
            ['model' => 'Graf Super', 'size' => 43, 'quantity' => 2],
            ['model' => 'Graf Super', 'size' => 44, 'quantity' => 2],
        ];

        foreach ($skates as $skate) {
            Skate::create($skate);
        }

        // Создаем тестовое бронирование
        Booking::create([
            'fio' => 'Иванов Иван Иванович',
            'phone' => '+7 (999) 123-45-67',
            'hours' => 2,
            'with_skates' => true,
            'skate_id' => 1,
            'total_amount' => 300 + (150 * 2),
            'entry_paid' => true,
            'skates_paid' => true
        ]);
    }
}