<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Mail\CampaignMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CampaignController extends Controller
{
    public function index(): View {
        return view('campaigns.index', ['campaigns' => Campaign::latest()->get()]);
    }

    public function create(): View {
        return view('campaigns.create');
    }

    public function store(Request $request): RedirectResponse {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'target_email' => 'required|email',
            'email_body' => 'required|string',
            'phishing_link' => 'required',
        ]);

        try {
            $campaign = Campaign::create($validated);
            Mail::to($campaign->target_email)->send(new CampaignMail($campaign));

            return redirect()->route('campaigns.index')->with('success', 'Email sent to ' . $campaign->target_email);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Mail failed: ' . $e->getMessage());
        }
    }
}