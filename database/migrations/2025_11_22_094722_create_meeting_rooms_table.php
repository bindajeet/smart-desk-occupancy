<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('meeting_rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->string('name');
            $table->integer('capacity')->unsigned()->default(1);
            $table->foreignUuid('device_id')->nullable()->constrained('devices')->onDelete('set null');  // camera
            $table->json('metadata')->nullable();  // amenities, location
            $table->timestamps();

            $table->index(['tenant_id', 'name']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('meeting_rooms');
    }
};