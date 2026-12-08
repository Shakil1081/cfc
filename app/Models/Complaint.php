<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use \App\Models\Concerns\CleansPhoneNumbers;

    protected array $phoneFields = ['phone'];

    use HasFactory;

    protected $fillable = [
        'tracking_no',
        'member_id',
        'name',
        'phone',
        'email',
        'category',
        'subject',
        'message',
        'attachment_path',
        'status',
        'admin_notes',
        'resolved_by',
        'resolved_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    /**
     * Relationship to Member
     */
    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id', 'member_id');
    }

    /**
     * Status Badges and Labels
     */
    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'pending' => [
                'label_bn' => 'অপেক্ষমাণ',
                'label_en' => 'Pending',
                'class' => 'badge-warning',
                'color' => '#b45309',
                'bg' => '#fef3c7',
            ],
            'in_progress' => [
                'label_bn' => 'তদন্ত / পর্যালোচনাধীন',
                'label_en' => 'Under Review',
                'class' => 'badge-info',
                'color' => '#1d4ed8',
                'bg' => '#dbeafe',
            ],
            'resolved' => [
                'label_bn' => 'সমাধান সম্পন্ন',
                'label_en' => 'Resolved',
                'class' => 'badge-success',
                'color' => '#065f46',
                'bg' => '#d1fae5',
            ],
            'rejected' => [
                'label_bn' => 'বাতিল / অপ্রাসঙ্গিক',
                'label_en' => 'Closed / Rejected',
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
     * Category Label Bengali
     */
    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'equipment' => 'ব্যায়াম সরঞ্জাম ও যন্ত্রপাতি',
            'environment' => 'মাঠ, পরিবেশ ও পরিচ্ছন্নতা',
            'shift_timing' => 'ক্লাব শিফট ও সময়সূচী',
            'conduct' => 'শৃঙ্খলা ও আচরণবিধি',
            'suggestion' => 'উন্নয়নমূলক পরামর্শ',
            'general' => 'সাধারণ বিষয়',
            default => 'অন্যান্য',
        };
    }
}
