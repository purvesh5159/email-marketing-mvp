<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Campaign;
use App\Services\CampaignSendService;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::latest()->get();

        return view('campaigns.index', compact('campaigns'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'subject' => 'required|string',
            'body' => 'required|string',
        ]);

        Campaign::create($validated);

        return back()->with('success', 'Campaign created.');
    }

    public function send(Campaign $campaign, CampaignSendService $sendService)
    {
        $sendService->send($campaign);

        return back()->with('success', 'Campaign sent successfully.');
    }
}
