<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('user_permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('user_id')->constrained('users')->onDelete('cascade');
            $table->string('permission');  // e.g., 'crud:tenants'
            $table->boolean('allowed')->default(true);
            $table->timestamps();

            $table->unique(['user_id', 'permission']);  // No duplicate perms per user
            $table->index(['user_id', 'permission']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('user_permissions');
    }
};