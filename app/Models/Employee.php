<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Ramsey\Uuid\Uuid;

class Employee extends Model {
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'user_id', 'employee_code', 'name', 'email', 'phone',
        'designation', 'department', 'joining_date', 'exit_date', 'desk_id',
        'status', 'shift_start', 'shift_end'
    ];

    protected static function boot() {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->id)) $model->id = Uuid::uuid4()->toString();
        });
    }

    public function tenant(): BelongsTo {
        return $this->belongsTo(Tenant::class);
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function desk(): BelongsTo {
        return $this->belongsTo(Desk::class, 'desk_id');
    }

    public function attendanceRecords(): HasMany {
        return $this->hasMany(AttendanceRecord::class);
    }

    public function bookings(): HasMany {
        return $this->hasMany(Booking::class);
    }

    public function occupancyIntervals(): HasMany {
        return $this->hasMany(DeskOccupancyInterval::class);
    }
}