<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('desk_status_logs', function (Blueprint $table) {
            $table->id();  // bigIncrements for high volume
            $table->foreignUuid('desk_id')->constrained('desks')->onDelete('cascade');
            $table->foreignUuid('device_id')->constrained('devices')->onDelete('cascade');
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');  // For sharding
            $table->tinyInteger('status')->unsigned()->comment('0=free, 1=occupied, 2=unknown/heartbeat');
            $table->json('raw_value')->nullable();  // analog data if any
            $table->timestamp('recorded_at');  // From device timestamp
            $table->timestamps();

            $table->index(['desk_id', 'device_id', 'recorded_at']);  // Time-series query
            $table->index(['tenant_id', 'status']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('desk_status_logs');
    }
};