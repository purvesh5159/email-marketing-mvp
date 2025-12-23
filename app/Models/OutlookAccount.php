<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OutlookAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'daily_limit',
        'sent_today',
        'is_active',
    ];
}
