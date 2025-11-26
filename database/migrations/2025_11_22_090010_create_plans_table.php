<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');  // Basic/Pro/Enterprise
            $table->decimal('price_monthly', 10, 2);
            $table->decimal('price_yearly', 10, 2)->nullable();
            $table->integer('seats_included')->default(0);
            $table->decimal('price_per_extra_desk', 10, 2)->default(0);
            $table->json('features')->nullable();  // e.g. ["hot_desking", "ai_analytics"]
            $table->enum('billing_cycle', ['monthly', 'yearly'])->default('monthly');
            $table->integer('trial_days')->default(0);
            $table->timestamps();

            $table->index('name');
        });
    }

    public function down(): void {
        Schema::dropIfExists('plans');
    }
};