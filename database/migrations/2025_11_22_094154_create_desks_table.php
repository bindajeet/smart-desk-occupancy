<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Ramsey\Uuid\Uuid;

return new class extends Migration {
    public function up(): void {
        Schema::create('desks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->string('name');  // Desk 1 / A1
            $table->string('floor')->nullable();
            $table->json('zone')->nullable();  // e.g., {"zone": "North Wing"}
            $table->json('coordinates')->nullable();  // For UI: {"x":10, "y":20, "w":50, "h":50}
            $table->foreignUuid('device_id')->nullable()->constrained('devices')->onDelete('set null');
            $table->foreignUuid('default_owner')->nullable()->constrained('employees')->onDelete('set null');  // employee_id
            $table->timestamps();

            $table->index(['tenant_id', 'name', 'floor']);
            $table->index('device_id');
        });
        // UUID boot not needed here, handle in model
    }

    public function down(): void {
        Schema::dropIfExists('desks');
    }
};