<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\DeskStatusLog;
use App\Models\DeskOccupancyInterval;
use App\Models\AttendanceRecord;
use App\Models\Employee;
use Carbon\Carbon;

class AggregateOccupancy implements ShouldQueue {
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $deskId;
    public $tenantId;

    public function __construct($deskId, $tenantId) {
        $this->deskId = $deskId;
        $this->tenantId = $tenantId;
    }

    public function handle(): void {
        // Step 1: Fetch recent raw logs (last 1 hour, to merge)
        $logs = DeskStatusLog::where('desk_id', $this->deskId)
            ->where('tenant_id', $this->tenantId)
            ->where('recorded_at', '>', now()->subHour())
            ->orderBy('recorded_at')
            ->get();

        if ($logs->isEmpty()) return;

        // Step 2: Aggregate consecutive occupied (status=1) into intervals (merge gaps <60s)
        $intervals = [];
        $currentStart = null;
        foreach ($logs as $log) {
            if ($log->status == 1) {  // Occupied
                if ($currentStart === null) {
                    $currentStart = $log->recorded_at;
                }
            } else {  // Free or unknown
                if ($currentStart !== null) {
                    $end = $log->recorded_at->subSeconds(1);  // End before free
                    $duration = $currentStart->diffInSeconds($end);
                    if ($duration > 0) {
                        $intervals[] = [
                            'start_at' => $currentStart,
                            'end_at' => $end,
                            'duration_seconds' => $duration,
                        ];
                    }
                    $currentStart = null;
                }
            }
        }
        // Last interval if ongoing
        if ($currentStart !== null) {
            $intervals[] = [
                'start_at' => $currentStart,
                'end_at' => now(),
                'duration_seconds' => $currentStart->diffInSeconds(now()),
            ];
        }

        // Step 3: For each interval, map to employee (booking or default_owner)
        foreach ($intervals as $interval) {
            $desk = \App\Models\Desk::find($this->deskId);
            $employeeId = null;
            // Check booking overlap
            $booking = \App\Models\Booking::where('resource_type', 'desk')
                ->where('resource_id', $this->deskId)
                ->where('status', 'confirmed')
                ->where('start_at', '<=', $interval['end_at'])
                ->where('end_at', '>=', $interval['start_at'])
                ->first();
            if ($booking) {
                $employeeId = $booking->employee_id;
            } elseif ($desk->default_owner) {
                $employeeId = $desk->default_owner;
            }  // Else anonymous

            DeskOccupancyInterval::updateOrCreate(
                [
                    'desk_id' => $this->deskId,
                    'start_at' => $interval['start_at'],
                    'end_at' => $interval['end_at'],
                ],
                [
                    'tenant_id' => $this->tenantId,
                    'employee_id' => $employeeId,
                    'duration_seconds' => $interval['duration_seconds'],
                    'source' => 'sensor',
                ]
            );
        }

        // Step 4: Compute daily attendance (per employee, today)
        $today = now()->toDateString();
        $employeeIntervals = DeskOccupancyInterval::where('desk_id', $this->deskId)
            ->whereDate('start_at', $today)
            ->groupBy('employee_id')
            ->get();

        foreach ($employeeIntervals as $empInt) {
            $totalSecs = $empInt->sum('duration_seconds');
            $firstSeen = $empInt->min('start_at');
            $lastSeen = $empInt->max('end_at');

            $status = 'absent';
            if ($totalSecs >= 21600) {  // 6 hours threshold (configurable)
                $status = 'present';
            } elseif ($totalSecs >= 7200) {  // 2 hours
                $status = 'partial';
            }

            AttendanceRecord::updateOrCreate(
                [
                    'employee_id' => $empInt->employee_id,
                    'date' => $today,
                ],
                [
                    'tenant_id' => $this->tenantId,
                    'first_seen_at' => $firstSeen,
                    'last_seen_at' => $lastSeen,
                    'total_presence_seconds' => $totalSecs,
                    'status' => $status,
                    'computed_by' => 'aggregate_job',
                ]
            );
        }

        // Clean old raw logs (>30 days)
        DeskStatusLog::where('tenant_id', $this->tenantId)
            ->where('recorded_at', '<', now()->subDays(30))
            ->delete();
    }
}