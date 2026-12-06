<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventExpense extends Model
{
    public const CATEGORIES = [
        'food' => 'খাবার ও পানি (Food)',
        'prize' => 'পুরস্কার ও মেডেল (Prizes)',
        'tshirt' => 'টি-শার্ট / জার্সি (T-shirts)',
        'printing' => 'ব্যানার ও প্রিন্টিং (Printing)',
        'venue' => 'ভেন্যু ও ডেকোরেশন (Venue)',
        'transport' => 'যাতায়াত (Transport)',
        'sound' => 'সাউন্ড ও লাইট (Sound)',
        'medical' => 'মেডিকেল (Medical)',
        'other' => 'অন্যান্য (Other)',
    ];

    protected $fillable = [
        'event_id', 'title', 'category', 'amount', 'expense_date',
        'paid_to', 'voucher_path', 'notes', 'added_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expense_date' => 'date',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }
}
