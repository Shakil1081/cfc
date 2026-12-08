<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** A business that gives club members a discount (hospital, diagnostic centre, pharmacy...). */
class Partner extends Model
{
    use \App\Models\Concerns\CleansPhoneNumbers;

    protected array $phoneFields = ['phone'];

    public const CATEGORIES = [
        'hospital' => ['🏥', 'হাসপাতাল'],
        'diagnostic' => ['🔬', 'ডায়াগনস্টিক সেন্টার'],
        'pharmacy' => ['💊', 'ফার্মেসি'],
        'doctor' => ['🩺', 'ডাক্তার / চেম্বার'],
        'dental' => ['🦷', 'ডেন্টাল'],
        'eye' => ['👁', 'চক্ষু'],
        'gym' => ['🏋', 'জিম / স্পোর্টস'],
        'food' => ['🥗', 'খাবার / রেস্টুরেন্ট'],
        'shop' => ['🛍', 'দোকান / অন্যান্য'],
    ];

    protected $fillable = [
        'name', 'category', 'discount_percent', 'discount_text', 'details', 'address',
        'phone', 'website', 'logo_path', 'valid_until', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'discount_percent' => 'decimal:2',
        'valid_until' => 'date',
        'is_active' => 'boolean',
    ];

    /** Active and not expired. */
    public function scopeVisible(Builder $q): Builder
    {
        return $q->where('is_active', true)
            ->where(fn ($w) => $w->whereNull('valid_until')->orWhereDate('valid_until', '>=', now()->toDateString()));
    }

    public function getCategoryIconAttribute(): string
    {
        return self::CATEGORIES[$this->category][0] ?? '🤝';
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category][1] ?? $this->category;
    }

    /** "20%" without trailing zeros. */
    public function getPercentLabelAttribute(): ?string
    {
        if ($this->discount_percent === null) {
            return null;
        }

        return rtrim(rtrim(number_format((float) $this->discount_percent, 2, '.', ''), '0'), '.') . '%';
    }

    /**
     * Visible partners for display; returns an empty list if the table is missing
     * (e.g. code updated but migrations not run yet) so pages never crash.
     */
    public static function forDisplay(?int $limit = null): \Illuminate\Support\Collection
    {
        try {
            $q = static::visible()->orderBy('sort_order')->orderByDesc('discount_percent')->orderBy('name');

            return $limit ? $q->take($limit)->get() : $q->get();
        } catch (\Throwable $e) {
            report($e);

            return collect();
        }
    }
}
