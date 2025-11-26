<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model {
    protected $fillable = [
        'name', 'price_monthly', 'price_yearly', 'seats_included',
        'price_per_extra_desk', 'features', 'billing_cycle', 'trial_days'
    ];

    protected $casts = ['features' => 'array'];

    public function subscriptions(): HasMany {
        return $this->hasMany(Subscription::class);
    }
}