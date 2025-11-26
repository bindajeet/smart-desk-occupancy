<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use App\Models\Device;
use App\Models\DeskStatusLog;
use App\Models\Tenant;
use App\Jobs\AggregateOccupancy;  // Later job
use Illuminate\Support\Str;

class DeviceController extends Controller {
    // Register device (device_service user)
    public function register(Request $request) {
        $user = $request->user();  // Sanctum token
        if ($user->role !== 'device_service') {
            abort(403, 'Unauthorized device service.');
        }

        $validated = $request->validate([
            'device_type' => 'required|in:sensor,gateway,camera',
            'model' => 'required|string',
            'identifier' => 'required|unique:devices,identifier',
            'metadata' => 'nullable|json',
        ]);

        $device = Device::create(array_merge($validated, [
            'id' => Str::uuid(),
            'tenant_id' => $user->tenant_id,
            'status' => 'offline',
        ]));

        // Generate API token for device
        $token = $device->createToken('device-ping')->plainTextToken;

        return response()->json([
            'device' => $device,
            'token' => $token,  // Use in ESP32 headers
        ]);
    }

    // Ping endpoint (signed payload – from ESP32)
    public function ping(Request $request, $deviceId) {
        $device = Device::where('id', $deviceId)->firstOrFail();
        $tenant = Tenant::find($device->tenant_id);

        // Validate & HMAC verify (anti-spoof)
        $validator = Validator::make($request->all(), [
            'desk_id' => 'required|exists:desks,id',
            'status' => 'required|in:0,1,2',  // 0=free,1=occupied,2=heartbeat
            'ts' => 'required|integer',  // Unix timestamp
            'raw_value' => 'nullable|json',
            'signature' => 'required|string',  // HMAC of payload
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => 'Invalid payload'], 400);
        }

        $payload = $request->only(['desk_id', 'status', 'ts', 'raw_value']);
        $expectedSig = hash_hmac('sha256', json_encode($payload), $device->metadata['secret'] ?? env('DEVICE_SECRET', 'your-secret-key'));
        if (!hash_equals($expectedSig, $request->signature)) {
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        // Update device last_seen & status
        $device->update([
            'last_seen_at' => now(),
            'status' => $request->status === 2 ? 'online' : 'online',  // Heartbeat or data
        ]);

        // Log raw ping
        $log = DeskStatusLog::create([
            'desk_id' => $request->desk_id,
            'device_id' => $device->id,
            'tenant_id' => $device->tenant_id,
            'status' => $request->status,
            'raw_value' => $request->raw_value,
            'recorded_at' => now()->timestamp($request->ts),  // Device time
        ]);

        // Trigger aggregation job (if occupied change)
        if ($request->status === 1) {  // Occupied
            AggregateOccupancy::dispatch($log->desk_id, $tenant->id);
        }

        // Broadcast realtime (Echo/Soketi)
        broadcast(new \App\Events\DeskStatusUpdated($log))->toOthers();

        return response()->json(['status' => 'ok', 'log_id' => $log->id]);
    }
}