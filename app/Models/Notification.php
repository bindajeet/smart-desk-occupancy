<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\DatabaseNotification;  // Extend if using Laravel's

class Notification extends DatabaseNotification {  // Or Model if custom
    protected $fillable = [
        'tenant_id', 'user_id', 'channel', 'payload', 'status', 'sent_at'
    ];

    protected $casts = ['payload' => 'array', 'sent_at' => 'datetime'];

    public function tenant(): BelongsTo {
        return $this->belongsTo(Tenant::class);
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }
}