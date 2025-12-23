<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lead;
use App\Services\LeadScraperService;

class LeadController extends Controller
{
    public function scrapeAndStore(Request $request, LeadScraperService $scraper)
    {
        $validated = $request->validate([
            'website' => ['required', 'url'],
        ]);
        $result = $scraper->scrape($validated['website']);

        if (empty($result['email'])) {
            return back()->withErrors([
                'website' => 'No public email found on this website.',
            ]);
        }
        if (Lead::where('email', $result['email'])->exists()) {
            return back()->withErrors([
                'website' => 'This lead already exists.',
            ]);
        }
        Lead::create([
            'name' => parse_url($validated['website'], PHP_URL_HOST),
            'company' => parse_url($validated['website'], PHP_URL_HOST),
            'website' => $validated['website'],
            'email' => $result['email'],
            'phone' => $result['phone'],
        ]);
        return back()->with('success', 'Lead scraped and saved successfully.');
    }

    public function index()
    {
        $leads = Lead::latest()->paginate(10);
        return view('leads.index', compact('leads'));
    }

}
