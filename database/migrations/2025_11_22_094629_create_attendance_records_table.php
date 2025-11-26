<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('employee_id')->constrained('employees')->onDelete('cascade');
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->date('date');
            $table->timestamp('first_seen_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->integer('total_presence_seconds')->unsigned()->default(0);
            $table->enum('status', ['present', 'absent', 'partial'])->default('absent');
            $table->string('computed_by')->nullable();  // job_id
            $table->timestamps();

            $table->unique(['employee_id', 'date']);  // One per day
            $table->index(['tenant_id', 'date', 'status']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('attendance_records');
    }
};