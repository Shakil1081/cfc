<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommitteeApplication extends Model
{
    use \App\Models\Concerns\CleansPhoneNumbers;

    protected array $phoneFields = ['phone'];

    use HasFactory;

    protected $fillable = [
        'application_no',
        'committee_id',
        'member_id',
        'name_bn',
        'name_en',
        'phone',
        'email',
        'member_id_input',
        'preferred_designation',
        'experience_plan',
        'status',
        'admin_notes',
    ];

    /**
     * Relationship to Committee.
     */
    public function committee(): BelongsTo
    {
        return $this->belongsTo(Committee::class);
    }

    /**
     * Relationship to Member.
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Application status badge.
     */
    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'pending' => [
                'label_bn' => 'অপেক্ষমাণ',
                'class' => 'badge-warning',
            ],
            'approved' => [
                'label_bn' => 'মনোনীত / অনুমোদিত',
                'class' => 'badge-success',
            ],
            'rejected' => [
                'label_bn' => 'বাতিল',
                'class' => 'badge-danger',
            ],
            default => [
                'label_bn' => $this->status,
                'class' => 'badge-secondary',
            ],
        };
    }
}
