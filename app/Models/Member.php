<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Member extends Model
{
    use \App\Models\Concerns\CleansPhoneNumbers;

    protected array $phoneFields = ['phone', 'emergency_contact_phone'];

    /** Random UUID for admin URLs, so links don't reveal or allow guessing 1, 2, 3... */
    protected static function booted(): void
    {
        static::creating(function (Member $m) {
            if (empty($m->uuid) && \Illuminate\Support\Facades\Schema::hasColumn('members', 'uuid')) {
                $m->uuid = (string) \Illuminate\Support\Str::uuid();
            }
        });
    }

    /** Key used in admin links: the UUID (falls back to id only until the migration has run). */
    public function getAdminKeyAttribute(): string
    {
        return (string) ($this->uuid ?: $this->id);
    }

    /** Find a member from an admin URL key: UUID only; a plain number works only for a member without UUID. */
    public static function findByAdminKey($key): self
    {
        $key = (string) $key;
        if (\Illuminate\Support\Str::isUuid($key)) {
            return static::where('uuid', $key)->firstOrFail();
        }
        abort_unless(ctype_digit($key), 404);
        $m = static::findOrFail($key);
        abort_if(!empty($m->uuid), 404);
        return $m;
    }

    use HasFactory;

    protected $fillable = [
        'activities',
        'user_id',
        'form_id',
        'member_id',
        'name_bn',
        'name_en',
        'father_husband_name',
        'mother_name',
        'dob',
        'blood_group',
        'tshirt_size',
        'gender',
        'religion',
        'show_in_directory',
        'nid_passport',
        'occupation',
        'present_address',
        'permanent_address',
        'phone',
        'email',
        'emergency_contact_person',
        'emergency_contact_phone',
        'emergency_contact_relation',
        'height',
        'weight',
        'fitness_experience',
        'has_medical_issue',
        'medical_issue_details',
        'membership_type',
        'shift',
        'membership_fee',
        'paid_amount',
        'paid_amount_words',
        'status',
        'receipt_no',
        'approved_by',
        'approved_at',
        'photo_path',
        'terms_accepted',
        'rules_agreed',
        'admin_notes',
    ];

    protected $casts = [
        'activities' => 'array',
        'dob' => 'date',
        'has_medical_issue' => 'boolean',
        'terms_accepted' => 'boolean',
        'rules_agreed' => 'boolean',
        'membership_fee' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'approved_at' => 'datetime',
    ];

    protected $attributes = [
        'shift' => 'morning',
        'membership_type' => 'Permanent Membership',
        'status' => 'pending',
    ];

    /**
     * Relationship to linked User account.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the formatted Shift label in Bengali.
     */
    public const GENDERS = [
        'male' => 'পুরুষ (Male)',
        'female' => 'মহিলা (Female)',
        'other' => 'অন্যান্য (Other)',
    ];

    public const RELIGIONS = [
        'islam' => 'ইসলাম (Islam)',
        'hinduism' => 'হিন্দু (Hinduism)',
        'buddhism' => 'বৌদ্ধ (Buddhism)',
        'christianity' => 'খ্রিস্টান (Christianity)',
        'other' => 'অন্যান্য (Other)',
    ];

    public function getReligionLabelAttribute(): string
    {
        return self::RELIGIONS[$this->religion] ?? '-';
    }

    public function getGenderLabelAttribute(): string
    {
        return self::GENDERS[$this->gender] ?? '-';
    }

    /** Ready-to-send WhatsApp welcome text for one approved member. */
    public function whatsappWelcomeText(): string
    {
        $club = setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব');
        $lines = [
            '🎉 নতুন সদস্যকে স্বাগতম!',
            '',
            '*' . ($this->name_bn ?: $this->name_en) . '*' . ($this->name_bn && $this->name_en ? ' (' . $this->name_en . ')' : ''),
            'মেম্বার আইডি: ' . ($this->member_id ?: $this->form_id) . ' • ' . $this->shift_label,
            '',
            $club . ' পরিবারে আপনাকে আন্তরিক স্বাগতম 💚',
            '👉 সদস্য তালিকা: ' . route('members.directory'),
        ];
        return implode("
", $lines);
    }

    /** Ready-to-send WhatsApp text listing several newly approved members. */
    public static function whatsappDailyText($members): string
    {
        $club = setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব');
        $lines = ['🎉 আজকের নতুন সদস্যবৃন্দ — স্বাগতম!', ''];
        foreach (array_values(collect($members)->all()) as $i => $m) {
            $lines[] = ($i + 1) . '. *' . ($m->name_bn ?: $m->name_en) . '* — ' . ($m->member_id ?: $m->form_id) . ' • ' . $m->shift_label;
        }
        $lines[] = '';
        $lines[] = $club . ' পরিবারে সবাইকে আন্তরিক স্বাগতম 💚';
        $lines[] = '👉 সদস্য তালিকা: ' . route('members.directory');
        return implode("
", $lines);
    }

    /** Club shifts: key => label. */
    public const SHIFTS = [
        'morning' => 'সকাল (৬:০০ - ১০:০০)',
        'ladies' => 'দুপুর - লেডিস (১২:০০ - ৪:০০)',
        'evening' => 'বিকেল/সন্ধ্যা (৫:০০ - ১০:০০)',
        'night' => 'রাত্রি (১০:০০ - ১২:০০)',
    ];

    /** Short shift names for cards and filters. */
    public const SHIFTS_SHORT = [
        'morning' => 'সকাল',
        'ladies' => 'মহিলা',
        'evening' => 'বিকাল',
        'night' => 'রাত্রি',
    ];

    /** Activities a member can join (also used as event types). */
    public const ACTIVITIES = [
        'running' => '🏃 দৌড় (Running)',
        'morning_exercise' => '🧘 সকালের ব্যায়াম (Morning Exercise)',
        'badminton' => '🏸 ব্যাডমিন্টন (Badminton)',
        'entertainment' => '🎉 বিনোদন (Entertainment)',
    ];

    public function getShiftLabelAttribute(): string
    {
        return self::SHIFTS[$this->shift] ?? ($this->shift ?? 'সকাল');
    }

    /** Activity labels for this member, e.g. ["🏃 দৌড় (Running)", ...]. */
    public function getActivityLabelsAttribute(): array
    {
        return collect($this->activities ?? [])->map(fn ($a) => self::ACTIVITIES[$a] ?? $a)->values()->all();
    }

    /**
     * Get status badge in Bengali & English.
     */
    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'pending' => [
                'label_bn' => 'অপেক্ষমাণ',
                'label_en' => 'Pending Verification',
                'class' => 'badge-warning',
                'color' => '#d97706',
                'bg' => '#fef3c7',
            ],
            'verified' => [
                'label_bn' => 'যাচাইকৃত',
                'label_en' => 'Verified Member',
                'class' => 'badge-info',
                'color' => '#2563eb',
                'bg' => '#dbeafe',
            ],
            'id_card_issued' => [
                'label_bn' => 'কার্ড ইস্যু সম্পন্ন',
                'label_en' => 'ID Card Issued',
                'class' => 'badge-success',
                'color' => '#059669',
                'bg' => '#d1fae5',
            ],
            'rejected' => [
                'label_bn' => 'বাতিলকৃত',
                'label_en' => 'Rejected',
                'class' => 'badge-danger',
                'color' => '#dc2626',
                'bg' => '#fee2e2',
            ],
            default => [
                'label_bn' => 'অজ্ঞাত',
                'label_en' => 'Unknown',
                'class' => 'badge-secondary',
                'color' => '#6b7280',
                'bg' => '#f3f4f6',
            ],
        };
    }

    /**
     * Get accessible member photo URL.
     */
    public function getPhotoUrlAttribute(): string
    {
        if (!empty($this->photo_path)) {
            return url('media/' . ltrim($this->photo_path, '/'));
        }

        return "https://ui-avatars.com/api/?name=" . urlencode($this->name_en ?? 'Member') . "&background=059669&color=fff&size=200";
    }

    /** Members whose birthday falls in the next $days days (Bangladesh date), starting $from days ahead. */
    public function scopeBirthdayWithin($query, int $days, int $from = 0)
    {
        $start = now('Asia/Dhaka')->startOfDay()->addDays($from);

        return $query->whereNotNull('dob')->where(function ($q) use ($start, $days) {
            for ($i = 0; $i < $days; $i++) {
                $d = $start->copy()->addDays($i);
                $q->orWhere(fn ($w) => $w->whereMonth('dob', $d->month)->whereDay('dob', $d->day));
            }
        });
    }

    /** Days until the next birthday (0 = today), on the Bangladesh date. Null without a date of birth. */
    public function getDaysToBirthdayAttribute(): ?int
    {
        if (!$this->dob) {
            return null;
        }
        $today = now('Asia/Dhaka')->startOfDay();
        $day = min($this->dob->day, \Carbon\Carbon::create($today->year, $this->dob->month, 1)->daysInMonth); // 29 Feb → 28 Feb
        $next = \Carbon\Carbon::create($today->year, $this->dob->month, $day, 0, 0, 0, 'Asia/Dhaka');
        if ($next->lt($today)) {
            $day = min($this->dob->day, \Carbon\Carbon::create($today->year + 1, $this->dob->month, 1)->daysInMonth);
            $next = \Carbon\Carbon::create($today->year + 1, $this->dob->month, $day, 0, 0, 0, 'Asia/Dhaka');
        }

        return (int) $today->diffInDays($next);
    }

    /**
     * Committee members (of an active committee) first, by their post rank; everyone else after,
     * in whatever order is added next.
     */
    public function scopeCommitteeFirst($query)
    {
        $rank = '(SELECT MIN(cm.rank_order) FROM committee_members cm JOIN committees c ON c.id = cm.committee_id'
            . ' WHERE cm.member_id = members.id AND c.is_active = 1)';

        return $query->orderByRaw("CASE WHEN {$rank} IS NULL THEN 1 ELSE 0 END")->orderByRaw("COALESCE({$rank}, 0)");
    }
}
