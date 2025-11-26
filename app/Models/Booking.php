<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Booking extends Model {
    protected $fillable = [
        'tenant_id', 'resource_type', 'resource_id', 'employee_id',
        'start_at', 'end_at', 'status'
    ];

    protected $casts = ['start_at' => 'datetime', 'end_at' => 'datetime'];

    public function tenant(): BelongsTo {
        return $this->belongsTo(Tenant::class);
    }

    public function employee(): BelongsTo {
        return $this->belongsTo(Employee::class);
    }

    public function resource(): MorphTo {  // Polymorphic for desk/room
        return $this->morphTo(null, 'resource_type', 'resource_id');
    }
}