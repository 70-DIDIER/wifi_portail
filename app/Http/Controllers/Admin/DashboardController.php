<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActiveSession;
use App\Models\Payment;
use App\Models\Package;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'packages' => Package::count(),
            'payments' => Payment::count(),
            'active_sessions' => ActiveSession::where('is_active', true)->count(),
        ];
        return view('admin.dashboard', compact('stats'));
    }
}


