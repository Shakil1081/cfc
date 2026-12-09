<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventParticipant extends Model
{
    protected $fillable = [
        'event_id', 'type', 'member_id', 'guest_name', 'guest_phone',
        'brought_by', 'fee', 'note', 'added_by',
    ];

    protected $casts = ['fee' => 'decimal:2'];

    public function event(): BelongsTo { return $this->belongsTo(Event::class); }
    public function member(): BelongsTo { return $this->belongsTo(Member::class); }
    public function broughtBy(): BelongsTo { return $this->belongsTo(Member::class, 'brought_by'); }

    /** Fee payments (stored as event donations so they count in the event accounts). */
    public function payments(): HasMany
    {
        return $this->hasMany(EventDonation::class, 'participant_id');
    }

    public function isGuest(): bool { return $this->type === 'guest'; }

    public function getDisplayNameAttribute(): string
    {
        return $this->isGuest()
            ? (string) $this->guest_name
            : (string) ($this->member->name_bn ?? $this->member->name_en ?? '—');
    }

    public function getPhoneAttribute(): ?string
    {
        return $this->isGuest() ? $this->guest_phone : $this->member?->phone;
    }

    /** Verified amount paid (uses the eager-loaded sum when present). */
    public function getPaidAttribute(): float
    {
        if (array_key_exists('paid_sum', $this->attributes)) {
            return (float) $this->attributes['paid_sum'];
        }
        return (float) $this->payments()->where('status', 'verified')->sum('amount');
    }

    public function getDueAttribute(): float
    {
        return max(0, (float) $this->fee - $this->paid);
    }

    /** paid | partial | unpaid | free */
    public function getPayStatusAttribute(): string
    {
        if ((float) $this->fee <= 0) return 'free';
        if ($this->paid >= (float) $this->fee) return 'paid';
        return $this->paid > 0 ? 'partial' : 'unpaid';
    }
}
