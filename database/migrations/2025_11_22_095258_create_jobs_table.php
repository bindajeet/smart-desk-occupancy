<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('job_tracks', function (Blueprint $table) {  // Renamed to avoid conflict
            $table->id();
            $table->string('job_type');
            $table->enum('status', ['pending', 'started', 'completed', 'failed'])->default('pending');
            $table->json('payload')->nullable();
            $table->json('result')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();

            $table->index(['job_type', 'status']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('job_tracks');
    }
};