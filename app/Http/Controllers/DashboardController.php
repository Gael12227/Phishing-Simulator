<?php

namespace App\Http\Controllers;
use App\Models\PhishingLogs;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view(view: 'dashboard', data: ['logs' => PhishingLogs::latest()->get ()]);
    }
}


