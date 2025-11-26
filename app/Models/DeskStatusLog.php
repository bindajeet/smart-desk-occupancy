<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeskStatusLog extends Model {
    protected $fillable = [
        'desk_id', 'device_id', 'tenant_id', 'status', 'raw_value', 'recorded_at'
    ];

    protected $casts = ['raw_value' => 'array', 'recorded_at' => 'datetime'];

    public function desk(): BelongsTo {
        return $this->belongsTo(Desk::class);
    }

    public function device(): BelongsTo {
        return $this->belongsTo(Device::class);
    }

    public function tenant(): BelongsTo {
        return $this->belongsTo(Tenant::class);
    }
}