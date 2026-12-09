<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventDonation extends Model
{
    use \App\Models\Concerns\CleansPhoneNumbers;

    protected array $phoneFields = ['donor_phone', 'sender_number'];

    use HasFactory;

    protected $fillable = [
        'receipt_no',
        'event_id',
        'member_id',
        'participant_id',
        'donor_name',
        'donor_phone',
        'donor_email',
        'amount',
        'payment_method',
        'transaction_id',
        'sender_number',
        'status',
        'notes',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'verified_at' => 'datetime',
    ];

    /**
     * Relationship to Event
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Relationship to Member
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'member_id', 'member_id');
    }

    /**
     * Payment Method Badge
     */
    public function getMethodBadgeAttribute(): array
    {
        return match ($this->payment_method) {
            'bkash' => ['label' => 'bKash (বিকাশ)', 'bg' => '#e11d48', 'color' => '#ffffff'],
            'nagad' => ['label' => 'Nagad (নগদ)', 'bg' => '#f97316', 'color' => '#ffffff'],
            'rocket' => ['label' => 'Rocket (রকেট)', 'bg' => '#8b5cf6', 'color' => '#ffffff'],
            'bank' => ['label' => 'Bank Transfer', 'bg' => '#2563eb', 'color' => '#ffffff'],
            'cash' => ['label' => 'ক্যাশ (অফিস)', 'bg' => '#059669', 'color' => '#ffffff'],
            default => ['label' => strtoupper($this->payment_method), 'bg' => '#64748b', 'color' => '#ffffff'],
        };
    }

    /**
     * Status Badges
     */
    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'pending' => [
                'label_bn' => 'যাচাই অপেক্ষমাণ',
                'label_en' => 'Pending Verification',
                'class' => 'badge-warning',
                'color' => '#b45309',
                'bg' => '#fef3c7',
            ],
            'verified' => [
                'label_bn' => 'গৃহীত ও অনুমোদিত',
                'label_en' => 'Verified & Received',
                'class' => 'badge-success',
                'color' => '#065f46',
                'bg' => '#d1fae5',
            ],
            'rejected' => [
                'label_bn' => 'বাতিল / অমিল',
                'label_en' => 'Rejected',
                'class' => 'badge-danger',
                'color' => '#991b1b',
                'bg' => '#fee2e2',
            ],
            default => [
                'label_bn' => 'অজ্ঞাত',
                'label_en' => 'Unknown',
                'class' => 'badge-secondary',
                'color' => '#64748b',
                'bg' => '#f1f5f9',
            ],
        };
    }

    /**
     * Next unique receipt number: CFC-RCPT-YYYY-XXXX
     */
    public static function nextReceiptNo(): string
    {
        $year = date('Y');
        $count = static::whereYear('created_at', $year)->count() + 1;
        do {
            $receiptNo = 'CFC-RCPT-' . $year . '-' . str_pad($count++, 4, '0', STR_PAD_LEFT);
        } while (static::where('receipt_no', $receiptNo)->exists());

        return $receiptNo;
    }
}
