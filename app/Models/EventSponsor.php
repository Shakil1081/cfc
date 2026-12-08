<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventSponsor extends Model
{
    use \App\Models\Concerns\CleansPhoneNumbers;

    protected array $phoneFields = ['contact_phone'];

    /** Tier key => [Bangla label, colour]. Order here is the display order. */
    public const TIERS = [
        'title' => ['টাইটেল স্পন্সর (Title)', '#7c3aed'],
        'gold' => ['গোল্ড স্পন্সর (Gold)', '#b45309'],
        'silver' => ['সিলভার স্পন্সর (Silver)', '#475569'],
        'bronze' => ['ব্রোঞ্জ স্পন্সর (Bronze)', '#9a3412'],
        'supporter' => ['সহযোগী (Supporter)', '#0f766e'],
        'in_kind' => ['পণ্য/সেবা সহায়তা (In-kind)', '#1d4ed8'],
    ];

    protected $fillable = [
        'event_id', 'name', 'tier', 'amount', 'in_kind', 'payment_status', 'received_date',
        'contact_person', 'contact_phone', 'website', 'logo_path', 'show_public',
        'sort_order', 'notes', 'added_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'received_date' => 'date',
        'show_public' => 'boolean',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function getTierLabelAttribute(): string
    {
        return self::TIERS[$this->tier][0] ?? $this->tier;
    }

    public function getTierColorAttribute(): string
    {
        return self::TIERS[$this->tier][1] ?? '#475569';
    }

    /** Sort by tier order, then manual order. */
    public static function tierRank(string $tier): int
    {
        $i = array_search($tier, array_keys(self::TIERS), true);

        return $i === false ? 99 : $i;
    }
}
