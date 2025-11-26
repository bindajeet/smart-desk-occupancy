<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model {
    protected $fillable = [
        'tenant_id', 'type', 'amount', 'description', 'balance_after'
    ];

    public function tenant(): BelongsTo {
        return $this->belongsTo(Tenant::class);
    }
}