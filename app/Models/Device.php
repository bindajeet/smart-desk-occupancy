<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Ramsey\Uuid\Uuid;

class Device extends Model {
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'device_type', 'model', 'identifier',
        'firmware_version', 'last_seen_at', 'status', 'metadata'
    ];

    protected $casts = ['metadata' => 'array'];

    protected static function boot() {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->id)) $model->id = Uuid::uuid4()->toString();
        });
    }

    public function tenant(): BelongsTo {
        return $this->belongsTo(Tenant::class);
    }

    public function statusLogs(): HasMany {
        return $this->hasMany(DeskStatusLog::class);
    }

    // For rooms: hasMany RoomStatusLog
}