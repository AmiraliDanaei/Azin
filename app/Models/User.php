<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username', 'nickname', 'email', 'password', 'is_active', 'is_admin', 'role_id'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'is_admin' => 'boolean',
        ];
    }

    public function getDisplayNameAttribute()
    {
        return $this->nickname ?? $this->username;
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // ========== متدهای جدید برای تعیین نقش ==========
    
    /**
     * بررسی آیا کاربر سوپر ادمین است؟
     */
    public function isSuperAdmin(): bool
    {
        return $this->role && $this->role->slug === 'super_admin';
    }
    
    /**
     * بررسی آیا کاربر ادمین عادی است؟
     */
    public function isAdmin(): bool
    {
        return $this->role && $this->role->slug === 'manager';
    }
    
    /**
     * بررسی آیا کاربر بیننده است؟
     */
    public function isViewer(): bool
    {
        return $this->role && $this->role->slug === 'viewer';
    }

    /**
     * بررسی آیا کاربر می‌تواند منوی مشخصی را ببیند؟
     */
    public function canViewMenu($menu): bool
    {
        $role = $this->role->slug ?? 'manager';
        
        $menuPermissions = [
            'dashboard' => ['manager', 'super_admin'],
            'employees' => ['manager', 'super_admin'],
            'trainings' => ['manager', 'super_admin'],
            'classes' => ['manager', 'super_admin'],
            'instructors' => ['manager', 'super_admin'],
            'factories' => ['manager', 'super_admin'],
            'succession' => ['manager', 'super_admin'],
            'import' => ['manager', 'super_admin'],
            'backup' => ['manager', 'super_admin'],
            'users' => ['super_admin'],  // فقط سوپر ادمین
        ];
        
        return in_array($role, $menuPermissions[$menu] ?? []);
    }
}