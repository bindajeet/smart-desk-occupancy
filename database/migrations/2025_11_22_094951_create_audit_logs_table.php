<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('actor_user_id')->constrained('users')->onDelete('set null');
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->string('action');  // e.g., 'update:desk'
            $table->string('resource_type');
            $table->unsignedBigInteger('resource_id');
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'actor_user_id', 'action', 'created_at']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('audit_logs');
    }
};