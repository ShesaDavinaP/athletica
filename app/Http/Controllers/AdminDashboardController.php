<?php

namespace App\Http\Controllers;

use App\Models\ClassModel;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Membership;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $classes = ClassModel::with('trainer')->get();
        $trainers = User::where('role', 'trainer')->get();
        $memberships = Membership::all();

        return view('admin.dashboard', compact('classes', 'trainers', 'memberships'));
    }
}
