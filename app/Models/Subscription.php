<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subscription extends Model {
    protected $fillable = [
        'tenant_id', 'plan_id', 'start_date', 'end_date', 'status', 'amount',
        'billing_period', 'gateway_subscription_id', 'metadata'
    ];

    public function tenant(): BelongsTo {
        return $this->belongsTo(Tenant::class);
    }

    public function plan(): BelongsTo {
        return $this->belongsTo(Plan::class);
    }

    public function invoices(): HasMany {
        return $this->hasMany(Invoice::class);
    }
}