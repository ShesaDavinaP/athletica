<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;
use Illuminate\Support\Facades\Auth;

class TrainerDashboardController extends Controller
{
    public function index()
    {
        // Ambil jadwal milik trainer yang login
        $schedules = Schedule::with('class.trainer')
            ->whereHas('class', function ($query) {
                $query->where('trainer_id', Auth::id());
            })
            ->orderBy('date', 'asc')
            ->get();

        return view('trainer.dashboard', compact('schedules'));
    }
}
