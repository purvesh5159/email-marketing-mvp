<?php

namespace App\Services;

use App\Models\OutlookAccount;

class OutlookRotationService
{
    public function getAvailableAccount(): ?OutlookAccount
    {
        return OutlookAccount::where('is_active', true)
            ->whereColumn('sent_today', '<', 'daily_limit')
            ->orderBy('sent_today')
            ->first();
    }
    public function incrementUsage(OutlookAccount $account): void
    {
        $account->increment('sent_today');
    }
}
