<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('desk_occupancy_intervals', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('desk_id')->constrained('desks')->onDelete('cascade');
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignUuid('employee_id')->nullable()->constrained('employees')->onDelete('set null');
            $table->timestamp('start_at');
            $table->timestamp('end_at');
            $table->integer('duration_seconds')->unsigned();
            $table->enum('source', ['sensor', 'camera', 'booking'])->default('sensor');
            $table->timestamps();

            $table->index(['desk_id', 'start_at', 'end_at']);  // Range queries
            $table->index(['tenant_id', 'employee_id']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('desk_occupancy_intervals');
    }
};