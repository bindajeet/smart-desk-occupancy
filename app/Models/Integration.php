<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Integration extends Model {
    protected $fillable = ['tenant_id', 'provider', 'config', 'enabled'];

    protected $casts = ['config' => 'array'];

    public function tenant(): BelongsTo {
        return $this->belongsTo(Tenant::class);
    }
}