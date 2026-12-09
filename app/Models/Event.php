<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    /** Event types: key => label (icon + name). */
    public const TYPES = [
        'running' => '🏃 দৌড় (Running)',
        'morning_exercise' => '🧘 সকালের ব্যায়াম (Morning Exercise)',
        'badminton' => '🏸 ব্যাডমিন্টন (Badminton)',
        'entertainment' => '🎉 বিনোদন (Entertainment)',
        'other' => '📌 অন্যান্য (Other)',
    ];

    public function getTypeLabelAttribute(): ?string
    {
        return $this->event_type ? (self::TYPES[$this->event_type] ?? $this->event_type) : null;
    }

    protected $fillable = [
        'title_bn',
        'title_en',
        'event_type',
        'is_free',
        'slug',
        'description',
        'venue',
        'event_date',
        'end_date',
        'event_time',
        'target_fund',
        'min_donation',
        'member_fee',
        'guest_fee',
        'banner_path',
        'bkash_number',
        'nagad_number',
        'rocket_number',
        'bank_details',
        'status',
        'is_published',
        'show_accounts',
    ];

    protected $casts = [
        'event_date' => 'date',
        'end_date' => 'date',
        'target_fund' => 'decimal:2',
        'min_donation' => 'decimal:2',
        'member_fee' => 'decimal:2',
        'guest_fee' => 'decimal:2',
        'is_published' => 'boolean',
        'is_free' => 'boolean',
        'show_accounts' => 'boolean',
    ];

    /**
     * Relationship to Donations
     */
    public function donations(): HasMany
    {
        return $this->hasMany(EventDonation::class);
    }

    /** Participants (members and guests) */
    public function participants(): HasMany
    {
        return $this->hasMany(EventParticipant::class);
    }

    /**
     * Relationship to Expenses (costs)
     */
    public function expenses(): HasMany
    {
        return $this->hasMany(EventExpense::class);
    }

    /**
     * Total cost spent on this event
     */
    public function getTotalExpenseAttribute(): float
    {
        return (float) $this->expenses()->sum('amount');
    }

    /**
     * Balance = verified collection - cost (negative means a deficit)
     */
    public function getBalanceAttribute(): float
    {
        return $this->raised_fund - $this->total_expense;
    }

    /**
     * Relationship to Sponsors
     */
    public function sponsors(): HasMany
    {
        return $this->hasMany(EventSponsor::class);
    }

    /**
     * Verified donations only
     */
    public function getDonationFundAttribute(): float
    {
        return (float) $this->donations()->where('status', 'verified')->sum('amount');
    }

    /**
     * Sponsorship money actually received
     */
    public function getSponsorFundAttribute(): float
    {
        return (float) $this->sponsors()->where('payment_status', 'received')->sum('amount');
    }

    /**
     * Sponsorship promised but not yet received
     */
    public function getSponsorPromisedAttribute(): float
    {
        return (float) $this->sponsors()->where('payment_status', 'promised')->sum('amount');
    }

    /**
     * Total income raised = verified donations + received sponsorship
     */
    public function getRaisedFundAttribute(): float
    {
        return $this->donation_fund + $this->sponsor_fund;
    }

    /**
     * Total pending funds
     */
    public function getPendingFundAttribute(): float
    {
        return (float) $this->donations()->where('status', 'pending')->sum('amount');
    }

    /**
     * Progress percentage (0 - 100)
     */
    /** Events still on: no end date (continues), or end date is today or later. */
    public function scopeNotEnded($query)
    {
        return $query->where(fn ($q) => $q->whereNull('end_date')->orWhereDate('end_date', '>=', now()->toDateString()));
    }

    /** True once the end date has passed. Events without an end date keep going. */
    public function getHasEndedAttribute(): bool
    {
        return $this->end_date ? $this->end_date->copy()->endOfDay()->isPast() : false;
    }

    /** Paid event announced before its fee/payment details are set: show "details coming soon". */
    public function getDetailsPendingAttribute(): bool
    {
        return !$this->is_free && (float) $this->target_fund <= 0
            && !$this->bkash_number && !$this->nagad_number && !$this->rocket_number && !$this->bank_details;
    }

    public function getProgressPercentageAttribute(): int
    {
        if ($this->target_fund <= 0) {
            return 100;
        }

        $percentage = ($this->raised_fund / $this->target_fund) * 100;
        return (int) min(round($percentage), 100);
    }

    /**
     * Status Badges
     */
    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'upcoming' => [
                'label_bn' => 'আসন্ন ইভেন্ট',
                'label_en' => 'Upcoming',
                'class' => 'badge-info',
                'color' => '#1d4ed8',
                'bg' => '#dbeafe',
            ],
            'active' => [
                'label_bn' => $this->is_free ? '🟢 চলমান' : 'চলমান ও তহবিল সংগ্রহ চলছে',
                'label_en' => 'Active / Open',
                'class' => 'badge-success',
                'color' => '#065f46',
                'bg' => '#d1fae5',
            ],
            'completed' => [
                'label_bn' => 'সম্পন্ন হয়েছে',
                'label_en' => 'Completed',
                'class' => 'badge-secondary',
                'color' => '#475569',
                'bg' => '#f1f5f9',
            ],
            'cancelled' => [
                'label_bn' => 'স্থগিত / বাতিল',
                'label_en' => 'Cancelled',
                'class' => 'badge-danger',
                'color' => '#991b1b',
                'bg' => '#fee2e2',
            ],
            default => [
                'label_bn' => 'ইভেন্ট',
                'label_en' => 'Event',
                'class' => 'badge-secondary',
                'color' => '#64748b',
                'bg' => '#f1f5f9',
            ],
        };
    }
}
