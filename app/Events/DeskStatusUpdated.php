<?php
namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\DeskStatusLog;

class DeskStatusUpdated {
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $log;

    public function __construct(DeskStatusLog $log) {
        $this->log = $log;
    }
}