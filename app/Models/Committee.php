<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Committee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_bn',
        'name_en',
        'committee_type',
        'session_year',
        'term_start',
        'term_end',
        'description',
        'is_active',
    ];

    protected $casts = [
        'term_start' => 'date',
        'term_end' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Relationship to committee members.
     */
    public function members(): HasMany
    {
        return $this->hasMany(CommitteeMember::class)->orderBy('rank_order', 'asc');
    }

    /**
     * Relationship to committee applications.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(CommitteeApplication::class);
    }

    /**
     * Committee type label in Bengali.
     */
    public function getTypeLabelAttribute(): string
    {
        return match ($this->committee_type) {
            'executive' => 'কার্যনির্বাহী পরিষদ (Executive Committee)',
            'sub_committee' => 'উপ-কমিটি / সাব-কমিটি (Sub-Committee)',
            'advisory' => 'উপদেষ্টা পরিষদ (Advisory Board)',
            'organizing' => 'আয়োজক কমিটি (Organizing Committee)',
            default => $this->committee_type ?? 'কমিটি',
        };
    }

    /** Is the public committee application form open? (super admin switch; closed until turned on) */
    public static function applicationsOpen(): bool
    {
        return (string) setting('committee_apply_open', '0') === '1';
    }
}
