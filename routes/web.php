<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\AnalyticsController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/leads/scrape', function () {
    return view('leads.scrape');
});

Route::post('/leads/scrape', [LeadController::class, 'scrapeAndStore']);
Route::get('/leads', [LeadController::class, 'index']);
Route::post('/campaigns/{campaign}/send', [CampaignController::class, 'send']);
Route::get('/campaigns', [CampaignController::class, 'index']);
Route::post('/campaigns', [CampaignController::class, 'store']);
Route::get('/analytics', [AnalyticsController::class, 'index']);



