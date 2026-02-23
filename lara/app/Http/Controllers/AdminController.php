<?php

namespace App\Http\Controllers;

use App\Models\Skate;
use App\Models\Booking;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $skates = Skate::all();
        $bookings = Booking::with('skate')->latest()->get();
        return view('admin.dashboard', compact('skates', 'bookings'));
    }

    public function storeSkate(Request $request)
    {
        $validated = $request->validate([
            'model' => 'required|string|max:255',
            'size' => 'required|integer',
            'quantity' => 'required|integer|min:1'
        ]);

        Skate::create($validated);
        return redirect()->route('admin.dashboard')->with('success', 'Коньки добавлены');
    }

    public function updateSkate(Request $request, Skate $skate)
    {
        $validated = $request->validate([
            'model' => 'required|string|max:255',
            'size' => 'required|integer',
            'quantity' => 'required|integer|min:0'
        ]);

        $skate->update($validated);
        return redirect()->route('admin.dashboard')->with('success', 'Коньки обновлены');
    }

    public function destroySkate(Skate $skate)
    {
        $skate->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Коньки удалены');
    }
}