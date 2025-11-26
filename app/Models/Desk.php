<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Ramsey\Uuid\Uuid;

class Desk extends Model {
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'name', 'floor', 'zone', 'coordinates',
        'device_id', 'default_owner'
    ];

    protected $casts = ['zone' => 'array', 'coordinates' => 'array'];

    protected static function boot() {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->id)) $model->id = Uuid::uuid4()->toString();
        });
    }

    public function tenant(): BelongsTo {
        return $this->belongsTo(Tenant::class);
    }

    public function device(): BelongsTo {
        return $this->belongsTo(Device::class);
    }

    public function defaultOwner(): BelongsTo {
        return $this->belongsTo(Employee::class, 'default_owner');
    }

    public function statusLogs(): HasMany {
        return $this->hasMany(DeskStatusLog::class);
    }

    public function occupancyIntervals(): HasMany {
        return $this->hasMany(DeskOccupancyInterval::class);
    }

    public function bookings(): HasMany {
        return $this->hasMany(Booking::class, 'resource_id')->where('resource_type', 'desk');
    }
}