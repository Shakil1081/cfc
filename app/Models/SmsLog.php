<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmsLog extends Model
{
    protected $fillable = ['target', 'message', 'recipients', 'sent', 'failed', 'response', 'sent_by'];
}
