<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobTrack extends Model {
    protected $fillable = [
        'job_type', 'status', 'payload', 'result', 'started_at', 'finished_at'
    ];

    protected $casts = ['payload' => 'array', 'result' => 'array', 'started_at' => 'datetime', 'finished_at' => 'datetime'];
}