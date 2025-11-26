<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MeetingRoom extends Model {
    protected $fillable = [
        'tenant_id', 'name', 'capacity', 'device_id', 'metadata'
    ];

    protected $casts = ['metadata' => 'array'];

    public function tenant(): BelongsTo {
        return $this->belongsTo(Tenant::class);
    }

    public function device(): BelongsTo {
        return $this->belongsTo(Device::class);
    }

    public function statusLogs(): HasMany {
        return $this->hasMany(RoomStatusLog::class);
    }

    public function bookings(): HasMany {
        return $this->hasMany(Booking::class, 'resource_id')->where('resource_type', 'meeting_room');
    }
}