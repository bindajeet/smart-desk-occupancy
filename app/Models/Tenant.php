<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Ramsey\Uuid\Uuid;

class Tenant extends Model {
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'name', 'code', 'address', 'city', 'state', 'pincode', 'country',
        'timezone', 'currency', 'contact_email', 'contact_phone', 'plan_id',
        'status', 'created_by'
    ];

    protected static function boot() {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->id)) $model->id = Uuid::uuid4()->toString();
        });
    }

    public function plan(): \Illuminate\Database\Eloquent\Relations\BelongsTo {
        return $this->belongsTo(Plan::class);
    }

    public function subscriptions(): HasMany {
        return $this->hasMany(Subscription::class);
    }

    public function users(): HasMany {
        return $this->hasMany(User::class);
    }

    public function employees(): HasMany {
        return $this->hasMany(Employee::class);
    }

    // Add more: desks, devices, etc.
}