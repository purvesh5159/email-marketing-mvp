<?php

namespace App\Services;
use Illuminate\Support\Facades\Http;
use App\Services\LeadScraperService;


class LeadScraperService
{
    public function scrape(string $url): array
    {
        $response = Http::timeout(10)->get($url);

        if (! $response->successful()) {
            return [];
        }

        $html = $response->body();
        preg_match_all(
            '/[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}/i',
            $html,
            $emails
        );

        $email = $emails[0][0] ?? null;

                preg_match_all(
            '/\+?[0-9][0-9\s\-()]{7,}/',
            $html,
            $phones
        );

        $phone = $phones[0][0] ?? null;
        return [
            'email' => $email,
            'phone' => $phone,
        ];
    }
}

