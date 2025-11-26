<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('room_status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('meeting_rooms')->onDelete('cascade');  // id not uuid
            $table->foreignUuid('device_id')->constrained('devices')->onDelete('cascade');
            $table->integer('people_count')->unsigned()->default(0);
            $table->timestamp('start_at');
            $table->timestamp('end_at');
            $table->timestamps();

            $table->index(['room_id', 'start_at']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('room_status_logs');
    }
};