<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Tenant;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'profile' => 'array',
            'last_login_at' => 'datetime'
        ];
    }



     // RBAC: Check permission (global or tenant-scoped)
    public function hasPermission($permission, $tenant = null) {
        if ($this->role === 'super_admin') return true;
        $tenantId = $tenant?->id ?? $this->tenant_id;
        if (!$tenantId) return false;

        // Check user_permissions table first
        if ($this->permissions()->where('permission', $permission)->where('allowed', true)->exists()) {
            return true;
        }

        // Fallback to role permissions (if roles table used)
        $rolePerms = $this->role ? Role::where('name', $this->role)->first()?->permissions : [];
        return in_array($permission, $rolePerms ?? []);

        // Tenant scope: Ensure action in user's tenant
        if ($this->tenant_id !== $tenantId) return false;
    }


    // In existing User model (from Breeze):
    public function tenant(): BelongsTo {
        return $this->belongsTo(Tenant::class);
    }

    public function employee(): HasOne {
        return $this->hasOne(Employee::class);
    }

    public function permissions(): HasMany {
        return $this->hasMany(UserPermission::class);
    }

    public function auditLogs(): HasMany {
        return $this->hasMany(AuditLog::class, 'actor_user_id');
    }

    public function notifications(): HasMany {
        return $this->hasMany(Notification::class);
    }
}
