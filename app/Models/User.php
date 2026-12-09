<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use \App\Models\Concerns\CleansPhoneNumbers;

    protected array $phoneFields = ['phone'];

    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'name_bn',
        'email',
        'role', // super_admin, admin, verifier, member
        'phone',
        'is_active',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    /**
     * Relationship to linked Member application/profile.
     */
    public function member(): HasOne
    {
        return $this->hasOne(Member::class);
    }

    /**
     * Check if user is Super Admin.
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin' || $this->hasRole('super_admin');
    }

    /** Event Manager: may only manage events (and their donations, expenses, sponsors). */
    public function isEventManager(): bool
    {
        return $this->role === 'event_manager' || $this->hasRole('event_manager');
    }

    /** Anyone allowed into the admin panel (admin, super admin, verifier, event manager). */
    public function isStaff(): bool
    {
        return $this->isAdmin() || $this->isSuperAdmin() || $this->role === 'verifier'
            || $this->hasRole('verifier') || $this->isEventManager();
    }

    /** True for an event manager who has no wider admin role. */
    public function isOnlyEventManager(): bool
    {
        return $this->isEventManager() && !$this->isAdmin() && !$this->isSuperAdmin();
    }

    /**
     * Check if user is Admin or Super Admin.
     */
    public function isAdmin(): bool
    {
        return in_array($this->role, ['super_admin', 'admin']) || $this->hasAnyRole(['super_admin', 'admin']);
    }

    /**
     * Check if user is a General Member.
     */
    public function isMember(): bool
    {
        return $this->role === 'member' || $this->hasRole('member') || $this->member()->exists();
    }

    /**
     * Role display name in Bengali & English.
     */
    public function getRoleBadgeAttribute(): array
    {
        $roleName = null;
        try {
            $roleName = $this->getRoleNames()->first();
        } catch (\Throwable $e) {
            // In case roles table is empty or uninitialized
        }

        $roleName = $roleName ?? $this->role ?? 'member';

        return match ($roleName) {
            'event_manager' => [
                'label_bn' => 'ইভেন্ট ম্যানেজার',
                'label_en' => 'Event Manager',
                'class' => 'badge-warning',
                'color' => '#b45309',
                'bg' => '#fef3c7',
            ],
            'super_admin' => [
                'label_bn' => 'সুপার অ্যাডমিন',
                'label_en' => 'Super Admin',
                'class' => 'badge-danger',
                'color' => '#dc2626',
                'bg' => '#fee2e2',
            ],
            'admin' => [
                'label_bn' => 'অ্যাডমিন',
                'label_en' => 'Admin',
                'class' => 'badge-info',
                'color' => '#2563eb',
                'bg' => '#dbeafe',
            ],
            'verifier' => [
                'label_bn' => 'যাচাইকারী / স্টাফ',
                'label_en' => 'Verifier / Staff',
                'class' => 'badge-success',
                'color' => '#059669',
                'bg' => '#d1fae5',
            ],
            'member' => [
                'label_bn' => 'ক্লাব সদস্য',
                'label_en' => 'Club Member',
                'class' => 'badge-primary',
                'color' => '#059669',
                'bg' => '#ecfdf5',
            ],
            default => [
                'label_bn' => 'ব্যবহারকারী',
                'label_en' => 'User',
                'class' => 'badge-secondary',
                'color' => '#6b7280',
                'bg' => '#f3f4f6',
            ],
        };
    }

    /** Name in Bangla for documents: own Bangla name, else the linked member's, else the name without "(role)". */
    public function getDisplayNameBnAttribute(): string
    {
        $bn = trim((string) ($this->name_bn ?? ''));
        if ($bn === '' && $this->member && $this->member->name_bn) {
            $bn = $this->member->name_bn;
        }

        return $bn !== '' ? $bn : trim(preg_replace('/\s*\([^)]*\)\s*/u', ' ', (string) $this->name));
    }
}
