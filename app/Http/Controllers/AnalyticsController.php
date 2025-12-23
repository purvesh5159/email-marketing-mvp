<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lead;
use App\Models\Campaign;
use App\Models\OutlookAccount;

class AnalyticsController extends Controller
{
    public function index()
    {
        $totalLeads = Lead::count();
        $totalCampaigns = Campaign::count();

        $campaignStats = Campaign::select('status')
            ->selectRaw('count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $emailsSentToday = OutlookAccount::sum('sent_today');

        return view('analytics.index', compact(
            'totalLeads',
            'totalCampaigns',
            'campaignStats',
            'emailsSentToday'
        ));
    }
}
