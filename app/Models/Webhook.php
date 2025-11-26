<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Webhook extends Model {
    protected $fillable = [
        'tenant_id', 'url', 'event_types', 'secret', 'enabled'
    ];

    protected $casts = ['event_types' => 'array'];

    public function tenant(): BelongsTo {
        return $this->belongsTo(Tenant::class);
    }
}