<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->enum('resource_type', ['desk', 'meeting_room']);
            $table->unsignedBigInteger('resource_id');  // desk_id or room_id
            $table->foreignUuid('employee_id')->constrained('employees')->onDelete('cascade');
            $table->timestamp('start_at');
            $table->timestamp('end_at');
            $table->enum('status', ['confirmed', 'cancelled', 'auto_cancelled'])->default('confirmed');
            $table->timestamps();

            $table->index(['tenant_id', 'resource_type', 'resource_id', 'start_at']);
            $table->index('employee_id');
        });
    }

    public function down(): void {
        Schema::dropIfExists('bookings');
    }
};