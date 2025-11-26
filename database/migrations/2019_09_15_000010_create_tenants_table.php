<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        Schema::create('tenants', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('code')->unique();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('pincode')->nullable();
            $table->string('country')->default('India');
            $table->string('timezone')->default('Asia/Kolkata');
            $table->string('currency')->default('INR');
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->foreignUuid('plan_id')->constrained('plans')->onDelete('set null');
            $table->enum('status', ['active', 'suspended', 'cancelled'])->default('active');
            $table->foreignUuid('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->index(['code', 'status']);
        });
        DB::statement('ALTER TABLE tenants AUTO_INCREMENT = 1');  // For internal IDs if needed
    }

    public function down(): void {
        Schema::dropIfExists('tenants');
    }
};