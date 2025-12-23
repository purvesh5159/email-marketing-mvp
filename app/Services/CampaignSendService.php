<?php

namespace App\Services;

use App\Models\Campaign;
use App\Models\Lead;

class CampaignSendService
{
    protected OutlookRotationService $rotationService;

    public function __construct(OutlookRotationService $rotationService)
    {
        $this->rotationService = $rotationService;
    }
    public function send(Campaign $campaign): void
    {
        $campaign->update(['status' => 'sending']);
        $leads = Lead::all();
        foreach ($leads as $lead) {
            $account = $this->rotationService->getAvailableAccount();

            if (! $account) {
                break;
            }
            // Mock email sending
            logger()->info('Sending email', [
                'from' => $account->email,
                'to' => $lead->email,
                'subject' => $campaign->subject,
            ]);
            $this->rotationService->incrementUsage($account);
        }
        $campaign->update(['status' => 'completed']);
    }
}
