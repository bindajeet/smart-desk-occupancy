<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeskOccupancyInterval extends Model {
    protected $fillable = [
        'desk_id', 'tenant_id', 'employee_id', 'start_at', 'end_at',
        'duration_seconds', 'source'
    ];

    protected $casts = ['start_at' => 'datetime', 'end_at' => 'datetime'];

    public function desk(): BelongsTo {
        return $this->belongsTo(Desk::class);
    }

    public function tenant(): BelongsTo {
        return $this->belongsTo(Tenant::class);
    }

    public function employee(): BelongsTo {
        return $this->belongsTo(Employee::class);
    }
}