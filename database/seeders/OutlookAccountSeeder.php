<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\OutlookAccount;

class OutlookAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        OutlookAccount::create([
        'email' => 'sender1@outlook.com',
        'daily_limit' => 2,
        'sent_today' => 0,
        'is_active' => true,
    ]);

    OutlookAccount::create([
        'email' => 'sender2@outlook.com',
        'daily_limit' => 2,
        'sent_today' => 0,
        'is_active' => true,
    ]);
    }
}
