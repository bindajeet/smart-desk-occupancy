<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model {
    protected $fillable = [
        'actor_user_id', 'tenant_id', 'action', 'resource_type',
        'resource_id', 'metadata'
    ];

    protected $casts = ['metadata' => 'array'];

    public function actor(): BelongsTo {
        return $this->belongsTo(User::class, 'actor_user_id');
    }

    public function tenant(): BelongsTo {
        return $this->belongsTo(Tenant::class);
    }
}