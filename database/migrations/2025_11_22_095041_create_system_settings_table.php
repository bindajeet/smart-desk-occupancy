<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();  // e.g., 'attendance_threshold'
            $table->json('value')->nullable();
            $table->timestamps();

            $table->index('key');
        });
    }

    public function down(): void {
        Schema::dropIfExists('system_settings');
    }
};