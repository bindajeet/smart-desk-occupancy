<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Export extends Model {
    protected $fillable = [
        'tenant_id', 'user_id', 'type', 'parameters', 'file_url', 'status'
    ];

    protected $casts = ['parameters' => 'array'];

    public function tenant(): BelongsTo {
        return $this->belongsTo(Tenant::class);
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }
}