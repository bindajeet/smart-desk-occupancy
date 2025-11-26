<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoomStatusLog extends Model {
    protected $fillable = [
        'room_id', 'device_id', 'people_count', 'start_at', 'end_at'
    ];

    protected $casts = ['start_at' => 'datetime', 'end_at' => 'datetime'];

    public function room(): BelongsTo {
        return $this->belongsTo(MeetingRoom::class);
    }

    public function device(): BelongsTo {
        return $this->belongsTo(Device::class);
    }
}