<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceRecord extends Model {
    protected $fillable = [
        'employee_id', 'tenant_id', 'date', 'first_seen_at', 'last_seen_at',
        'total_presence_seconds', 'status', 'computed_by'
    ];

    protected $casts = [
        'date' => 'date',
        'first_seen_at' => 'datetime',
        'last_seen_at' => 'datetime'
    ];

    public function employee(): BelongsTo {
        return $this->belongsTo(Employee::class);
    }

    public function tenant(): BelongsTo {
        return $this->belongsTo(Tenant::class);
    }
}