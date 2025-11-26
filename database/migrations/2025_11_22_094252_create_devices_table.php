<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('devices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->enum('device_type', ['sensor', 'gateway', 'camera'])->default('sensor');
            $table->string('model');  // AM312/ESP32/Camera-X
            $table->string('identifier')->unique();  // MAC or serial
            $table->string('firmware_version')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->enum('status', ['online', 'offline', 'maintenance'])->default('offline');
            $table->json('metadata')->nullable();  // pin mapping, gpio, location (desk_id or area)
            $table->timestamps();

            $table->index(['tenant_id', 'device_type', 'status', 'identifier']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('devices');
    }
};