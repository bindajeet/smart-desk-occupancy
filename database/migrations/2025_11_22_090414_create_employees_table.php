<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('employees', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('tenant_id')->constrained()->onDelete('cascade');
            $table->foreignUuid('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('employee_code')->unique();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('designation');
            $table->string('department');
            $table->date('joining_date');
            $table->date('exit_date')->nullable();
            $table->foreignUuid('desk_id')->nullable()->constrained('desks')->onDelete('set null');
            $table->enum('status', ['active', 'on_leave', 'terminated'])->default('active');
            $table->time('shift_start')->default('09:00:00');
            $table->time('shift_end')->default('18:00:00');
            $table->timestamps();

            $table->index(['tenant_id', 'status', 'employee_code']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('employees');
    }
};